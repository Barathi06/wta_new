<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Admin\Quiz;
use App\Models\Admin\Quiz\QuizAssignment;
use App\Models\Admin\Quiz\StudentQuizAnswer; // New Model

class StudentQuizController extends Controller
{
    // Step 1: Check if Student has assignments for this quiz
    public function checkAssignments($quizId)
    {
        // A. If Guest (Not Logged In) -> Direct Practice
        if (!Auth::guard('student')->check()) {
            return redirect()->route('student.quiz.show', ['quizId' => $quizId, 'mode' => 'guest']);
        }

        $student = Auth::guard('student')->user();

        // B. Find Assignments for this Student & Quiz
        // நாம் 'first()' க்கு பதிலாக 'get()' பயன்படுத்துகிறோம், ஏனென்றால் பல தேதிகளில் தேர்வு இருக்கலாம்.
        $assignments = QuizAssignment::where('student_id', $student->student_id)
            ->whereHas('quizzes', function ($q) use ($quizId) {
                $q->where('id', $quizId);
            })
            ->orderBy('date', 'desc')
            ->get();

        // C. If no assignments found -> Direct Practice
        if ($assignments->isEmpty()) {
            return redirect()->route('student.quiz.show', ['quizId' => $quizId, 'mode' => 'practice']);
        }

        // D. If assignments exist, show Selection Page
        $quiz = Quiz::find($quizId);
        return view('frontend.quiz_selection', compact('quiz', 'assignments'));
    }

    // Step 2: Show the Quiz Interface
    public function show(Request $request, $quizId)
    {
        $quiz = Quiz::with('questions.options')->find($quizId);

        if (!$quiz) {
            return redirect()->back()->with('error', 'Quiz not found.');
        }

        $assignmentId = $request->query('assignment_id');
        $mode = $request->query('mode', 'guest'); // guest, practice, assignment
        $assignment = null;

        // If taking as an assignment, validate it
        if ($assignmentId && Auth::guard('student')->check()) {
            $student = Auth::guard('student')->user();
            $assignment = QuizAssignment::where('id', $assignmentId)
                ->where('student_id', $student->student_id)
                ->first();

            if ($assignment && $assignment->status === 'graded') {
                // Already completed? Redirect to Report
                return redirect()->route('student.quiz.report', $assignment->id);
            }
            $mode = 'assignment';
        }

        return view('frontend.take_quiz', compact('quiz', 'assignment', 'mode'));
    }

