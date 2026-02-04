<?php

namespace App\Http\Controllers\Admin\ClassEntry;

use Carbon\Carbon;
use App\Models\Admin;
use Illuminate\Http\Request;
use App\Mail\ClassReminderMail;
use App\Traits\SchedulesClasses;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use App\Models\Admin\Student\Student;
use App\Models\Admin\Homework\Homework;
use Illuminate\Support\Facades\Storage;
use App\Rules\StudentTimeSlotIsAvailable;
use Illuminate\Support\Facades\Validator;
use App\Models\Admin\ClassEntry\ExamDetail;
use App\Models\Admin\ClassEntry\TimetableBook;
use App\Models\Admin\ClassEntry\TimetableSobl;
use App\Models\Admin\ClassEntry\StudeTimetable;
use App\Models\Admin\ClassEntry\TimetableStage;
use App\Models\Admin\ClassEntry\CancellationReason;
use App\Models\Admin\ClassEntry\TimetableSamacheer;

class TimetableController extends Controller
{
    use SchedulesClasses;

    public function upcomingClasses()
    {
        $teacherName = Auth::user()->name;

        $allAssociatedStudents = Student::whereIn('status', ['activated', 'ontrial'])
            ->where(function ($query) use ($teacherName) {
                $query->where('preferred_teacher', $teacherName)
                    ->orWhere('substitute_teacher', $teacherName);
            })
            ->orderBy('student_name', 'asc')
            ->get();

        $assignedClasses = StudeTimetable::where('teacher_name', $teacherName)
            ->where('status', 'assign')
            // ->with('studentRelation') // This will now use the refined dynamic relationship
            ->orderBy('t_date', 'asc')
            ->orderByRaw("STR_TO_DATE(t_start_time, '%h:%i %p') ASC")
            ->get();

        $preferredStudentClasses = collect();
        $substituteStudentClasses = collect();

        foreach ($assignedClasses as $class) {
            if ($class->studentRelation) {
                if ($class->studentRelation->preferred_teacher === $teacherName) {
                    $preferredStudentClasses->push($class);
                } elseif ($class->studentRelation->substitute_teacher === $teacherName) {
                    $substituteStudentClasses->push($class);
                }
            } else {
            }
        }

        return view('admin.teacher.class-entry.upcoming-class', compact('preferredStudentClasses', 'substituteStudentClasses', 'allAssociatedStudents'));
    }
     public function index(Request $request)
    {
        $allowedTypes = ['வழக்கமான வகுப்பு', 'அறிமுக வகுப்பு', 'சிறப்பு வகுப்பு', 'மாற்று வகுப்பு'];
        
        if ($request->has('per_page')) {
            session(['timetable_entries' => $request->input('per_page')]);
        }
        $perPage = session('timetable_entries', 10);

        $query = StudeTimetable::with('examDetail')->whereIn('class_type', $allowedTypes)
            ->orderBy('t_date', 'desc')
            ->orderBy('t_start_time', 'asc');

        $teacherName = Auth::user()->name;
        $query->where('teacher_name', $teacherName);

        if ($request->filled('student_id')) {
            $query->where('student_id', $request->student_id);
        }

        if ($request->filled('month')) {
            $month = \Carbon\Carbon::parse($request->month);
            $query->whereYear('t_date', $month->year)
                ->whereMonth('t_date', $month->month);
        }

        if ($request->filled('class_type')) {
            $query->where('class_type', $request->class_type);
        }

        $timetables = $query->paginate($perPage);
        
        $students = Student::whereIn('status', ['activated', 'ontrial'])->orderBy('student_name')->get();
        $classTypes = StudeTimetable::whereIn('class_type', $allowedTypes)->distinct()->pluck('class_type');

        return view('admin.teacher.class-entry.timetable.view', compact('timetables', 'perPage', 'students', 'classTypes'));
    }

