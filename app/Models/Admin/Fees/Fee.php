<?php

namespace App\Models\Admin\Fees;

use App\Models\Admin\Student\Student;
use Illuminate\Database\Eloquent\Model;
use App\Models\Admin\Student\ParentModel;

class Fee extends Model
{
    protected $fillable = [
        'student_id',
        'student_name',
        'parent_name',
        'notification_dt',
        'currency_format',
        'stud_type',
        'class_type',
        'fee_for_month',
        'actual_amt',
        'pending_amt',
        'pending_months',
        'remarks',
        'extra_fee_type',
        'extra_fee_amt',
        'extra_fee_reason',
        'discount_type',
        'discount_amt',
        'discount_reason',
        'grand_total',
        'status'
    ];

    public function student()
    {
        return $this->belongsTo(Student::class, 'parent_email', 'email');
    }

}
