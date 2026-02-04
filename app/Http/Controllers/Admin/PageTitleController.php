<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Models\Admin\PageTitle;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;

class PageTitleController extends Controller
{
    public function index(Request $request)
    {
        $perPage = session('pagetitle_entries', 10);
        $selectedName = session('pagetitle_name', '');
        $selectedTitle = session('pagetitle_title', '');
        $status = session('pagetitle_status', 'all');
        $currentPage = $request->input('page', session('pagetitle_current_page', 1));

        $uniquePageNames = PageTitle::select('name')->distinct()->pluck('name');

        $query = PageTitle::orderBy('order', 'asc');

        if (!empty($selectedName)) {
            $query->where('name', $selectedName);
        }
        if (!empty($selectedTitle)) {
            $query->where('title', $selectedTitle);
        }

        if ($status && $status !== 'all') {
            $query->where('status', $status);
        }

        $pagetitles = $query->paginate($perPage);

        if ($pagetitles->isEmpty() && $currentPage > 1) {
            $lastPage = $pagetitles->lastPage();
            return redirect()->route('pagetitles.index', ['page' => $lastPage]);
        }

        session(['pagetitle_current_page' => $pagetitles->currentPage()]);

        $countQuery = PageTitle::query();
        if (!empty($selectedName)) {
            $countQuery->where('name', $selectedName);
        }
        if (!empty($selectedTitle)) {
            $countQuery->where('title', $selectedTitle);
        }

        $counts = [
            'all' => (clone $countQuery)->count(),
            'pending' => (clone $countQuery)->where('status', 'pending')->count(),
            'approved' => (clone $countQuery)->where('status', 'approved')->count(),
            'disapproved' => (clone $countQuery)->where('status', 'disapproved')->count(),
            'delete_requested' => (clone $countQuery)->where('status', 'delete_requested')->count(),
        ];

        return view('admin.curriculum_admin.pagetitles.index', compact('pagetitles', 'perPage', 'uniquePageNames', 'selectedName', 'selectedTitle', 'counts'));
    }

    public function filter(Request $request)
    {
        session([
            'pagetitle_entries' => $request->entries,
            'pagetitle_name' => $request->name,
            'pagetitle_title' => $request->title,
            'pagetitle_status' => $request->status,
        ]);

        if ($request->has('name')) {
            $titles = PageTitle::where('name', $request->name)->pluck('title');
            return response()->json(['success' => true, 'titles' => $titles]);
        }

        return response()->json(['success' => true]);
    }

    public function reorder(Request $request)
    {
        $query = PageTitle::where('status', 'approved')->orderBy('order', 'asc');

        if ($request->has('name') && !empty($request->name)) {
            $query->where('name', $request->name);
        }

        $pagetitles = $query->get();

        if ($request->ajax()) {
            return response()->json($pagetitles);
        }

        $uniquePageNames = PageTitle::select('name')->distinct()->pluck('name');

        return view('admin.curriculum_admin.pagetitles.reorder', compact('pagetitles', 'uniquePageNames'));
    }

    public function saveOrder(Request $request)
    {
        $request->validate([
            'order' => 'required|array',
        ]);

        foreach ($request->order as $item) {
            PageTitle::where('id', $item['id'])->update(['order' => $item['position']]);
        }

        return response()->json(['success' => true]);
    }

    public function requestDelete(Request $request, PageTitle $pagetitle)
    {
        $request->validate(['reason' => 'required|string|max:1000']);

        $pagetitle->status = 'delete_requested';
        $pagetitle->delete_reason = $request->reason;
        $pagetitle->save();

        return response()->json(['success' => 'Delete request submitted successfully.']);
    }

    public function create()
    {
        return view('admin.curriculum_admin.pagetitles.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|max:255',
            'title' => 'required',
            'description' => 'required',
            'keywords' => 'required',
        ]);

        PageTitle::create($request->only(['name', 'title', 'description', 'keywords', 'status']));

