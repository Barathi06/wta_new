<?php

namespace App\Http\Controllers\Admin\ClassEntry;

use App\Http\Controllers\Controller;
use App\Models\Admin\ClassEntry\StudeTimetable;
use App\Models\Admin\Student\Student;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class ClassReportController extends Controller
{
    /**
     * Display the report index page.
     */
    public function index()
    {
        // Fetch all activated students assigned to the logged-in teacher
        $teacherName = Auth::user()->name;
        $studentIds = StudeTimetable::where('teacher_name', $teacherName)
                                    ->distinct()
                                    ->pluck('student_id');

        $students = Student::whereIn('student_id', $studentIds)
                           ->where('status', 'activated')
                           ->orderBy('student_name')
                           ->get();

        return view('admin.teacher.class-entry.report.index', compact('students'));
    }

    /**
     * Fetch all scheduled dates for a given student.
     */
    public function fetchDates($studentId)
    {
        $teacherName = Auth::user()->name;
        $dates = StudeTimetable::where('student_id', $studentId)
            ->where('teacher_name', $teacherName)
            ->distinct()
            ->orderBy('t_date', 'desc')
            ->pluck('t_date');
            
        return response()->json($dates);
    }

    /**
     * Fetch the detailed timetable report for a student on a specific date.
     */
    public function fetchReport(Request $request)
    {
        $timetable = StudeTimetable::with(['stage', 'samacheer', 'sobl', 'book'])
            ->where('student_id', $request->student_id)
            ->where('t_date', $request->date)
            ->where('teacher_name', Auth::user()->name)
            ->first();

        if (!$timetable) {
            return response()->json(['error' => 'Report not found.'], 404);
        }

        // We render a Blade partial and return it as HTML
        $reportHtml = view('admin.teacher.class-entry.report._report-details', compact('timetable'))->render();

        return response()->json(['html' => $reportHtml]);
    }

    /**
     * Update the timetable entry with report details.
     */
    public function update(Request $request, $timetableId)
    {
        $validator = Validator::make($request->all(), [
            'class_held_status' => 'required|in:held,not_held',
            'rating' => 'required_if:class_held_status,held|nullable|integer|min:1|max:5',
            'reason_not_held' => 'required_if:class_held_status,not_held|nullable|string',
            'additional_reason' => 'required_if:reason_not_held,Other|nullable|string|max:500',
            'rescheduled_date' => 'nullable|date'
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $timetable = StudeTimetable::findOrFail($timetableId);
        $data = $request->all();

        // If class was held, nullify the not-held reasons
        if ($data['class_held_status'] === 'held') {
            $data['reason_not_held'] = null;
            $data['additional_reason'] = null;
        } else {
            $data['rating'] = null; // Nullify rating if not held
        }

        $timetable->update($data);

        return response()->json(['success' => 'Report updated successfully!']);
    }
}