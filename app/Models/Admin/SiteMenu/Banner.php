<?php

namespace App\Models\Admin\SiteMenu;

use Illuminate\Database\Eloquent\Model;

class Banner extends Model
{
    protected $table = 'banners';
    protected $fillable = [
        'type',
        'image',
        'position',
        'status',
        'order',
        'delete_reason'

    ];
}
