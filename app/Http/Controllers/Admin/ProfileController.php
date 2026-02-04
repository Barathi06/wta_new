<?php

namespace App\Http\Controllers\Admin;

use App\Models\Admin;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Hash;

class ProfileController extends Controller
{
    public function index(Request $request)
    {
        $adminId = auth('admin')->id();
        $user = Admin::find($adminId);

        if (
            Gate::allows('isCurriculumAdmin') ||
            Gate::allows('isSiteAdmin') ||
            Gate::allows('isPrincipal') ||
            Gate::allows('isTeacher') ||
            Gate::allows('isHod')
        ) {
            return view('admin.profile', compact('user'));
        }

        abort(403, 'Unauthorized action.');
    }



    public function updatePassword(Request $request, Admin $user)
    {
        $request->validate([
            'current_password' => 'required',
            'new_password' => 'required|confirmed',
        ]);

        if (!Hash::check($request->current_password, Auth::user()->password)) {
            return back()
                ->withErrors(['current_password' => 'Current password is incorrect.'])
                ->withInput()
                ->with('show_password_modal', true);
        }

        if (Auth::id() !== $user->id) {
            abort(403); // Forbidden
        }

        $user->password = Hash::make($request->new_password);
        $user->save();

        return back()->with('success', 'Password updated successfully!');
    }

    public function updateImage(Request $request, Admin $user)
    {
        
        $request->validate([
            'profile' => 'required|image|mimes:jpeg,jpg,png,webp|max:10240',
        ]);

        if ($request->hasFile('profile')) {
            $profile = $request->file('profile');
            $profileName = time() . uniqid() . "." . $profile->extension();
            $profile->move(public_path('profile'), $profileName);

            // Delete old profile (if exists)
            if ($user->profile) {
                $oldImagePath = public_path($user->profile);
                if (file_exists($oldImagePath)) {
                    unlink($oldImagePath);
                }
            }
            $user->profile = 'profile/' . $profileName;
        }

        $user->update([
            'profile' => $user->profile,
        ]);

        return back()->with('success', 'Profile image updated successfully!');
    }
}
