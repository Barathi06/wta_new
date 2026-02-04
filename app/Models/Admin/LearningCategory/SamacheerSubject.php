<?php

namespace App\Models\Admin\LearningCategory;

use Illuminate\Database\Eloquent\Model;

class SamacheerSubject extends Model
{
    protected $table = 'samacheer_subjects';
    protected $fillable = [
        'class_name',
        'subject_name',
        'thumb_image',
        'status',
        'order',
        'delete_reason'

    ];
}
