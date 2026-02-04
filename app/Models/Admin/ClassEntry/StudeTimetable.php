<?php

namespace App\Models\Admin\ClassEntry;

use App\Models\Admin\Student\Student;
use App\Models\Admin\Homework\Homework;
use Illuminate\Database\Eloquent\Model;
use App\Models\Admin\Quiz\QuizAssignment;
use Illuminate\Database\Eloquent\Casts\Attribute;

class StudeTimetable extends Model
{
    protected $table = 'stude_timetable';

    protected $fillable = [
        'student_id',
        'date',
        'start_time',
        'end_time',
        't_date',
        't_start_time',
        't_end_time',
        'teacher_name',
        'lesson_category',
        'class_type',
        'status',
        'class_held_status',
        'reason_not_held',
        'rating',
        'rescheduled_date',
        'homework_status',
        'homework_reason',
        'quiz_status',
        'quiz_reason'
    ];
    public function studentRelation()
    {
        if ($this->class_type === 'அறிமுக வகுப்பு' && ($this->status != 'taken' && $this->status != 'rescheduled')) {
            return $this->belongsTo(Student::class, 'student_id', 'id');
        } else {
            return $this->belongsTo(Student::class, 'student_id', 'student_id');
        }
    }


    public function student()
    {
        if ($this->class_type === 'அறிமுக வகுப்பு') {
            return $this->belongsTo(Student::class, 'student_id', 'id');
        } else {
            return $this->belongsTo(Student::class, 'student_id', 'student_id');
        }
    }

    public function stage()
    {
        return $this->hasMany(TimetableStage::class, 'timetable_id');
    }

    public function samacheer()
    {
        return $this->hasMany(TimetableSamacheer::class, 'timetable_id');
    }

    public function sobl()
    {
        return $this->hasMany(TimetableSobl::class, 'timetable_id');
    }
    public function book()
    {
        return $this->hasMany(TimetableBook::class, 'timetable_id');
    }

    public function homework()
    {
        return $this->hasOne(Homework::class, 'stude_timetable_id');
    }

    public function quizAssignment()
    {
        return $this->hasOne(QuizAssignment::class, 'stude_timetable_id');
    }

    public function examDetail()
    {
        return $this->hasOne(\App\Models\Admin\ClassEntry\ExamDetail::class, 'stude_timetable_id');
    }

    protected function title(): Attribute
    {
        return Attribute::make(
            get: function () {
                $titleParts = [];

                if ($this->samacheer->isNotEmpty()) {
                    $samacheer = $this->samacheer->first();
                    $titleParts[] = $samacheer->class_name . ' ' . $samacheer->subject_name;
                }
                if ($this->stage->isNotEmpty()) {
                    $titleParts[] = $this->stage->first()->stage_name;
                }
                if ($this->sobl->isNotEmpty()) {
                    $titleParts[] = $this->sobl->first()->stage_name;
                }
                if ($this->book->isNotEmpty()) {
                    $titleParts[] = $this->book->first()->book_name;
                }

                if (empty($titleParts)) {
                    // Fallback to class_type if no specific category info is found
                    return $this->class_type;
                }

                return implode(': ', $titleParts);
            },
        );
    }
}
