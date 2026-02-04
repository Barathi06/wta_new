<?php

namespace App\Models\Admin\SiteMenu;

use Illuminate\Database\Eloquent\Model;

class ProcedureContent extends Model
{
    protected $table = 'procedure_contents';
    protected $fillable = [
        'contents',
        'procedure_for',
        'image',
        'status',
        'order',
        'delete_reason',

    ];
}
