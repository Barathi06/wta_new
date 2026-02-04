<?php

namespace App\Models\Admin\SiteMenu;

use Illuminate\Database\Eloquent\Model;

class BookCategory extends Model
{
    protected $table = 'bookcategories';
    protected $fillable = [
        'category',
        'status',
        'order',
        'delete_reason'

    ];
}