        return redirect()->route('pagetitles.index')->with('success', 'Page Title Added Successfully!');
    }

    public function edit(PageTitle $pagetitle)
    {
        return view('admin.curriculum_admin.pagetitles.edit', compact('pagetitle'));
    }

    public function update(Request $request, PageTitle $pagetitle)
    {
        $request->validate([
            'name' => 'required|max:255',
            'title' => 'required',
            'description' => 'required',
            'keywords' => 'required',
        ]);

        $pagetitle->update($request->only(['name', 'title', 'description', 'keywords', 'status']));

        // Store the updated record ID and current page in the session
        session([
            'pagetitle_current_page' => request()->input('page', session('pagetitle_current_page', 1)),
            'pagetitle_updated_record_id' => $pagetitle->id
        ]);

        return redirect()->route('pagetitles.index', ['page' => session('pagetitle_current_page')])
            ->with('success', 'Page Title Updated Successfully!');
    }

    public function approve(Request $request)
    {
        $activeTab = $request->query('tab', session('pagetitle_approve_active_tab', 'pending'));
        session(['pagetitle_approve_active_tab' => $activeTab]);

        $perPage = session('pagetitle_approve_entries', 10);
        $selectedName = session('pagetitle_approve_name', '');
        $selectedTitle = session('pagetitle_approve_title', '');

        $query = PageTitle::orderBy('id', 'desc');

        if (!empty($selectedName)) {
            $query->where('name', $selectedName);
        }
        if (!empty($selectedTitle)) {
            $query->where('title', $selectedTitle);
        }

        $uniquePageNames = PageTitle::select('name')->distinct()->pluck('name');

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

        return view('admin.site_admin.pagetitles.approve', compact(
            'pendingPages',
            'approvedPages',
            'disapprovedPages',
            'deleteRequestedPages',
            'perPage',
            'uniquePageNames',
            'selectedName',
            'selectedTitle',
            'counts',
            'activeTab'
        ));
    }

    public function applyFilters(Request $request)
    {
        session([
            'pagetitle_approve_entries' => $request->input('entries', 10),
            'pagetitle_approve_name' => $request->input('name', ''),
            'pagetitle_approve_title' => $request->input('title', ''),
        ]);

        if ($request->has('name')) {
            $titles = PageTitle::where('name', $request->name)->pluck('title');
            return response()->json(['success' => true, 'titles' => $titles]);
        }

        return response()->json(['success' => 'Filters applied successfully.']);
    }

    public function updateStatus(Request $request, PageTitle $pagetitle)
    {
        $request->validate([
            'status' => 'required|in:pending,approved,disapproved',
            'reason' => 'nullable|required_if:status,disapproved|string|max:1000',
        ]);

        $pagetitle->status = $request->status;

        // Disapprove செய்தால் Reason சேமிக்கப்படும், இல்லையென்றால் Null
        $pagetitle->reason = ($request->status == 'disapproved') ? $request->reason : null;

        // Approve செய்தால் பழைய Delete Reason நீக்கப்படும்
        if ($pagetitle->status == 'approved') {
            $pagetitle->delete_reason = null;
        }

        $pagetitle->save();

        $message = match ($request->status) {
            'approved' => 'Page Title has been approved!',
            'disapproved' => 'Page Title has been disapproved!',
            'pending' => 'Page Title marked as pending!',
        };

        return response()->json(['success' => $message]);
    }

    public function bulkUpdateStatus(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'ids'   => 'required|array',
            'ids.*' => 'integer|exists:page_titles,id',
            'status' => 'required|string|in:approved,disapproved,pending',
        ]);

        if ($validator->fails()) {
            return response()->json(['error' => $validator->errors()->first()], 422);
        }

        $ids = $request->input('ids');
        $status = $request->input('status');

        PageTitle::whereIn('id', $ids)->update([
            'status' => $status,
            'reason' => ($status == 'disapproved') ? 'Bulk action disapproval.' : null
        ]);

        return response()->json(['success' => count($ids) . ' items updated successfully.']);
    }

    public function show(PageTitle $pagetitle)
    {
        return response()->json($pagetitle);
    }


    public function destroy(PageTitle $pagetitle)
    {
        $pagetitle->delete();

        $message = 'Page Title Deleted!';

        return response()->json([
            'success' => $message,
            'status' => 'delete'
        ]);
    }
}
