<?php

namespace App\Http\Controllers\Admin\SiteMenu;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Admin\SiteMenu\Banner;

class BannerController extends Controller
{
    public function index(Request $request)
    {
        $perPage = session('banner_entries', 10);
        $status = session('banner_status', 'all');
        $currentPage = $request->input('page', session('banner_current_page', 1));

        $query = Banner::where('type', 'home')->orderBy('order', 'asc');

        if ($status && $status !== 'all') {
            $query->where('status', $status);
        }

        $banners = $query->paginate($perPage);

        if ($banners->isEmpty() && $currentPage > 1) {
            $lastPage = $banners->lastPage();
            return redirect()->route('banners.index', ['page' => $lastPage]);
        }

        session(['banner_current_page' => $banners->currentPage()]);

        $countQuery = Banner::query();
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

        return view('admin.curriculum_admin.site_menus.banners.index', compact('banners', 'perPage', 'counts'));
    }

    public function filter(Request $request)
    {
        session([
            'banner_entries' => $request->entries,
            'banner_status' => $request->status,
        ]);

        return response()->json(['success' => true]);
    }

    public function reorder()
    {
        $banners = Banner::where('type', 'home')
            ->where('status', 'approved')
            ->orderBy('order', 'asc')
            ->get();
        return view('admin.curriculum_admin.site_menus.banners.reorder', compact('banners'));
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

    public function requestDelete(Request $request, Banner $banner)
    {
        $request->validate(['reason' => 'required|string|max:1000']);

        $banner->status = 'delete_requested';
        $banner->delete_reason = $request->reason;
        $banner->save();

        return response()->json(['success' => 'Delete request submitted successfully.']);
    }

    public function create()
    {
        return view('admin.curriculum_admin.site_menus.banners.create');
    }

    public function store(Request $request)
    {

        $request->validate([
            'type' => 'required|max:255|in:home',
            'images' => 'required',
            'images.*' => 'mimes:webp,png,jpeg,jpg|max:10000|dimensions:width=1400,height=320',
        ]);


        // Check if the 'images' field has files
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $image) {
                // Get the original file extension
                $extension = $image->getClientOriginalExtension(); // Get the file extension (jpeg, jpg, etc.)

                // Generate a unique image name with the correct extension
                $imageName = time() . '_' . uniqid() . '.' . $extension;

                // Move the image to the 'banners' directory
                $image->move(public_path('banners'), $imageName);

                // Save banner record to the database
                Banner::create([
                    'type' => $request->type,
                    'image' => 'banners/' . $imageName,
                    'status' => $request->status,
                ]);
            }
        }

        // Redirect with success message
        return redirect()->route('banners.index')->with('success', 'Banner(s) Added Successfully!');
    }

    public function edit($id)
    {
        $banner = Banner::where('type', 'home')->findOrFail($id);  // Get banner by id
        return view('admin.curriculum_admin.site_menus.banners.edit', compact('banner'));
    }


    public function update(Request $request, Banner $banner)
    {

        // dd($request);

        $request->validate([
            'type' => 'required|max:255|in:home',
            'image' => 'nullable|mimes:webp,png,jpg|max:10000|dimensions:width=1400,height=320',
        ]);

        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $imageName = time() . "." . $image->extension();
            $image->move(public_path('banners'), $imageName);

            // Delete old image (if exists)
            if ($banner->image) {
                $oldImagePath = public_path($banner->image);
                if (file_exists($oldImagePath)) {
                    unlink($oldImagePath);
                }
            }
            $banner->image = 'banners/' . $imageName;
        }

        // Update fields
        $banner->update([
            'type' => $request->type,
            'image' => $banner->image, // Ensure image is updated if changed
            'status' => $request->status,
        ]);

        // Store the updated record ID and current page in the session
        session([
            'banner_current_page' => request()->input('page', session('banner_current_page', 1)),
            'banner_updated_record_id' => $banner->id
        ]);

        return redirect()->route('banners.index', ['page' => session('banner_current_page')])
            ->with('success', 'Banner Updated Successfully!');
    }

    public function approve(Request $request)
    {
        $activeTab = $request->query('tab', session('banner_approve_active_tab', 'pending'));
        session(['banner_approve_active_tab' => $activeTab]);

        $perPage = session('banner_approve_entries', 10);

        $query = Banner::where('type', 'home')->orderBy('order', 'asc');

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

        return view('admin.site_admin.site_menus.banners.approve', compact(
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
            'banner_approve_entries' => $request->input('entries', 10),
        ]);

        return response()->json(['success' => 'Filters applied successfully.']);
    }

    public function updateStatus(Request $request, Banner $banner)
    {
        $request->validate([
            'status' => 'required|in:pending,approved,disapproved',
            'reason' => 'nullable|required_if:status,disapproved|string|max:1000',
        ]);

        $banner->status = $request->status;
        $banner->reason = ($request->status == 'disapproved') ? $request->reason : null;
        if ($banner->status == 'approved') {
            $banner->delete_reason = null;
        }
        $banner->save();

        $message = match ($request->status) {
            'approved' => 'Banner has been approved!',
            'disapproved' => 'Banner has been disapproved!',
            'pending' => 'Banner marked as pending!',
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

    public function show(Banner $banner)
    {
        return response()->json($banner);
    }


    public function destroy(Banner $banner)
    {
        $banner->delete();

        $message = 'Banner Deleted!';

        return response()->json([
            'success' => $message,
            'status' => 'delete'
        ]);
    }
}