    public function examLogs(Request $request)
    {
        $examTypes = ['தேர்வு', 'ஆண்டுத் தேர்வு', 'மாற்றுத் தேர்வு', 'மாற்று ஆண்டுத் தேர்வு'];
        $perPage = $request->input('per_page', session('exam_log_entries', 10));
        session(['exam_log_entries' => $perPage]);

        $query = StudeTimetable::with('examDetail')->whereIn('class_type', $examTypes)
            ->orderBy('t_date', 'desc')
            ->orderBy('t_start_time', 'asc');

        $teacherName = Auth::user()->name;
        $query->where('teacher_name', $teacherName);

        // --- STUDENT FILTER ---
        if ($request->filled('student_id')) {
            $query->where('student_id', $request->student_id);
        }

        // --- MONTH FILTER ---
        if ($request->filled('month')) {
            $month = Carbon::parse($request->month);
            $query->whereYear('t_date', $month->year)
                ->whereMonth('t_date', $month->month);
        }

        // --- CLASS TYPE FILTER ---
        if ($request->filled('class_type')) {
            $query->where('class_type', $request->class_type);
        }

        $timetables = $query->paginate($perPage);

        $students = Student::whereIn('status', ['activated', 'ontrial'])->orderBy('student_name')->get();
        $classTypes = StudeTimetable::whereIn('class_type', $examTypes)->distinct()->pluck('class_type');

        return view('admin.teacher.class-entry.timetable.exam_logs', compact('timetables', 'perPage', 'students', 'classTypes'));
    }

    public function sendReminder($id)
    {

        $timetable = StudeTimetable::with(['student'])->findOrFail($id);
        $student = $timetable->studentRelation;

        if (!$student || !$student->email) {
            return response()->json(['error' => 'Student email not found.'], 404);
        }

        Mail::to($student->email)->send(new ClassReminderMail($timetable, $student));
        return response()->json(['success' => 'Reminder sent successfully!']);
    }

    public function editReport($id)
    {
        $timetable = StudeTimetable::with(['stage', 'samacheer', 'sobl', 'book', 'examDetail'])->findOrFail($id);

        if ($timetable->teacher_name !== Auth::user()->name) {
            abort(403, 'Unauthorized Action');
        }

        $examTypes = ['தேர்வு', 'ஆண்டுத் தேர்வு',  'மாற்றுத் தேர்வு', 'மாற்று ஆண்டுத் தேர்வு'];
        $cancellationReasons = CancellationReason::orderBy('reason')->get();

        if (in_array($timetable->class_type, $examTypes)) {
            $teachers = Admin::where('role', 'teacher')->where('status', 'active')->orderBy('name')->pluck('name');

            return view('admin.teacher.class-entry.timetable.edit-exam-report', compact('timetable', 'teachers', 'cancellationReasons'));
        }

        return view('admin.teacher.class-entry.timetable.edit-report', compact('timetable', 'cancellationReasons'));
    }

