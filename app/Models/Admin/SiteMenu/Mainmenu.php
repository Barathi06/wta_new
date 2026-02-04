<?php

namespace App\Models\Admin\SiteMenu;

use Illuminate\Database\Eloquent\Model;

class Mainmenu extends Model
{
    protected $table = 'main_menus';
    protected $fillable = [
        'name',
        'image',
        'status',
        'order',
        'delete_reason'

    ];

    public function submenus()
    {
        return $this->hasMany(Submenu::class, 'mainmenu_name', 'name');
    }
}
