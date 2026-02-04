<?php

namespace App\Models\Admin\Quiz;

use Illuminate\Database\Eloquent\Model;
use App\Models\Admin\Quiz\QuizAssignment;
use App\Models\Admin\Question; // Adjust namespace based on your Question model

class StudentQuizAnswer extends Model
{
    protected $table = 'student_quiz_answers';
    protected $fillable = ['quiz_assignment_id', 'question_id', 'option_id', 'is_correct'];

    public function assignment()
    {
        return $this->belongsTo(QuizAssignment::class, 'quiz_assignment_id');
    }

    public function question()
    {
        return $this->belongsTo(Question::class, 'question_id'); // Link to Question Model
    }
}