<?php

namespace App\Http\Controllers\Admin\Student;

use Exception;
use Carbon\Carbon;
use App\Models\Admin;
use Carbon\CarbonPeriod;
use Illuminate\Http\Request;
use App\Traits\SchedulesClasses;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use App\Models\Admin\Student\Student;
use Illuminate\Support\Facades\Storage;
use App\Models\Admin\Fees\FeesStructure;
use App\Models\Admin\Student\ParentModel;
use Illuminate\Support\Facades\Validator;
use App\Models\Admin\ClassEntry\StudeTimetable;

class StudentController extends Controller
{
    use SchedulesClasses;
    public function registered(Request $request)
    {
        $perPage = session('student_entries', 10);
        $selectedStudentName = session('student_name', '');
        $currentPage = $request->input('page', session('student_current_page', 1));

        // 'pending' மற்றும் 'ontrial' நிலையில் உள்ள மாணவர்களின் பெயர்களை எடுப்போம்
        $uniqueStudentName = Student::select('student_name')
            ->whereIn('status', ['pending', 'ontrial']) // <--- முக்கிய மாற்றம்
            ->distinct()
            ->pluck('student_name');

        // Eager load relasi 'trials'
        $query = Student::with('trials')->orderBy('id', 'desc');

        if (!empty($selectedStudentName)) {
            $query->where('student_name', $selectedStudentName);
        }

        // 'pending' மற்றும் 'ontrial' மாணவர்களைக் காட்டவும்
        $students = $query->whereIn('status', ['pending', 'ontrial']) // <--- முக்கிய மாற்றம்
            ->paginate($perPage);

        if ($students->isEmpty() && $currentPage > 1) {
            $lastPage = $students->lastPage();
            return redirect()->route('students.registered', ['page' => $lastPage]);
        }

        $teachers = Admin::where('role', 'teacher')->get();

        session(['student_current_page' => $students->currentPage()]);

        return view('admin.principal.students.registered', compact('students', 'perPage', 'uniqueStudentName', 'selectedStudentName', 'teachers'));
    }

    public function activated(Request $request)
    {
        $perPage = session('student_activated_entries', 10);
        $selectedStudentName = session('student_activated_name', '');
        $currentPage = $request->input('page', session('student_activated_current_page', 1));

        $uniqueStudentName = Student::select('student_name')->where('status', ['activated', 'ontrial'])->distinct()->pluck('student_name');

        // Eager load the relationship
        $query = Student::with('trials')->orderBy('id', 'desc'); // 'trials' என்பது StudeTimetable-க்கான உறவு

        if (!empty($selectedStudentName)) {
            $query->where('student_name', $selectedStudentName);
        }

        $students = $query->where('status', ['activated', 'ontrial'])->paginate($perPage);

        if ($students->isEmpty() && $currentPage > 1) {
            $lastPage = $students->lastPage();
            return redirect()->route('students.activated', ['page' => $lastPage]);
        }

        session(['student_activated_current_page' => $students->currentPage()]);

        return view('admin.principal.students.activated', compact('students', 'perPage', 'uniqueStudentName', 'selectedStudentName'));
    }

    public function deactivated(Request $request)
    {
        $perPage = session('student_deactivated_entries', 10);
        $selectedStudentName = session('student_deactivated_name', '');
        $currentPage = $request->input('page', session('student_deactivated_current_page', 1));

        $uniqueStudentName = Student::select('student_name')->where('status', 'deactivated')->distinct()->pluck('student_name');

        $query = Student::orderBy('id', 'desc');
        if (!empty($selectedStudentName)) {
            $query->where('student_name', $selectedStudentName);
        }

        $students = $query->where('status', 'deactivated')->paginate($perPage);

        // If the current page is empty after a change, redirect to the last available page
        if ($students->isEmpty() && $currentPage > 1) {
            $lastPage = $students->lastPage();
            return redirect()->route('students.deactivated', ['page' => $lastPage]);
        }



        // Store the current page in the session
        session(['student_deactivated_current_page' => $students->currentPage()]);

        return view('admin.principal.students.deactivated', compact('students', 'perPage', 'uniqueStudentName', 'selectedStudentName'));
    }

