<?php

namespace App\Http\Controllers\Admin\SiteMenu;


use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Admin\SiteMenu\Mainmenu;
use Illuminate\Support\Facades\Validator;

class MainmenuController extends Controller
{
    public function index(Request $request)
    {
        $perPage = session('mainmenu_entries', 10);
        $selectedName = session('mainmenu_name', '');
        $status = session('mainmenu_status', 'all');
        $currentPage = $request->input('page', session('mainmenu_current_page', 1));

        $uniquePageNames = Mainmenu::select('name')->distinct()->pluck('name');

        $query = Mainmenu::orderBy('order', 'asc');

        if (!empty($selectedName)) {
            $query->where('name', $selectedName);
        }

        if ($status && $status !== 'all') {
            $query->where('status', $status);
        }

        $mainmenus = $query->paginate($perPage);

        if ($mainmenus->isEmpty() && $currentPage > 1) {
            $lastPage = $mainmenus->lastPage();
            return redirect()->route('mainmenus.index', ['page' => $lastPage]);
        }

        session(['mainmenu_current_page' => $mainmenus->currentPage()]);
        $countQuery = Mainmenu::query();
        if (!empty($selectedName)) {
            $countQuery->where('name', $selectedName);
        }

        $counts = [
            'all' => (clone $countQuery)->count(),
            'pending' => (clone $countQuery)->where('status', 'pending')->count(),
            'approved' => (clone $countQuery)->where('status', 'approved')->count(),
            'disapproved' => (clone $countQuery)->where('status', 'disapproved')->count(),
            'delete_requested' => (clone $countQuery)->where('status', 'delete_requested')->count(),
        ];

        return view('admin.curriculum_admin.site_menus.mainmenus.index', compact('mainmenus', 'perPage', 'uniquePageNames', 'selectedName', 'counts'));
    }

    public function filter(Request $request)
    {
        session([
            'mainmenu_entries' => $request->entries,
            'mainmenu_name' => $request->name,
            'mainmenu_status' => $request->status,
        ]);

        return response()->json(['success' => true]);
    }

    public function reorder(Request $request)
    {
        $query = Mainmenu::where('status', 'approved')->orderBy('order', 'asc');

        if ($request->has('name') && !empty($request->name)) {
            $query->where('name', $request->name);
        }

        $mainmenus = $query->get();

        if ($request->ajax()) {
            return response()->json($mainmenus);
        }

        $uniquePageNames = Mainmenu::select('name')->distinct()->pluck('name');

        return view('admin.curriculum_admin.site_menus.mainmenus.reorder', compact('mainmenus', 'uniquePageNames'));
    }

    public function saveOrder(Request $request)
    {
        $request->validate([
            'order' => 'required|array',
        ]);

        foreach ($request->order as $item) {
            Mainmenu::where('id', $item['id'])->update(['order' => $item['position']]);
        }

        return response()->json(['success' => true]);
    }

    public function requestDelete(Request $request, Mainmenu $mainmenu)
    {
        $request->validate(['reason' => 'required|string|max:1000']);

        $mainmenu->status = 'delete_requested';
        $mainmenu->delete_reason = $request->reason;
        $mainmenu->save();

        return response()->json(['success' => 'Delete request submitted successfully.']);
    }

    public function create()
    {
        return view('admin.curriculum_admin.site_menus.mainmenus.create');
    }

    public function store(Request $request)
    {

        $request->validate([
            'name' => 'required|max:255',
            'image' => 'required|mimes:webp,png|max:10000|dimensions:width=50,height=50',
        ]);

        $imageName = time() . "." . $request->image->extension();
        $request->image->move(public_path('main_menus'), $imageName);

        Mainmenu::create([
            'name' => $request->name,
            'image' => 'main_menus/' . $imageName,
            'status' => $request->status,

        ]);

        return redirect()->route('mainmenus.index')->with('success', 'Mainmenu Added Successfully!');
    }

    public function edit(Mainmenu $mainmenu)
    {
        return view('admin.curriculum_admin.site_menus.mainmenus.edit', compact('mainmenu'));
    }

