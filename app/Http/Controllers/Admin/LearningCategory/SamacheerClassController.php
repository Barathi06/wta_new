<?php

namespace App\Http\Controllers\Admin\LearningCategory;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Admin\LearningCategory\SamacheerClass;

class SamacheerClassController extends Controller
{
    public function index(Request $request)
    {
        $perPage = session('samacheer_class_entries', 10);
        $status = session('samacheer_class_status', 'all');
        $currentPage = $request->input('page', session('samacheer_class_current_page', 1));

        $query = SamacheerClass::orderBy('order', 'asc');

        if ($status && $status !== 'all') {
            $query->where('status', $status);
        }

        $samacheerClasses = $query->paginate($perPage);

        if ($samacheerClasses->isEmpty() && $currentPage > 1) {
            $lastPage = $samacheerClasses->lastPage();
            return redirect()->route('samacheer_classes.index', ['page' => $lastPage]);
        }

        session(['samacheer_class_current_page' => $samacheerClasses->currentPage()]);

        $countQuery = SamacheerClass::query();

        $counts = [
            'all' => (clone $countQuery)->count(),
            'pending' => (clone $countQuery)->where('status', 'pending')->count(),
            'approved' => (clone $countQuery)->where('status', 'approved')->count(),
            'disapproved' => (clone $countQuery)->where('status', 'disapproved')->count(),
            'delete_requested' => (clone $countQuery)->where('status', 'delete_requested')->count(),
        ];

        return view('admin.curriculum_admin.learning_categories.samacheer_classes.index', compact('samacheerClasses', 'perPage', 'counts'));
    }

    public function filter(Request $request)
    {
        session([
            'samacheer_class_entries' => $request->entries,
            'samacheer_class_status' => $request->status,
        ]);

        return response()->json(['success' => true]);
    }

    public function reorder()
    {
        $samacheerClasses = SamacheerClass::where('status', 'approved')->orderBy('order', 'asc')->get();
        return view('admin.curriculum_admin.learning_categories.samacheer_classes.reorder', compact('samacheerClasses'));
    }

    public function saveOrder(Request $request)
    {
        $request->validate([
            'order' => 'required|array',
        ]);

        foreach ($request->order as $item) {
            SamacheerClass::where('id', $item['id'])->update(['order' => $item['position']]);
        }

        return response()->json(['success' => true]);
    }

