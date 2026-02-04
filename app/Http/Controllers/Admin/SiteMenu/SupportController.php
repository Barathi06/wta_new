<?php

namespace App\Http\Controllers\Admin\SiteMenu;


use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Models\Admin\SiteMenu\Support;

class SupportController extends Controller
{
    public function create()
    {
        return view('student-portal.support');
    }

    public function store(Request $request)
    {
        $request->validate([
            'category' => 'required|string',
            'message' => 'required|string',
        ]);

        $studentId = null;
        $parentId = null;
        $senderType = '';
        $senderName = '';

        if (Auth::guard('student')->check()) {
            $user = Auth::guard('student')->user();
            $studentId = $user->id;
            $senderType = 'student';
            $senderName = $user->student_name;
        } elseif (Auth::guard('parent')->check()) {
            $user = Auth::guard('parent')->user();
            $parentId = $user->id;
            $studentId = $user->student_id; 
            $senderType = 'parent';
            $senderName = $user->parent_name;
        } else {
            return redirect()->route('login')->with('error', 'Please login to continue');
        }

        Support::create([
            'student_id' => $studentId,
            'parent_id' => $parentId,
            'sender_type' => $senderType,
            'sender_name' => $senderName,
            'category' => $request->category,
            'message' => $request->message,
            'status' => 'open'
        ]);

        return redirect()->back()->with('success', 'Your query has been submitted successfully!');
    }
}