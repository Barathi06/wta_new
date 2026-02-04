<?php

namespace App\Http\Controllers\Admin\Quiz;

use App\Models\Admin\Quiz;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Admin\Student\Student;
use Illuminate\Support\Facades\Redirect;
use App\Models\Admin\Quiz\QuizAssignment;
use App\Models\Admin\Quiz\StudentQuizAnswer;
use App\Models\Admin\ClassEntry\TimetableSobl;
use App\Models\Admin\ClassEntry\TimetableStage;
use App\Models\Admin\LearningCategory\OurSyllabus;
use App\Models\Admin\ClassEntry\TimetableSamacheer;
use App\Models\Admin\LearningCategory\SoblSyllabus;
use App\Models\Admin\LearningCategory\SamacheerSyllabus;

class QuizAssignmentController extends Controller
{
    public function index(Request $request)
    {
        if ($request->isMethod('post')) {
            session(['quiz_assignment_filters' => $request->except('_token')]);
        }
        $filters = session('quiz_assignment_filters', []);
        $perPage = $filters['per_page'] ?? $request->input('per_page', 10);
        $studentId = $filters['student_id'] ?? $request->input('student_id');
        $teacherName = $filters['teacher_name'] ?? $request->input('teacher_name');
        $status = $filters['status'] ?? $request->input('status');

        $query = QuizAssignment::with(['student', 'timetable'])->orderBy('t_date', 'desc');

        if (!empty($studentId)) {
            $query->where('student_id', $studentId);
        }
        if (!empty($teacherName)) {
            $query->where('teacher_name', 'like', '%' . $teacherName . '%');
        }
        if (!empty($status)) {
            $query->where('status', $status);
        }

        $quizAssignments = $query->paginate($perPage)->appends($filters);
        $students = Student::orderBy('student_name')->get();
        $teachers = QuizAssignment::select('teacher_name')->whereNotNull('teacher_name')->distinct()->orderBy('teacher_name')->get();
        $statuses = ['Pending Assignment', 'Assigned', 'Submitted', 'Graded'];

        return view('admin.teacher.quizzes.assignment.index', compact('quizAssignments', 'students', 'teachers', 'statuses', 'perPage'));
    }

    public function edit(QuizAssignment $quizAssignment)
    {
        $quizAssignment->load([
            'timetable.stage',
            'timetable.samacheer',
            'timetable.sobl',
            'quizzes' // ஏற்கனவே ஒதுக்கப்பட்ட வினாடி வினாக்களை लोड செய்யவும்
        ]);

        $timetable = $quizAssignment->timetable;
        $selectedQuizzes = $quizAssignment->quizzes->map(function ($quiz) {
            return "quiz-{$quiz->id}";
        })->toArray();

        return view('admin.teacher.quizzes.assignment.edit', compact('quizAssignment', 'timetable', 'selectedQuizzes'));
    }

    public function update(Request $request, QuizAssignment $quizAssignment)
    {
        // dd($request);
        // We check if the request has the specific 'manual_status' flag from the blade file
        if ($request->has('manual_update_type')) {

            $request->validate([
                'status_option' => 'required|in:assigned,incomplete_submission',
                'reason_for_incomplete' => 'nullable|string|required_if:status_option,incomplete_submission',
            ]);

            // If user selected "Mark as Not Completed"
            if ($request->status_option === 'incomplete_submission') {
                $quizAssignment->update([
                    'status' => 'submitted', // As requested: Status becomes 'submitted'
                    'reason_for_incomplete' => $request->reason_for_incomplete,
                    'score' => 0, // Score 0 for incomplete
                    'performance' => null
                ]);
            }
            // If user selected "Keep/Revert to Assigned"
            else {
                $quizAssignment->update([
                    'status' => 'assigned',
                    'reason_for_incomplete' => null,
                ]);
            }

            return Redirect::route('quiz-assignments.index')
                ->with('success', 'Quiz status updated successfully!');
        }

        // ============================================================
        // SCENARIO 2: Standard Assignment Edit (Your Existing Logic)
        // ============================================================

        $request->validate([
            'remarks' => 'nullable|string',
            'quizzes' => 'nullable|array',
            'quizzes.*' => 'string',
        ]);

        $quizAssignment->remarks = $request->remarks;

        $hasQuizzes = $request->filled('quizzes') && count($request->quizzes) > 0;
        $hasRemarks = $request->filled('remarks');
        $isAssigned = $hasQuizzes || $hasRemarks;

        // Protected statuses that shouldn't auto-switch back to pending
        $protectedStatuses = ['submitted', 'graded'];

        if (!in_array(strtolower($quizAssignment->status), $protectedStatuses)) {
            $quizAssignment->status = $isAssigned ? 'assigned' : 'pending';
        }

        $quizAssignment->save();

        // Sync Logic
        $submittedQuizzes = $request->input('quizzes', []);
        $quizIds = [];
        foreach ($submittedQuizzes as $quizValue) {
            $parts = explode('-', $quizValue, 2);
            if (count($parts) === 2 && $parts[0] === 'quiz') {
                $quizIds[] = (int)$parts[1];
            }
        }
        $quizAssignment->quizzes()->sync($quizIds);

        return Redirect::route('quiz-assignments.index')
            ->with('success', 'Quiz assignment updated successfully!');
    }

