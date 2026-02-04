<?php

namespace App\Models\Admin\SiteMenu;

use Illuminate\Database\Eloquent\Model;

class LiveclassPhoto extends Model
{
    protected $table = 'liveclass_photos';
    protected $fillable = [
        'image',
        'status',
        'order',
        'delete_reason'

    ];
}
