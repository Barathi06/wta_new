<?php 
namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class UpdateFeeMail extends Mailable
{
    use Queueable, SerializesModels;

    public $fee;
    public $student;
    public $allStudentNames;
    public $totalPendingAmt;
    public $filteredFees;
    public $paymentHistory;

    public function __construct($fee, $student, $allStudentNames, $totalPendingAmt, $filteredFees, $paymentHistory)
    {
        $this->fee = $fee;
        $this->student = $student;
        $this->allStudentNames = $allStudentNames;
        $this->totalPendingAmt = $totalPendingAmt;
        $this->filteredFees = $filteredFees;
        $this->paymentHistory = $paymentHistory;
    }

    public function build()
    {
        return $this->subject('Tamil Class Update Fee Reminder')
            ->view('emails.update-fee-mail');
    }
}
