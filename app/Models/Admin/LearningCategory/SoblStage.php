<?php

namespace App\Models\Admin\LearningCategory;

use Illuminate\Database\Eloquent\Model;

class SoblStage extends Model
{
    protected $table = 'sobl_stages';
    protected $fillable = [
        'stage_name',
        'thumb_image',
        'description',
        'status',
        'order',
        'delete_reason'

    ];
}
