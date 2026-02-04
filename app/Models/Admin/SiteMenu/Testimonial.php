<?php

namespace App\Models\Admin\SiteMenu;

use Illuminate\Database\Eloquent\Model;

class Testimonial extends Model
{
    protected $table = 'testimonials';
    protected $fillable = [
        'name',
        'student_name',
        'profile',
        'contents',
        'image_content',
        'rating',
        'date',
        'status',
        'order',
        'delete_reason'

    ];
}
