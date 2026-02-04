<?php

namespace App\Models\Admin\Fees;

use Illuminate\Database\Eloquent\Model;

class FeesStructure extends Model
{
    protected $table = 'fees_structure';
    protected $fillable = [
        'class_type',
        'stud_type',
        'duration',
        'm_usd',
        'm_inr',
    ];
}
