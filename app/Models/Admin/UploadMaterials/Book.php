<?php

namespace App\Models\Admin\UploadMaterials;

use App\Models\Admin\Homework\Homework;
use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
    protected $table = 'books';
    protected $fillable = [
        'order',
        'type',
        'category',
        'book_name',
        'eng_book_name',
        'thumb_image',
        'sample_pdf',
        'pdf',
        'audio_ppt',
        'publication_name',
        'author_name',
        'short_desc',
        'uploaded_by',
        'status',
        'reason',
        'remove_reason',

    ];
     public function homeworks()
    {
        return $this->morphToMany(Homework::class, 'homeworkable');
    }
}
