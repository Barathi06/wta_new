<?php

namespace App\Http\Controllers\Admin\LearningCategory;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;
use App\Models\Admin\LearningCategory\SoblStage;

class SoblStageController extends Controller
{
    public function index(Request $request)
    {
        $perPage = session('sobl_stage_entries', 10);
        $status = session('sobl_stage_status', 'all');
        $currentPage = $request->input('page', session('sobl_stage_current_page', 1));

        $query = SoblStage::orderBy('order', 'asc');

        if ($status && $status !== 'all') {
            $query->where('status', $status);
        }

        $soblStages = $query->paginate($perPage);

        if ($soblStages->isEmpty() && $currentPage > 1) {
            $lastPage = $soblStages->lastPage();
            return redirect()->route('sobl_stages.index', ['page' => $lastPage]);
        }

        session(['sobl_stage_current_page' => $soblStages->currentPage()]);

        $countQuery = SoblStage::query();

        $counts = [
            'all' => (clone $countQuery)->count(),
            'pending' => (clone $countQuery)->where('status', 'pending')->count(),
            'approved' => (clone $countQuery)->where('status', 'approved')->count(),
            'disapproved' => (clone $countQuery)->where('status', 'disapproved')->count(),
            'delete_requested' => (clone $countQuery)->where('status', 'delete_requested')->count(),
        ];

        return view('admin.curriculum_admin.learning_categories.sobl_stages.index', compact('soblStages', 'perPage', 'counts'));
    }

    public function filter(Request $request)
    {
        session([
            'sobl_stage_entries' => $request->entries,
            'sobl_stage_status' => $request->status,
        ]);

        return response()->json(['success' => true]);
    }

    public function reorder()
    {
        $soblStages = SoblStage::where('status', 'approved')->orderBy('order', 'asc')->get();
        return view('admin.curriculum_admin.learning_categories.sobl_stages.reorder', compact('soblStages'));
    }

    public function saveOrder(Request $request)
    {
        $request->validate([
            'order' => 'required|array',
        ]);

        foreach ($request->order as $item) {
            SoblStage::where('id', $item['id'])->update(['order' => $item['position']]);
        }

        return response()->json(['success' => true]);
    }

    public function requestDelete(Request $request, SoblStage $soblStage)
    {
        $request->validate(['reason' => 'required|string|max:1000']);

        $soblStage->status = 'delete_requested';
        $soblStage->delete_reason = $request->reason;
        $soblStage->save();

        return response()->json(['success' => 'Delete request submitted successfully.']);
    }
    public function create()
    {
        return view('admin.curriculum_admin.learning_categories.sobl_stages.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {

        // dd($request);

        $request->validate([
            'stage_name' => 'required|max:255',
            'thumb_image' => 'required|mimes:webp,png,jpeg,jpg|max:10000|dimensions:width=120,height=120',
            'description' => 'required',
        ]);

        $imageName = time() . "." . $request->thumb_image->extension();
        $request->thumb_image->move(public_path('sobl_stages'), $imageName);

        SoblStage::create([
            'stage_name' => $request->stage_name,
            'thumb_image' => 'sobl_stages/' . $imageName,
            'description' => $request->description,
            'status' => $request->status,
        ]);


        return redirect()->route('sobl_stages.index')->with('success', 'Sobl Stage Added Successfully!');
    }
    /**
     * Show the form for editing the specified resource.
     */
    public function edit(SoblStage $soblStage)
    {
        return view('admin.curriculum_admin.learning_categories.sobl_stages.edit', compact('soblStage'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, SoblStage $soblStage)
    {
        $request->validate([
            'stage_name' => 'required|max:255',
            'thumb_image' => 'nullable|mimes:webp,png,jpeg,jpg|max:10000|dimensions:width=120,height=120',
            'description' => 'required',
        ]);

        if ($request->hasFile('thumb_image')) {
            $image = $request->file('thumb_image');
            $imageName = time() . "." . $image->extension();
            $image->move(public_path('sobl_stages'), $imageName);

            // Delete old image (if exists)
            if ($soblStage->thumb_image) {
                $oldImagePath = public_path($soblStage->thumb_image);
                if (file_exists($oldImagePath)) {
                    unlink($oldImagePath);
                }
            }
            $soblStage->thumb_image = 'sobl_stages/' . $imageName;
        }

        // Update fields
        $soblStage->update([
            'stage_name' => $request->stage_name,
            'thumb_image' => $soblStage->thumb_image,
            'description' => $request->description,
            'status' => $request->status,
        ]);

        // Store the updated record ID and current page in the session
        session([
            'sobl_stage_current_page' => request()->input('page', session('sobl_stage_current_page', 1)),
            'sobl_stage_updated_record_id' => $soblStage->id
        ]);

        return redirect()->route('sobl_stages.index', ['page' => session('sobl_stage_current_page')])
            ->with('success', 'Sobl Stage Updated Successfully!');
    }
    public function approve(Request $request)
    {
        $activeTab = $request->query('tab', session('sobl_stage_approve_active_tab', 'pending'));
        session(['sobl_stage_approve_active_tab' => $activeTab]);

        $perPage = session('sobl_stage_approve_entries', 10);
        $selectedStage = session('sobl_stage_approve_stage', '');

        $query = SoblStage::orderBy('order', 'asc');

        if (!empty($selectedStage)) {
            $query->where('stage_name', $selectedStage);
        }

        $uniqueStages = SoblStage::select('stage_name')->distinct()->pluck('stage_name');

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

        return view('admin.site_admin.learning_categories.sobl_stages.approve', compact(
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
            'sobl_stage_approve_entries' => $request->input('entries', 10),
            'sobl_stage_approve_stage' => $request->input('stage_name', ''),
        ]);

        return response()->json(['success' => 'Filters applied successfully.']);
    }

    public function updateStatus(Request $request, SoblStage $sobl_stage)
    {
        $request->validate([
            'status' => 'required|in:pending,approved,disapproved',
            'reason' => 'nullable|required_if:status,disapproved|string|max:1000',
        ]);

        $sobl_stage->status = $request->status;
        $sobl_stage->reason = ($request->status == 'disapproved') ? $request->reason : null;
        if ($sobl_stage->status == 'approved') {
            $sobl_stage->delete_reason = null;
        }
        $sobl_stage->save();

        $message = match ($request->status) {
            'approved' => 'Sobl Stage has been approved!',
            'disapproved' => 'Sobl Stage has been disapproved!',
            'pending' => 'Sobl Stage marked as pending!',
        };

        return response()->json(['success' => $message]);
    }

    public function bulkUpdateStatus(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'ids'   => 'required|array',
            'ids.*' => 'integer|exists:sobl_stages,id',
            'status' => 'required|string|in:approved,disapproved,pending',
        ]);

        if ($validator->fails()) {
            return response()->json(['error' => $validator->errors()->first()], 422);
        }

        $ids = $request->input('ids');
        $status = $request->input('status');

        SoblStage::whereIn('id', $ids)->update([
            'status' => $status,
            'reason' => ($status == 'disapproved') ? 'Bulk action disapproval.' : null
        ]);

        return response()->json(['success' => count($ids) . ' items updated successfully.']);
    }

    public function show(SoblStage $soblStage)
    {
        return response()->json($soblStage);
    }


    public function destroy(SoblStage $sobl_stage)
    {
        $sobl_stage->delete();

        $message = 'Sobl Stage Deleted!';

        return response()->json([
            'success' => $message,
            'status' => 'delete'
        ]);
    }
}
