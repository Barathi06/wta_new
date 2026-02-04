<?php

namespace App\Models\Admin\ClassEntry;

use Illuminate\Database\Eloquent\Model;

class TimetableSamacheer extends Model
{
    protected $table = 'timetable_samacheer';

    protected $fillable = ['timetable_id', 'class_name','subject_name', 'syllabus_name', 'progress', 'rating'];

    public function timetable() {
        return $this->belongsTo(StudeTimetable::class, 'timetable_id');
    }
}