    public function updateReport(Request $request, $id)
    {
        $timetable = StudeTimetable::findOrFail($id);
        $examTypes = ['தேர்வு', 'ஆண்டுத் தேர்வு',  'மாற்றுத் தேர்வு', 'மாற்று ஆண்டுத் தேர்வு'];

        // Common validation for the status
        $request->validate([
            'class_held_status' => 'required|in:held,not_held',
        ]);

        // --- Logic for EXAM CLASSES ---
        if (in_array($timetable->class_type, $examTypes)) {

            if ($request->class_held_status === 'held') {
                $request->validate([
                    'answer_sheet' => 'nullable|file|mimes:pdf,doc,docx,jpg,png|max:5120',
                    'exam_valuation_teacher' => 'required|string|max:155',
                    'performance' => 'required|string',
                    'rating' => 'required|integer|min:1|max:5',
                ]);

                // Get the existing exam detail entry or create a new one
                $examDetails = ExamDetail::firstOrCreate(['stude_timetable_id' => $id]);

                if ($request->hasFile('answer_sheet')) {
                    // Delete old answer sheet if it exists
                    if ($examDetails->answersheet_path && Storage::disk('public')->exists($examDetails->answersheet_path)) {
                        Storage::disk('public')->delete($examDetails->answersheet_path);
                    }
                    // Store the new one
                    $filePath = $request->file('answer_sheet')->store('exams/answers', 'public');
                    $examDetails->answersheet_path = $filePath;
                }

                $examDetails->exam_valuation_teacher = $request->exam_valuation_teacher;
                $examDetails->performance = $request->performance;
                $examDetails->rating = $request->rating;
                $examDetails->save();

                // Update main timetable status
                $timetable->status = 'taken';
                $timetable->class_held_status = 'held';
                $timetable->reason_not_held = null; // Clear reason if it was set before
                $timetable->rescheduled_date = null; // Clear reschedule date
                $timetable->save();

                if ($timetable->student && $timetable->class_type != 'அறிமுக வகுப்பு') {
                    $this->autoScheduleNextTwoClasses($timetable->student);
                }

                return redirect()->route('timetable.exam_logs')->with('success', 'Exam report updated successfully!');
            } else { // If class_held_status is 'not_held'
                $request->validate([
                    'reason_not_held' => 'required|string|max:255',
                    'rescheduled_date' => [
                        'nullable',
                        'date',
                    ],
                ], [
                    'reason_not_held.required' => 'The reason for cancellation is required.',
                ]);

                $timetable->status = 'rescheduled';
                $timetable->class_held_status = 'not_held';
                $timetable->reason_not_held = $request->input('reason_not_held');
                $timetable->rescheduled_date = $request->input('rescheduled_date') ?: null;
                $timetable->save();

                // Optionally, delete any existing exam details if the class is now marked as not held
                if ($timetable->examDetail) {
                    $timetable->examDetail()->delete();
                }

                return redirect()->route('timetable.exam_logs')->with('success', 'Exam cancellation reason updated successfully!');
            }
        }

        // --- Logic for REGULAR CLASSES (Existing Code - No changes needed here) ---
        $request->validate([
            'progress.*.*.progress' => 'nullable|required_if:class_held_status,held|in:started,in_progress,completed',
            'progress.*.*.rating' => 'nullable|required_if:class_held_status,held|integer|between:1,5',
            'reason_not_held' => 'nullable|required_if:class_held_status,not_held|string|max:255',
            'rescheduled_date' => [
                'nullable',
                'date',
            ],
            'homework_status' => 'nullable|required_if:class_held_status,held|in:yes,no',
            'homework_reason' => 'nullable|required_if:homework_status,no|string|max:255',
            'quiz_status' => 'nullable|required_if:class_held_status,held|in:yes,no',
            'quiz_reason' => 'nullable|required_if:quiz_status,no|string|max:255',
        ], [
            'progress.*.*.progress.required_if' => 'The progress status is required for each syllabus.',
            'progress.*.*.rating.required_if' => 'The rating is required for each syllabus.',
            'reason_not_held.required_if' => 'The reason for cancellation is required.',
            'homework_status.required_if' => 'Please specify if homework was assigned.',
            'homework_reason.required_if' => 'A reason is required for not assigning homework.',
            'quiz_status.required_if' => 'Please specify if a quiz was conducted.',
            'quiz_reason.required_if' => 'A reason is required for not conducting a quiz.',
        ]);

        if ($request->class_held_status === 'held') {
            $timetable->status = 'taken';
            $progressData = $request->input('progress', []);
            $totalRatings = 0;
            $ratedItems = 0;

            foreach ($progressData as $type => $syllabi) {
                foreach ($syllabi as $syllabusId => $details) {
                    $model = null;
                    if ($type === 'stage') $model = TimetableStage::find($syllabusId);
                    if ($type === 'samacheer') $model = TimetableSamacheer::find($syllabusId);
                    if ($type === 'sobl') $model = TimetableSobl::find($syllabusId);
                    if ($type === 'book') $model = TimetableBook::find($syllabusId);

                    if ($model) {
                        $model->update([
                            'progress' => $details['progress'] ?? 'started',
                            'rating' => $details['rating'] ?? null,
                        ]);

                        if (!empty($details['rating'])) {
                            $totalRatings += (int)$details['rating'];
                            $ratedItems++;
                        }
                    }
                }
            }

            $timetable->rating = ($ratedItems > 0) ? round($totalRatings / $ratedItems) : null;
            $timetable->reason_not_held = null;
            $timetable->rescheduled_date = null;
            $timetable->homework_status = $request->homework_status;
            $timetable->homework_reason = $request->homework_status == 'no' ? $request->homework_reason : null;
            $timetable->quiz_status = $request->quiz_status;
            $timetable->quiz_reason = $request->quiz_status == 'no' ? $request->quiz_reason : null;

            if ($request->homework_status === 'yes') {
                Homework::updateOrCreate(
                    ['stude_timetable_id' => $timetable->id],
                    ['student_id' => $timetable->student_id, 'teacher_name' => $timetable->teacher_name, 'date' => $timetable->date, 't_date' => $timetable->t_date]
                );
            } else {
                $timetable->homework()->delete();
            }

            if ($request->quiz_status === 'yes') {
                \App\Models\Admin\Quiz\QuizAssignment::updateOrCreate(
                    ['stude_timetable_id' => $timetable->id],
                    ['student_id' => $timetable->student_id, 'teacher_name' => $timetable->teacher_name, 'date' => $timetable->date, 't_date' => $timetable->t_date]
                );
            } else {
                $timetable->quizAssignment()->delete();
            }
        } else { // if not held
            $timetable->status = 'rescheduled';
            $timetable->reason_not_held = $request->input('reason_not_held');
            $timetable->rescheduled_date = $request->input('rescheduled_date') ?: null;
            $timetable->rating = null;
            $timetable->homework_status = null;
            $timetable->homework_reason = null;
            $timetable->quiz_status = null;
            $timetable->quiz_reason = null;
        }

        $timetable->class_held_status = $request->class_held_status;
        $timetable->save();

        if ($timetable->student && $timetable->class_type != 'அறிமுக வகுப்பு') {
            $this->autoScheduleNextTwoClasses($timetable->student);
        }

        return redirect()->route('timetable.view')->with('success', 'Class report updated successfully!');
    }

