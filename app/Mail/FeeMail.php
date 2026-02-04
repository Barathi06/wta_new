<?php

namespace App\Mail;

use Carbon\Carbon;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use App\Models\Admin\Fees\Fee;
use App\Models\Admin\Student\Student;
use Illuminate\Queue\SerializesModels;

class FeeMail extends Mailable
{
    use Queueable, SerializesModels;

    public $fee, $student, $allStudentNames, $filteredFees, $totalPendingAmt;

    public function __construct($fee)
    {
        $this->fee = $fee;

        $this->student = Student::where('email', $fee->parent_email)->first();
        $this->allStudentNames = Student::where('email', $fee->parent_email)
            ->pluck('student_name')->implode(', ');

        $notificationDate = Carbon::parse($fee->notification_dt);
        $targetMonth = $notificationDate->month;
        $targetYear = $notificationDate->year;

        $this->filteredFees = Fee::where('parent_email', $fee->parent_email)
            ->whereIn('status', ['pending', 'partially paid'])
            ->get()
            ->filter(function ($item) use ($targetMonth, $targetYear) {
                $itemDate = Carbon::parse($item->notification_dt);
                return (
                    $itemDate->year < $targetYear ||
                    ($itemDate->year == $targetYear && $itemDate->month <= $targetMonth)
                );
            })
            ->sortBy('notification_dt');

        $this->totalPendingAmt = $this->filteredFees->sum(function ($item) {
            $due = ($item->this_month ?? 0) - ($item->paid_amt ?? 0);
            return $due > 0 ? $due : 0;
        });
    }

    public function build()
    {
        return $this->subject('Tamil Class Fee Reminder')
            ->view('emails.fee-mail'); // You’ll create this view next
    }
}
