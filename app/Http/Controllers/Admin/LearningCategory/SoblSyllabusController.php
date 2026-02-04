<?php

namespace App\Http\Controllers\Admin\LearningCategory;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Admin\LearningCategory\SoblStage;
use App\Models\Admin\LearningCategory\SoblSyllabus;

class SoblSyllabusController extends Controller
{
    public function index(Request $request)
    {
        $perPage = session('sobl_syllabus_entries', 10);
        $selectedStage = session('sobl_syllabus_stage_name', '');
        $status = session('sobl_syllabus_status', 'all');
        $currentPage = $request->input('page', session('sobl_syllabus_current_page', 1));

        $uniqueStages = SoblSyllabus::select('stage_name')->distinct()->pluck('stage_name');

        $query = SoblSyllabus::orderBy('order', 'asc');

        if (!empty($selectedStage)) {
            $query->where('stage_name', $selectedStage);
        }
        if ($status && $status !== 'all') {
            $query->where('status', $status);
        }

        $soblSyllabuses = $query->paginate($perPage);

        if ($soblSyllabuses->isEmpty() && $currentPage > 1) {
            $lastPage = $soblSyllabuses->lastPage();
            return redirect()->route('sobl_syllabuses.index', ['page' => $lastPage]);
        }

        session(['sobl_syllabus_current_page' => $soblSyllabuses->currentPage()]);

        $countQuery = SoblSyllabus::query();
        if (!empty($selectedStage)) {
            $countQuery->where('stage_name', $selectedStage);
        }

        $counts = [
            'all' => (clone $countQuery)->count(),
            'pending' => (clone $countQuery)->where('status', 'pending')->count(),
            'approved' => (clone $countQuery)->where('status', 'approved')->count(),
            'disapproved' => (clone $countQuery)->where('status', 'disapproved')->count(),
            'delete_requested' => (clone $countQuery)->where('status', 'delete_requested')->count(),
        ];

        return view('admin.curriculum_admin.learning_categories.sobl_syllabuses.index', compact('soblSyllabuses', 'perPage', 'uniqueStages', 'selectedStage', 'counts'));
    }

    public function filter(Request $request)
    {
        session([
            'sobl_syllabus_entries' => $request->entries,
            'sobl_syllabus_stage_name' => $request->stage_name,
            'sobl_syllabus_status' => $request->status,
        ]);

        return response()->json(['success' => true]);
    }

    public function reorder(Request $request)
    {
        $query = SoblSyllabus::where('status', 'approved')->orderBy('order', 'asc');

        if ($request->has('stage_name') && !empty($request->stage_name)) {
            $query->where('stage_name', $request->stage_name);
        }

        $soblSyllabuses = $query->get();

        if ($request->ajax()) {
            return response()->json($soblSyllabuses);
        }

        $uniqueStages = SoblSyllabus::select('stage_name')->distinct()->pluck('stage_name');

        return view('admin.curriculum_admin.learning_categories.sobl_syllabuses.reorder', compact('soblSyllabuses', 'uniqueStages'));
    }

    public function saveOrder(Request $request)
    {
        $request->validate([
            'order' => 'required|array',
        ]);

        foreach ($request->order as $item) {
            SoblSyllabus::where('id', $item['id'])->update(['order' => $item['position']]);
        }

        return response()->json(['success' => true]);
    }

