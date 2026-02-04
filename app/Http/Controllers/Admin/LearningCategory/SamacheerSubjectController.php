<?php

namespace App\Http\Controllers\Admin\LearningCategory;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;
use App\Models\Admin\LearningCategory\SamacheerClass;
use App\Models\Admin\LearningCategory\SamacheerSubject;

class SamacheerSubjectController extends Controller
{
    public function index(Request $request)
    {
        $perPage = session('samacheer_subject_entries', 10);
        $selectedClass = session('samacheer_subject_class_name', '');
        $status = session('samacheer_subject_status', 'all');
        $currentPage = $request->input('page', session('samacheer_subject_current_page', 1));

        $uniqueClasses = SamacheerClass::select('class_name')->distinct()->orderBy('order', 'asc')->pluck('class_name');

        $query = SamacheerSubject::orderBy('order', 'asc');

        if (!empty($selectedClass)) {
            $query->where('class_name', $selectedClass);
        }
        if ($status && $status !== 'all') {
            $query->where('status', $status);
        }

        $samacheerSubjects = $query->paginate($perPage);

        if ($samacheerSubjects->isEmpty() && $currentPage > 1) {
            $lastPage = $samacheerSubjects->lastPage();
            return redirect()->route('samacheer_subjects.index', ['page' => $lastPage]);
        }

        session(['samacheer_subject_current_page' => $samacheerSubjects->currentPage()]);

        $countQuery = SamacheerSubject::query();
        if (!empty($selectedClass)) {
            $countQuery->where('class_name', $selectedClass);
        }

        $counts = [
            'all' => (clone $countQuery)->count(),
            'pending' => (clone $countQuery)->where('status', 'pending')->count(),
            'approved' => (clone $countQuery)->where('status', 'approved')->count(),
            'disapproved' => (clone $countQuery)->where('status', 'disapproved')->count(),
            'delete_requested' => (clone $countQuery)->where('status', 'delete_requested')->count(),
        ];

        return view('admin.curriculum_admin.learning_categories.samacheer_subjects.index', compact('samacheerSubjects', 'perPage', 'uniqueClasses', 'selectedClass', 'counts'));
    }

    public function filter(Request $request)
    {
        session([
            'samacheer_subject_entries' => $request->entries,
            'samacheer_subject_class_name' => $request->class_name,
            'samacheer_subject_status' => $request->status,
        ]);

        return response()->json(['success' => true]);
    }

    public function reorder(Request $request)
    {
        $query = SamacheerSubject::where('status', 'approved')->orderBy('order', 'asc');

        if ($request->has('class_name') && !empty($request->class_name)) {
            $query->where('class_name', $request->class_name);
        }

        $samacheerSubjects = $query->get();

        // AJAX கோரிக்கையாக இருந்தால் JSON ஆக அனுப்புங்கள்
        if ($request->ajax()) {
            return response()->json($samacheerSubjects);
        }

        $uniqueClasses = SamacheerClass::select('class_name')->distinct()->orderBy('id', 'asc')->pluck('class_name');

        return view('admin.curriculum_admin.learning_categories.samacheer_subjects.reorder', compact('samacheerSubjects', 'uniqueClasses'));
    }

    public function saveOrder(Request $request)
    {
        $request->validate([
            'order' => 'required|array',
        ]);

        foreach ($request->order as $item) {
            SamacheerSubject::where('id', $item['id'])->update(['order' => $item['position']]);
        }

        return response()->json(['success' => true]);
    }

    public function requestDelete(Request $request, SamacheerSubject $samacheerSubject)
    {
        $request->validate(['reason' => 'required|string|max:1000']);

        $samacheerSubject->status = 'delete_requested';
        $samacheerSubject->delete_reason = $request->reason;
        $samacheerSubject->save();

        return response()->json(['success' => 'Delete request submitted successfully.']);
    }

    public function getSubjects($class_name)
    {
        $subjects = SamacheerSubject::where('class_name', $class_name)
            ->where('status', 'approved')
            ->pluck('subject_name');

        return response()->json($subjects);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $classNames = SamacheerClass::where('status', 'approved')->select('class_name')->distinct()->orderBy('order', 'asc')->pluck('class_name');
        return view('admin.curriculum_admin.learning_categories.samacheer_subjects.create', compact('classNames'));
    }

