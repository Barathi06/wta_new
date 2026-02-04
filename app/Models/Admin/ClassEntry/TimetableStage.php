<?php

namespace App\Models\Admin\ClassEntry;

use Illuminate\Database\Eloquent\Model;

class TimetableStage extends Model
{
    protected $table = 'timetable_stages';

    protected $fillable = ['timetable_id', 'stage_name', 'syllabus_name', 'progress', 'rating'];

    public function timetable() {
        return $this->belongsTo(StudeTimetable::class, 'timetable_id');
    }
}