    public function RegisteredFilter(Request $request)
    {
        session([
            'student_entries' => $request->entries,
            'student_name' => $request->name,
        ]);

        return response()->json(['success' => true]);
    }
    public function ActivatedFilter(Request $request)
    {
        session([
            'student_activated_entries' => $request->entries,
            'student_activated_name' => $request->name,
        ]);

        return response()->json(['success' => true]);
    }
    public function DeactivatedFilter(Request $request)
    {
        session([
            'student_deactivated_entries' => $request->entries,
            'student_deactivated_name' => $request->name,
        ]);

        return response()->json(['success' => true]);
    }

    public function scheduleTrial(Request $request)
    {
        // 1. சரிபார்ப்பை எளிமையாக்குகிறோம். Carbon::parse பிழையைக் கையாளும்.
        $request->validate([
            'student_id' => 'required|exists:students,id',
            'trial_date' => 'required|date_format:d-m-Y',
            'trial_time' => 'required|string', // 'date_format' விதியை நீக்கிவிடுகிறோம்
            'teacher_name' => 'required|string',
        ]);


        $student = Student::findOrFail($request->student_id);

        DB::transaction(function () use ($request, $student) {

            // நேர மண்டலங்களை வரையறுத்தல்
            $studentTimezone = $student->time_zone ?? 'UTC';
            $adminTimezone = config('app.timezone');
            $teacherIstTimezone = 'Asia/Kolkata';

            // *** இதுதான் எளிமையான மற்றும் முக்கிய மாற்றம் ***
            // createFromFormat-க்கு பதிலாக parse-ஐப் பயன்படுத்துகிறோம்
            $dateTimeString = $request->trial_date . ' ' . $request->trial_time;
            $adminInputDateTime = Carbon::parse($dateTimeString, $adminTimezone);

            // மீதமுள்ள குறியீடு அப்படியே இருக்கும்...

            // மாணவர் மற்றும் ஆசிரியரின் நேரத்தைக் கணக்கிடுதல்
            $studentDateTime = $adminInputDateTime->copy()->setTimezone($studentTimezone);
            $teacherIstDateTime = $adminInputDateTime->copy()->setTimezone($teacherIstTimezone);

            // வகுப்பு நேரத்தைக் கணக்கிட்டு, முடிவு நேரங்களைக் கண்டறிதல்
            $durationInMinutes = !empty($student->duration) ? (int) $student->duration : 60;
            $studentEndDateTime = $studentDateTime->copy()->addMinutes($durationInMinutes);
            $teacherIstEndDateTime = $teacherIstDateTime->copy()->addMinutes($durationInMinutes);

            // தரவுத்தளத்தில் சேமிக்கத் தரவைத் தயாரித்தல்
            $dataToSave = [
                'student_id' => $student->id,
                'date' => $studentDateTime->format('Y-m-d'),
                'start_time' => $studentDateTime->format('h:i A'),
                'end_time' => $studentEndDateTime->format('h:i A'),
                't_date' => $teacherIstDateTime->format('Y-m-d'),
                't_start_time' => $teacherIstDateTime->format('h:i A'),
                't_end_time' => $teacherIstEndDateTime->format('h:i A'),
                'teacher_name' => $request->teacher_name,
                'class_type' => 'அறிமுக வகுப்பு',
                'lesson_category' => null,
                'status' => 'assign'
            ];

            StudeTimetable::create($dataToSave);

            $student->update([
                'status' => 'ontrial',
                'student_id' => $student->id,
                'preferred_teacher' => $request->teacher_name
            ]);
        });

        return response()->json([
            'success' => 'Trial class scheduled successfully for ' . $student->student_name,
            'status' => 'ontrial'
        ]);
    }

