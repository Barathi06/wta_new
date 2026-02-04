<?php

namespace App\Http\Controllers\Admin\SiteMenu;

use Carbon\Carbon;
use Illuminate\Http\Request;
use App\Helpers\CountryHelper;
use App\Http\Controllers\Controller;
use App\Models\Admin\SiteMenu\Testimonial;

class TestimonialController extends Controller
{
    public function index(Request $request)
    {
        $perPage = session('testimonial_entries', 10);
        $selectedname = session('testimonial_name', '');
        $selectedstudentName = session('testimonial_studentName', '');
        $selectedcountry = session('testimonial_country', '');
        $status = session('testimonial_status', 'all');
        $currentPage = $request->input('page', session('testimonial_current_page', 1));

        $uniquename = Testimonial::select('name')->distinct()->pluck('name');
        $uniquestudentName = Testimonial::select('student_name')->distinct()->pluck('student_name');
        $uniquecountry = CountryHelper::getCountries();

        $query = Testimonial::orderBy('order', 'asc');

        if (!empty($selectedname)) {
            $query->where('name', $selectedname);
        }
        if (!empty($selectedstudentName)) {
            $query->where('student_name', $selectedstudentName);
        }
        if (!empty($selectedcountry)) {
            $query->where('country', $selectedcountry);
        }
        if ($status && $status !== 'all') {
            $query->where('status', $status);
        }

        $testimonials = $query->paginate($perPage);

        if ($testimonials->isEmpty() && $currentPage > 1) {
            $lastPage = $testimonials->lastPage();
            return redirect()->route('testimonials.index', ['page' => $lastPage]);
        }

        session(['testimonial_current_page' => $testimonials->currentPage()]);

        $countQuery = Testimonial::query();
        if (!empty($selectedname)) {
            $countQuery->where('name', $selectedname);
        }
        if (!empty($selectedstudentName)) {
            $countQuery->where('student_name', $selectedstudentName);
        }
        if (!empty($selectedcountry)) {
            $countQuery->where('country', $selectedcountry);
        }

        $counts = [
            'all' => (clone $countQuery)->count(),
            'pending' => (clone $countQuery)->where('status', 'pending')->count(),
            'approved' => (clone $countQuery)->where('status', 'approved')->count(),
            'disapproved' => (clone $countQuery)->where('status', 'disapproved')->count(),
            'delete_requested' => (clone $countQuery)->where('status', 'delete_requested')->count(),
        ];

        return view('admin.curriculum_admin.site_menus.testimonials.index', compact('testimonials', 'perPage', 'uniquename', 'uniquestudentName', 'uniquecountry', 'selectedname', 'selectedstudentName', 'selectedcountry', 'counts'));
    }

    public function filter(Request $request)
    {
        session([
            'testimonial_entries' => $request->entries,
            'testimonial_name' => $request->name,
            'testimonial_studentName' => $request->studentName,
            'testimonial_country' => $request->country,
            'testimonial_status' => $request->status,
        ]);

        return response()->json(['success' => true]);
    }

    public function reorder(Request $request)
    {
        $selectedName = $request->get('student_name');
        $selectedCountry = $request->get('country');

        $query = Testimonial::where('status', 'approved')->orderBy('order', 'asc');

        if (!empty($selectedName)) {
            $query->where('student_name', $selectedName);
        }

        if (!empty($selectedCountry)) {
            $query->where('country', $selectedCountry);
        }

        $testimonials = $query->get();

        if ($request->ajax()) {
            return response()->json($testimonials);
        }

        $uniqueNames = Testimonial::where('status', 'approved')->select('student_name')->distinct()->pluck('student_name');
        $uniqueCountries = Testimonial::where('status', 'approved')->select('country')->distinct()->pluck('country');

        return view('admin.curriculum_admin.site_menus.testimonials.reorder', compact('testimonials', 'uniqueNames', 'uniqueCountries'));
    }

    public function saveOrder(Request $request)
    {
        $request->validate([
            'order' => 'required|array',
        ]);

        foreach ($request->order as $item) {
            Testimonial::where('id', $item['id'])->update(['order' => $item['position']]);
        }

        return response()->json(['success' => true]);
    }

    public function requestDelete(Request $request, Testimonial $testimonial)
    {
        $request->validate(['reason' => 'required|string|max:1000']);

        $testimonial->status = 'delete_requested';
        $testimonial->delete_reason = $request->reason;
        $testimonial->save();

        return response()->json(['success' => 'Delete request submitted successfully.']);
    }


    public function create()
    {
        $uniquecountry = CountryHelper::getCountries();
        return view('admin.curriculum_admin.site_menus.testimonials.create', compact('uniquecountry'));
    }

