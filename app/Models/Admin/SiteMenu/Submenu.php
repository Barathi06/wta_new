<?php

namespace App\Models\Admin\SiteMenu;

use Illuminate\Database\Eloquent\Model;

class Submenu extends Model
{
    protected $table = 'sub_menus';
    protected $fillable = [
        'mainmenu_name',
        'name',
        'image',
        'description',
        'our_stages',
        'status',
        'order',
        'delete_reason'

    ];
}
