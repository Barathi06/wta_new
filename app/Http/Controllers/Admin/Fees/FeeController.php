<?php

namespace App\Http\Controllers\Admin\Fees;

use Carbon\Carbon;
use Illuminate\Http\Request;
use App\Models\Admin\Fees\Fee;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Models\Admin\Student\Student;
use App\Models\Admin\Student\ParentModel;
use App\Models\Admin\ClassEntry\StudeTimetable;

class FeeController extends Controller
{

    public function index(Request $request)
    {
        $perPage = session('fees_entry_entries', 10);
        $currentPage = $request->input('page', session('fees_entry_current_page', 1));
        $selectedEmail = session('fees_entry_email', '');

        // Get unique parent emails
        $groupedParents = Student::where('status', 'activated')
            ->get()
            ->groupBy('email');


        $query = Fee::orderBy('id', 'desc');

        // Filter by parent email (get all student_ids for the email)
        if (!empty($selectedEmail)) {
            $query->where('parent_email', $selectedEmail);
        }


        $fees_entries = $query->paginate($perPage);

        if ($fees_entries->isEmpty() && $currentPage > 1) {
            $lastPage = $fees_entries->lastPage();
            return redirect()->route('fees-entry.index', ['page' => $lastPage]);
        }

        session(['fees_entry_current_page' => $fees_entries->currentPage()]);

        return view('admin.principal.fees.fees-entry.index', [
            'fees_entries' => $fees_entries,
            'perPage' => $perPage,
            'groupedParents' => $groupedParents,
            'selectedEmail' => $selectedEmail
        ]);
    }



    public function filter(Request $request)
    {
        session([
            'fees_entry_entries' => $request->input('entries', 10),
            'fees_entry_email' => $request->input('email', ''),
        ]);
        return response()->json(['success' => true]);
    }

    public function create()
    {
        $groupedParents = Student::where('status', 'activated')
            ->get()
            ->groupBy('email');
        return view('admin.principal.fees.fees-entry.create', compact('groupedParents'));
    }

    public function store(Request $request)
    {

        // Step 1: Basic validation
        $rules = [
            'parent_email' => 'required',
            'notification_date' => 'required|date',
            'fee_for_month' => 'required',
            'actual_amt' => 'required|numeric',
            // 'pending_amt' => 'nullable|numeric',
            'grand_total' => 'required|numeric',
        ];

        // Step 2: Conditional validation for extra fee
        if ($request->has('hasExtraFee')) {
            $rules['extra_fee_type'] = 'required';
            $rules['extra_fee_amt'] = 'required|numeric|min:0.01';
            $rules['extra_fee_reason'] = 'required';
        }

        // Step 3: Conditional validation for discount
        if ($request->has('hasDiscount')) {
            $rules['discount_type'] = 'required';
            $rules['discount_amt'] = 'required|numeric|min:0.01';
            $rules['discount_reason'] = 'required';
        }

        // Step 4: Run validation
        $request->validate($rules);

        // Step 5: Custom check for existing fee record for the same month & year
        $notificationDate = Carbon::parse($request->input('notification_date'));
        $existingFee = Fee::where('parent_email', $request->input('parent_email'))
            ->whereMonth('notification_dt', $notificationDate->month)
            ->whereYear('notification_dt', $notificationDate->year)
            ->exists();

        if ($existingFee) {

            return redirect()->route('fees-entry.create')
                ->with('Error', 'A fee entry for this student already exists for ' . $notificationDate->format('F Y') . '.');
        }

        // Step 6: Validate if fee_for_month matches notification_date's month
        $notificationMonthName = $notificationDate->format('F'); // e.g., "June"
        $feeForMonth = trim($request->input('fee_for_month'));

        if (strcasecmp($feeForMonth, $notificationMonthName) !== 0) {
            return redirect()->back()
                ->with('Error', 'Mismatch: Fee For Month (' . $feeForMonth . ') does not match Notification Date month (' . $notificationMonthName . ').');
        }


        //    dd($request);
        // Step 6: Save the fee
        $fee = new Fee();
        $fee->parent_email = $request->input('parent_email');
        $fee->parent_name = $request->input('parent_name');
        $fee->notification_dt = $notificationDate;
        $fee->fee_for_month = $request->input('fee_for_month');
        $fee->stud_type = $request->input('stud_type');
        $fee->class_type = $request->input('class_type');
        $fee->duration = $request->input('duration');
        $fee->currency_format = $request->input('currency_format');
        $fee->actual_amt = $request->input('actual_amt');
        $fee->remarks = $request->input('remarks');
        $fee->extra_fee_type = $request->input('extra_fee_type');
        $fee->extra_fee_amt = $request->input('extra_fee_amt', 0);
        $fee->extra_fee_reason = $request->input('extra_fee_reason');
        $fee->discount_type = $request->input('discount_type');
        $fee->discount_amt = $request->input('discount_amt', 0);
        $fee->discount_reason = $request->input('discount_reason');
        $fee->this_month = $request->input('this_month');
        $fee->status = 'pending';
        $fee->save();

        return redirect()->route('fees-entry.create')
            ->with('success', 'Fees Added Successfully for ' . $request->input('parent_name') . '!');
    }