    public function store(Request $request)
    {

        $request->validate([
            'name' => 'required|max:255',
            'student_name' => 'required|max:255',
            'country' => 'required|max:255',
            'contents' => 'required',
            'profile' => 'required|mimes:webp,png,jpeg,jpg|max:10000|dimensions:width=110,height=110',
            'image_content' => 'required|mimes:webp,png,jpeg,jpg|max:10000|dimensions:width=400,height=300',
            'date' => 'required|date_format:d-m-Y',
        ]);

        $date = Carbon::createFromFormat('d-m-Y', $request->date)->format('Y-m-d');

        $profilePath = time() . uniqid() . "." . $request->profile->extension();
        $request->profile->move(public_path('testimonials/profile'), $profilePath);

        $contentPath = time() . uniqid() . "." . $request->image_content->extension();
        $request->image_content->move(public_path('testimonials/content'), $contentPath);

        Testimonial::create([
            'name' => $request->name,
            'student_name' => $request->student_name,
            'country' => $request->country,
            'contents' => $request->contents,
            'date' => $date,
            'profile' => 'testimonials/profile/' . $profilePath,
            'image_content' => 'testimonials/content/' . $contentPath,
            'status' => $request->status,

        ]);

        return redirect()->route('testimonials.index')->with('success', 'Testimonial Added Successfully!');
    }

    public function edit(Testimonial $testimonial)
    {
        $uniquecountry = CountryHelper::getCountries();
        return view('admin.curriculum_admin.site_menus.testimonials.edit', compact('testimonial', 'uniquecountry'));
    }

    public function update(Request $request, Testimonial $testimonial)
    {
        $request->validate([
            'name' => 'required|max:255',
            'student_name' => 'required|max:255',
            'country' => 'required|max:255',
            'contents' => 'required',
            'profile' => 'nullable|mimes:webp,png,jpeg,jpg|max:10000|dimensions:width=110,height=110',
            'image_content' => 'nullable|mimes:webp,png,jpeg,jpg|max:10000|dimensions:width=400,height=300',
            'date' => 'required|date_format:d-m-Y',
        ]);

        // Handle image upload only if provided
        if ($request->hasFile('profile')) {
            $profile = $request->file('profile');
            $profileName = time() . uniqid() . "." . $profile->extension();
            $profile->move(public_path('testimonials/profile'), $profileName);

            // Delete old image (if exists)
            if ($testimonial->profile) {
                $oldImagePath = public_path($testimonial->profile);
                if (file_exists($oldImagePath)) {
                    unlink($oldImagePath);
                }
            }
            $testimonial->profile = 'testimonials/profile/' . $profileName;
        }

        // Handle image upload only if provided
        if ($request->hasFile('image_content')) {
            $image_content = $request->file('image_content');
            $imageContentName = time() . uniqid() . "." . $image_content->extension();
            $image_content->move(public_path('testimonials/content'), $imageContentName);

            // Delete old image (if exists)
            if ($testimonial->image_content) {
                $oldImagePath = public_path($testimonial->image_content);
                if (file_exists($oldImagePath)) {
                    unlink($oldImagePath);
                }
            }
            $testimonial->image_content = 'testimonials/content/' . $imageContentName;
        }

        $date = Carbon::createFromFormat('d-m-Y', $request->date)->format('Y-m-d');

        // Update fields
        $testimonial->update([
            'name' => $request->name,
            'student_name' => $request->student_name,
            'country' => $request->country,
            'contents' => $request->contents,
            'date' => $date,
            'profile' => $testimonial->profile,
            'image_content' => $testimonial->image_content,
            'status' => $request->status,
        ]);

        // Store the updated record ID and current page in the session
        session([
            'testimonial_current_page' => request()->input('page', session('testimonial_current_page', 1)),
            'testimonial_updated_record_id' => $testimonial->id
        ]);

        return redirect()->route('testimonials.index', ['page' => session('testimonial_current_page')])
            ->with('success', 'Testimonial Updated Successfully!');
    }

