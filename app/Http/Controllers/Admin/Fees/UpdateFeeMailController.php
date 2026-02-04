<?php

namespace App\Http\Controllers\Admin\Fees;

use App\Mail\FeeMail;
use App\Mail\UpdateFeeMail;
use Illuminate\Http\Request;
use App\Models\Admin\Fees\Fee;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Mail;
use App\Models\Admin\Student\Student;

class UpdateFeeMailController extends Controller
{

    public function index(Request $request)
    {
        $perPage = session('update_fees_mail_entries', 10);
        $currentPage = $request->input('page', session('fees_mail_current_page', 1));
        $selectedEmail = session('update_fees_mail_email', '');

        // Get unique parent emails
        $groupedParents = Student::where('status', 'activated')
            ->get()
            ->groupBy('email');

        // Get all fee records
        $query = Fee::whereIn('status', ['paid', 'partially paid']);

        if (!empty($selectedEmail)) {
            $query->where('parent_email', $selectedEmail);
        }

        $fees = $query->orderBy('paid_dt', 'desc')->get();

        // Group by parent_email + paid_dt
        $grouped = $fees->groupBy(function ($item) {
            return $item->parent_email . '|' . $item->paid_dt;
        });

        $finalFees = collect();

        foreach ($grouped as $key => $records) {
            $firstRecord = $records->first();
            $combinedMonths = $records->map(function ($fee) {
                return $fee->fee_for_month . ' (' . $fee->status . ')';
            })->implode(', ');

            // Prepare final record
            $finalFees->push((object)[
                'id' => $firstRecord->id,
                'parent_name' => $firstRecord->parent_name,
                'parent_email' => $firstRecord->parent_email,
                'paid_dt' => $firstRecord->paid_dt,
                'combined_months' => $combinedMonths
            ]);
        }

        // Manual pagination
        $fees_entries = new \Illuminate\Pagination\LengthAwarePaginator(
            $finalFees->forPage($currentPage, $perPage),
            $finalFees->count(),
            $perPage,
            $currentPage,
            ['path' => url()->current()]
        );

        if ($fees_entries->isEmpty() && $currentPage > 1) {
            $lastPage = $fees_entries->lastPage();
            return redirect()->route('update-fees-mail.index', ['page' => $lastPage]);
        }

        session(['fees_mail_current_page' => $fees_entries->currentPage()]);

        return view('admin.principal.fees.update-fees-mail.index', [
            'fees_entries' => $fees_entries,
            'perPage' => $perPage,
            'groupedParents' => $groupedParents,
            'selectedEmail' => $selectedEmail
        ]);
    }




    public function filter(Request $request)
    {
        session([
            'update_fees_mail_entries' => $request->input('entries', 10),
            'update_fees_mail_email' => $request->input('email', ''),
        ]);
        return response()->json(['success' => true]);
    }


    private function prepareFeeData($fee)
    {
        $student = Student::where('email', $fee->parent_email)->first();
        $have_students = Student::where('email', $fee->parent_email)->pluck('student_name')->toArray();
        $allStudentNames = implode(', ', $have_students);

        $notificationDate = \Carbon\Carbon::parse($fee->notification_dt);
        $targetMonth = $notificationDate->month;
        $targetYear = $notificationDate->year;

        // Filtered fees
        $filteredFees = Fee::where('parent_email', $fee->parent_email)
            ->whereIn('status', ['pending', 'partially paid'])
            ->get()
            ->filter(function ($item) use ($targetMonth, $targetYear) {
                $itemDate = \Carbon\Carbon::parse($item->notification_dt);
                return (
                    $itemDate->year < $targetYear ||
                    ($itemDate->year == $targetYear && $itemDate->month <= $targetMonth)
                );
            })
            ->sortBy('notification_dt');

        // Calculate total pending
        $totalPendingAmt = 0;
        foreach ($filteredFees as $item) {
            $due = ($item->this_month ?? 0) - ($item->paid_amt ?? 0);
            if ($due > 0) {
                $totalPendingAmt += $due;
            }
        }

        // Payment History
        $paymentHistory = Fee::where('parent_email', $fee->parent_email)
            ->whereNotNull('paid_amt')
            ->where('paid_dt', $fee->paid_dt)
            ->where('paid_amt', '>', 0)
            ->get();

        return [
            'fee' => $fee,
            'student' => $student,
            'allStudentNames' => $allStudentNames,
            'totalPendingAmt' => $totalPendingAmt,
            'filteredFees' => $filteredFees,
            'paymentHistory' => $paymentHistory,
        ];
    }



    public function preview($id)
    {
        $fee = Fee::findOrFail($id);
        $data = $this->prepareFeeData($fee);

        return view('admin.principal.fees.update-fees-mail.preview-update-fee-mail', $data);
    }






    public function sendMail(Request $request, $id)
    {
        $fee = Fee::findOrFail($id);
        $data = $this->prepareFeeData($fee);

        try {
            Mail::to($fee->parent_email)->send(new UpdateFeeMail(
                $data['fee'],
                $data['student'],
                $data['allStudentNames'],
                $data['totalPendingAmt'],
                $data['filteredFees'],
                $data['paymentHistory']
            ));

            $fee->update_fee_mail = 'Y';
            $fee->save();

            return redirect()->route('update-fees-mail.preview', $id)->with('success', 'Email sent successfully!');
        } catch (\Exception $e) {
            return redirect()->route('update-fees-mail.preview', $id)->with('error', 'Failed to send email: ' . $e->getMessage());
        }
    }
}
