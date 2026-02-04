<?php

namespace App\Http\Controllers\StudentPortal;

use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Models\Admin\SiteMenu\Submenu;
use App\Models\Admin\Homework\Homework;
use App\Models\Admin\Quiz\QuizAssignment;
use App\Models\Admin\UploadMaterials\Book;
use App\Models\Admin\Quiz\StudentQuizAnswer;
use App\Models\Admin\ClassEntry\TimetableBook;
use App\Models\Admin\ClassEntry\TimetableSobl;
use App\Models\Admin\ClassEntry\StudeTimetable;
use App\Models\Admin\ClassEntry\TimetableStage;
use Illuminate\Pagination\LengthAwarePaginator;
use App\Models\Admin\LearningCategory\SoblStage;
use App\Models\Admin\LearningCategory\OurSyllabus;
use App\Models\Admin\ClassEntry\TimetableSamacheer;
use App\Models\Admin\LearningCategory\SoblSyllabus;
use App\Models\Admin\LearningCategory\SamacheerClass;
use App\Models\Admin\LearningCategory\SamacheerSubject;
use App\Models\Admin\LearningCategory\SamacheerSyllabus;

class ClassroomController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $student = $user;
        $studentId = $user->student_id;
        $now = Carbon::now();

        // Fetch classes scheduled for today
        $todaysClasses = StudeTimetable::with('stage', 'samacheer', 'sobl', 'book', 'examDetail')
            ->where('student_id', $studentId)
            ->whereDate('date', Carbon::today())
            ->orderBy('start_time', 'asc')
            ->get();

        $upcomingClasses = StudeTimetable::with('stage', 'samacheer', 'sobl', 'book', 'examDetail')
            ->where('student_id', $studentId)
            ->where(function ($query) use ($now) {
                $query->whereDate('date', '>', $now->toDateString())
                    ->orWhere(function ($query) use ($now) {
                        $query->whereDate('date', $now->toDateString())
                            ->where('start_time', '>', $now->toTimeString());
                    });
            })
            ->orderBy('date', 'asc')
            ->orderBy('start_time', 'asc')
            ->limit(2)
            ->get();


        // Fetch pending homeworks
        $pendingHomeworks = Homework::whereHas('timetable', function ($query) use ($studentId) {
            $query->where('student_id', $studentId);
        })
            ->where('status', 'assigned')
            ->with('timetable', 'stageContents', 'books', 'soblMaterials', 'samacheerMaterials')
            ->get();


        // Fetch pending quizzes
        $pendingQuizzes = QuizAssignment::whereHas('timetable', function ($query) use ($studentId) {
            $query->where('student_id', $studentId);
        })
            ->whereIn('status', ['Assigned'])
            ->with('timetable', 'quizzes')
            ->get();

        return view('student-portal.my-classroom', [
            'student' => $student,
            'todaysClasses' => $todaysClasses,
            'upcomingClasses' => $upcomingClasses,
            'pendingHomeworks' => $pendingHomeworks,
            'pendingQuizzes' => $pendingQuizzes,
        ]);
    }

    public function generateClassTitle($class)
    {
        $titleParts = [];

        if ($class->samacheer->isNotEmpty()) {
            $samacheer = $class->samacheer->first();
            $titleParts[] = $samacheer->class_name . ' ' . $samacheer->subject_name;
        }
        if ($class->stage->isNotEmpty()) {
            $titleParts[] = $class->stage->first()->stage_name;
        }
        if ($class->sobl->isNotEmpty()) {
            $titleParts[] = $class->sobl->first()->stage_name;
        }
        if ($class->book->isNotEmpty()) {
            $titleParts[] = $class->book->first()->book_name;
        }

        if (empty($titleParts)) {
            return $class->class_type;
        }

        return implode(': ', $titleParts);
    }

    public function myReports(Request $request)
    {
        $user = Auth::user();
        $studentId = $user->student_id;

        $studentTimezone = $user->time_zone ?? config('app.timezone');
        $studentTodaysDate = Carbon::now($studentTimezone)->toDateString();
        $perPage = $request->input('perPage', 10);
        $search = $request->input('search');

        // 1. Build Query
        $query = StudeTimetable::with([
            'examDetail',
            'homework.stageContents',
            'homework.samacheerMaterials',
            'homework.soblMaterials',
            'homework.books',
            // FIXED: Use Closure to fetch Pivot Columns from 'quiz_assignables'
            'quizAssignment.quizzes' => function ($q) {
                $q->withPivot('score', 'performance', 'reason_for_incomplete'); // <--- Key Change
                $q->with('questions'); // Keep loading questions
            }
        ])
            ->where('student_id', $studentId)
            ->where('date', '<', $studentTodaysDate);

        // 2. Search Filter
        if ($search) {
            $query->where(function ($subQuery) use ($search) {
                $subQuery->where('teacher_name', 'LIKE', "%{$search}%")
                    ->orWhere('class_type', 'LIKE', "%{$search}%");
            });
        }

        // 3. Pagination
        $previousClasses = $query->orderBy('date', 'desc')
            ->orderBy('start_time', 'desc')
            ->paginate($perPage)
            ->withQueryString();

        // 4. Process Data
        $previousClasses->each(function ($class) {

            $syllabusProgressData = [];
            if ($class->status === 'taken') {
                foreach ($class->stage as $item) {
                    $syllabusProgressData[] = [
                        'name' => $item->stage_name ?? 'Stage Syllabus',
                        'progress' => $item->progress ?? 0,
                        'rating' => $item->rating ?? 0,
                    ];
                }
                foreach ($class->samacheer as $item) {
                    $syllabusProgressData[] = [
                        'name' => ($item->class_name && $item->subject_name) ? "{$item->class_name} - {$item->subject_name}" : 'Samacheer Syllabus',
                        'progress' => $item->progress ?? 0,
                        'rating' => $item->rating ?? 0,
                    ];
                }
            }
            $class->syllabus_progress_json = json_encode($syllabusProgressData);

            // --- HOMEWORK MATERIALS LOGIC (New) ---
            $materialsData = [];

            if ($class->homework_status == 'yes' && $class->homework) {
                // Using the accessor from your Homework model: getAllMaterialsAttribute
                $allMaterials = $class->homework->all_materials;

                foreach ($allMaterials as $material) {
                    // Determine Heading/Title
                    $heading = $material->heading_ta ?? $material->book_name ?? $material->heading_en ?? 'Study Material';

                    // Determine File Path (PDF)
                    $filePath = $material->pdf ?? $material->audio_ppt ?? '';
                    $fileUrl = !empty($filePath) ? asset('/' . $filePath) : '#';

                    // Determine Thumbnail Image
                    // If thumb_image is null, use a default placeholder
                    $thumbPath = $material->thumb_image ?? $material->image ?? null;
                    $thumbUrl = !empty($thumbPath) ? asset('/' . $thumbPath) : asset('assets/images/pdf-placeholder.png');

                    $materialsData[] = [
                        'heading' => $heading,
                        'url' => $fileUrl,
                        'thumb' => $thumbUrl,
                        'type' => class_basename($material)
                    ];
                }
            }
            $class->homework_materials_json = json_encode($materialsData);
            $class->corrected_image_url = ($class->homework && $class->homework->corrected_image) ? asset('storage/' . $class->homework->corrected_image) : '';

            $assignedDate = Carbon::parse($class->date);
            $dueDate      = $assignedDate->copy()->addWeeks(2);
            $reminderDate = $dueDate->copy()->subDays(2);

            // --- QUIZ DATA LOGIC ---
            $quizData = [
                'has_quiz' => false,
                'status' => 'not_assigned',
                'timetable_status' => $class->quiz_status ?? 'No Quiz',
                'timetable_reason' => $class->quiz_reason ?? null,
                'date'          => $assignedDate->format('d M, Y'),
                'due_date'      => $dueDate->format('d M, Y'),
                'reminder_date' => $reminderDate->format('d M, Y'),
                'quizzes' => []
            ];

            if ($class->quizAssignment) {
                $assignment = $class->quizAssignment;
                $quizData['has_quiz'] = true;
                $quizData['status'] = $assignment->status;

                foreach ($assignment->quizzes as $quiz) {
                    $qIds = $quiz->questions->pluck('id');
                    $totalQ = $qIds->count();

                    $ansCount = StudentQuizAnswer::where('quiz_assignment_id', $assignment->id)
                        ->whereIn('question_id', $qIds)
                        ->count();

                    $correctCount = StudentQuizAnswer::where('quiz_assignment_id', $assignment->id)
                        ->whereIn('question_id', $qIds)
                        ->where('is_correct', 1)
                        ->count();

                    // Quiz முடிந்துவிட்டதா என்பதை உறுதிப்படுத்தும் Logic
                    $isCompleted = ($totalQ > 0 && $ansCount >= $totalQ);

                    // பிழையைத் தவிர்க்க Route-களைச் சரியாகச் சரிபார்க்கவும்
                    // $reportLink = route('student.quiz.report', ['assignmentId' => $assignment->id]);
                    // $startLink  = route('student.quiz.show', ['quizId' => $quiz->id, 'assignment_id' => $assignment->id]);

                    $quizData['quizzes'][] = [
                        'id' => $quiz->id,
                        'title' => $quiz->quiz_title,
                        'thumb' => $quiz->thumb_image ? asset('storage/' . $quiz->thumb_image) : asset('assets/images/default-quiz.png'),
                        'total' => $totalQ,
                        'score' => $correctCount,
                        'status' => $isCompleted ? 'completed' : 'pending',
                        'reason' => $quiz->pivot->reason_for_incomplete ?? null,
                        'link' => $isCompleted
                            ? route('student.quiz.report', ['assignmentId' => $assignment->id, 'quizId' => $quiz->id])
                            : route('student.quiz.show', ['quizId' => $quiz->id, 'assignment_id' => $assignment->id])
                    ];
                }
            }
            $class->quiz_json = json_encode($quizData);
        });

        return view('student-portal.my-reports', [
            'student' => $user,
            'previousClasses' => $previousClasses,
        ]);
    }

    public function uploadHomework(Request $request, $id)
    {
        $request->validate([
            'homework_file' => 'required|mimes:pdf,jpg,jpeg,png|max:5120',
        ]);
        $homework = Homework::find($id);
        if (!$homework) {
            return redirect()->back()->with('error', 'Homework record not found.');
        }
        if ($request->hasFile('homework_file')) {
            $file = $request->file('homework_file');
            $filename = 'hw_' . $homework->id . '_' . time() . '.' . $file->getClientOriginalExtension();
            $destinationPath = public_path('storage/homeworks/corrected');
            if (!file_exists($destinationPath)) {
                mkdir($destinationPath, 0777, true);
            }
            $file->move($destinationPath, $filename);
            $homework->corrected_image = 'homeworks/corrected/' . $filename;
            $homework->save();
            return redirect()->back()->with('success', 'Homework uploaded successfully!');
        }
        return redirect()->back()->with('error', 'No file selected.');
    }

    public function myCourses()
    {
        $student = Auth::guard('student')->user();

        // 1. 'taken' நிலையில் உள்ள timetable IDs-களை மட்டும் எடுக்கிறோம்
        $timetableIds = StudeTimetable::where('student_id', $student->student_id)
            ->where('status', 'taken')
            ->pluck('id');

        /**
         * Helper logic: முன்னேற்றம் மற்றும் மதிப்பீட்டைக் கணக்கிட
         */
        $calculateProgress = function ($details, $totalCount) {
            if ($totalCount == 0) {
                return ['status' => 'started', 'rating' => 0, 'completed' => 0, 'taken_count' => 0];
            }

            // எடுக்கப்பட்ட மொத்த முறை
            $takenCount = $details->count();

            // நிலையைத் தீர்மானித்தல் (Priority: completed > in_progress > started)
            $status = 'started';
            $uniqueStatuses = $details->pluck('progress')->toArray();

            if (in_array('completed', $uniqueStatuses)) {
                $status = 'completed';
            } elseif (in_array('in_progress', $uniqueStatuses) || in_array('started', $uniqueStatuses)) {
                $status = 'in_progress';
            }

            // தனித்துவமான (Unique) பூர்த்தி செய்யப்பட்ட பாடங்களின் எண்ணிக்கை
            $completedUnique = $details->where('progress', 'completed')->pluck('syllabus_name')->unique()->count();
            $avgRating = $details->avg('rating') ?: 0;

            return [
                'status' => $status,
                'rating' => round($avgRating),
                'completed' => $completedUnique,
                'taken_count' => $takenCount
            ];
        };

        // --- 1. KATRAL NILAIKAL ---
        $katralStages = Submenu::where('our_stages', 'yes')->where('status', 'approved')->get();
        foreach ($katralStages as $stage) {
            $syllabus = OurSyllabus::where('stage_name', $stage->name)->where('status', 'approved')->get();
            $details = TimetableStage::whereIn('timetable_id', $timetableIds)->where('stage_name', $stage->name)->get();

            $total = $syllabus->count();
            $prog = $calculateProgress($details, $total);

            $stage->overall_status = $prog['status'];
            $stage->overall_rating = $prog['rating'];
            $stage->taken_count = $prog['taken_count'];
            $stage->badge_count = $prog['completed'] . "/" . $total;

            $groupedDetails = $details->groupBy('syllabus_name');
            $stage->syllabus_list = $syllabus->map(function ($s) use ($groupedDetails) {
                $records = $groupedDetails->get($s->syllabus_name) ?: collect();

                // Priority selection for status
                $currentStatus = 'started';
                if ($records->where('progress', 'completed')->count() > 0) {
                    $currentStatus = 'completed';
                } elseif ($records->where('progress', 'in_progress')->count() > 0) {
                    $currentStatus = 'in_progress';
                }

                return [
                    'name' => $s->syllabus_name,
                    'status' => $currentStatus,
                    'rating' => $records->avg('rating') ?: 0,
                    'taken_count' => $records->count()
                ];
            });
        }

        // --- 2. SAMACHEER KALVI ---
        $samacheerClasses = SamacheerClass::where('status', 'approved')->get();
        foreach ($samacheerClasses as $class) {
            $subjects = SamacheerSubject::where('class_name', $class->class_name)->where('status', 'approved')->get();
            $classCompleted = 0;
            $classTakenTotal = 0;

            foreach ($subjects as $subject) {
                $syllabus = SamacheerSyllabus::where('class_name', $class->class_name)
                    ->where('subject_name', $subject->subject_name)
                    ->where('status', 'approved')->get();
                $details = TimetableSamacheer::whereIn('timetable_id', $timetableIds)
                    ->where('class_name', $class->class_name)
                    ->where('subject_name', $subject->subject_name)->get();

                $total = $syllabus->count();
                $prog = $calculateProgress($details, $total);

                $subject->overall_status = $prog['status'];
                $subject->overall_rating = $prog['rating'];
                $subject->taken_count = $prog['taken_count'];
                $subject->badge_count = $prog['completed'] . "/" . $total;

                $classTakenTotal += $prog['taken_count'];
                if ($prog['status'] == 'completed') $classCompleted++;

                $groupedDetails = $details->groupBy('syllabus_name');
                $subject->syllabus_list = $syllabus->map(function ($s) use ($groupedDetails) {
                    $records = $groupedDetails->get($s->syllabus_name) ?: collect();
                    $currentStatus = 'started';
                    if ($records->where('progress', 'completed')->count() > 0) {
                        $currentStatus = 'completed';
                    } elseif ($records->where('progress', 'in_progress')->count() > 0) {
                        $currentStatus = 'in_progress';
                    }

                    return [
                        'name' => $s->syllabus_name,
                        'status' => $currentStatus,
                        'rating' => $records->avg('rating') ?: 0,
                        'taken_count' => $records->count()
                    ];
                });
            }
            $class->subjects_data = $subjects;
            $class->taken_count = $classTakenTotal;
            $class->badge_count = $classCompleted . "/" . $subjects->count();
            $class->overall_status = ($classCompleted > 0 && $classCompleted == $subjects->count()) ? 'completed' : ($classCompleted > 0 ? 'in_progress' : 'started');
        }

        // --- 3. SOBL ---
        $soblStages = SoblStage::where('status', 'approved')->get();
        foreach ($soblStages as $stage) {
            $syllabus = SoblSyllabus::where('stage_name', $stage->stage_name)->where('status', 'approved')->get();
            $details = TimetableSobl::whereIn('timetable_id', $timetableIds)->where('stage_name', $stage->stage_name)->get();

            $total = $syllabus->count();
            $prog = $calculateProgress($details, $total);
            $stage->overall_status = $prog['status'];
            $stage->overall_rating = $prog['rating'];
            $stage->taken_count = $prog['taken_count'];
            $stage->badge_count = $prog['completed'] . "/" . $total;

            $groupedDetails = $details->groupBy('syllabus_name');
            $stage->syllabus_list = $syllabus->map(function ($s) use ($groupedDetails) {
                $records = $groupedDetails->get($s->syllabus_name) ?: collect();
                $currentStatus = 'started';
                if ($records->where('progress', 'completed')->count() > 0) {
                    $currentStatus = 'completed';
                } elseif ($records->where('progress', 'in_progress')->count() > 0) {
                    $currentStatus = 'in_progress';
                }

                return [
                    'name' => $s->syllabus_name,
                    'status' => $currentStatus,
                    'rating' => $records->avg('rating') ?: 0,
                    'taken_count' => $records->count()
                ];
            });
        }

        // --- 4. NOOLAGAM ---
        $bookDetails = TimetableBook::whereIn('timetable_id', $timetableIds)->get();
        $noolagamBooks = Book::where('status', 'approved')->get()->map(function ($book) use ($bookDetails) {
            $records = $bookDetails->where('book_name', $book->book_name);

            $currentStatus = 'started';
            if ($records->where('progress', 'completed')->count() > 0) {
                $currentStatus = 'completed';
            } elseif ($records->where('progress', 'in_progress')->count() > 0) {
                $currentStatus = 'in_progress';
            }

            $book->user_rating = $records->avg('rating') ?: 0;
            $book->user_status = $currentStatus;
            $book->taken_count = $records->count();
            return $book;
        })->groupBy(['type', 'category']);

        return view('student-portal.my-courses', compact('student', 'katralStages', 'samacheerClasses', 'soblStages', 'noolagamBooks'));
    }

    public function myAssignments(Request $request)
    {
        $user = Auth::user();
        $studentId = $user->student_id;
        $perPage = 9;
        $dateFilter = $request->input('date_filter');

        // ---------------------------------------------------------
        // 1. HOMEWORK LOGIC
        // ---------------------------------------------------------

        // Pending Homeworks
        // FIX: Removed 'all_materials' from with() and added specific relations
        $pendingHomeworks = Homework::whereHas('timetable', function ($query) use ($studentId) {
            $query->where('student_id', $studentId);
        })
            ->where(function ($q) {
                $q->where('is_completed', 0)->orWhereNull('is_completed');
            })
            ->whereIn('status', ['assigned', 'submitted'])
            ->with([
                'timetable.stage',
                'timetable.samacheer',
                'timetable.sobl',
                'timetable.book',
                'stageContents',      // Load specific material relations
                'books',
                'samacheerMaterials',
                'soblMaterials'
            ])
            ->get();

        // Completed Homework History (Paginated)
        $homeworkHistoryQuery = StudeTimetable::with([
            'homework.stageContents', // Load specific material relations here too
            'homework.books',
            'homework.samacheerMaterials',
            'homework.soblMaterials',
            'stage',
            'samacheer',
            'sobl',
            'book'
        ])
            ->where('student_id', $studentId)
            ->whereHas('homework', function ($h) {
                $h->where('is_completed', 1)
                    ->whereIn('status', ['graded', 'submitted']);
            });

        if ($dateFilter) {
            $homeworkHistoryQuery->whereDate('date', $dateFilter);
        }

        $completedHomeworks = $homeworkHistoryQuery->orderBy('date', 'desc')->paginate($perPage, ['*'], 'hw_page');


        // ---------------------------------------------------------
        // 2. QUIZ LOGIC
        // ---------------------------------------------------------

        $allQuizAssignments = QuizAssignment::whereHas('timetable', function ($query) use ($studentId) {
            $query->where('student_id', $studentId);
        })
            ->with(['timetable', 'quizzes' => function ($q) {
                $q->withPivot('status', 'score', 'performance', 'reason_for_incomplete');
                $q->with('questions');
            }])
            ->orderBy('created_at', 'desc')
            ->get();

        $activeQuizzes = collect();
        $historyQuizzes = collect();

        foreach ($allQuizAssignments as $assignment) {

            if ($dateFilter && \Carbon\Carbon::parse($assignment->timetable->date)->format('Y-m-d') !== $dateFilter) {
                continue;
            }

            $totalQuizzes = $assignment->quizzes->count();
            $completedCount = 0;
            $incompleteCount = 0;
            $pendingCount = 0;
            $totalScore = 0;
            $maxTotalScore = 0;

            foreach ($assignment->quizzes as $quiz) {
                $qIds = $quiz->questions->pluck('id');
                $totalQ = $qIds->count();

                $ansCount = StudentQuizAnswer::where('quiz_assignment_id', $assignment->id)
                    ->whereIn('question_id', $qIds)
                    ->count();

                $correctCount = StudentQuizAnswer::where('quiz_assignment_id', $assignment->id)
                    ->whereIn('question_id', $qIds)
                    ->where('is_correct', 1)
                    ->count();

                // Logic: If answers >= questions, it is completed
                $isActuallyCompleted = ($totalQ > 0 && $ansCount >= $totalQ);

                // Check if teacher marked it as incomplete/rejected in pivot
                $isRejected = !empty($quiz->pivot->reason_for_incomplete);

                // Attach calculated data to quiz object for View
                $quiz->is_actually_completed = $isActuallyCompleted;
                $quiz->calculated_score = $correctCount;
                $quiz->calculated_total = $totalQ;

                if ($isRejected) {
                    $incompleteCount++;
                } elseif ($isActuallyCompleted) {
                    $completedCount++;
                    $totalScore += $correctCount;
                    $maxTotalScore += $totalQ;
                } else {
                    $pendingCount++;
                }
            }

            $assignment->stats = [
                'total' => $totalQuizzes,
                'completed' => $completedCount,
                'pending' => $pendingCount,
                'rejected' => $incompleteCount,
                'avg_score' => $maxTotalScore > 0 ? round(($totalScore / $maxTotalScore) * 100) : 0
            ];

            // If ALL quizzes are completed (and none rejected), it goes to History.
            if ($totalQuizzes > 0 && $completedCount === $totalQuizzes && $incompleteCount === 0) {
                $historyQuizzes->push($assignment);
            } else {
                $activeQuizzes->push($assignment);
            }
        }

        // Paginate History Quizzes
        $page = $request->input('quiz_page', 1);
        $slice = $historyQuizzes->slice(($page - 1) * $perPage, $perPage)->values();
        $paginatedQuizHistory = new LengthAwarePaginator($slice, $historyQuizzes->count(), $perPage, $page, [
            'path' => $request->url(),
            'query' => $request->query(),
            'pageName' => 'quiz_page'
        ]);

        return view('student-portal.my-assignments', compact(
            'user',
            'pendingHomeworks',
            'completedHomeworks',
            'activeQuizzes',
            'paginatedQuizHistory'
        ));
    }

     public function studentEvent()
    {
        $user = Auth::user();
        $studentId = $user->student_id;

        $allEvents = StudeTimetable::where('student_id', $studentId)->get();

        $calendarData = [];

        $groupedEvents = $allEvents->groupBy(function ($date) {
            return Carbon::parse($date->date)->format('Y-m-d');
        });

        foreach ($groupedEvents as $date => $events) {
            
            // Default Type
            $type = 'regular'; 
            
            // Check flags from collection
            $hasRescheduled = $events->contains('status', 'rescheduled');
            
            // String Matching Helpers (Tamil & English)
            $isExam = $events->filter(fn($e) => str_contains($e->class_type, 'தேர்வு') || stripos($e->class_type, 'Exam') !== false)->isNotEmpty();
            $isAnnual = $events->filter(fn($e) => str_contains($e->class_type, 'ஆண்டு') || stripos($e->class_type, 'Annual') !== false)->isNotEmpty();
            $isTrial = $events->filter(fn($e) => str_contains($e->class_type, 'அறிமுக') || stripos($e->class_type, 'Trial') !== false)->isNotEmpty();
            $isSpecial = $events->filter(fn($e) => str_contains($e->class_type, 'சிறப்பு') || stripos($e->class_type, 'Special') !== false)->isNotEmpty();
            $hasRescheduled = $events->filter(fn($e) => str_contains($e->class_type, 'மாற்று') || stripos($e->class_type, 'Reschedule') !== false)->isNotEmpty();

            // --- PRIORITY LOGIC FOR COLORS ---
            if ($hasRescheduled && $isExam) {
                $type = 'resch-exam'; // Rescheduled Exam
            } elseif ($isAnnual) {
                $type = 'exam-annual'; // Annual Exam
            } elseif ($isExam) {
                $type = 'exam-monthly'; // Monthly Exam
            } elseif ($hasRescheduled) {
                $type = 'resch-class'; // Rescheduled Class
            } elseif ($isSpecial) {
                $type = 'special'; // Special Class
            }  elseif ($isTrial) {
                $type = 'trial'; // Trial Class
            } else {
                $type = 'regular'; // Regular Class
            }

            // Status Logic (Dot Color)
            $status = 'upcoming'; 
            $tooltip = 'Scheduled';

            foreach ($events as $ev) {
                if ($ev->status === 'rescheduled') {
                    $status = 'rescheduled';
                    $tooltip = 'Rescheduled';
                    break; 
                }
                if ($ev->class_held_status === 'not_held') {
                    if (stripos($ev->reason_not_held, 'leave') !== false) {
                        $status = 'leave';
                        $tooltip = 'Leave';
                    } else {
                        $status = 'absent';
                        $tooltip = 'Absent';
                    }
                    break; 
                }
                if ($ev->class_held_status === 'held' || $ev->status === 'taken') {
                    $status = 'present';
                    $tooltip = 'Present';
                }
            }

            $calendarData[$date] = [
                'type' => $type,
                'status' => $status,
                'tooltip' => $tooltip
            ];
        }
        
        return view('student-portal.student-event', compact('calendarData', 'allEvents'));
    }

    public function getEventsByDate(Request $request)
    {
        $user = Auth::user();
        $date = $request->input('date');

        if (!$date) return response()->json(['html' => '<p class="text-muted text-center">Date missing</p>']);

        $events = StudeTimetable::with([
            'stage',
            'samacheer',
            'sobl',
            'book',
            'examDetail',
            'homework'
        ])
            ->where('student_id', $user->student_id)
            ->whereDate('date', $date)
            ->orderBy('start_time', 'asc')
            ->get();

        if ($events->isEmpty()) {
            return response()->json(['html' => '
                <div class="text-center py-5">
                    <img src="https://cdn-icons-png.flaticon.com/512/7486/7486747.png" width="60" class="mb-3 opacity-50">
                    <p class="text-muted fw-bold">No classes scheduled.</p>
                </div>
            ']);
        }

        $html = view('layouts.partials.events-list', compact('events'))->render();

        return response()->json(['html' => $html]);
    }
}
