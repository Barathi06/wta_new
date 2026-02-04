<?php

namespace App\Http\Controllers\Admin;

use Carbon\Carbon;
use App\Models\Admin;
use Illuminate\Http\Request;
use App\Mail\SendUserPassword;
use Illuminate\Validation\Rule;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;


class AdminController extends Controller
{
    public function index(Request $request)
    {
        $perPage = session('user_entries', 10);
        $selectedStaffName = session('user_name', '');
        $selectedRole = session('users_role', '');
        $currentPage = $request->input('page', session('user_current_page', 1));

        $uniqueStaffName = Admin::select('name')->distinct()->pluck('name');
        $uniqueRole = Admin::select('role')->distinct()->pluck('role');

        $query = Admin::orderBy('id', 'desc');
        if (!empty($selectedStaffName)) {
            $query->where('name', $selectedStaffName);
        }
        if (!empty($selectedRole)) {
            $query->where('role', $selectedRole);
        }

        $users = $query->paginate($perPage);

        // If the current page is empty after a change, redirect to the last available page
        if ($users->isEmpty() && $currentPage > 1) {
            $lastPage = $users->lastPage();
            return redirect()->route('users.index', ['page' => $lastPage]);
        }

       

        // Store the current page in the session
        session(['user_current_page' => $users->currentPage()]);

        return view('admin.site_admin.users.index', compact('users', 'perPage', 'uniqueStaffName', 'uniqueRole', 'selectedRole', 'selectedStaffName'));
    }

    public function filter(Request $request)
    {
        session([
            'user_entries' => $request->entries,
            'user_name' => $request->name,
            'users_role' => $request->role,
        ]);

        return response()->json(['success' => true]);
    }

    public function create()
    {
        return view('admin.site_admin.users.create');
    }

    public function store(Request $request)
    {
        // Validate the request
        $request->validate([
            'name' => 'required|string|max:255',
            'dob' => 'required|date_format:d-m-Y',
            'email' => 'required|string|email|max:255|unique:admins,email',
            'address' => 'required|string|max:500',
            'gender' => 'required|string|max:255',
            'education' => 'required|string|max:255',
            'degree' => 'required|string|max:255',
            'role' => 'required|string',
            'phone_no' => 'required|string|regex:/^\+?[1-9]\d{1,14}$/',
            'teams_id' => 'required|string|max:255|unique:admins,teams_id',
            'about' => 'required|string|max:1000',
            'profile' => 'required|image|mimes:jpeg,jpg,png,webp|max:10240|dimensions:width=110,height=110',
        ]);

        // Format the DOB
        $dob = Carbon::createFromFormat('d-m-Y', $request->dob)->format('Y-m-d');

        // Generate a random password
        $password = rand(100000, 999999);  // You can adjust the password length/complexity as needed
        $hashedPassword = Hash::make($password);

        // Store the profile image
        $profilePath = time() . uniqid() . "." . $request->profile->extension();
        $request->profile->move(public_path('profile'), $profilePath);

        // Create the new user
        Admin::create([
            'name' => $request->name,
            'dob' => $dob,
            'email' => $request->email,
            'gender' => $request->gender,
            'address' => $request->address,
            'education' => $request->education,
            'degree' => $request->degree,
            'role' => $request->role,
            'phone_no' => $request->phone_no,
            'teams_id' => $request->teams_id,
            'about' => $request->about,
            'profile' => 'profile/' . $profilePath,
            'status' => $request->status,
            'password' => $hashedPassword,
        ]);

        // Send an email to your email address with the generated password
        Mail::to($request->email)->send(new SendUserPassword($password));

        return redirect()->route('users.index')->with('success', 'User Added Successfully!');
    }

    public function edit(Admin $user)
    {
        return view('admin.site_admin.users.edit', compact('user'));
    }

    public function update(Request $request, Admin $user)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'dob' => 'required|date_format:d-m-Y',
            'email' => [
                'required',
                'string',
                'email',
                'max:255',
                Rule::unique('admins', 'email')->ignore($user->id)
            ],
            'address' => 'required|string|max:500',
            'gender' => 'required|string|max:255',
            'education' => 'required|string|max:255',
            'degree' => 'required|string|max:255',
            'role' => 'required|string',
            'phone_no' => 'required|string|regex:/^\+?[1-9]\d{1,14}$/',
            'teams_id' => [
                'required',
                'string',
                'max:255',
                Rule::unique('admins', 'teams_id')->ignore($user->id)
            ],
            'about' => 'required|string|max:1000',
            'profile' => 'nullable|image|mimes:jpeg,jpg,png,webp|max:10240|dimensions:width=110,height=110',
        ]);

        // Handle image upload only if provided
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


        $dob = Carbon::createFromFormat('d-m-Y', $request->dob)->format('Y-m-d');

        // Update fields
        $user->update([
            'name' => $request->name,
            'dob' => $dob,
            'email' => $request->email,
            'gender' => $request->gender,
            'address' => $request->address,
            'education' => $request->education,
            'degree' => $request->degree,
            'role' => $request->role,
            'phone_no' => $request->phone_no,
            'teams_id' => $request->teams_id,
            'about' => $request->about,
            'profile' => $user->profile,
            'status' => $request->status,
        ]);

        // Store the updated record ID and current page in the session
        session([
            'user_current_page' => request()->input('page', session('user_current_page', 1)),
            'user_updated_record_id' => $user->id
        ]);

        return redirect()->route('users.index', ['page' => session('user_current_page')])
            ->with('success', 'User Updated Successfully!');
    }

    public function show(Admin $user)
    {
        return response()->json($user);
    }

    public function updateStatus(Request $request)
    {

        $user = Admin::find($request->id);
        $user->status = $request->status;
        $user->save();

        $status = $request->status;
        $message = match ($status) {
            'active' => 'User Activated!',
            'inactive' => 'User Deactivated!',
        };

        return response()->json([
            'success' => $message,
            'status' => $status
        ]);
    }

    public function destroy(Admin $user)
    {
        $user->delete();

        $message = 'User Deleted!';

        return response()->json([
            'success' => $message,
            'status' => 'delete'
        ]);
    }
}
