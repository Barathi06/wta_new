<?php

namespace App\Models\Admin\ClassEntry;

use Illuminate\Database\Eloquent\Model;

class TimetableBook extends Model
{
    protected $table = 'timetable_book';

    protected $fillable = ['timetable_id','type', 'book_name', 'progress', 'rating'];

    public function timetable() {
        return $this->belongsTo(StudeTimetable::class, 'timetable_id');
    }
}