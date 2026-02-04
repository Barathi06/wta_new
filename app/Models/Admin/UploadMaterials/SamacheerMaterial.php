<?php

namespace App\Models\Admin\UploadMaterials;

use App\Models\Admin\Homework\Homework;
use Illuminate\Database\Eloquent\Model;

class SamacheerMaterial extends Model
{
    protected $table = 'samacheer_materials';
    protected $fillable = [
        'type',
        'category',
        'class_name',
        'subject_name',
        'syllabus_name',
        'sub_category',
        'heading_ta',
        'heading_en',
        'thumb_image',
        'pdf_option',
        'pdf',
        'audio_ppt_option',
        'audio_ppt',
        'ans_pdf_option',
        'ans_pdf',
        'ans_audio_ppt_option',
        'ans_audio_ppt',
        'refer_link',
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
