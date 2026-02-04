<?php

namespace App\Models\Admin\UploadMaterials;

use App\Models\Admin\Homework\Homework;
use Illuminate\Database\Eloquent\Model;

class StageContent extends Model
{
    protected $table = 'stage_contents';
    protected $fillable = [
        'category',
        'stage_name',
        'syllabus_name',
        'sub_category',
        'heading_ta',
        'heading_en',
        'thumb_image',
        'pdf',
        'audio_ppt_option',
        'audio_ppt',
        'uploaded_by',
        'status',
        'reason',
        'remove_reason',
        'order',

    ];

    public function homeworks()
    {
        return $this->morphToMany(Homework::class, 'homeworkable');
    }
}
