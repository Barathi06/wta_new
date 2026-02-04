<?php

namespace App\Models\Admin\SiteMenu;

use Illuminate\Database\Eloquent\Model;

class Event extends Model
{
    protected $table = 'events';
    protected $fillable = [
        'date',
        'time',
        'place',
        'heading',
        'description',
        'participants',
        'image',
        'photo1',
        'photo2',
        'photo3',
        'photo4',
        'status',
        'order',
        'delete_reason'

    ];
}
