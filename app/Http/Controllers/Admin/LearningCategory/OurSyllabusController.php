<?php

namespace App\Http\Controllers\Admin\LearningCategory;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Admin\SiteMenu\Submenu;
use App\Models\Admin\LearningCategory\OurSyllabus;

class OurSyllabusController extends Controller
{
    public function index(Request $request)
    {
        $perPage = session('our_syllabus_entries', 10);
        $selectedStage = session('our_syllabus_stage_name', '');
        $status = session('our_syllabus_status', 'all');
        $currentPage = $request->input('page', session('our_syllabus_current_page', 1));

        $uniqueStages = OurSyllabus::select('stage_name')->distinct()->pluck('stage_name');

        $query = OurSyllabus::orderBy('order', 'asc');

        if (!empty($selectedStage)) {
            $query->where('stage_name', $selectedStage);
        }
        if ($status && $status !== 'all') {
            $query->where('status', $status);
        }

        $ourSyllabuses = $query->paginate($perPage);

        if ($ourSyllabuses->isEmpty() && $currentPage > 1) {
            $lastPage = $ourSyllabuses->lastPage();
            return redirect()->route('our_syllabuses.index', ['page' => $lastPage]);
        }

        session(['our_syllabus_current_page' => $ourSyllabuses->currentPage()]);

        $countQuery = OurSyllabus::query();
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

        return view('admin.curriculum_admin.learning_categories.our_syllabuses.index', compact('ourSyllabuses', 'perPage', 'uniqueStages', 'selectedStage', 'counts'));
    }

    public function filter(Request $request)
    {
        session([
            'our_syllabus_entries' => $request->entries,
            'our_syllabus_stage_name' => $request->stage_name,
            'our_syllabus_status' => $request->status,
        ]);

        return response()->json(['success' => true]);
    }

    public function reorder(Request $request)
    {
        $query = OurSyllabus::where('status', 'approved')->orderBy('order', 'asc');

        if ($request->has('stage_name') && !empty($request->stage_name)) {
            $query->where('stage_name', $request->stage_name);
        }

        $ourSyllabuses = $query->get();

        if ($request->ajax()) {
            return response()->json($ourSyllabuses);
        }

        $uniqueStages = OurSyllabus::select('stage_name')->distinct()->pluck('stage_name');

        return view('admin.curriculum_admin.learning_categories.our_syllabuses.reorder', compact('ourSyllabuses', 'uniqueStages'));
    }

    public function saveOrder(Request $request)
    {
        $request->validate([
            'order' => 'required|array',
        ]);

        foreach ($request->order as $item) {
            OurSyllabus::where('id', $item['id'])->update(['order' => $item['position']]);
        }

        return response()->json(['success' => true]);
    }

    public function requestDelete(Request $request, OurSyllabus $ourSyllabus)
    {
        $request->validate(['reason' => 'required|string|max:1000']);

        $ourSyllabus->status = 'delete_requested';
        $ourSyllabus->delete_reason = $request->reason;
        $ourSyllabus->save();

        return response()->json(['success' => 'Delete request submitted successfully.']);
    }

    public function getSyllabuses($stage_name)
    {
        $syllabuses = OurSyllabus::where('stage_name', $stage_name)
            ->where('status', 'approved')
            ->pluck('syllabus_name');

        return response()->json($syllabuses);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $stageNames = Submenu::where('status', 'approved')->where('our_stages', 'yes')->select('name')->distinct()->pluck('name');
        return view('admin.curriculum_admin.learning_categories.our_syllabuses.create', compact('stageNames'));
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
        $request->thumb_image->move(public_path('our_syllabuses'), $imageName);

        OurSyllabus::create([
            'stage_name' => $request->stage_name,
            'syllabus_name' => $request->syllabus_name,
            'thumb_image' => 'our_syllabuses/' . $imageName,
            'status' => $request->status,
        ]);


        return redirect()->route('our_syllabuses.index')->with('success', 'Our Syllabus Added Successfully!');
    }