    public function update(Request $request, Mainmenu $mainmenu)
    {
        $request->validate([
            'name' => 'required|max:255',
            'image' => 'nullable|mimes:webp,png|max:10000|dimensions:width=50,height=50',
        ]);

        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $imageName = time() . "." . $image->extension();
            $image->move(public_path('main_menus'), $imageName);

            // Delete old image (if exists)
            if ($mainmenu->image) {
                $oldImagePath = public_path($mainmenu->image);
                if (file_exists($oldImagePath)) {
                    unlink($oldImagePath);
                }
            }
            $mainmenu->image = 'main_menus/' . $imageName;
        }

        // Update fields
        $mainmenu->update([
            'name' => $request->name,
            'image' => $mainmenu->image, // Ensure image is updated if changed
            'status' => $request->status,
        ]);

        // Store the updated record ID and current page in the session
        session([
            'mainmenu_current_page' => request()->input('page', session('mainmenu_current_page', 1)),
            'mainmenu_updated_record_id' => $mainmenu->id
        ]);

        return redirect()->route('mainmenus.index', ['page' => session('mainmenu_current_page')])
            ->with('success', 'Mainmenu Updated Successfully!');
    }

    public function approve(Request $request)
    {
        $activeTab = $request->query('tab', session('mainmenu_approve_active_tab', 'pending'));
        session(['mainmenu_approve_active_tab' => $activeTab]);

        $perPage = session('mainmenu_approve_entries', 10);
        $selectedName = session('mainmenu_approve_name', '');

        $query = Mainmenu::orderBy('order', 'asc');

        if (!empty($selectedName)) {
            $query->where('name', $selectedName);
        }

        $uniquename = Mainmenu::select('name')->distinct()->pluck('name');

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

        return view('admin.site_admin.site_menus.mainmenus.approve', compact(
            'pendingPages',
            'approvedPages',
            'disapprovedPages',
            'deleteRequestedPages',
            'perPage',
            'uniquename',
            'selectedName',
            'counts',
            'activeTab'
        ));
    }

    public function applyFilters(Request $request)
    {
        session([
            'mainmenu_approve_entries' => $request->input('entries', 10),
            'mainmenu_approve_name' => $request->input('name', ''),
        ]);

        return response()->json(['success' => 'Filters applied successfully.']);
    }

    public function updateStatus(Request $request, Mainmenu $mainmenu)
    {
        $request->validate([
            'status' => 'required|in:pending,approved,disapproved',
            'reason' => 'nullable|required_if:status,disapproved|string|max:1000',
        ]);

        $mainmenu->status = $request->status;
        $mainmenu->reason = ($request->status == 'disapproved') ? $request->reason : null;
        if ($mainmenu->status == 'approved') {
            $mainmenu->delete_reason = null;
        }
        $mainmenu->save();

        $message = match ($request->status) {
            'approved' => 'Mainmenu has been approved!',
            'disapproved' => 'Mainmenu has been disapproved!',
            'pending' => 'Mainmenu marked as pending!',
        };

        return response()->json(['success' => $message]);
    }

    public function bulkUpdateStatus(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'ids'   => 'required|array',
            'ids.*' => 'integer|exists:main_menus,id',
            'status' => 'required|string|in:approved,disapproved,pending',
        ]);

        if ($validator->fails()) {
            return response()->json(['error' => $validator->errors()->first()], 422);
        }

        $ids = $request->input('ids');
        $status = $request->input('status');

        Mainmenu::whereIn('id', $ids)->update([
            'status' => $status,
            'reason' => ($status == 'disapproved') ? 'Bulk action disapproval.' : null
        ]);

        return response()->json(['success' => count($ids) . ' items updated successfully.']);
    }

    public function show(Mainmenu $mainmenu)
    {
        return response()->json($mainmenu);
    }

    public function destroy(Mainmenu $mainmenu)
    {
        $mainmenu->delete();
        return response()->json(['success' => 'Mainmenu Deleted!', 'status' => 'delete']);
    }
}