    public function autoSchedule(Request $request)
    {

        $response = DB::transaction(function () use ($request) {
            $student = Student::findOrFail($request->student_id);

            // ஒருவேளை வகுப்புகள் முன்பே திட்டமிடப்பட்டிருந்தால், அதைத் தடுக்கவும்
            $hasRegularClasses = StudeTimetable::where('student_id', $student->student_id)
                ->where('class_type', '!=', 'அறிமுக வகுப்பு')
                ->exists();

            if ($hasRegularClasses) {
                return response()->json(['error' => 'Regular classes are already scheduled for this student.'], 422);
            }

            // தேவையான விவரங்கள் உள்ளதா எனச் சோதிக்கவும்
            if (empty($student->duration) || empty($student->time_zone) || empty($student->class_day) || empty($student->class_time) || empty($student->preferred_teacher)) {
                return response()->json(['error' => 'Required student details (Duration, Timezone, Day, Time, Teacher) are missing.'], 422);
            }

            $classDays = $student->class_day;
            $totalWeeklyDuration = (int) $student->duration;
            $numberOfClassesPerWeek = count($classDays);

            if ($numberOfClassesPerWeek === 0) {
                return response()->json(['error' => 'No class days have been selected for this student.'], 422);
            }

            $scheduleDuration = $totalWeeklyDuration / $numberOfClassesPerWeek;

            $allowedDurations = [30, 60];
            if (!in_array($scheduleDuration, $allowedDurations)) {
                $errorMsg = "The total duration ({$totalWeeklyDuration} mins) cannot be split into standard 30 or 60-minute classes across {$numberOfClassesPerWeek} selected day(s).";
                return response()->json(['error' => $errorMsg], 422);
            }

            // கால வரம்பை 4 வாரங்கள் என நீட்டிப்பது நல்லது, அப்போதுதான் அடுத்த 2 வகுப்புகளை எளிதாகக் கண்டறிய முடியும்.
            $startDate = Carbon::now($student->time_zone)->startOfDay();
            $endDate = $startDate->copy()->addWeeks(4); // 4 வாரங்கள்
            $period = CarbonPeriod::create($startDate, $endDate);

            $scheduledCount = 0;
            $maxClassesToSchedule = 2;

            foreach ($period as $date) {

                if ($scheduledCount >= $maxClassesToSchedule) {
                    break;
                }

                $dayName = $date->format('l');

                if (in_array($dayName, $classDays)) {
                    $studentStartTime = Carbon::createFromFormat(
                        'Y-m-d h:i A',
                        $date->format('Y-m-d') . ' ' . trim($student->class_time),
                        $student->time_zone
                    );

                    if ($studentStartTime->isPast()) {
                        continue;
                    }

                    $studentEndTime = $studentStartTime->copy()->addMinutes($scheduleDuration);

                    $istStartTime = $studentStartTime->copy()->setTimezone('Asia/Kolkata');
                    $istEndTime = $studentEndTime->copy()->setTimezone('Asia/Kolkata');

                    StudeTimetable::create([
                        'student_id' => $student->student_id,
                        'date' => $studentStartTime->format('Y-m-d'),
                        'start_time' => $studentStartTime->format('h:i A'),
                        'end_time' => $studentEndTime->format('h:i A'),
                        't_date' => $istStartTime->format('Y-m-d'),
                        't_start_time' => $istStartTime->format('h:i A'),
                        't_end_time' => $istEndTime->format('h:i A'),
                        'teacher_name' => $student->preferred_teacher,
                        'status' => 'assign',
                        'lesson_category' => null,
                        'class_type' => null
                    ]);
                    $scheduledCount++;
                }
            }

            if ($scheduledCount == 0) {
                return response()->json(['error' => 'Could not find any applicable class slots in the next 4 weeks.'], 422);
            }

            return response()->json(['success' => $scheduledCount . ' classes have been scheduled successfully!']);
        });

        return $response;
    }

