<?php

namespace App\Http\Controllers\Admin\SiteMenu;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Admin\SiteMenu\StarContent;

class StarContentController extends Controller
{
    public function index(Request $request)
    {
        $perPage = session('starcontent_entries', 10);
        $selectedName = session('starcontent_name', '');
        $selectedLink = session('starcontent_link', '');
        $status = session('starcontent_status', 'all');
        $currentPage = $request->input('page', session('starcontent_current_page', 1));

        $uniqueNames = StarContent::select('name')->distinct()->pluck('name');

        $query = StarContent::orderBy('order', 'asc');

        if (!empty($selectedName)) {
            $query->where('name', $selectedName);
        }
        if (!empty($selectedLink)) {
            $query->where('youtube_link', $selectedLink);
        }
        if ($status && $status !== 'all') {
            $query->where('status', $status);
        }

        $starcontents = $query->paginate($perPage);

        if ($starcontents->isEmpty() && $currentPage > 1) {
            $lastPage = $starcontents->lastPage();
            return redirect()->route('starcontents.index', ['page' => $lastPage]);
        }

        session(['starcontent_current_page' => $starcontents->currentPage()]);

        $countQuery = StarContent::query();
        if (!empty($selectedName)) {
            $countQuery->where('name', $selectedName);
        }
        if (!empty($selectedLink)) {
            $countQuery->where('youtube_link', $selectedLink);
        }

        $counts = [
            'all' => (clone $countQuery)->count(),
            'pending' => (clone $countQuery)->where('status', 'pending')->count(),
            'approved' => (clone $countQuery)->where('status', 'approved')->count(),
            'disapproved' => (clone $countQuery)->where('status', 'disapproved')->count(),
            'delete_requested' => (clone $countQuery)->where('status', 'delete_requested')->count(),
        ];

        return view('admin.curriculum_admin.starcontents.index', compact('starcontents', 'perPage', 'uniqueNames', 'selectedName', 'selectedLink', 'counts'));
    }

    public function filter(Request $request)
    {
        session([
            'starcontent_entries' => $request->entries,
            'starcontent_name' => $request->name,
            'starcontent_link' => $request->youtube_link,
            'starcontent_status' => $request->status,
        ]);

        if ($request->ajax() && $request->has('name') && !$request->has('entries') && !$request->has('status')) {
            $links = StarContent::where('name', $request->name)->pluck('youtube_link');
            return response()->json(['links' => $links]);
        }

        return response()->json(['success' => true]);
    }

    public function reorder()
    {
        $starcontents = StarContent::where('status', 'approved')->orderBy('order', 'asc')->get();
        return view('admin.curriculum_admin.starcontents.reorder', compact('starcontents'));
    }

    public function saveOrder(Request $request)
    {
        $request->validate([
            'order' => 'required|array',
        ]);

        foreach ($request->order as $item) {
            StarContent::where('id', $item['id'])->update(['order' => $item['position']]);
        }

        return response()->json(['success' => true]);
    }

    public function requestDelete(Request $request, $id)
    {
        $request->validate(['reason' => 'required|string|max:1000']);

        $starcontent = StarContent::findOrFail($id);
        $starcontent->status = 'delete_requested';
        $starcontent->delete_reason = $request->reason;
        $starcontent->save();

        return response()->json(['success' => 'Delete request submitted successfully.']);
    }

    public function create()
    {
        return view('admin.curriculum_admin.starcontents.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|max:255',
            'youtube_link' => 'required',
        ]);

        StarContent::create($request->only(['name', 'youtube_link', 'status']));

