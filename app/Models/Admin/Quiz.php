<?php

namespace App\Models\Admin;

use Illuminate\Database\Eloquent\Model;
use App\Models\Admin\Quiz\QuizAssignment;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Quiz extends Model
{
    use HasFactory;

    protected $fillable = [
        'sub_category',
        'quiz_title',
        'quizzable_id',
        'quizzable_type',
        'status',
        'thumb_image',
        'reason',
        'delete_reason',
        'order'
    ];

    public function quizzable()
    {
        return $this->morphTo();
    }

    public function questions(): HasMany
    {
        return $this->hasMany(Question::class);
    }

    public function quizAssignments()
    {
        return $this->morphToMany(QuizAssignment::class, 'quizassignable');
    }
}
