<?php

namespace App\Http\Controllers\Admin;

use App\Models\Admin\SchoolDtl;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use App\Http\Controllers\Controller;


class SchoolDtlController extends Controller
{
    public function index(Request $request)
    {
        $perPage = session('school_entries', 10);
        $selectedSchoolName = session('school_name', '');
        $currentPage = $request->input('page', session('school_current_page', 1));

        $uniqueSchoolName = SchoolDtl::select('school_name')->distinct()->pluck('school_name');

        $query = SchoolDtl::orderBy('id', 'desc');
        if (!empty($selectedSchoolName)) {
            $query->where('school_name', $selectedSchoolName);
        }
        $schools = $query->paginate($perPage);

        // If the current page is empty after a change, redirect to the last available page
        if ($schools->isEmpty() && $currentPage > 1) {
            $lastPage = $schools->lastPage();
            return redirect()->route('schools.index', ['page' => $lastPage]);
        }



        // Store the current page in the session
        session(['school_current_page' => $schools->currentPage()]);

        return view('admin.site_admin.schools.index', compact('schools', 'perPage', 'uniqueSchoolName', 'selectedSchoolName'));
    }

    public function filter(Request $request)
    {
        session([
            'school_entries' => $request->entries,
            'school_name' => $request->school_name,
        ]);

        return response()->json(['success' => true]);
    }

    public function create()
    {
        return view('admin.site_admin.schools.create');
    }

    public function store(Request $request)
    {
        // Validate the request
        $request->validate([
            'short_name' => 'required|string|max:255',
            'school_name' => 'required|string|max:255',
            'address' => 'required|string|max:500',
            'phone_no' => 'required|string|regex:/^\+?[1-9]\d{1,14}$/',
            'email' => 'required|string|email|max:255|unique:school_details,email',
            'alter_email' => 'required|string|email|max:255|unique:school_details,alter_email',
            'about' => 'required|string|max:1000',
            'logo' => 'required|image|mimes:jpeg,jpg,png,webp|max:10240|dimensions:width=100,height=100',
        ]);

        // Store the logo image
        $logoPath = time() . uniqid() . "." . $request->logo->extension();
        $request->logo->move(public_path('logo'), $logoPath);

        // Create the new school
        SchoolDtl::create([
            'school_name' => $request->school_name,
            'short_name' => $request->short_name,
            'address' => $request->address,
            'phone_no' => $request->phone_no,
            'email' => $request->email,
            'alter_email' => $request->alter_email,
            'about' => $request->about,
            'logo' => 'logo/' . $logoPath,
            'status' => $request->status,
        ]);

        return redirect()->route('schools.index')->with('success', 'School Details Added Successfully!');
    }

    public function edit(SchoolDtl $school)
    {
        return view('admin.site_admin.schools.edit', compact('school'));
    }

    public function update(Request $request, SchoolDtl $school)
    {
        $request->validate([
            'short_name' => 'required|string|max:255',
            'school_name' => 'required|string|max:255',
            'address' => 'required|string|max:500',
            'phone_no' => 'required|string|regex:/^\+?[1-9]\d{1,14}$/',
            'email' => [
                'required',
                'string',
                'email',
                'max:255',
                Rule::unique('school_details', 'email')->ignore($school->id)
            ],
            'alter_email' => [
                'required',
                'string',
                'email',
                'max:255',
                Rule::unique('school_details', 'alter_email')->ignore($school->id)
            ],
            'about' => 'required|string|max:1000',
            'logo' => 'nullable|image|mimes:jpeg,jpg,png,webp|max:10240|dimensions:width=100,height=100',
        ]);

        // Handle image upload only if provided
        if ($request->hasFile('logo')) {
            $logo = $request->file('logo');
            $logoName = time() . uniqid() . "." . $logo->extension();
            $logo->move(public_path('logo'), $logoName);

            // Delete old logo (if exists)
            if ($school->logo) {
                $oldImagePath = public_path($school->logo);
                if (file_exists($oldImagePath)) {
                    unlink($oldImagePath);
                }
            }
            $school->logo = 'logo/' . $logoName;
        }

        // Update fields
        $school->update([
            'school_name' => $request->school_name,
            'short_name' => $request->short_name,
            'address' => $request->address,
            'phone_no' => $request->phone_no,
            'email' => $request->email,
            'alter_email' => $request->alter_email,
            'about' => $request->about,
            'logo' => $school->logo,
            'status' => $request->status,
        ]);

        // Store the updated record ID and current page in the session
        session([
            'school_current_page' => request()->input('page', session('school_current_page', 1)),
            'school_updated_record_id' => $school->id
        ]);

        return redirect()->route('schools.index', ['page' => session('school_current_page')])
            ->with('success', 'School Details Updated Successfully!');
    }

    public function show(SchoolDtl $school)
    {
        return response()->json($school);
    }

    public function updateStatus(Request $request)
    {

        $school = SchoolDtl::find($request->id);
        $school->status = $request->status;
        $school->save();

        $status = $request->status;
        $message = match ($status) {
            'active' => 'School Details Activated!',
            'inactive' => 'School Details Deactivated!',
        };

        return response()->json([
            'success' => $message,
            'status' => $status
        ]);
    }

    public function destroy(SchoolDtl $school)
    {
        $school->delete();

        $message = 'School Details Deleted!';

        return response()->json([
            'success' => $message,
            'status' => 'delete'
        ]);
    }
}