        return redirect()->route('starcontents.index')->with('success', 'Star Content Added Successfully!');
    }

    public function edit($id)
    {
        $starcontent = StarContent::findOrFail($id);
        return view('admin.curriculum_admin.starcontents.edit', compact('starcontent'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|max:255',
            'youtube_link' => 'required',
        ]);

        $starcontent = StarContent::findOrFail($id);
        $starcontent->update($request->only(['name', 'youtube_link', 'status']));

        session([
            'starcontent_current_page' => request()->input('page', session('starcontent_current_page', 1)),
            'starcontent_updated_record_id' => $starcontent->id
        ]);

        return redirect()->route('starcontents.index', ['page' => session('starcontent_current_page')])
            ->with('success', 'Star Content Updated Successfully!');
    }

    public function approve(Request $request)
    {
        $activeTab = $request->query('tab', session('starcontent_approve_active_tab', 'pending'));
        session(['starcontent_approve_active_tab' => $activeTab]);

        $perPage = session('starcontent_approve_entries', 10);
        $selectedName = session('starcontent_approve_name', '');

        $query = StarContent::orderBy('order', 'asc');

        if (!empty($selectedName)) {
            $query->where('name', $selectedName);
        }

        $uniqueNames = StarContent::select('name')->distinct()->pluck('name');

        $pendingContents = (clone $query)->whereIn('status', ['pending', 'updated_pending'])->paginate($perPage, ['*'], 'pending_page')->withQueryString();
        $approvedContents = (clone $query)->where('status', 'approved')->paginate($perPage, ['*'], 'approved_page')->withQueryString();
        $disapprovedContents = (clone $query)->where('status', 'disapproved')->paginate($perPage, ['*'], 'disapproved_page')->withQueryString();
        $deleteRequestedContents = (clone $query)->where('status', 'delete_requested')->paginate($perPage, ['*'], 'delete_requested_page')->withQueryString();

        $counts = [
            'pending' => (clone $query)->whereIn('status', ['pending', 'updated_pending'])->count(),
            'approved' => (clone $query)->where('status', 'approved')->count(),
            'disapproved' => (clone $query)->where('status', 'disapproved')->count(),
            'delete_requested' => (clone $query)->where('status', 'delete_requested')->count(),
        ];

        return view('admin.site_admin.site_menus.starcontents.approve', compact(
            'pendingContents',
            'approvedContents',
            'disapprovedContents',
            'deleteRequestedContents',
            'perPage',
            'uniqueNames',
            'selectedName',
            'counts',
            'activeTab'
        ));
    }

    public function applyFilters(Request $request)
    {
        session([
            'starcontent_approve_entries' => $request->input('entries', 10),
            'starcontent_approve_name' => $request->input('name', ''),
        ]);

        return response()->json(['success' => 'Filters applied successfully.']);
    }
    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:pending,approved,disapproved',
            'reason' => 'nullable|required_if:status,disapproved|string|max:1000',
        ]);

        $starcontent = StarContent::findOrFail($id);
        $starcontent->status = $request->status;
        $starcontent->reason = ($request->status == 'disapproved') ? $request->reason : null;
        if ($starcontent->status == 'approved') {
            $starcontent->delete_reason = null;
        }
        $starcontent->save();

        $message = match ($request->status) {
            'approved' => 'Star Content has been approved!',
            'disapproved' => 'Star Content has been disapproved!',
            'pending' => 'Star Content marked as pending!',
        };

        return response()->json(['success' => $message]);
    }

    public function bulkUpdateStatus(Request $request)
    {
        $validator = \Illuminate\Support\Facades\Validator::make($request->all(), [
            'ids'   => 'required|array',
            'ids.*' => 'integer|exists:star_contents,id',
            'status' => 'required|string|in:approved,disapproved,pending',
        ]);

        if ($validator->fails()) {
            return response()->json(['error' => $validator->errors()->first()], 422);
        }

        $ids = $request->input('ids');
        $status = $request->input('status');

        StarContent::whereIn('id', $ids)->update([
            'status' => $status,
            'reason' => ($status == 'disapproved') ? 'Bulk action disapproval.' : null
        ]);

        return response()->json(['success' => count($ids) . ' items updated successfully.']);
    }

    public function show($id)
    {
        $starcontent = StarContent::findOrFail($id);
        return response()->json($starcontent);
    }

    public function destroy($id)
    {
        $starcontent = StarContent::findOrFail($id);
        $starcontent->delete();
        return response()->json(['success' => 'Star Content Deleted!', 'status' => 'delete']);
    }

    public function studentView()
    {
        $starContents = StarContent::where('status', 'approved')
            ->orderBy('order', 'asc')
            ->get();

        return view('student-portal.star-contents', compact('starContents'));
    }
}
