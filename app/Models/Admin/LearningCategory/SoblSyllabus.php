<?php

namespace App\Models\Admin\LearningCategory;

use Illuminate\Database\Eloquent\Model;
use App\Models\Admin\Quiz;

class SoblSyllabus extends Model
{
    protected $table = 'sobl_syllabuses';
    protected $fillable = [
        'stage_name',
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