    public function edit(Student $student)
    {
        $countryTimezones = config('country_timezones');
        $countryWithCode = [];
        foreach ($countryTimezones as $country => $data) {
            if (isset($data['calling_code'])) {
                $countryWithCode[$country] = $data['calling_code'];
            } else {
                $countryWithCode[$country] = '';
            }
        }
        return view('admin.principal.students.edit', compact('student', 'countryWithCode', 'countryTimezones'));
    }

    public function updateStatus(Request $request, Student $student)
    {
        $request->validate([
            'status' => 'required|in:pending,ontrial,activated,deactivated',
        ]);

        $newStatus = $request->status;

        if ($newStatus === 'activated') {

            $trialClass = StudeTimetable::where('student_id', $student->student_id)
                ->where('class_type', 'அறிமுக வகுப்பு')
                ->orderBy('id', 'desc')
                ->first();

            if ($trialClass) {
                $completedStatuses = ['taken'];

                if (!in_array($trialClass->status, $completedStatuses)) {
                    return response()->json([
                        'success' => 'Please submit the report for the trial class before activating this student.',
                        'status' => 'error'
                    ]);
                }
            }
        }
        DB::transaction(function () use ($student, $newStatus) {

            // மாணவரின் பழைய எண் ஐடியை (34) ஒரு மாறியில் (variable) சேமிக்கவும்.
            // இது மிக முக்கியம், ஏனெனில் $student->student_id அடுத்த வரியில் மாறப்போகிறது.
            $oldNumericId = $student->student_id;

            $student->status = $newStatus;

            if ($newStatus === 'activated') {
                $student->activated_at = now();
                $student->deactivated_at = null;

                // ஏற்கெனவே மாணவருக்கு 'WTA-' ஐடி இல்லை என்பதை உறுதிப்படுத்திக் கொள்ளவும்
                if (strpos($student->student_id, 'WTA-') !== 0) {
                    $lastNumber = Student::where('student_id', 'like', 'WTA-%')
                        ->selectRaw("MAX(CAST(SUBSTRING(student_id, 5) AS UNSIGNED)) as max_number")
                        ->value('max_number');

                    $nextNumber = $lastNumber ? $lastNumber + 1 : 1;

                    // இப்போது students டேபிளில் student_id என்பது 'WTA-...' என மாறும்.
                    $student->student_id = 'WTA-' . str_pad($nextNumber, 5, '0', STR_PAD_LEFT);
                }
            } elseif ($newStatus === 'deactivated') {
                $student->deactivated_at = now();
            }

            $student->save();

            if ($newStatus === 'activated') {

                // இப்போது stude_timetable-ல் பழைய எண் ஐடியை ($oldNumericId, அதாவது '34') கொண்டு பதிவைத் தேடவும்.
                StudeTimetable::where('student_id', $oldNumericId)
                    ->where('class_type', 'அறிமுக வகுப்பு')
                    // அதை புதிய 'WTA-...' ஐடிக்கு ($student->student_id) புதுப்பிக்கவும்.
                    ->update(['student_id' => $student->student_id]);
            }
        });
        $message = match ($newStatus) {
            'activated' => $student->student_name . ' Student Activated!',
            'deactivated' => $student->student_name . ' Student Deactivated!',
            'pending' => $student->student_name . ' Student Marked as Pending!',
        };

        return response()->json([
            'success' => $message,
            'status' => $newStatus
        ]);
    }

    public function show(Student $student)
    {
        return response()->json($student);
    }