    public function approve(Request $request)
    {
        $activeTab = $request->query('tab', session('testimonial_approve_active_tab', 'pending'));
        session(['testimonial_approve_active_tab' => $activeTab]);

        $perPage = session('testimonial_approve_entries', 10);
        $selectedName = session('testimonial_approve_name', '');
        $selectedStudentName = session('testimonial_approve_studentName', '');
        $selectedCountry = session('testimonial_approve_country', '');

        $query = Testimonial::orderBy('order', 'asc');

        if (!empty($selectedName)) {
            $query->where('name', $selectedName);
        }
        if (!empty($selectedStudentName)) {
            $query->where('student_name', $selectedStudentName);
        }
        if (!empty($selectedCountry)) {
            $query->where('country', $selectedCountry);
        }

        $uniquename = Testimonial::select('name')->distinct()->pluck('name');
        $uniquestudentName = Testimonial::select('student_name')->distinct()->pluck('student_name');
        $uniquecountry = \App\Helpers\CountryHelper::getCountries();

        $pendingPages = (clone $query)->whereIn('status', ['pending', 'updated_pending'])->paginate($perPage, ['*'], 'pending_page')->withQueryString();
        $approvedPages = (clone $query)->where('status', 'approved')->paginate($perPage, ['*'], 'approved_page')->withQueryString();
        $disapprovedPages = (clone $query)->where('status', 'disapproved')->paginate($perPage, ['*'], 'disapproved_page')->withQueryString();
        $deleteRequestedPages = (clone $query)->where('status', 'delete_requested')->paginate($perPage, ['*'], 'delete_requested_page')->withQueryString();

        $counts = [
            'pending' => (clone $query)->whereIn('status', ['pending', 'updated_pending'])->count(),
            'approved' => (clone $query)->where('status', 'approved')->count(),
            'disapproved' => (clone $query)->where('status', 'disapproved')->count(),
            'delete_requested' => (clone $query)->where('status', 'delete_requested')->count(),
        ];

        return view('admin.site_admin.site_menus.testimonials.approve', compact(
            'pendingPages',
            'approvedPages',
            'disapprovedPages',
            'deleteRequestedPages',
            'perPage',
            'uniquename',
            'uniquestudentName',
            'uniquecountry',
            'selectedName',
            'selectedStudentName',
            'selectedCountry',
            'counts',
            'activeTab'
        ));
    }

    public function applyFilters(Request $request)
    {
        session([
            'testimonial_approve_entries' => $request->input('entries', 10),
            'testimonial_approve_name' => $request->input('name', ''),
            'testimonial_approve_studentName' => $request->input('student_name', ''),
            'testimonial_approve_country' => $request->input('country', ''),
        ]);

        return response()->json(['success' => 'Filters applied successfully.']);
    }

    public function updateStatus(Request $request, Testimonial $testimonial)
    {
        $request->validate([
            'status' => 'required|in:pending,approved,disapproved',
            'reason' => 'nullable|required_if:status,disapproved|string|max:1000',
        ]);

        $testimonial->status = $request->status;
        $testimonial->reason = ($request->status == 'disapproved') ? $request->reason : null;
        if ($testimonial->status == 'approved') {
            $testimonial->delete_reason = null;
        }
        $testimonial->save();

        $message = match ($request->status) {
            'approved' => 'Testimonial has been approved!',
            'disapproved' => 'Testimonial has been disapproved!',
            'pending' => 'Testimonial marked as pending!',
        };

        return response()->json(['success' => $message]);
    }

    public function bulkUpdateStatus(Request $request)
    {
        $validator = \Illuminate\Support\Facades\Validator::make($request->all(), [
            'ids'   => 'required|array',
            'ids.*' => 'integer|exists:testimonials,id',
            'status' => 'required|string|in:approved,disapproved,pending',
        ]);

        if ($validator->fails()) {
            return response()->json(['error' => $validator->errors()->first()], 422);
        }

        $ids = $request->input('ids');
        $status = $request->input('status');

        Testimonial::whereIn('id', $ids)->update([
            'status' => $status,
            'reason' => ($status == 'disapproved') ? 'Bulk action disapproval.' : null
        ]);

        return response()->json(['success' => count($ids) . ' items updated successfully.']);
    }

    public function show(Testimonial $testimonial)
    {
        return response()->json($testimonial);
    }


    public function destroy(Testimonial $testimonial)
    {
        $testimonial->delete();

        $message = 'Testimonial Deleted!';

        return response()->json([
            'success' => $message,
            'status' => 'delete'
        ]);
    }

    public function studentIndex()
    {
        return view('student-portal.write-review');
    }

    public function studentStore(Request $request)
    {
        $request->validate([
            'name' => 'required|max:255',
            'student_name' => 'required|max:255',
            'contents' => 'required',
            'rating' => 'required|integer|min:1|max:5',
            'profile' => 'required|mimes:webp,png,jpeg,jpg|max:10000',
            'image_content' => 'nullable|mimes:webp,png,jpeg,jpg|max:10000',
            'date' => 'required|date',
        ]);

        $profilePath = time() . uniqid() . "_profile." . $request->profile->extension();
        $request->profile->move(public_path('testimonials/profile'), $profilePath);

        $contentPath = null;
        if ($request->hasFile('image_content')) {
            $contentPath = time() . uniqid() . "_content." . $request->image_content->extension();
            $request->image_content->move(public_path('testimonials/content'), $contentPath);
        }

        Testimonial::create([
            'name' => $request->name,
            'student_name' => $request->student_name,
            'rating' => $request->rating,
            'contents' => $request->contents,
            'date' => $request->date,
            'profile' => 'testimonials/profile/' . $profilePath,
            'image_content' => $contentPath ? 'testimonials/content/' . $contentPath : null,
            'status' => 'pending',
        ]);

        return redirect()->back()->with('success', 'Your story has been submitted successfully! Wait for approval.');
    }
}
