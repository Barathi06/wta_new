<?php

namespace App\Http\Controllers\Admin\SiteMenu;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Admin\SiteMenu\Librarytype;

class LibrarytypeController extends Controller
{
    public function index(Request $request)
    {
        $perPage = session('libtype_entries', 10);
        $status = session('libtype_status', 'all');
        $currentPage = $request->input('page', session('libtype_current_page', 1));

        $query = Librarytype::orderBy('order', 'asc');

        if ($status && $status !== 'all') {
            $query->where('status', $status);
        }

        $librarytypes = $query->paginate($perPage);

        if ($librarytypes->isEmpty() && $currentPage > 1) {
            $lastPage = $librarytypes->lastPage();
            return redirect()->route('librarytypes.index', ['page' => $lastPage]);
        }

        session(['libtype_current_page' => $librarytypes->currentPage()]);

        $countQuery = Librarytype::query();

        $counts = [
            'all' => (clone $countQuery)->count(),
            'pending' => (clone $countQuery)->where('status', 'pending')->count(),
            'approved' => (clone $countQuery)->where('status', 'approved')->count(),
            'disapproved' => (clone $countQuery)->where('status', 'disapproved')->count(),
            'delete_requested' => (clone $countQuery)->where('status', 'delete_requested')->count(),
        ];

        return view('admin.curriculum_admin.site_menus.librarytypes.index', compact('librarytypes', 'perPage', 'counts'));
    }

    public function filter(Request $request)
    {
        session([
            'libtype_entries' => $request->entries,
            'libtype_status' => $request->status,
        ]);

        return response()->json(['success' => true]);
    }

    public function reorder()
    {
        $librarytypes = Librarytype::where('status', 'approved')->orderBy('order', 'asc')->get();
        return view('admin.curriculum_admin.site_menus.librarytypes.reorder', compact('librarytypes'));
    }

    public function saveOrder(Request $request)
    {
        $request->validate([
            'order' => 'required|array',
        ]);

        foreach ($request->order as $item) {
            Librarytype::where('id', $item['id'])->update(['order' => $item['position']]);
        }

        return response()->json(['success' => true]);
    }

    public function requestDelete(Request $request, Librarytype $librarytype)
    {
        $request->validate(['reason' => 'required|string|max:1000']);

        $librarytype->status = 'delete_requested';
        $librarytype->delete_reason = $request->reason;
        $librarytype->save();

        return response()->json(['success' => 'Delete request submitted successfully.']);
    }

    public function create()
    {
        return view('admin.curriculum_admin.site_menus.librarytypes.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'type' => 'required|max:255',
        ]);

        Librarytype::create($request->only(['type', 'status']));

        return redirect()->route('librarytypes.index')->with('success', 'Library Type Added Successfully!');
    }

    public function edit(Librarytype $librarytype)
    {
        return view('admin.curriculum_admin.site_menus.librarytypes.edit', compact('librarytype'));
    }

    public function update(Request $request, Librarytype $librarytype)
    {
        $request->validate([
            'type' => 'required|max:255',
        ]);

        $librarytype->update($request->only(['type', 'status']));

        // Store the updated record ID and current page in the session
        session([
            'libtype_current_page' => request()->input('page', session('libtype_current_page', 1)),
            'libtype_updated_record_id' => $librarytype->id
        ]);

        return redirect()->route('librarytypes.index', ['page' => session('libtype_current_page')])
            ->with('success', 'Library Type Updated Successfully!');
    }


    public function approve(Request $request)
    {
        $activeTab = $request->query('tab', session('librarytype_approve_active_tab', 'pending'));
        session(['librarytype_approve_active_tab' => $activeTab]);

        $perPage = session('librarytype_approve_entries', 10);
        $selectedType = session('librarytype_approve_type', '');

        $query = Librarytype::orderBy('order', 'asc');

        if (!empty($selectedType)) {
            $query->where('type', $selectedType);
        }

        $uniqueTypes = Librarytype::select('type')->distinct()->pluck('type');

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

        return view('admin.site_admin.site_menus.librarytypes.approve', compact(
            'pendingPages',
            'approvedPages',
            'disapprovedPages',
            'deleteRequestedPages',
            'perPage',
            'uniqueTypes',
            'selectedType',
            'counts',
            'activeTab'
        ));
    }

    public function applyFilters(Request $request)
    {
        session([
            'librarytype_approve_entries' => $request->input('entries', 10),
            'librarytype_approve_type' => $request->input('type', ''),
        ]);

        return response()->json(['success' => 'Filters applied successfully.']);
    }

    public function updateStatus(Request $request, Librarytype $librarytype)
    {
        $request->validate([
            'status' => 'required|in:pending,approved,disapproved',
            'reason' => 'nullable|required_if:status,disapproved|string|max:1000',
        ]);

        $librarytype->status = $request->status;
        $librarytype->reason = ($request->status == 'disapproved') ? $request->reason : null;
        if ($librarytype->status == 'approved') {
            $librarytype->delete_reason = null;
        }
        $librarytype->save();

        $message = match ($request->status) {
            'approved' => 'Library Type has been approved!',
            'disapproved' => 'Library Type has been disapproved!',
            'pending' => 'Library Type marked as pending!',
        };

        return response()->json(['success' => $message]);
    }

    public function bulkUpdateStatus(Request $request)
    {
        $validator = \Illuminate\Support\Facades\Validator::make($request->all(), [
            'ids'   => 'required|array',
            'ids.*' => 'integer|exists:librarytypes,id',
            'status' => 'required|string|in:approved,disapproved,pending',
        ]);

        if ($validator->fails()) {
            return response()->json(['error' => $validator->errors()->first()], 422);
        }

        $ids = $request->input('ids');
        $status = $request->input('status');

        Librarytype::whereIn('id', $ids)->update([
            'status' => $status,
            'reason' => ($status == 'disapproved') ? 'Bulk action disapproval.' : null
        ]);

        return response()->json(['success' => count($ids) . ' items updated successfully.']);
    }

    public function show(Librarytype $librarytype)
    {
        return response()->json($librarytype);
    }


    public function destroy(Librarytype $librarytype)
    {
        $librarytype->delete();

        $message = 'Librarytype Deleted!';

        return response()->json([
            'success' => $message,
            'status' => 'delete'
        ]);
    }
}