    public function update(Request $request, Student $student)
    {
        $validatedData = $request->validate([
            'student_name' => 'required|string|max:255',
            'tamil_name' => 'required|string|max:255',
            'student_age' => 'required|integer|min:1|max:120',
            'activated_at' => 'required|date_format:d-m-Y',
            'account_name' => 'required|string|max:255',
            'parent_name' => 'required|string|max:255',
            'mother_name' => 'nullable|string|max:255',
            'mobile_number' => 'required|string|max:20',
            'alter_mobile' => 'nullable|string|max:20',
            'ms_teams_email' => 'nullable|email|max:255',
            'email' => 'required|email|max:255',
            'alter_email' => 'nullable|email|max:255',
            'class_day' => 'required|array|min:1',
            'class_day.*' => 'string|in:Monday,Tuesday,Wednesday,Thursday,Friday,Saturday,Sunday',
            'class_time' => 'required|string|max:100',
            'country' => 'required|string|max:100',
            'time_zone' => 'required|string|max:100',
            'timezone_abbr' => 'required|string|max:10',
            'duration' => 'required|string|max:50',
            'gender' => 'required|in:Male,Female',
            'is_sobl' => 'required|string',
            'other_course' => 'nullable|string|max:255',
            'special_request' => 'nullable|string|max:1000',
            'addr1' => 'nullable|string|max:500',
            'addr2' => 'nullable|string|max:500',
            'addr3' => 'nullable|string|max:500',
            'city' => 'nullable|string|max:100',
            'state' => 'nullable|string|max:100',
            'zipcode' => 'nullable|string|max:20',
            't_remark' => 'nullable|string|max:1000',
            'p_remark' => 'nullable|string|max:1000',
            'hw_link' => 'required|url|max:255',
            'currency_format' => 'required|string|max:10',
            'class_type' => 'required|string|max:255',
            'stud_type' => 'required|string|max:255',
            'actual_amt' => 'required|numeric|min:0',
            'preferred_teacher' => 'nullable|string|max:255',
        ], [
            'class_day.required' => 'Please select at least one class day.',
        ]);


        $oldClassDays = (array) $student->class_day;
        $newClassDays = (array) $request->class_day;
        sort($oldClassDays);
        sort($newClassDays);
        $scheduleIsDirty =
            $student->duration != $request->duration ||
            $student->class_time != $request->class_time ||
            $student->time_zone != $request->time_zone ||
            $oldClassDays !== $newClassDays;
        try {
            DB::transaction(function () use ($request, $student, $validatedData, $scheduleIsDirty) {
                $validatedData['activated_at'] = Carbon::createFromFormat('d-m-Y', $request->activated_at)->format('Y-m-d');
                $student->update($validatedData);
                ParentModel::updateOrCreate(
                    ['student_id' => $student->student_id],
                    [
                        'student_name' => $student->student_name,
                        'account_name' => $request->account_name,
                        'parent_name' => $request->parent_name,
                        'mobile_number' => $request->mobile_number,
                        'alter_mobile' => $request->alter_mobile,
                        'email' => $request->email,
                        'alter_email' => $request->alter_email,
                        'ms_teams_email' => $request->ms_teams_email,
                        'country' => $request->country,
                    ]
                );
                if ($scheduleIsDirty) {
                    // Fetch all timetable records with 'assign' status for the student
                    $timetablesToDelete = StudeTimetable::where('student_id', $student->student_id)
                        ->where('status', 'assign')
                        ->where('class_type', '!=', 'மாற்று வகுப்பு')
                        ->get();

                    // Iterate through each timetable record to delete its related books and then the timetable itself
                    foreach ($timetablesToDelete as $timetable) {
                        // Delete related TimetableBook records
                        $timetable->samacheer()->delete();
                        $timetable->stage()->delete();
                        $timetable->book()->delete();
                        $timetable->sobl()->delete();

                        // Now, delete the StudeTimetable record
                        $timetable->delete();
                    }

                    $lastTakenClass = StudeTimetable::where('student_id', $student->student_id)
                        ->where('status', 'taken')
                        ->orderBy('date', 'desc')
                        ->first();

                    $lastTakenClass
                        ? Carbon::parse($lastTakenClass->date, $student->time_zone)->addDay()
                        : Carbon::now($student->time_zone);
                    $this->rescheduleStudentClasses($student);
                }
            });
        } catch (Exception $e) {

            return redirect()->back()
                ->withInput()
                ->with('error', $e->getMessage());
        }

        $successMessage = 'Student Details Updated Successfully!';

        if ($scheduleIsDirty) {
            $successMessage = 'Student Details Updated and Upcoming 2 Classes have been scheduled successfully!';
        }

        session([
            'student_activated_current_page' => request()->input('page', session('student_activated_current_page', 1)),
            'student_activated_updated_record_id' => $student->id
        ]);

        return redirect()->route('students.activated', ['page' => session('student_activated_current_page')])
            ->with('success', $successMessage);
    }