    public function getStudentDetails($parentEmail, Request $request)
    {
        // Get students for this parent email (email column is in students table)
        $students = Student::where('email', $parentEmail)
            ->where('status', 'activated')
            ->get();

        if ($students->isEmpty()) {
            return response()->json(['error' => 'No students found for this parent email'], 404);
        }

        // Get values from the first student to compare
        $base = $students->first();
        $fieldsToCompare = ['class_type', 'stud_type', 'duration', 'currency_format', 'actual_amt'];

        if ($students->count() > 1) {
            foreach ($students as $student) {
                if ($student->student_id === $base->student_id) {
                    continue; // Skip comparing with itself
                }

                foreach ($fieldsToCompare as $field) {
                    if ($student->$field != $base->$field) {
                        return response()->json([
                            'error' => "Student details mismatch. Field '$field' does not match for all students."
                        ], 422);
                    }
                }
            }
        }

        // Get pending fees only once for this parent
        $excludeFeeId = $request->query('exclude_fee_id');
        $currentNotificationDate = $request->query('current_notification_dt');
        $totalPendingAmt = 0;
        $pendingMonths = [];

        $pendingFeesQuery = Fee::where('parent_email', $parentEmail)
            ->whereIn('status', ['pending', 'partially paid']);

        if ($excludeFeeId) {
            $pendingFeesQuery->where('id', '!=', $excludeFeeId);
        }

        $pendingFees = $pendingFeesQuery->get();

        foreach ($pendingFees as $fee) {
            $due = ($fee->this_month ?? 0) - ($fee->paid_amt ?? 0);
            if ($due <= 0) continue;

            if (!empty($fee->notification_dt) && $currentNotificationDate) {
                $feeDate = strtotime($fee->notification_dt);
                $currentDate = strtotime($currentNotificationDate);
                if ($feeDate >= $currentDate) continue;
            }

            $totalPendingAmt += $due;

            if (!empty($fee->fee_for_month)) {
                $months = explode(',', $fee->fee_for_month);
                foreach ($months as $month) {
                    $pendingMonths[] = trim($month);
                }
            }
        }

        $pendingMonths = array_unique($pendingMonths);

        return response()->json([
            'student_id'      => $students->pluck('student_id')->join(', '),
            'student_name'    => $students->pluck('student_name')->join(', '),
            'class_type'      => $base->class_type,
            'stud_type'       => $base->stud_type,
            'duration'        => $base->duration,
            'currency_format' => $base->currency_format,
            'actual_amt'      => $base->actual_amt,
            'parent_name'     => $base->parent_name,
            'pending_amt'     => $totalPendingAmt,
            'pending_months'  => $pendingMonths ?: ['No Pending Months'],
        ]);
    }





    public function edit(Fee $fees_entry)
    {
        // Get unique parent emails
        $groupedParents = Student::where('status', 'activated')
            ->get()
            ->groupBy('email');
        return view('admin.principal.fees.fees-entry.edit', compact('fees_entry', 'groupedParents'));
    }

