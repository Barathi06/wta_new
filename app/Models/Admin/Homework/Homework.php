<?php

namespace App\Models\Admin\Homework;

use App\Models\Admin\ClassEntry\StudeTimetable;
use App\Models\Admin\Student\Student;
use App\Models\Admin\UploadMaterials\Book;
use App\Models\Admin\UploadMaterials\SamacheerMaterial;
use App\Models\Admin\UploadMaterials\SoblMaterial;
use App\Models\Admin\UploadMaterials\StageContent;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Homework extends Model
{
    use HasFactory;

    protected $table = 'homeworks';

    protected $fillable = [
        'stude_timetable_id',
        'student_id',
        'teacher_name',
        'date',
        't_date',
        'custom_instructions',
        'status',
        'is_completed',
        'reason_for_incomplete',
        'corrected_image',
        'notes',
        'rating',
        'performance',
    ];

    public function timetable()
    {
        return $this->belongsTo(StudeTimetable::class, 'stude_timetable_id');
    }

    public function student()
    {
        // Assuming student_id in homeworks table matches student_id in students table
        return $this->belongsTo(Student::class, 'student_id', 'student_id');
    }

    // Polymorphic relationships
    public function stageContents()
    {
        return $this->morphedByMany(StageContent::class, 'homeworkable');
    }

    public function samacheerMaterials()
    {
        return $this->morphedByMany(SamacheerMaterial::class, 'homeworkable');
    }

    public function soblMaterials()
    {
        return $this->morphedByMany(SoblMaterial::class, 'homeworkable');
    }

    public function books()
    {
        return $this->morphedByMany(Book::class, 'homeworkable');
    }

    public function getAllMaterialsAttribute()
    {
        $materials = collect([]);

        if ($this->relationLoaded('stageContents')) {
            $materials = $materials->merge($this->stageContents);
        }
        if ($this->relationLoaded('samacheerMaterials')) {
            $materials = $materials->merge($this->samacheerMaterials);
        }
        if ($this->relationLoaded('soblMaterials')) {
            $materials = $materials->merge($this->soblMaterials);
        }
        if ($this->relationLoaded('books')) {
            $materials = $materials->merge($this->books);
        }

        return $materials;
    }
}