    /**
     * Show the form for editing the specified resource.
     */
    public function edit(OurSyllabus $ourSyllabus)
    {
        $stageNames = Submenu::where('status', 'approved')->where('our_stages', 'yes')->select('name')->distinct()->pluck('name');
        return view('admin.curriculum_admin.learning_categories.our_syllabuses.edit', compact('ourSyllabus', 'stageNames'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, OurSyllabus $ourSyllabus)
    {
        $request->validate([
            'stage_name' => 'required|max:255',
            'syllabus_name' => 'required|max:255',
            'thumb_image' => 'nullable|mimes:webp,png,jpeg,jpg|max:10000|dimensions:width=150,height=150',
        ]);

        if ($request->hasFile('thumb_image')) {
            $image = $request->file('thumb_image');
            $imageName = time() . "." . $image->extension();
            $image->move(public_path('our_syllabuses'), $imageName);

            // Delete old image (if exists)
            if ($ourSyllabus->thumb_image) {
                $oldImagePath = public_path($ourSyllabus->thumb_image);
                if (file_exists($oldImagePath)) {
                    unlink($oldImagePath);
                }
            }
            $ourSyllabus->thumb_image = 'our_syllabuses/' . $imageName;
        }

        // Update fields
        $ourSyllabus->update([
            'stage_name' => $request->stage_name,
            'syllabus_name' => $request->syllabus_name,
            'thumb_image' => $ourSyllabus->thumb_image,
            'status' => $request->status,
        ]);

        // Store the updated record ID and current page in the session
        session([
            'our_syllabus_current_page' => request()->input('page', session('current_page', 1)),
            'our_syllabus_updated_record_id' => $ourSyllabus->id
        ]);

        return redirect()->route('our_syllabuses.index', ['page' => session('our_syllabus_current_page')])
            ->with('success', 'Our Syllabus Updated Successfully!');
    }

    public function approve(Request $request)
    {
        $activeTab = $request->query('tab', session('oursyllabus_approve_active_tab', 'pending'));
        session(['oursyllabus_approve_active_tab' => $activeTab]);

        $perPage = session('oursyllabus_approve_entries', 10);
        $selectedStage = session('oursyllabus_approve_stage_name', '');

        $query = OurSyllabus::orderBy('order', 'asc');

        if (!empty($selectedStage)) {
            $query->where('stage_name', $selectedStage);
        }

        $uniqueStages = OurSyllabus::select('stage_name')->distinct()->pluck('stage_name');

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

        return view('admin.site_admin.learning_categories.our_syllabuses.approve', compact(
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
            'oursyllabus_approve_entries' => $request->input('entries', 10),
            'oursyllabus_approve_stage_name' => $request->input('stage_name', ''),
        ]);

        return response()->json(['success' => 'Filters applied successfully.']);
    }

    public function updateStatus(Request $request, OurSyllabus $ourSyllabus)
    {
        $request->validate([
            'status' => 'required|in:pending,approved,disapproved',
            'reason' => 'nullable|required_if:status,disapproved|string|max:1000',
        ]);

        $ourSyllabus->status = $request->status;
        $ourSyllabus->reason = ($request->status == 'disapproved') ? $request->reason : null;
        if ($ourSyllabus->status == 'approved') {
            $ourSyllabus->delete_reason = null;
        }
        $ourSyllabus->save();

        $message = match ($request->status) {
            'approved' => 'Syllabus has been approved!',
            'disapproved' => 'Syllabus has been disapproved!',
            'pending' => 'Syllabus marked as pending!',
        };

        return response()->json(['success' => $message]);
    }

    public function bulkUpdateStatus(Request $request)
    {
        $validator = \Illuminate\Support\Facades\Validator::make($request->all(), [
            'ids'   => 'required|array',
            'ids.*' => 'integer|exists:our_syllabuses,id',
            'status' => 'required|string|in:approved,disapproved,pending',
        ]);

        if ($validator->fails()) {
            return response()->json(['error' => $validator->errors()->first()], 422);
        }

        $ids = $request->input('ids');
        $status = $request->input('status');

        OurSyllabus::whereIn('id', $ids)->update([
            'status' => $status,
            'reason' => ($status == 'disapproved') ? 'Bulk action disapproval.' : null
        ]);

        return response()->json(['success' => count($ids) . ' items updated successfully.']);
    }

    public function show(OurSyllabus $ourSyllabus)
    {
        return response()->json($ourSyllabus);
    }

    public function showStageSyllabuses($id)
    {

        $stage = Submenu::where('id', $id)->firstOrFail();
        $syllabuses = OurSyllabus::where('stage_name', $stage->name)
            ->where('status', 'approved')
            ->orderBy('order', 'asc')
            ->get();

        return view('frontend.stage-syllabuses', compact('stage', 'syllabuses'));
    }


    public function destroy(OurSyllabus $ourSyllabus)
    {
        $ourSyllabus->delete();

        $message = 'Our Syllabus Deleted!';

        return response()->json([
            'success' => $message,
            'status' => 'delete'
        ]);
    }
}
