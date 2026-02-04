<?php

namespace App\Models\Admin\Student;

// 1. IMPORT THIS CLASS
use Illuminate\Notifications\Notifiable;
use App\Models\Admin\Student\ParentModel;
use App\Models\Admin\ClassEntry\StudeTimetable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;

// 2. CHANGE "Model" TO "Authenticatable"
class Student extends Authenticatable
{
    use HasFactory, Notifiable;

    // This tells Laravel which guard this model uses. It's a good practice.
    protected $guard = 'student';

    protected $fillable = [
        'student_id',
        'student_name',
        'tamil_name',
        'student_age',
        'activated_at',
        'account_name',
        'parent_name',
        'mother_name',
        'whatsapp_number',
        'mobile_number',
        'alter_mobile',
        'ms_teams_email',
        'email',
        'password', // <-- Must be present for authentication
        'alter_email',
        'country',
        'time_zone',
        'timezone_abbr',
        'duration',
        'gender',
        'is_sobl',
        'other_course',
        'special_request',
        'addr1',
        'addr2',
        'addr3',
        'city',
        'state',
        'zipcode',
        't_remark',
        'p_remark',
        'hw_link',
        'currency_format',
        'class_type',
        'stud_type',
        'actual_amt',
        'class_day',
        'class_time',
        'status',
        'preferred_teacher',
        'substitute_teacher',
        'long_leave_date',
        'long_leave_reason'
    ];

    protected $hidden = [
        'password',
        'remember_token', // <-- Required for "Remember Me" functionality
    ];

    public function parentModel()
    {
        return $this->hasOne(ParentModel::class, 'student_id');
    }

    public function trials()
    {
        return $this->hasMany(StudeTimetable::class);
    }

    public function timetableEntries()
    {
        return $this->hasMany(StudeTimetable::class, 'student_id', 'id');
    }

    protected $casts = [
        'class_day' => 'array',
        'activated_at' => 'datetime',
        'date_of_birth' => 'datetime', // Good practice to cast other dates too
        'joined_date' => 'datetime',  
    ];

    protected static function booted()
    {
        static::created(function ($student) {
            if ($student->status === 'ontrial' && is_null($student->student_id)) {
                $student->student_id = $student->id;
                $student->save();
            }
        });
    }

    
}