    // NEW METHOD
    public function storeReason(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'reason' => 'required|string|max:255|unique:cancellation_reasons,reason',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $reason = CancellationReason::create($request->only('reason'));

        return response()->json(['success' => true, 'reason' => $reason]);
    }

    public function revertReport(Request $request, $id)
    {
        $timetable = StudeTimetable::with(['stage', 'samacheer', 'sobl', 'book', 'examDetail'])->findOrFail($id);

        if ($timetable->teacher_name !== Auth::user()->name) {
            abort(403, 'Unauthorized Action');
        }

        DB::transaction(function () use ($timetable) {
            // Revert syllabus progress
            $syllabusTypes = ['stage', 'samacheer', 'sobl', 'book'];
            foreach ($syllabusTypes as $type) {
                if ($timetable->$type->isNotEmpty()) {
                    foreach ($timetable->$type as $syllabus) {
                        $syllabus->update(['progress' => 'started', 'rating' => 0]);
                    }
                }
            }

            if ($timetable->examDetail) {

                if ($timetable->examDetail->answersheet_path && Storage::disk('public')->exists($timetable->examDetail->answersheet_path)) {
                    Storage::disk('public')->delete($timetable->examDetail->answersheet_path);
                }
                $timetable->examDetail()->update([
                    'answersheet_path'       => null,
                    'performance'            => null,
                    'rating'                 => 0,
                    'exam_valuation_teacher' => null,
                ]);
            }

            // Revert timetable status
            $timetable->update([
                'status' => 'assign',
                'class_held_status' => null,
                'rating' => '0',
                'reason_not_held' => null,
                'rescheduled_date' => null,
            ]);
        });

        $examTypes = ['தேர்வு', 'ஆண்டுத் தேர்வு', 'மாற்றுத் தேர்வு', 'மாற்று ஆண்டுத் தேர்வு'];

        if (in_array($timetable->class_type, $examTypes)) {
            return redirect()->route('timetable.exam_logs')->with('success', 'Report has been reverted successfully. The timetable is now unlocked for changes.');
        } else {
            return redirect()->route('timetable.view')->with('success', 'Report has been reverted successfully. The timetable is now unlocked for changes.');
        }
    }

