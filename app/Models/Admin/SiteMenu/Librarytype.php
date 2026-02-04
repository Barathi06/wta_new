<?php

namespace App\Models\Admin\SiteMenu;

use Illuminate\Database\Eloquent\Model;

class Librarytype extends Model
{
    protected $table = 'librarytypes';
    protected $fillable = [
        'type',
        'status',
        'order',
        'delete_reason'

    ];
}