    public function store(Request $request)
    {

        // dd($request);

        $request->validate([
            'class_name' => 'required|max:255',
            'subject_name' => 'required|max:255',
            'thumb_image' => 'required|mimes:webp,png,jpeg,jpg|max:10000|dimensions:width=150,height=150',
        ]);

        $imageName = time() . "." . $request->thumb_image->extension();
        $request->thumb_image->move(public_path('samacheer_subjects'), $imageName);

        SamacheerSubject::create([
            'class_name' => $request->class_name,
            'subject_name' => $request->subject_name,
            'thumb_image' => 'samacheer_subjects/' . $imageName,
            'status' => $request->status,
        ]);


        return redirect()->route('samacheer_subjects.index')->with('success', 'Samacheer Subject Added Successfully!');
    }
    /**
     * Show the form for editing the specified resource.
     */
    public function edit(SamacheerSubject $samacheerSubject)
    {
        $classNames = SamacheerClass::where('status', 'approved')->select('class_name')->distinct()->orderBy('order', 'asc')->pluck('class_name');
        return view('admin.curriculum_admin.learning_categories.samacheer_subjects.edit', compact('samacheerSubject', 'classNames'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, SamacheerSubject $samacheerSubject)
    {
        $request->validate([
            'class_name' => 'required|max:255',
            'subject_name' => 'required|max:255',
            'thumb_image' => 'nullable|mimes:webp,png,jpeg,jpg|max:10000|dimensions:width=150,height=150',
        ]);

        if ($request->hasFile('thumb_image')) {
            $image = $request->file('thumb_image');
            $imageName = time() . "." . $image->extension();
            $image->move(public_path('samacheer_subjects'), $imageName);

            // Delete old image (if exists)
            if ($samacheerSubject->thumb_image) {
                $oldImagePath = public_path($samacheerSubject->thumb_image);
                if (file_exists($oldImagePath)) {
                    unlink($oldImagePath);
                }
            }
            $samacheerSubject->thumb_image = 'samacheer_subjects/' . $imageName;
        }

        // Update fields
        $samacheerSubject->update([
            'class_name' => $request->class_name,
            'subject_name' => $request->subject_name,
            'thumb_image' => $samacheerSubject->thumb_image,
            'status' => $request->status,
        ]);

        // Store the updated record ID and current page in the session
        session([
            'samacheer_subject_current_page' => request()->input('page', session('samacheer_subject_current_page', 1)),
            'samacheer_subject_updated_record_id' => $samacheerSubject->id
        ]);

        return redirect()->route('samacheer_subjects.index', ['page' => session('samacheer_subject_current_page')])
            ->with('success', 'Samacheer Subject Updated Successfully!');
    }

public function approve(Request $request)
    {
        $activeTab = $request->query('tab', session('samacheer_subject_approve_active_tab', 'pending'));
        session(['samacheer_subject_approve_active_tab' => $activeTab]);

        $perPage = session('samacheer_subject_approve_entries', 10);
        $selectedClass = session('samacheer_subject_approve_class_name', '');

        $query = SamacheerSubject::orderBy('order', 'asc');

        if (!empty($selectedClass)) {
            $query->where('class_name', $selectedClass);
        }

        $uniqueClasses = SamacheerSubject::select('class_name')->distinct()->pluck('class_name');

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

        return view('admin.site_admin.learning_categories.samacheer_subjects.approve', compact(
            'pendingPages',
            'approvedPages',
            'disapprovedPages',
            'deleteRequestedPages',
            'perPage',
            'uniqueClasses',
            'selectedClass',
            'counts',
            'activeTab'
        ));
    }

    public function applyFilters(Request $request)
    {
        session([
            'samacheer_subject_approve_entries' => $request->input('entries', 10),
            'samacheer_subject_approve_class_name' => $request->input('class_name', ''),
        ]);

        return response()->json(['success' => 'Filters applied successfully.']);
    }

    public function updateStatus(Request $request, SamacheerSubject $samacheerSubject)
    {
        $request->validate([
            'status' => 'required|in:pending,approved,disapproved',
            'reason' => 'nullable|required_if:status,disapproved|string|max:1000',
        ]);

        $samacheerSubject->status = $request->status;
        $samacheerSubject->reason = ($request->status == 'disapproved') ? $request->reason : null;
        if ($samacheerSubject->status == 'approved') {
            $samacheerSubject->delete_reason = null;
        }
        $samacheerSubject->save();

        $message = match ($request->status) {
            'approved' => 'Samacheer Subject has been approved!',
            'disapproved' => 'Samacheer Subject has been disapproved!',
            'pending' => 'Samacheer Subject marked as pending!',
        };

        return response()->json(['success' => $message]);
    }

    public function bulkUpdateStatus(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'ids'   => 'required|array',
            'ids.*' => 'integer|exists:samacheer_subjects,id',
            'status' => 'required|string|in:approved,disapproved,pending',
        ]);

        if ($validator->fails()) {
            return response()->json(['error' => $validator->errors()->first()], 422);
        }

        $ids = $request->input('ids');
        $status = $request->input('status');

        SamacheerSubject::whereIn('id', $ids)->update([
            'status' => $status,
            'reason' => ($status == 'disapproved') ? 'Bulk action disapproval.' : null
        ]);

        return response()->json(['success' => count($ids) . ' items updated successfully.']);
    }

    public function show(SamacheerSubject $samacheerSubject)
    {
        return response()->json($samacheerSubject);
    }


    public function destroy(SamacheerSubject $samacheerSubject)
    {
        $samacheerSubject->delete();

        $message = 'Samacheer Subject Deleted!';

        return response()->json([
            'success' => $message,
            'status' => 'delete'
        ]);
    }
}
