<?php

namespace App\Models\Admin\Student;

// 1. IMPORT THESE CLASSES
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Notifications\Notifiable;

// 2. CHANGE "Model" TO "Authenticatable"
class ParentModel extends Authenticatable
{
    // 3. ADD THESE TRAITS
    use HasFactory, Notifiable;

    protected $table = 'parents';
    protected $guard = 'parent'; // Optional: specify the guard

    protected $fillable = [
        'student_id',
        'student_name',
        'account_name',
        'parent_name',
        'mobile_number',
        'alter_mobile',
        'ms_teams_email',
        'email',
        'password', // <-- Must be present for authentication
        'alter_email',
        'country',
    ];

    // 4. ADD THE $hidden PROPERTY
    protected $hidden = [
        'password',
        'remember_token',
    ];

    public function student()
    {
        return $this->belongsTo(Student::class, 'student_id');
    }
}