    public function update(Request $request, $id)
    {

        // dd($request);
        // Step 1: Basic validation
        $rules = [
            // 'student_name' => 'required',
            'parent_email' => 'required',
            'notification_date' => 'required|date',
            'fee_for_month' => 'required',
            'actual_amt' => 'required|numeric',
            'grand_total' => 'required|numeric',
        ];

        // Step 2: Conditional validation for extra fee
        if ($request->has('hasExtraFee')) {
            $rules['extra_fee_type'] = 'required';
            $rules['extra_fee_amt'] = 'required|numeric|min:0.01';
            $rules['extra_fee_reason'] = 'required';
        }

        // Step 3: Conditional validation for discount
        if ($request->has('hasDiscount')) {
            $rules['discount_type'] = 'required';
            $rules['discount_amt'] = 'required|numeric|min:0.01';
            $rules['discount_reason'] = 'required';
        }

        // Step 4: Run validation
        $request->validate($rules);

        // Step 5: Custom check for existing fee record for the same month & year, excluding the current record (during update)
        $notificationDate = Carbon::parse($request->input('notification_date'));
        $parentEmail = $request->input('parent_email');

        // Ensure $id is available (e.g., in the update method signature: public function update(Request $request, $id))
        $existingFee = Fee::where('parent_email', $parentEmail)
            ->whereMonth('notification_dt', $notificationDate->month)
            ->whereYear('notification_dt', $notificationDate->year)
            ->where('id', '!=', $id) // exclude the current fee record
            ->exists();

        if ($existingFee) {
            return redirect()->route('fees-entry.edit', $id)
                ->with('Error', 'A fee entry for this student already exists for ' . $notificationDate->format('F Y') . '.');
        }

        // Step 6: Validate if fee_for_month matches notification_date's month
        $notificationMonthName = $notificationDate->format('F'); // e.g., "June"
        $feeForMonth = trim($request->input('fee_for_month'));

        if (strcasecmp($feeForMonth, $notificationMonthName) !== 0) {
            return redirect()->route('fees-entry.edit', $id)
                ->with('Error', 'Mismatch: Fee For Month (' . $feeForMonth . ') does not match Notification Date month (' . $notificationMonthName . ').');
        }



        // Step 6: Update the fee
        $fee = Fee::findOrFail($id);
        $fee->parent_email = $request->input('parent_email');
        // $fee->student_name = $request->input('student');
        $fee->parent_name = $request->input('parent_name');
        $fee->notification_dt = $notificationDate;
        $fee->fee_for_month = $request->input('fee_for_month');
        $fee->stud_type = $request->input('stud_type');
        $fee->class_type = $request->input('class_type');
        $fee->duration = $request->input('duration');
        $fee->currency_format = $request->input('currency_format');
        $fee->actual_amt = $request->input('actual_amt');

        $fee->remarks = $request->input('remarks');
        $fee->extra_fee_type = $request->input('extra_fee_type');
        $fee->extra_fee_amt = $request->input('extra_fee_amt', 0);
        $fee->extra_fee_reason = $request->input('extra_fee_reason');
        $fee->discount_type = $request->input('discount_type');
        $fee->discount_amt = $request->input('discount_amt', 0);
        $fee->discount_reason = $request->input('discount_reason');
        $fee->this_month = $request->input('this_month');
        $fee->status = 'pending';
        $fee->save();

        return redirect()->route('fees-entry.index')
            ->with('success', 'Fees updated successfully for ' . $request->input('parent_email') . '!');
    }

    public function paymentUpdate()
    {
        $groupedParents = Student::where('status', 'activated')
            ->get()
            ->groupBy('email');
        return view('admin.principal.fees.fees-entry.payment-update', compact('groupedParents'));
    }

    // Fetch fee form for selected student (AJAX)
    public function fetchFeeForm($parentEmail)
    {
        $students = Student::where('status', 'activated')
            ->where(function ($query) use ($parentEmail) {
                $query->where('email', $parentEmail);
            })
            ->get();


        if ($students->isEmpty()) {
            return response()->json([
                'html' => '<div class="alert alert-warning">No students found for the selected parent email.</div>'
            ]);
        }

        // Check if all students have the same advance_amt
        $advanceAmounts = $students->pluck('advance_amt')->unique();
        if ($advanceAmounts->count() > 1) {
            return response()->json([
                'html' => '<div class="alert alert-danger">Mismatch in advance amounts for students under this parent. Please verify data consistency.</div>'
            ]);
        }

        $sharedAdvanceAmt = $advanceAmounts->first() ?? 0;

        // Combine student names into comma-separated string
        $studentList = $students->pluck('student_name')->implode(', ');

        // Get all pending or partially paid fee records for this parent
        $pendingRecords = Fee::where('parent_email', $parentEmail)
            ->whereIn('status', ['pending', 'partially paid'])
            ->orderBy('id')
            ->get();

        $maxIds = Student::where('status', 'activated')
            ->where('email', $parentEmail)
            ->groupBy('email')
            ->select(DB::raw('MAX(id) as max_id'))
            ->pluck('max_id');

        $student_dtl = Student::whereIn('id', $maxIds)->get();

        $html = '';
        foreach ($student_dtl as $index => $student) {
            $fees_entry = Fee::where('parent_email', $parentEmail)->first();

            $html .= view('layouts.partials.fee-form', [
                'student' => $student,
                'fees_entry' => $fees_entry,
                'pendingRecords' => $pendingRecords,
                'sharedAdvanceAmt' => $sharedAdvanceAmt,
                'showAdvance' => $index === 0, // show advance only once
                'studentList' => $studentList,
            ])->render();
        }



        return response()->json(['html' => $html]);
    }
    // Save updated payment logic
    public function paymentSave(Request $request, $id)
    {
        $request->validate([
            'payment_date' => 'required|date',
            'overall_paid' => 'required|numeric|min:0',
        ]);

        $paymentDate = $request->input('payment_date');
        $paymentMode = $request->input('payment_mode');
        $paidAccount = $request->input('account_name');
        $notifyEmail = $request->input('email');
        $overallPaid = floatval($request->input('overall_paid'));

        $feeEntry = Fee::findOrFail($id);
        $student = Student::where('email', $feeEntry->parent_email)->firstOrFail();

        // ✅ Step 1: Calculate total distributable amount
        $availableAmount = ($student->advance_amt ?? 0) + $overallPaid;

        $pendingFees = collect($request->pending)->sortBy(function ($item) {
            return $item['id'];
        });

        foreach ($pendingFees as $pending) {
            $fee = Fee::find($pending['id']);
            if (!$fee || $fee->status === 'paid') {
                continue;
            }

            $monthDue = floatval($pending['amount']);
            $alreadyPaid = floatval($fee->paid_amt ?? 0);
            $remaining = $monthDue - $alreadyPaid;

            $payingNow = 0;

            if ($availableAmount >= $remaining) {
                $payingNow = $remaining;
                $fee->status = 'paid';
            } elseif ($availableAmount > 0) {
                $payingNow = $availableAmount;
                $fee->status = 'partially paid';
            } else {
                $payingNow = 0;
                $fee->status = ($alreadyPaid > 0) ? 'partially paid' : 'pending';
            }

            $availableAmount -= $payingNow;
            $fee->paid_amt = $alreadyPaid + $payingNow;

            // ✅ Always update payment info even if partially paid
            $fee->paid_dt = $paymentDate;
            $fee->paid_mode = $paymentMode;
            $fee->paid_account = $paidAccount;
            $fee->paid_notify = $notifyEmail;

            $fee->save();
        }

        // dd( $student->student_name);

        // ✅ Step 2: Update advance balance after full distribution
        $student->advance_amt = max(0, $availableAmount);
        $student->save();

        return redirect()->route('fees-entry.payment-update')->with('success', 'Payment details updated successfully.');
    }