    // private function scheduleClassesForStudent(Student $student, Carbon $startDate)
    // {
    //     $classDays = $student->class_day;
    //     $totalWeeklyDuration = (int) $student->duration;
    //     $numberOfClassesPerWeek = count($classDays);

    //     if ($numberOfClassesPerWeek === 0) return;

    //     $scheduleDuration = $totalWeeklyDuration / $numberOfClassesPerWeek;
    //     $allowedDurations = [30, 60];
    //     if (!in_array($scheduleDuration, $allowedDurations)) {
    //         $errorMsg = "Schedule could not be updated. The total duration ({$totalWeeklyDuration} mins) is incompatible with the {$numberOfClassesPerWeek} selected day(s).";
    //         throw new Exception($errorMsg);
    //     }

    //     $endDate = $startDate->copy()->addWeeks(4);
    //     $period = CarbonPeriod::create($startDate, $endDate);

    //     $scheduledCount = 0;
    //     $maxClassesToSchedule = 2;

    //     foreach ($period as $date) {
    //         if ($scheduledCount >= $maxClassesToSchedule) break;

    //         $dayName = $date->format('l');

    //         if (in_array($dayName, $classDays)) {
    //             $studentStartTime = Carbon::createFromFormat('Y-m-d h:i A', $date->format('Y-m-d') . ' ' . trim($student->class_time), $student->time_zone);

    //             if ($studentStartTime->isPast()) continue;

    //             $studentEndTime = $studentStartTime->copy()->addMinutes($scheduleDuration);
    //             $istStartTime = $studentStartTime->copy()->setTimezone('Asia/Kolkata');
    //             $istEndTime = $studentEndTime->copy()->setTimezone('Asia/Kolkata');

    //             StudeTimetable::create([
    //                 'student_id' => $student->student_id,
    //                 'date' => $studentStartTime->format('Y-m-d'),
    //                 'start_time' => $studentStartTime->format('h:i A'),
    //                 'end_time' => $studentEndTime->format('h:i A'),
    //                 't_date' => $istStartTime->format('Y-m-d'),
    //                 't_start_time' => $istStartTime->format('h:i A'),
    //                 't_end_time' => $istEndTime->format('h:i A'),
    //                 'teacher_name' => $student->preferred_teacher,
    //                 'status' => 'assign',
    //                 'class_type' => null
    //             ]);
    //             $scheduledCount++;
    //         }
    //     }
    // }


    public function getFeeAmount(Request $request)
    {
        $validated = $request->validate([
            'class_type' => 'required|string',
            'stud_type' => 'required|string',
            'duration' => 'required|string',
            'currency_format' => 'required|string',
        ]);

        $fee = FeesStructure::where('class_type', $validated['class_type'])
            ->where('stud_type', $validated['stud_type'])
            ->where('duration', $validated['duration'])
            ->first();

        if (!$fee) {
            return response()->json(['amount' => null]);
        }

        $currency = $validated['currency_format'];

        if ($currency === '₹-INR') {
            $amount = $fee->m_inr;
        } elseif ($currency === '$-USD') {
            $amount = $fee->m_usd;
        } else {
            // You can handle other currencies like SGD here if needed
            $amount = null;
        }

        return response()->json(['amount' => $amount]);
    }


    // Show the assign form
    public function showAssignTeacher()
    {
        $students = Student::whereIn('status', ['activated', 'ontrial'])->get();
        //  dd($students);
        $teachers = Admin::where('role', 'teacher')->get();

        return view('admin.principal.students.assign-teacher', compact('students', 'teachers'));
    }


