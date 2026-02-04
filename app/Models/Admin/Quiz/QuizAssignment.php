<?php

namespace App\Models\Admin\Quiz;

use App\Models\Admin\Quiz;
use App\Models\Admin\Student\Student;
use Illuminate\Database\Eloquent\Model;
use App\Models\Admin\ClassEntry\StudeTimetable;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class QuizAssignment extends Model
{
    use HasFactory;

    protected $table = 'quiz_assignments';

    protected $fillable = [
        'stude_timetable_id',
        'student_id',
        'teacher_name',
        'date',
        't_date',
        'remarks',
        // 'status',
        // 'score',
        // 'performance',
        // 'reason_for_incomplete'
    ];

    public function timetable()
    {
        return $this->belongsTo(StudeTimetable::class, 'stude_timetable_id');
    }

    public function student()
    {
        return $this->belongsTo(Student::class, 'student_id', 'student_id');
    }

    public function quizzes()
    {
        // REMOVED 'id' from the list below
        return $this->morphedByMany(Quiz::class, 'quizassignable')
            ->withPivot('status', 'score', 'performance', 'reason_for_incomplete')
            ->withTimestamps();
    }

    // Helper to check if all quizzes in this assignment are finished
    public function isFullyCompleted()
    {
        // If any quiz in the pivot table is still 'pending', return false
        foreach ($this->quizzes as $quiz) {
            if ($quiz->pivot->status === 'pending') {
                return false;
            }
        }
        return true;
    }
}