    public function createReschedule()
    {
        $teacherName = Auth::user()->name;
        $students = Student::whereIn('status', ['activated', 'ontrial'])
            ->where(function ($query) use ($teacherName) {
                $query->where('preferred_teacher', $teacherName)
                    ->orWhere('substitute_teacher', $teacherName);
            })
            ->orderBy('student_name', 'asc')
            ->get();
        return view('admin.teacher.class-entry.timetable.reschedule', compact('students'));
    }
    public function getEligibleRescheduleDates($student_id)
    {

        $occupiedClassDates = StudeTimetable::where('student_id', $student_id)
            ->pluck('t_date')
            ->map(function ($date) {
                return Carbon::parse($date)->format('Y-m-d');
            })
            ->unique();

        $timetables = StudeTimetable::where('student_id', $student_id)
            ->where('status', 'rescheduled')
            ->whereNotNull('rescheduled_date')
            ->whereNotIn(DB::raw('DATE(rescheduled_date)'), $occupiedClassDates)
            ->orderBy('t_date', 'asc')
            ->get();

        $formattedDates = $timetables->map(function ($item) {
            $originalClassInfo = Carbon::parse($item->t_date)->format('d-M-Y') . ' at ' . Carbon::parse($item->t_start_time)->format('h:i A');
            $display_text = 'Original Class: ' . $originalClassInfo;
            return [
                'id' => $item->id,
                'display_text' => $display_text,
                'class_type' => $item->class_type,
                'rescheduled_date' => Carbon::parse($item->rescheduled_date)->format('Y-m-d'),
                'reason_not_held' => $item->reason_not_held,
            ];
        });

        $student = Student::find($student_id);
        $preferredTeacher = $student ? $student->preferred_teacher : null;
        $substituteTeacher = $student ? $student->substitute_teacher : null;

        $allTeacherNames = Admin::where('role', 'teacher')
            ->where('status', 'active')
            ->orderBy('name')
            ->pluck('name')
            ->all();

        $teacherList = [];
        $addedTeachers = [];

        if ($preferredTeacher && in_array($preferredTeacher, $allTeacherNames)) {
            $teacherList[] = ['value' => $preferredTeacher, 'text' => $preferredTeacher . ' (Preferred)'];
            $addedTeachers[] = $preferredTeacher;
        }

        if ($substituteTeacher && in_array($substituteTeacher, $allTeacherNames) && !in_array($substituteTeacher, $addedTeachers)) {
            $teacherList[] = ['value' => $substituteTeacher, 'text' => $substituteTeacher . ' (Substitute)'];
            $addedTeachers[] = $substituteTeacher;
        }

        foreach ($allTeacherNames as $name) {
            if (!in_array($name, $addedTeachers)) {
                $teacherList[] = ['value' => $name, 'text' => $name];
            }
        }

        return response()->json([
            'dates' => $formattedDates,
            'teachers' => $teacherList
        ]);
    }
    public function storeExtraClass(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'student_id'   => 'required|exists:students,student_id', // Changed to actual student_id column for clarity
            't_date' => [
                'required',
                'date',
                new StudentTimeSlotIsAvailable($request->student_id, $request->t_start_time)
            ],
            't_start_time' => 'required', // Expecting 24-hour format (e.g., 14:30)
        ], [
            'student_id.required'   => 'Please select a student.',
            'student_id.exists'     => 'The selected student is invalid.',
            't_date.required'       => 'The class date is required.',
            't_date.date'           => 'The class date must be a valid date.',
            't_start_time.required' => 'The class time is required.',
            't_start_time.date_format' => 'The class time must be in HH:MM format (e.g., 14:30).',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        DB::beginTransaction();

        $student = Student::where('student_id', $request->student_id)->first();
        $teacher = Auth::user(); // The currently logged-in teacher

        if (!$student) {
            throw new \Exception('Student not found.');
        }
        if (!$teacher) {
            throw new \Exception('Teacher not found.');
        }

        $teacherTimeZone = $teacher->time_zone ?? config('app.timezone');
        $studentTimeZone = $student->time_zone ?? config('app.timezone');

        $scheduleDuration = (int) ($student->duration ?? 45);

        $teacherStartDateTime = Carbon::createFromFormat(
            'Y-m-d h:i A',
            $request->t_date . ' ' . $request->t_start_time,
            $teacherTimeZone
        );

        $teacherEndDateTime = $teacherStartDateTime->copy()->addMinutes($scheduleDuration);

        $studentStartDateTime = $teacherStartDateTime->copy()->setTimezone($studentTimeZone);

        $studentEndDateTime = $studentStartDateTime->copy()->addMinutes($scheduleDuration);

        $newTimetable = StudeTimetable::create([
            'student_id'   => $student->student_id, // Use the student_id from the student model
            'teacher_name' => $teacher->name, // Current logged-in teacher's name
            'class_type'   => 'சிறப்பு வகுப்பு', // Always set to 'சிறப்பு வகுப்பு' for extra classes
            'status'       => 'assign', // Default status for a newly assigned class
            't_date'       => $teacherStartDateTime->format('Y-m-d'),          // Teacher's date
            't_start_time' => $teacherStartDateTime->format('h:i A'),        // Teacher's start time (12-hour format)
            't_end_time'   => $teacherEndDateTime->format('h:i A'),          // Teacher's end time (12-hour format)
            'date'         => $studentStartDateTime->format('Y-m-d'),          // Student's date
            'start_time'   => $studentStartDateTime->format('h:i A'),        // Student's start time (12-hour format)
            'end_time'     => $studentEndDateTime->format('h:i A'),          // Student's end time (12-hour format)
            'lesson_category' => null, // Initially no syllabus assigned
        ]);

        DB::commit();

        return response()->json(['success' => 'Extra class assigned successfully!']);
    }
}