    // --- START: FULLY REWRITTEN LOGIC ---
    public function getQuizzesForSyllabus(Request $request, $type, $syllabusId)
    {
        $quizzes = collect();
        $quizzableType = null;
        $quizzableId = null;

        switch ($type) {
            case 'stage':
                $syllabus = TimetableStage::find($syllabusId);
                if ($syllabus) {
                    $masterSyllabus = OurSyllabus::where('stage_name', $syllabus->stage_name)
                        ->where('syllabus_name', $syllabus->syllabus_name)->first();
                    if ($masterSyllabus) {
                        $quizzableType = OurSyllabus::class;
                        $quizzableId = $masterSyllabus->id;
                    }
                }
                break;

            case 'samacheer':
                $syllabus = TimetableSamacheer::find($syllabusId);
                if ($syllabus) {
                    $masterSyllabus = SamacheerSyllabus::where('class_name', $syllabus->class_name)
                        ->where('subject_name', $syllabus->subject_name)
                        ->where('syllabus_name', $syllabus->syllabus_name)->first();
                    if ($masterSyllabus) {
                        $quizzableType = SamacheerSyllabus::class;
                        $quizzableId = $masterSyllabus->id;
                    }
                }
                break;

            case 'sobl':
                $syllabus = TimetableSobl::find($syllabusId);
                if ($syllabus) {
                    $masterSyllabus = SoblSyllabus::where('stage_name', $syllabus->stage_name)
                        ->where('syllabus_name', $syllabus->syllabus_name)->first();
                    if ($masterSyllabus) {
                        $quizzableType = SoblSyllabus::class;
                        $quizzableId = $masterSyllabus->id;
                    }
                }
                break;
        }

        if ($quizzableType && $quizzableId) {
            $quizzes = Quiz::where('quizzable_type', 'like', '%' . class_basename($quizzableType) . '%')
                ->where('quizzable_id', $quizzableId)
                ->get(['id', 'quiz_title', 'thumb_image']); // தேவையான களங்களை மட்டும் எடுக்கவும்
        }

        return response()->json(['quizzes' => $quizzes]);
    }

    public function showResult(Request $request, $id)
    {
        // 1. Load the Assignment with Student and ALL linked Quizzes
        $quizAssignment = QuizAssignment::with(['student', 'quizzes.questions'])->findOrFail($id);

        // 2. Check if a specific quiz_id is requested (Screen 2: Detail View)
        $selectedQuizId = $request->get('quiz_id');
        $selectedQuiz = null;
        $studentAnswers = collect();
        $quizScore = 0;
        $totalQuestions = 0;

        if ($selectedQuizId) {
            // Find the specific quiz from the collection
            $selectedQuiz = $quizAssignment->quizzes->where('id', $selectedQuizId)->first();

            if ($selectedQuiz) {
                // Get Question IDs for this specific quiz
                $questionIds = $selectedQuiz->questions->pluck('id');
                $totalQuestions = $questionIds->count();

                // Fetch answers ONLY for this quiz's questions within this assignment
                $studentAnswers = StudentQuizAnswer::where('quiz_assignment_id', $quizAssignment->id)
                    ->whereIn('question_id', $questionIds)
                    ->get()
                    ->keyBy('question_id');

                // Calculate Score for this specific quiz dynamically
                $quizScore = $studentAnswers->where('is_correct', 1)->count();
            }
        }

        // 3. If showing the list (Screen 1), we need status/score for EACH quiz to display on cards
        $quizListStats = [];
        if (!$selectedQuiz) {
            foreach ($quizAssignment->quizzes as $q) {
                $qIds = $q->questions->pluck('id');
                $ansCount = StudentQuizAnswer::where('quiz_assignment_id', $quizAssignment->id)
                    ->whereIn('question_id', $qIds)
                    ->count();

                $correctCount = StudentQuizAnswer::where('quiz_assignment_id', $quizAssignment->id)
                    ->whereIn('question_id', $qIds)
                    ->where('is_correct', 1)
                    ->count();

                $isCompleted = $qIds->count() > 0 && $ansCount >= $qIds->count();

                $quizListStats[$q->id] = [
                    'total_questions' => $qIds->count(),
                    'answered' => $ansCount,
                    'score' => $correctCount,
                    'status' => $isCompleted ? 'completed' : 'pending'
                ];
            }
        }

        return view('admin.teacher.quizzes.assignment.result', compact(
            'quizAssignment',
            'selectedQuiz',
            'studentAnswers',
            'quizScore',
            'totalQuestions',
            'quizListStats'
        ));
    }

    public function markIncomplete(Request $request)
    {
        $request->validate([
            'assignment_id' => 'required',
            'quiz_id' => 'required',
            'reason' => 'required'
        ]);

        $assignment = QuizAssignment::find($request->assignment_id);
        if ($assignment) {
            $assignment->quizzes()->updateExistingPivot($request->quiz_id, [
                'status' => 'incomplete',
                'reason_for_incomplete' => $request->reason,
                'score' => 0
            ]);
        }

        return redirect()->back()->with('success', 'Quiz marked as incomplete.');
    }

    public function revertGrade($id)
    {
        $assignment = QuizAssignment::findOrFail($id);
        $assignment->update([
            'status' => 'submitted', // or 'assigned'
            'score' => null
        ]);

        return redirect()->back()->with('success', 'Quiz grade reverted successfully.');
    }
}
