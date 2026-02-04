<?php

namespace App\Models\Admin\LearningCategory;

use Illuminate\Database\Eloquent\Model;
use App\Models\Admin\Quiz;

class SamacheerSyllabus extends Model
{
    protected $table = 'samacheer_syllabuses';
    protected $fillable = [
        'class_name',
        'subject_name',
        'syllabus_name',
        'thumb_image',
        'status',
        'order',
        'delete_reason'

    ];

    public function quizzes()
    {
        return $this->morphMany(Quiz::class, 'quizzable');
    }
}
