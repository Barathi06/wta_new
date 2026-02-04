<?php

namespace App\Http\Controllers\Admin\SiteMenu;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Admin\SiteMenu\Submenu;
use App\Models\Admin\SiteMenu\Mainmenu;
use Illuminate\Support\Facades\Validator;

class SubmenuController extends Controller
{
    public function index(Request $request)
    {
        $perPage = session('submenu_entries', 10);
        $selectedName = session('submenu_name', '');
        $selectedMainmenu = session('submenu_mainmenu_name', '');
        $status = session('submenu_status', 'all');
        $currentPage = $request->input('page', session('submenu_current_page', 1));

        $uniquePageNames = Submenu::select('name')->distinct()->pluck('name');
        $uniqueMainmenuNames = Mainmenu::where('status', 'approved')->select('name')->distinct()->pluck('name');

        $query = Submenu::orderBy('order', 'asc');

        if (!empty($selectedName)) {
            $query->where('name', $selectedName);
        }

        if (!empty($selectedMainmenu)) {
            $query->where('mainmenu_name', $selectedMainmenu);
        }

        if ($status && $status !== 'all') {
            $query->where('status', $status);
        }

        $submenus = $query->paginate($perPage);

        if ($submenus->isEmpty() && $currentPage > 1) {
            $lastPage = $submenus->lastPage();
            return redirect()->route('submenus.index', ['page' => $lastPage]);
        }

        session(['submenu_current_page' => $submenus->currentPage()]);

        $countQuery = Submenu::query();
        if (!empty($selectedName)) {
            $countQuery->where('name', $selectedName);
        }
        if (!empty($selectedMainmenu)) {
            $countQuery->where('mainmenu_name', $selectedMainmenu);
        }

        $counts = [
            'all' => (clone $countQuery)->count(),
            'pending' => (clone $countQuery)->where('status', 'pending')->count(),
            'approved' => (clone $countQuery)->where('status', 'approved')->count(),
            'disapproved' => (clone $countQuery)->where('status', 'disapproved')->count(),
            'delete_requested' => (clone $countQuery)->where('status', 'delete_requested')->count(),
        ];

        return view('admin.curriculum_admin.site_menus.submenus.index', compact('submenus', 'perPage', 'uniquePageNames', 'uniqueMainmenuNames', 'selectedName', 'selectedMainmenu', 'counts'));
    }

    public function filter(Request $request)
    {
        session([
            'submenu_entries' => $request->entries,
            'submenu_name' => $request->name,
            'submenu_mainmenu_name' => $request->mainmenu_name,
            'submenu_status' => $request->status,
        ]);

        return response()->json(['success' => true]);
    }

    public function reorder(Request $request)
    {
        $query = Submenu::where('status', 'approved')->orderBy('order', 'asc');

        if ($request->has('mainmenu_name') && !empty($request->mainmenu_name)) {
            $query->where('mainmenu_name', $request->mainmenu_name);
        }

        $submenus = $query->get();

        if ($request->ajax()) {
            return response()->json($submenus);
        }

        $mainMenuNames = Submenu::where('status', 'approved')->select('mainmenu_name')->distinct()->pluck('mainmenu_name');

        return view('admin.curriculum_admin.site_menus.submenus.reorder', compact('submenus', 'mainMenuNames'));
    }

    public function saveOrder(Request $request)
    {
        $request->validate([
            'order' => 'required|array',
        ]);

        foreach ($request->order as $item) {
            Submenu::where('id', $item['id'])->update(['order' => $item['position']]);
        }

        return response()->json(['success' => true]);
    }

    public function requestDelete(Request $request, Submenu $submenu)
    {
        $request->validate(['reason' => 'required|string|max:1000']);

        $submenu->status = 'delete_requested';
        $submenu->delete_reason = $request->reason;
        $submenu->save();

        return response()->json(['success' => 'Delete request submitted successfully.']);
    }

    public function create()
    {
        $mainMenuNames = Mainmenu::where('status', 'approved')->select('name')->distinct()->pluck('name');
        return view('admin.curriculum_admin.site_menus.submenus.create', compact('mainMenuNames'));
    }


    public function store(Request $request)
    {
        $request->validate([
            'mainmenu_name' => 'required|max:255',
            'name' => 'required|max:255',
            'description' => 'required|string',
            'image' => 'required|mimes:webp,png|max:10000|dimensions:width=120,height=120',
        ]);

        $imageName = time() . "." . $request->image->extension();
        $request->image->move(public_path('sub_menus'), $imageName);

        Submenu::create([
            'mainmenu_name' => $request->mainmenu_name,
            'name' => $request->name,
            'description' => $request->description,
            'image' => 'sub_menus/' . $imageName,
            'our_stages' => $request->our_stages ?? 'no',
            'status' => $request->status,
        ]);


        return redirect()->route('submenus.index')->with('success', 'Submenu Added Successfully!');
    }

