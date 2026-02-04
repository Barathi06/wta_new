<?php

namespace App\Models\Admin\LearningCategory;

use Illuminate\Database\Eloquent\Model;

class SamacheerClass extends Model
{
    protected $table = 'samacheer_classes';
    protected $fillable = [
        'class_name',
        'thumb_image',
        'description',
        'status',
        'order',
        'delete_reason'

    ];
}