    // Step 3: Submit Quiz
    public function submit(Request $request, $quizId)
    {
        $quiz = Quiz::with('questions.options')->find($quizId);

        if (!$quiz) {
            return response()->json(['success' => false, 'message' => 'Quiz not found']);
        }

        $answers = $request->input('answers', []);
        $assignmentId = $request->input('assignment_id');

        $totalQuestions = 0;
        $correctAnswers = 0;
        $detailedResults = [];

        // --- 1. Calculate Score ---
        foreach ($quiz->questions as $question) {
            $totalQuestions++;
            $userAnswer = $answers[$question->id] ?? null;
            $isCorrect = false;
            $correctOptionId = null;

            if (in_array($question->q_type, ['txtinput', 'imginput', 'audinput'])) {
                $correctOptionObj = $question->options->first();
                $correctText = $correctOptionObj ? $correctOptionObj->option_text : '';
                if ($userAnswer && strtolower(trim($userAnswer)) == strtolower(trim($correctText))) {
                    $isCorrect = true;
                    $correctAnswers++;
                }
                $correctOptionId = $correctOptionObj ? $correctOptionObj->id : null;
            } else {
                $correctOptionObj = $question->options->where('is_correct', 1)->first();
                $correctOptionId = $correctOptionObj ? $correctOptionObj->id : null;
                if ($userAnswer && $correctOptionObj && $userAnswer == $correctOptionObj->id) {
                    $isCorrect = true;
                    $correctAnswers++;
                }
            }

            $detailedResults[] = [
                'question_id' => $question->id,
                'user_selected_id' => $userAnswer,
                'correct_option_id' => $correctOptionId,
                'is_correct' => $isCorrect
            ];
        }

        $percentage = ($totalQuestions > 0) ? ($correctAnswers / $totalQuestions) * 100 : 0;

        $performance = 'Needs Improvement';
        if ($percentage >= 90) $performance = 'Excellent';
        elseif ($percentage >= 75) $performance = 'Very Good';
        elseif ($percentage >= 50) $performance = 'Good';
        elseif ($percentage >= 35) $performance = 'Fair';

        // --- 2. Save to Database (Pivot Table Update) ---
        $reportUrl = null;

        if ($assignmentId && Auth::guard('student')->check()) {
            $student = Auth::guard('student')->user();
            $assignment = QuizAssignment::find($assignmentId);

            if ($assignment && $assignment->student_id == $student->student_id) {

                // A. Update ONLY the specific Quiz in the Pivot Table
                // We use updateExistingPivot to target the specific quiz_id
                $assignment->quizzes()->updateExistingPivot($quizId, [
                    'status' => 'graded',
                    'score' => $correctAnswers,
                    'performance' => $performance,
                    'reason_for_incomplete' => null // Clear any previous reasons
                ]);

                // B. Save Detailed Answers (Clear old ones for this specific quiz only)
                // Note: We need to filter delete by quiz_id via join or loop if all answers are in one table.
                // Assuming student_quiz_answers has quiz_assignment_id, we need to be careful not to delete answers for other quizzes in same assignment.
                // BEST PRACTICE: Add 'quiz_id' to student_quiz_answers table. 
                // For now, assuming you handle separation, or we delete based on questions belonging to this quiz.

                $questionIds = $quiz->questions->pluck('id');
                StudentQuizAnswer::where('quiz_assignment_id', $assignment->id)
                    ->whereIn('question_id', $questionIds)
                    ->delete();

                foreach ($detailedResults as $result) {
                    $saveOptionId = is_numeric($result['user_selected_id']) ? $result['user_selected_id'] : null;
                    StudentQuizAnswer::create([
                        'quiz_assignment_id' => $assignment->id,
                        'question_id' => $result['question_id'],
                        'option_id' => $saveOptionId,
                        'is_correct' => $result['is_correct']
                    ]);
                }

                // C. Check if ALL quizzes in this assignment are done to update Parent Status (Optional)
                $assignment->refresh(); // Reload relation
                if ($assignment->isFullyCompleted()) {
                    $assignment->update(['status' => 'graded']);
                } else {
                    $assignment->update(['status' => 'submitted']);
                }

                // Redirect to individual report or selection page
                $reportUrl = route('student.quiz.report', $quizId); // Or report page
            }
        }

        return response()->json([
            'success' => true,
            'score' => $correctAnswers,
            'results' => $detailedResults,
            'report_url' => $reportUrl
        ]);
    }

    // Step 4: View Answer Sheet Report (Stored in DB)
    public function viewReport($assignmentId, $quizId = null)
    {
        if (!Auth::guard('student')->check()) {
            return redirect()->route('login');
        }

        $student = Auth::guard('student')->user();

        // 1. Fetch Assignment with all its quizzes
        $assignment = QuizAssignment::where('id', $assignmentId)
            ->where('student_id', $student->student_id)
            ->with(['quizzes' => function ($q) {
                $q->withPivot('score', 'performance');
                $q->with('questions.options');
            }])
            ->firstOrFail();

        // 2. குறிப்பிட்ட Quiz-ஐ மட்டும் பிரித்து எடுப்போம்
        if ($quizId) {
            $quiz = $assignment->quizzes->where('id', $quizId)->first();
        } else {
            $quiz = $assignment->quizzes->first();
        }

        if (!$quiz) {
            return redirect()->back()->with('error', 'Requested quiz details not found.');
        }

        // 3. Extract Score & Performance from Pivot for the SELECTED quiz
        $score = $quiz->pivot->score ?? 0;
        $performance = $quiz->pivot->performance ?? 'N/A';

        // 4. அந்த குறிப்பிட்ட Quiz-ல் உள்ள கேள்விகளின் ID-களை மட்டும் எடுப்போம்
        $questionIds = $quiz->questions->pluck('id');

        // 5. அந்த கேள்விகளுக்கான பதில்களை மட்டும் எடுப்போம்
        $savedAnswers = StudentQuizAnswer::where('quiz_assignment_id', $assignmentId)
            ->whereIn('question_id', $questionIds) // குறிப்பிட்ட Quiz-ன் பதில்கள் மட்டும்
            ->get()
            ->keyBy('question_id');

        return view('frontend.quiz_report', compact('assignment', 'quiz', 'savedAnswers', 'score', 'performance'));
    }
}
