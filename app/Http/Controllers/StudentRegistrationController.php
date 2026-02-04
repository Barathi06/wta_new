<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Helpers\CountryHelper;
use App\Http\Controllers\Controller;
use App\Models\Admin\Student\Student;

class StudentRegistrationController extends Controller
{
   public function showForm()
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

    // இங்கே countryTimezones என்ற variable சரியாக அனுப்பப்படுகிறது.
    return view('student_registration', compact('countryWithCode', 'countryTimezones'));
}




    public function submitForm(Request $request)
    {
        $request->validate([
            'student_name' => 'required|string|max:255',
            'student_age' => 'required|integer',
            'parent_name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'has_ms_teams_account' => 'required|boolean',
            'ms_teams_email' => 'required_if:has_ms_teams_account,1|email|nullable',
            'whatsapp_number' => 'required|string|max:20',
            'mobile_number' => 'required|string|max:20',
            'country' => 'required|string|max:255',
            'time_zone' => 'required|string|max:255',
            'timezone_abbr' => 'required|string|max:255',
            'class_day' => 'required|string|max:255',
            'class_time' => 'required|string|max:255',
        ]);

        Student::create([
            'student_name' => $request->student_name,
            'student_age' => $request->student_age,
            'parent_name' => $request->parent_name,
            'email' => $request->email,
            'has_ms_teams_account' => $request->has_ms_teams_account,
            'ms_teams_email' => $request->ms_teams_email,
            'whatsapp_number' => $request->whatsapp_number,
            'mobile_number' => $request->mobile_number,
            'country' => $request->country,
            'time_zone' => $request->time_zone,
            'timezone_abbr' => $request->timezone_abbr,
            'class_day' => $request->class_day,
            'class_time' => $request->class_time,
        ]);

        return redirect()->back()->with('success', 'Registration successful!');
    }
}
