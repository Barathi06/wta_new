<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Student; // Make sure you have a Student model

class DashboardController extends Controller
{
    /**
     * Display the appropriate dashboard for the authenticated user.
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {
        // Check which guard is currently active (student or parent)
        if (Auth::guard('student')->check()) {
            // If a student is logged in, get their data
            $student = Auth::guard('student')->user();
        } 
        elseif (Auth::guard('parent')->check()) {
            // If a parent is logged in, get their child's data.
            // This assumes you have a relationship set up.
            // For example, a 'student' relationship on the Parent model.
            $parent = Auth::guard('parent')->user();
            
            // Let's assume a parent has one student for this example
            // You might need to adjust this logic based on your database structure
            // e.g., $parent->students()->first() if a parent can have multiple children.
            $student = $parent->student; 
        } 
        else {
            // Failsafe in case no recognized user is logged in, though middleware should prevent this.
            // You can redirect them to a login page.
            // return redirect()->route('login'); // Adjust route as needed
        }

        // If for some reason we couldn't find a student (e.g., parent with no linked child)
        if (!$student) {
            // You can abort with an error or redirect with a message
            abort(404, 'Student data not found for this user.');
        }
        
        // Pass the student data to the dashboard view
        return view('dashboard', ['student' => $student]);
    }
}