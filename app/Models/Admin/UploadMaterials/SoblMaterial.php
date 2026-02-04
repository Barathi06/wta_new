<?php

namespace App\Models\Admin\UploadMaterials;

use App\Models\Admin\Homework\Homework;
use Illuminate\Database\Eloquent\Model;

class SoblMaterial extends Model
{
    protected $table = 'sobl_materials';
    protected $fillable = [
        'type',
        'category',
        'stage_name',
        'syllabus_name',
        'sub_category',
        'heading_ta',
        'heading_en',
        'thumb_image',
        'pdf_option',
        'pdf',
        'audio_ppt_option',
        'audio_ppt',
        'uploaded_by',
        'status',
        'reason',
        'delete_reason',
        'order'

    ];
    public function homeworks()
    {
        return $this->morphToMany(Homework::class, 'homeworkable');
    }
}