    public function assignTeacher(Request $request)
    {
        $request->validate([
            'student_id' => 'required|exists:students,student_id',
            'preferred_teacher' => 'required|string|max:255',
            'substitute_teacher' => 'required|string|max:255',
        ]);

        // Fetch by student_id, not primary key
        $student = Student::where('student_id', $request->student_id);

        $student->update([
            'preferred_teacher' => $request->preferred_teacher,
            'substitute_teacher' => $request->substitute_teacher,
        ]);

        return redirect()->route('students.showAssignTeacher')->with('success', 'Teachers assigned successfully!');
    }

    public function uploadProfilePicture(Request $request, Student $student)
    {
        $validator = Validator::make($request->all(), [
            'profile_picture' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048', // Max 2MB
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'Validation failed.',
                'errors' => $validator->errors()
            ], 422); // Unprocessable Entity
        }

        // 2. Handle the file upload
        if ($request->hasFile('profile_picture')) {
            $file = $request->file('profile_picture');

            // Optional: Delete the old picture to save space
            if ($student->profile_picture && Storage::disk('public')->exists($student->profile_picture)) {
                Storage::disk('public')->delete($student->profile_picture);
            }

            // Store the new picture in `storage/app/public/profile_pictures`
            // Make sure you've run `php artisan storage:link`
            $path = $file->store('profile_pictures', 'public');

            // 3. Update the student record in the database
            $student->profile_picture = $path; // Store the relative path
            $student->save();

            // 4. Return a successful response with the new image URL
            return response()->json([
                'message' => 'Profile picture uploaded successfully!',
                'profile_picture_url' => Storage::url($path) // Get the publicly accessible URL
            ], 200);
        }

        return response()->json(['message' => 'No file was uploaded.'], 400);
    }

    public function destroy(Student $student)
    {
        $student->delete();

        $message = $student->student_name . ' Student Deleted!';

        return response()->json([
            'success' => $message,
            'status' => 'delete'
        ]);
    }

    public function submitLongLeave(Request $request, Student $student)
    {
        $request->validate([
            'leave_date' => 'required|date',
            'reason' => 'required|string|max:1000',
        ]);

        DB::transaction(function () use ($request, $student) {
            $leaveDate = Carbon::parse($request->leave_date)->format('Y-m-d');

            $timetablesToDelete = StudeTimetable::where('student_id', $student->student_id)
                ->where('t_date', '>=', $leaveDate)
                ->where('status', 'assign')
                ->get();

            foreach ($timetablesToDelete as $timetable) {
                $timetable->samacheer()->delete();
                $timetable->stage()->delete();
                $timetable->book()->delete();
                $timetable->sobl()->delete();
                $timetable->delete();
            }

            $student->update([
                'status' => 'longleave',
                'long_leave_date' => $leaveDate,
                'long_leave_reason' => $request->reason
            ]);
        });

        return redirect()->back()->with('success', 'Student marked as Long Leave and future classes removed.');
    }

    public function longLeaveList(Request $request)
    {
        $perPage = 10;
        $students = Student::where('status', 'longleave')->orderBy('id', 'desc')->paginate($perPage);
        return view('admin.principal.students.longleave', compact('students'));
    }

    public function rejoinStudent(Request $request, Student $student)
    {
        $request->validate([
            'rejoin_date' => 'required|date',
        ]);

        try {
            DB::transaction(function () use ($request, $student) {

                $rejoinDate = Carbon::parse($request->rejoin_date);
                $studentZoneRejoinDate = $rejoinDate->copy()->setTimezone($student->time_zone);

                $student->update([
                    'status' => 'activated',
                    'long_leave_date' => null,
                    'long_leave_reason' => null
                ]);

                $this->scheduleClassesForStudent($student, $studentZoneRejoinDate, 2);
            });

            return redirect()->route('students.activated')->with('success', 'Student Rejoined and Classes Scheduled!');
        } catch (Exception $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }
}
