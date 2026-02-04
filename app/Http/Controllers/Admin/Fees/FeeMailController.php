<?php

namespace App\Http\Controllers\Admin\Fees;

use App\Mail\FeeMail;
use Illuminate\Http\Request;
use App\Models\Admin\Fees\Fee;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Mail;
use App\Models\Admin\Student\Student;

class FeeMailController extends Controller
{

    public function options()
    {
        return view('admin.principal.fees.fees-mail.options');
    }


    public function index(Request $request)
    {
        $perPage = session('fees_mail_entries', 10);
        $currentPage = $request->input('page', session('fees_mail_current_page', 1));
        $selectedEmail = session('fees_mail_email', '');

        // Get unique parent emails
        $groupedParents = Student::where('status', 'activated')
            ->get()
            ->groupBy('email');


        $query = Fee::whereIn('status', ['pending', 'partially paid'])->orderBy('id', 'desc');


        // Filter by parent email (get all student_ids for the email)
        if (!empty($selectedEmail)) {
            $studentIds = Student::where('email', $selectedEmail)->pluck('email')->toArray();
            $query->whereIn('parent_email', $studentIds);
        }

        $fees_entries = $query->paginate($perPage);

        if ($fees_entries->isEmpty() && $currentPage > 1) {
            $lastPage = $fees_entries->lastPage();
            return redirect()->route('fees-mail.index', ['page' => $lastPage]);
        }

        session(['fees_mail_current_page' => $fees_entries->currentPage()]);

        return view('admin.principal.fees.fees-mail.index', [
            'fees_entries' => $fees_entries,
            'perPage' => $perPage,
            'groupedParents' => $groupedParents,
            'selectedEmail' => $selectedEmail
        ]);
    }

    public function filter(Request $request)
    {
        session([
            'fees_mail_entries' => $request->input('entries', 10),
            'fees_mail_email' => $request->input('email', ''),
        ]);
        return response()->json(['success' => true]);
    }

    public function preview($id)
    {
        $fee = Fee::findOrFail($id);

        // Main student
        $student = Student::where('email', $fee->parent_email)->first();

        // All student names under this parent
        $have_students = Student::where('email', $fee->parent_email)->pluck('student_name')->toArray();
        $allStudentNames = implode(', ', $have_students);

        // Target notification date (for filtering previous months)
        $notificationDate = \Carbon\Carbon::parse($fee->notification_dt);
        $targetMonth = $notificationDate->month; // 1-12
        $targetYear = $notificationDate->year;

        // Collect fees with status pending or partially paid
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

        // Total due calculation
        $totalPendingAmt = 0;
        foreach ($filteredFees as $item) {
            $due = ($item->this_month ?? 0) - ($item->paid_amt ?? 0);
            if ($due > 0) {
                $totalPendingAmt += $due;
            }
        }

        return view('admin.principal.fees.fees-mail.preview-add-fee-mail', compact(
            'fee',
            'student',
            'allStudentNames',
            'totalPendingAmt',
            'filteredFees'
        ));
    }

    public function sendMail(Request $request, $id)
    {
        $fee = Fee::findOrFail($id);

        try {
            Mail::to($fee->parent_email)->send(new FeeMail($fee));
            // After successful mail, update add_fee_mail field to 'Y'
            $fee->add_fee_mail = 'Y';
            $fee->save();

            return redirect()->route('fees-mail.preview', $id)->with('success', 'Email sent successfully!');
        } catch (\Exception $e) {
            return redirect()->route('fees-mail.preview', $id)->with('error', 'Failed to send email: ' . $e->getMessage());
        }
    }
}
