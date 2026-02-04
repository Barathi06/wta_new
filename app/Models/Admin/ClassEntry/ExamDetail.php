<?php

namespace App\Models\Admin\ClassEntry;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ExamDetail extends Model
{
    use HasFactory;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'exam_details';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'stude_timetable_id',
        'question_paper_path',
        'answersheet_path',
        'exam_valuation_teacher',
        'performance',
        'rating',
    ];

    /**
     * Get the timetable entry that owns the exam details.
     */
    public function timetable()
    {
        return $this->belongsTo(StudeTimetable::class, 'stude_timetable_id');
    }
}