    public function show(Fee $fees_entry)
    {
        // Eager load the 'student' relationship and select specific columns
        $fees_entry->load('student:id,student_id,student_name,email');

        return response()->json($fees_entry);
    }



    public function destroy(Fee $fees_entry)
    {
        $fees_entry->delete();

        $message = $fees_entry->student_name . '  Student Fee Details Deleted for ' . $fees_entry->fee_for_month . ' month!';

        return response()->json([
            'success' => $message,
            'status' => 'delete'
        ]);
    }

       public function studentFeeDetails()
    {
        $userEmail = Auth::user()->email;
        $studentData = Student::where('email', $userEmail)->where('status', 'activated')->first();
        
        $studentIds = Student::where('email', $userEmail)
                        ->where('status', 'activated')
                        ->pluck('student_id');

        $advanceAmount = $studentData ? $studentData->advance_amt : 0;

        $allFees = Fee::where('parent_email', $userEmail)
                      ->orderBy('notification_dt', 'desc')
                      ->get();

        $totalPendingAmount = 0;

        $pendingFees = $allFees->filter(function ($fee) use (&$totalPendingAmount, $studentIds) {
            $grandTotal = $fee->actual_amt + $fee->extra_fee_amt - $fee->discount_amt;
            $paidAmt = $fee->paid_amt ?? 0;
            $balance = $grandTotal - $paidAmt;
            
            $fee->calculated_grand_total = $grandTotal;
            $fee->balance_due = $balance;

            if (in_array($fee->status, ['pending', 'partially paid']) && $balance > 0) {
                $totalPendingAmount += $balance;
                
                $feeDate = Carbon::parse($fee->notification_dt);
                $monthStart = $feeDate->copy()->startOfMonth();
                $monthEnd = $feeDate->copy()->endOfMonth();

                $classEntries = StudeTimetable::whereIn('student_id', $studentIds)
                                ->whereBetween('date', [$monthStart, $monthEnd])
                                ->with(['samacheer', 'sobl', 'stage', 'book', 'examDetail'])
                                ->orderBy('date', 'asc')
                                ->get();
                                
                $fee->class_details = $classEntries;

                return true;
            }
            return false;
        });

        // Group Payment History by FEE DATE YEAR (Notification Date) not Paid Date
        $paymentHistory = $allFees->filter(function ($value) {
            return $value->paid_amt > 0;
        })->groupBy(function($item) {
            return Carbon::parse($item->notification_dt)->format('Y');
        });

        $netPayable = $totalPendingAmount - $advanceAmount;
        if($netPayable < 0) {
            $netPayable = 0;
        }

        return view('student-portal.payments', [
            'student' => $studentData,
            'pendingFees' => $pendingFees,
            'paymentHistory' => $paymentHistory,
            'totalPendingAmount' => $totalPendingAmount,
            'advanceAmount' => $advanceAmount,
            'netPayable' => $netPayable
        ]);
    }
}