    public function requestDelete(Request $request, SamacheerClass $samacheerClass)
    {
        $request->validate(['reason' => 'required|string|max:1000']);

        $samacheerClass->status = 'delete_requested';
        $samacheerClass->delete_reason = $request->reason;
        $samacheerClass->save();

        return response()->json(['success' => 'Delete request submitted successfully.']);
    }
    public function create()
    {
        return view('admin.curriculum_admin.learning_categories.samacheer_classes.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {

        // dd($request);

        $request->validate([
            'class_name' => 'required|max:255',
            'thumb_image' => 'required|mimes:webp,png,jpeg,jpg|max:10000|dimensions:width=120,height=120',
            'description' => 'required',
        ]);

        $imageName = time() . "." . $request->thumb_image->extension();
        $request->thumb_image->move(public_path('samacheer_classes'), $imageName);

        SamacheerClass::create([
            'class_name' => $request->class_name,
            'thumb_image' => 'samacheer_classes/' . $imageName,
            'description' => $request->description,
            'status' => $request->status,
        ]);


        return redirect()->route('samacheer_classes.index')->with('success', 'Samacheer class Added Successfully!');
    }
    /**
     * Show the form for editing the specified resource.
     */

    public function edit(SamacheerClass $samacheerClass)
    {
        return view('admin.curriculum_admin.learning_categories.samacheer_classes.edit', compact('samacheerClass'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, SamacheerClass $samacheerClass)
    {
        $request->validate([
            'class_name' => 'required|max:255',
            'thumb_image' => 'nullable|mimes:webp,png,jpeg,jpg|max:10000|dimensions:width=120,height=120',
            'description' => 'required',
        ]);

        if ($request->hasFile('thumb_image')) {
            $image = $request->file('thumb_image');
            $imageName = time() . "." . $image->extension();
            $image->move(public_path('samacheer_classes'), $imageName);

            // Delete old image (if exists)
            if ($samacheerClass->thumb_image) {
                $oldImagePath = public_path($samacheerClass->thumb_image);
                if (file_exists($oldImagePath)) {
                    unlink($oldImagePath);
                }
            }
            $samacheerClass->thumb_image = 'samacheer_classes/' . $imageName;
        }

        // Update fields
        $samacheerClass->update([
            'class_name' => $request->class_name,
            'thumb_image' => $samacheerClass->thumb_image,
            'description' => $request->description,
            'status' => $request->status,
        ]);

        // Store the updated record ID and current page in the session
        session([
            'samacheer_class_current_page' => request()->input('page', session('current_page', 1)),
            'samacheer_class_updated_record_id' => $samacheerClass->id
        ]);

        return redirect()->route('samacheer_classes.index', ['page' => session('samacheer_class_current_page')])
            ->with('success', 'Samacheer Class Updated Successfully!');
    }

    public function approve(Request $request)
    {
        $activeTab = $request->query('tab', session('samacheer_class_approve_active_tab', 'pending'));
        session(['samacheer_class_approve_active_tab' => $activeTab]);

        $perPage = session('samacheer_class_approve_entries', 10);
        $selectedClass = session('samacheer_class_approve_class', '');

        $query = SamacheerClass::orderBy('order', 'asc');

        if (!empty($selectedClass)) {
            $query->where('class_name', $selectedClass);
        }

        $uniqueClasses = SamacheerClass::select('class_name')->distinct()->pluck('class_name');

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

        return view('admin.site_admin.learning_categories.samacheer_classes.approve', compact(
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
            'samacheer_class_approve_entries' => $request->input('entries', 10),
            'samacheer_class_approve_class' => $request->input('class_name', ''),
        ]);

        return response()->json(['success' => 'Filters applied successfully.']);
    }

    public function updateStatus(Request $request, SamacheerClass $samacheer_class)
    {
        $request->validate([
            'status' => 'required|in:pending,approved,disapproved',
            'reason' => 'nullable|required_if:status,disapproved|string|max:1000',
        ]);

        $samacheer_class->status = $request->status;
        $samacheer_class->reason = ($request->status == 'disapproved') ? $request->reason : null;
        if ($samacheer_class->status == 'approved') {
            $samacheer_class->delete_reason = null;
        }
        $samacheer_class->save();

        $message = match ($request->status) {
            'approved' => 'Samacheer Class has been approved!',
            'disapproved' => 'Samacheer Class has been disapproved!',
            'pending' => 'Samacheer Class marked as pending!',
        };

        return response()->json(['success' => $message]);
    }

    public function bulkUpdateStatus(Request $request)
    {
        $validator = \Illuminate\Support\Facades\Validator::make($request->all(), [
            'ids'   => 'required|array',
            'ids.*' => 'integer|exists:samacheer_classes,id',
            'status' => 'required|string|in:approved,disapproved,pending',
        ]);

        if ($validator->fails()) {
            return response()->json(['error' => $validator->errors()->first()], 422);
        }

        $ids = $request->input('ids');
        $status = $request->input('status');

        SamacheerClass::whereIn('id', $ids)->update([
            'status' => $status,
            'reason' => ($status == 'disapproved') ? 'Bulk action disapproval.' : null
        ]);

        return response()->json(['success' => count($ids) . ' items updated successfully.']);
    }

    public function show(SamacheerClass $samacheer_class)
    {
        return response()->json($samacheer_class);
    }


    public function destroy(SamacheerClass $samacheer_class)
    {
        $samacheer_class->delete();

        $message = 'Samacheer Class Deleted!';

        return response()->json([
            'success' => $message,
            'status' => 'delete'
        ]);
    }
}
