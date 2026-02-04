<?php

namespace App\Http\Controllers\Admin\SiteMenu;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Admin\SiteMenu\Banner;

class LibraryBannerController extends Controller
{
    public function index(Request $request)
    {
        $perPage = session('libbanner_entries', 10);
        $status = session('libbanner_status', 'all');
        $currentPage = $request->input('page', session('libbanner_current_page', 1));

        $query = Banner::where('type', 'library')->orderBy('order', 'asc');

        if ($status && $status !== 'all') {
            $query->where('status', $status);
        }

        $librarybanners = $query->paginate($perPage);

        if ($librarybanners->isEmpty() && $currentPage > 1) {
            $lastPage = $librarybanners->lastPage();
            return redirect()->route('librarybanners.index', ['page' => $lastPage]);
        }

        session(['libbanner_current_page' => $librarybanners->currentPage()]);

        $countQuery = Banner::where('type', 'library');

        $counts = [
            'all' => (clone $countQuery)->count(),
            'pending' => (clone $countQuery)->where('status', 'pending')->count(),
            'approved' => (clone $countQuery)->where('status', 'approved')->count(),
            'disapproved' => (clone $countQuery)->where('status', 'disapproved')->count(),
            'delete_requested' => (clone $countQuery)->where('status', 'delete_requested')->count(),
        ];

        return view('admin.curriculum_admin.site_menus.librarybanners.index', compact('librarybanners', 'perPage', 'counts'));
    }

    public function filter(Request $request)
    {
        session([
            'libbanner_entries' => $request->entries,
            'libbanner_status' => $request->status,
        ]);

        return response()->json(['success' => true]);
    }

    public function reorder()
    {
        $librarybanners = Banner::where('type', 'library')->where('status', 'approved')->orderBy('order', 'asc')->get();
        return view('admin.curriculum_admin.site_menus.librarybanners.reorder', compact('librarybanners'));
    }

    public function saveOrder(Request $request)
    {
        $request->validate([
            'order' => 'required|array',
        ]);

        foreach ($request->order as $item) {
            Banner::where('id', $item['id'])->update(['order' => $item['position']]);
        }

        return response()->json(['success' => true]);
    }

    public function requestDelete(Request $request, Banner $librarybanner)
    {
        $request->validate(['reason' => 'required|string|max:1000']);

        $librarybanner->status = 'delete_requested';
        $librarybanner->delete_reason = $request->reason;
        $librarybanner->save();

        return response()->json(['success' => 'Delete request submitted successfully.']);
    }
    public function create()
    {
        return view('admin.curriculum_admin.site_menus.librarybanners.create');
    }

    public function store(Request $request)
    {

        $request->validate([
            'image' => 'required|mimes:webp,png,jpeg,jpg|max:10000|dimensions:width=840,height=140',
            'position' => 'required|numeric',
        ]);

        $imageName = time() . "." . $request->image->extension();
        $request->image->move(public_path('lib_banners'), $imageName);

        Banner::create([
            'type' => $request->type,
            'image' => 'lib_banners/' . $imageName,
            'position' => $request->position,
            'status' => $request->status,

        ]);

        return redirect()->route('librarybanners.index')->with('success', 'Library Banner Added Successfully!');
    }

    public function edit($id)
    {
        $librarybanner = Banner::where('id', $id)->where('type', 'library')->first();
        return view('admin.curriculum_admin.site_menus.librarybanners.edit', compact('librarybanner'));
    }

    public function update(Request $request, $id)
    {
        $libBanner = Banner::where('id', $id)->where('type', 'library')->first();
        $request->validate([
            'image' => 'nullable|mimes:webp,png|max:10000|dimensions:width=840,height=140',
            'position' => 'required|numeric',
        ]);

        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $imageName = time() . "." . $image->extension();
            $image->move(public_path('lib_banners'), $imageName);

            // Delete old image (if exists)
            if ($libBanner->image) {
                $oldImagePath = public_path($libBanner->image);
                if (file_exists($oldImagePath)) {
                    unlink($oldImagePath);
                }
            }
            $libBanner->image = 'lib_banners/' . $imageName;
        }

        // Update fields
        $libBanner->update([
            'image' => $libBanner->image, // Ensure image is updated if changed
            'position' => $request->position,
            'status' => $request->status,
        ]);

        // Store the updated record ID and current page in the session
        session([
            'libbanner_current_page' => request()->input('page', session('libbanner_current_page', 1)),
            'libbanner_updated_record_id' => $libBanner->id
        ]);

        return redirect()->route('librarybanners.index', ['page' => session('libbanner_current_page')])
            ->with('success', 'Library Banner Updated Successfully!');
    }


    public function approve(Request $request)
    {
        $activeTab = $request->query('tab', session('libbanner_approve_active_tab', 'pending'));
        session(['libbanner_approve_active_tab' => $activeTab]);

        $perPage = session('libbanner_approve_entries', 10);

        $query = Banner::where('type', 'library')->orderBy('order', 'asc');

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

        return view('admin.site_admin.site_menus.librarybanners.approve', compact(
            'pendingPages',
            'approvedPages',
            'disapprovedPages',
            'deleteRequestedPages',
            'perPage',
            'counts',
            'activeTab'
        ));
    }

    public function applyFilters(Request $request)
    {
        session([
            'libbanner_approve_entries' => $request->input('entries', 10),
        ]);

        return response()->json(['success' => 'Filters applied successfully.']);
    }

    public function updateStatus(Request $request, Banner $librarybanner)
    {
        $request->validate([
            'status' => 'required|in:pending,approved,disapproved',
            'reason' => 'nullable|required_if:status,disapproved|string|max:1000',
        ]);

        $librarybanner->status = $request->status;
        $librarybanner->reason = ($request->status == 'disapproved') ? $request->reason : null;
        if ($librarybanner->status == 'approved') {
            $librarybanner->delete_reason = null;
        }
        $librarybanner->save();

        $message = match ($request->status) {
            'approved' => 'Library Banner has been approved!',
            'disapproved' => 'Library Banner has been disapproved!',
            'pending' => 'Library Banner marked as pending!',
        };

        return response()->json(['success' => $message]);
    }

    public function bulkUpdateStatus(Request $request)
    {
        $validator = \Illuminate\Support\Facades\Validator::make($request->all(), [
            'ids'   => 'required|array',
            'ids.*' => 'integer|exists:banners,id',
            'status' => 'required|string|in:approved,disapproved,pending',
        ]);

        if ($validator->fails()) {
            return response()->json(['error' => $validator->errors()->first()], 422);
        }

        $ids = $request->input('ids');
        $status = $request->input('status');

        Banner::whereIn('id', $ids)->update([
            'status' => $status,
            'reason' => ($status == 'disapproved') ? 'Bulk action disapproval.' : null
        ]);

        return response()->json(['success' => count($ids) . ' items updated successfully.']);
    }

    public function show(Banner $librarybanner)
    {
        return response()->json($librarybanner);
    }


    public function destroy(Banner $librarybanner)
    {
        $librarybanner->delete();

        $message = 'Library Banner Deleted!';

        return response()->json([
            'success' => $message,
            'status' => 'delete'
        ]);
    }
}