    public function edit(Submenu $submenu)
    {
        $mainMenuNames = Mainmenu::where('status', 'approved')->select('name')->distinct()->pluck('name');
        return view('admin.curriculum_admin.site_menus.submenus.edit', compact('submenu', 'mainMenuNames'));
    }




    public function update(Request $request, Submenu $submenu)
    {
        $request->validate([
            'mainmenu_name' => 'required|max:255',
            'name' => 'required|max:255',
            'description' => 'required|string',
            'image' => 'nullable|mimes:webp,png|max:10000|dimensions:width=120,height=120',
        ]);

        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $imageName = time() . "." . $image->extension();
            $image->move(public_path('sub_menus'), $imageName);

            // Delete old image (if exists)
            if ($submenu->image) {
                $oldImagePath = public_path($submenu->image);
                if (file_exists($oldImagePath)) {
                    unlink($oldImagePath);
                }
            }
            $submenu->image = 'sub_menus/' . $imageName;
        }

        // Update fields
        $submenu->update([
            'mainmenu_name' => $request->mainmenu_name,
            'name' => $request->name,
            'description' => $request->description,
            'image' => $submenu->image,
            'our_stages' => $request->our_stages ?? 'no',
            'status' => $request->status,
        ]);

        // Store the updated record ID and current page in the session
        session([
            'submenu_current_page' => request()->input('page', session('submenu_current_page', 1)),
            'submenu_updated_record_id' => $submenu->id
        ]);

        return redirect()->route('submenus.index', ['page' => session('submenu_current_page')])
            ->with('success', 'Submenu Updated Successfully!');
    }

    public function approve(Request $request)
    {
        $activeTab = $request->query('tab', session('submenu_approve_active_tab', 'pending'));
        session(['submenu_approve_active_tab' => $activeTab]);

        $perPage = session('submenu_approve_entries', 10);
        $selectedMainmenu = session('submenu_approve_mainmenu', '');

        $query = Submenu::orderBy('order', 'asc');

        if (!empty($selectedMainmenu)) {
            $query->where('mainmenu_name', $selectedMainmenu);
        }

        $uniqueMainmenuNames = Mainmenu::where('status', 'approved')
            ->distinct()
            ->pluck('name');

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

        return view('admin.site_admin.site_menus.submenus.approve', compact(
            'pendingPages',
            'approvedPages',
            'disapprovedPages',
            'deleteRequestedPages',
            'perPage',
            'uniqueMainmenuNames',
            'selectedMainmenu',
            'counts',
            'activeTab'
        ));
    }

    public function applyFilters(Request $request)
    {
        session([
            'submenu_approve_entries' => $request->input('entries', 10),
            'submenu_approve_mainmenu' => $request->input('mainmenu', ''),
        ]);

        return response()->json(['success' => 'Filters applied successfully.']);
    }


    public function updateStatus(Request $request, Submenu $submenu)
    {
        $request->validate([
            'status' => 'required|in:pending,approved,disapproved',
            'reason' => 'nullable|required_if:status,disapproved|string|max:1000',
        ]);

        $submenu->status = $request->status;
        $submenu->reason = ($request->status == 'disapproved') ? $request->reason : null;
        if ($submenu->status == 'approved') {
            $submenu->delete_reason = null;
        }
        $submenu->save();

        $message = match ($request->status) {
            'approved' => 'Submenu has been approved!',
            'disapproved' => 'Submenu has been disapproved!',
            'pending' => 'Submenu marked as pending!',
        };

        return response()->json(['success' => $message]);
    }

    public function bulkUpdateStatus(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'ids'   => 'required|array',
            'ids.*' => 'integer|exists:sub_menus,id',
            'status' => 'required|string|in:approved,disapproved,pending',
        ]);

        if ($validator->fails()) {
            return response()->json(['error' => $validator->errors()->first()], 422);
        }

        $ids = $request->input('ids');
        $status = $request->input('status');

        Submenu::whereIn('id', $ids)->update([
            'status' => $status,
            'reason' => ($status == 'disapproved') ? 'Bulk action disapproval.' : null
        ]);

        return response()->json(['success' => count($ids) . ' items updated successfully.']);
    }

    public function show(Submenu $submenu)
    {
        return response()->json($submenu);
    }

    public function showLearningStages()
    {
        $stages = Submenu::where('our_stages', 'yes')
            ->where('status', 'approved')
            ->get();

        return view('frontend.stages', compact('stages'));
    }


    public function destroy(Submenu $submenu)
    {
        $submenu->delete();

        $message = 'Submenu Deleted!';

        return response()->json([
            'success' => $message,
            'status' => 'delete'
        ]);
    }
}