    public function requestDelete(Request $request, SoblSyllabus $soblSyllabus)
    {
        $request->validate(['reason' => 'required|string|max:1000']);

        $soblSyllabus->status = 'delete_requested';
        $soblSyllabus->delete_reason = $request->reason;
        $soblSyllabus->save();

        return response()->json(['success' => 'Delete request submitted successfully.']);
    }
    public function getSyllabuses($stage_name)
    {
        $syllabuses = SoblSyllabus::where('stage_name', $stage_name)
            ->where('status', 'approved')
            ->pluck('syllabus_name');

        return response()->json($syllabuses);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $stageNames = SoblStage::where('status', 'approved')->select('stage_name')->distinct()->pluck('stage_name');
        return view('admin.curriculum_admin.learning_categories.sobl_syllabuses.create', compact('stageNames'));
    }
    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {

        // dd($request);

        $request->validate([
            'stage_name' => 'required|max:255',
            'syllabus_name' => 'required|max:255',
            'thumb_image' => 'required|mimes:webp,png,jpeg,jpg|max:10000|dimensions:width=150,height=150',
        ]);

        $imageName = time() . "." . $request->thumb_image->extension();
        $request->thumb_image->move(public_path('sobl_syllabuses'), $imageName);

        SoblSyllabus::create([
            'stage_name' => $request->stage_name,
            'syllabus_name' => $request->syllabus_name,
            'thumb_image' => 'sobl_syllabuses/' . $imageName,
            'status' => $request->status,
        ]);


        return redirect()->route('sobl_syllabuses.index')->with('success', 'Sobl Syllabus Added Successfully!');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(SoblSyllabus $soblSyllabus)
    {
        $stageNames = SoblStage::where('status', 'approved')->select('stage_name')->distinct()->pluck('stage_name');
        return view('admin.curriculum_admin.learning_categories.sobl_syllabuses.edit', compact('soblSyllabus', 'stageNames'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, SoblSyllabus $soblSyllabus)
    {
        $request->validate([
            'stage_name' => 'required|max:255',
            'syllabus_name' => 'required|max:255',
            'thumb_image' => 'nullable|mimes:webp,png,jpeg,jpg|max:10000|dimensions:width=150,height=150',
        ]);

        if ($request->hasFile('thumb_image')) {
            $image = $request->file('thumb_image');
            $imageName = time() . "." . $image->extension();
            $image->move(public_path('sobl_syllabuses'), $imageName);

            // Delete old image (if exists)
            if ($soblSyllabus->thumb_image) {
                $oldImagePath = public_path($soblSyllabus->thumb_image);
                if (file_exists($oldImagePath)) {
                    unlink($oldImagePath);
                }
            }
            $soblSyllabus->thumb_image = 'sobl_syllabuses/' . $imageName;
        }

        // Update fields
        $soblSyllabus->update([
            'stage_name' => $request->stage_name,
            'syllabus_name' => $request->syllabus_name,
            'thumb_image' => $soblSyllabus->thumb_image,
            'status' => $request->status,
        ]);

        // Store the updated record ID and current page in the session
        session([
            'sobl_syllabus_current_page' => request()->input('page', session('sobl_syllabus_current_page', 1)),
            'sobl_syllabus_updated_record_id' => $soblSyllabus->id
        ]);

        return redirect()->route('sobl_syllabuses.index', ['page' => session('sobl_syllabus_current_page')])
            ->with('success', 'Sobl Syllabus Updated Successfully!');
    }

    public function approve(Request $request)
    {
        $activeTab = $request->query('tab', session('sobl_syllabus_approve_active_tab', 'pending'));
        session(['sobl_syllabus_approve_active_tab' => $activeTab]);

        $perPage = session('sobl_syllabus_approve_entries', 10);
        $selectedStage = session('sobl_syllabus_approve_stage_name', '');

        $query = SoblSyllabus::orderBy('order', 'asc');

        if (!empty($selectedStage)) {
            $query->where('stage_name', $selectedStage);
        }

        $uniqueStages = SoblSyllabus::select('stage_name')->distinct()->pluck('stage_name');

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

        return view('admin.site_admin.learning_categories.sobl_syllabuses.approve', compact(
            'pendingPages',
            'approvedPages',
            'disapprovedPages',
            'deleteRequestedPages',
            'perPage',
            'uniqueStages',
            'selectedStage',
            'counts',
            'activeTab'
        ));
    }

    public function applyFilters(Request $request)
    {
        session([
            'sobl_syllabus_approve_entries' => $request->input('entries', 10),
            'sobl_syllabus_approve_stage_name' => $request->input('stage_name', ''),
        ]);

        return response()->json(['success' => 'Filters applied successfully.']);
    }

    public function updateStatus(Request $request, SoblSyllabus $soblSyllabus)
    {
        $request->validate([
            'status' => 'required|in:pending,approved,disapproved',
            'reason' => 'nullable|required_if:status,disapproved|string|max:1000',
        ]);

        $soblSyllabus->status = $request->status;
        $soblSyllabus->reason = ($request->status == 'disapproved') ? $request->reason : null;
        if ($soblSyllabus->status == 'approved') {
            $soblSyllabus->delete_reason = null;
        }
        $soblSyllabus->save();

        $message = match ($request->status) {
            'approved' => 'Sobl Syllabus has been approved!',
            'disapproved' => 'Sobl Syllabus has been disapproved!',
            'pending' => 'Sobl Syllabus marked as pending!',
        };

        return response()->json(['success' => $message]);
    }

    public function bulkUpdateStatus(Request $request)
    {
        $validator = \Illuminate\Support\Facades\Validator::make($request->all(), [
            'ids'   => 'required|array',
            'ids.*' => 'integer|exists:sobl_syllabuses,id',
            'status' => 'required|string|in:approved,disapproved,pending',
        ]);

        if ($validator->fails()) {
            return response()->json(['error' => $validator->errors()->first()], 422);
        }

        $ids = $request->input('ids');
        $status = $request->input('status');

        SoblSyllabus::whereIn('id', $ids)->update([
            'status' => $status,
            'reason' => ($status == 'disapproved') ? 'Bulk action disapproval.' : null
        ]);

        return response()->json(['success' => count($ids) . ' items updated successfully.']);
    }

    public function show(SoblSyllabus $soblSyllabus)
    {
        return response()->json($soblSyllabus);
    }


    public function destroy(SoblSyllabus $soblSyllabus)
    {
        $soblSyllabus->delete();

        $message = 'Sobl Syllabus Deleted!';

        return response()->json([
            'success' => $message,
            'status' => 'delete'
        ]);
    }
}
