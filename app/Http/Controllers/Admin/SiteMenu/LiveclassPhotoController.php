<?php

namespace App\Http\Controllers\Admin\SiteMenu;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;
use App\Models\Admin\SiteMenu\LiveclassPhoto;

class LiveclassPhotoController extends Controller
{
    public function index(Request $request)
    {
        $perPage = session('liveclass_entries', 10);
        $status = session('liveclass_status', 'all');
        $currentPage = $request->input('page', session('liveclass_current_page', 1));

        $query = LiveclassPhoto::orderBy('order', 'asc');

        if ($status && $status !== 'all') {
            $query->where('status', $status);
        }

        $liveclassPhotos = $query->paginate($perPage);

        if ($liveclassPhotos->isEmpty() && $currentPage > 1) {
            $lastPage = $liveclassPhotos->lastPage();
            return redirect()->route('liveclassPhotos.index', ['page' => $lastPage]);
        }

        session(['liveclass_current_page' => $liveclassPhotos->currentPage()]);

        $countQuery = LiveclassPhoto::query();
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

        return view('admin.curriculum_admin.site_menus.liveclassPhotos.index', compact('liveclassPhotos', 'perPage', 'counts'));
    }

    public function filter(Request $request)
    {
        session([
            'liveclass_entries' => $request->entries,
            'liveclass_status' => $request->status,
        ]);

        return response()->json(['success' => true]);
    }

    public function reorder()
    {
        $liveclassPhotos = LiveclassPhoto::where('status', 'approved')
            ->orderBy('order', 'asc')
            ->get();
        return view('admin.curriculum_admin.site_menus.liveclassPhotos.reorder', compact('liveclassPhotos'));
    }

    public function saveOrder(Request $request)
    {
        $request->validate([
            'order' => 'required|array',
        ]);

        foreach ($request->order as $item) {
            LiveclassPhoto::where('id', $item['id'])->update(['order' => $item['position']]);
        }

        return response()->json(['success' => true]);
    }

    public function requestDelete(Request $request, LiveclassPhoto $liveclassPhoto)
    {
        $request->validate(['reason' => 'required|string|max:1000']);

        $liveclassPhoto->status = 'delete_requested';
        $liveclassPhoto->delete_reason = $request->reason;
        $liveclassPhoto->save();

        return response()->json(['success' => 'Delete request submitted successfully.']);
    }

    public function create()
    {
        return view('admin.curriculum_admin.site_menus.liveclassPhotos.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'images' => 'required',
            'images.*' => 'mimes:webp,png,jpeg,jpg|max:10000|dimensions:width=775,height=270',
        ]);

        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $image) {
                $extension = $image->getClientOriginalExtension();

                $imageName = time() . '_' . uniqid() . '.' . $extension;

                $image->move(public_path('liveclass_photos'), $imageName);

                LiveclassPhoto::create([
                    'image' => 'liveclass_photos/' . $imageName,
                    'status' => $request->status,
                ]);
            }
        }

        return redirect()->route('liveclassPhotos.index')->with('success', 'Liveclass Photo(s) Added Successfully!');
    }


    public function edit(LiveclassPhoto $liveclassPhoto)
    {
        return view('admin.curriculum_admin.site_menus.liveclassPhotos.edit', compact('liveclassPhoto'));
    }

    public function update(Request $request, LiveclassPhoto $liveclassPhoto)
    {


        $request->validate([
            'type' => 'required|max:255|in:home',
            'image' => 'nullable|mimes:webp,png,jpeg,jpg|max:10000|dimensions:width=775,height=270',
        ]);

        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $imageName = time() . "." . $image->extension();
            $image->move(public_path('liveclass_photos'), $imageName);

            // Delete old image (if exists)
            if ($liveclassPhoto->image) {
                $oldImagePath = public_path($liveclassPhoto->image);
                if (file_exists($oldImagePath)) {
                    unlink($oldImagePath);
                }
            }
            $liveclassPhoto->image = 'liveclass_photos/' . $imageName;
        }

        // Update fields
        $liveclassPhoto->update([
            'image' => $liveclassPhoto->image, // Ensure image is updated if changed
            'status' => $request->status,
        ]);

        // Store the updated record ID and current page in the session
        session([
            'liveclass_current_page' => request()->input('page', session('liveclass_current_page', 1)),
            'liveclass_updated_record_id' => $liveclassPhoto->id
        ]);

        return redirect()->route('liveclassPhotos.index', ['page' => session('liveclass_current_page')])
            ->with('success', 'Liveclass Photo(s) Updated Successfully!');
    }

    public function approve(Request $request)
    {
        $activeTab = $request->query('tab', session('liveclassPhoto_approve_active_tab', 'pending'));
        session(['liveclassPhoto_approve_active_tab' => $activeTab]);

        $perPage = session('liveclassPhoto_approve_entries', 10);

        $query = LiveclassPhoto::orderBy('order', 'asc');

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

        return view('admin.site_admin.site_menus.liveclassPhotos.approve', compact(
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
            'liveclassPhoto_approve_entries' => $request->input('entries', 10),
        ]);

        return response()->json(['success' => 'Filters applied successfully.']);
    }

    public function updateStatus(Request $request, LiveclassPhoto $liveclassPhoto)
    {
        $request->validate([
            'status' => 'required|in:pending,approved,disapproved',
            'reason' => 'nullable|required_if:status,disapproved|string|max:1000',
        ]);

        $liveclassPhoto->status = $request->status;
        $liveclassPhoto->reason = ($request->status == 'disapproved') ? $request->reason : null;
        if ($liveclassPhoto->status == 'approved') {
            $liveclassPhoto->delete_reason = null;
        }
        $liveclassPhoto->save();

        $message = match ($request->status) {
            'approved' => 'Liveclass Photo has been approved!',
            'disapproved' => 'Liveclass Photo has been disapproved!',
            'pending' => 'Liveclass Photo marked as pending!',
        };

        return response()->json(['success' => $message]);
    }

    public function bulkUpdateStatus(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'ids'   => 'required|array',
            'ids.*' => 'integer|exists:liveclass_photos,id',
            'status' => 'required|string|in:approved,disapproved,pending',
        ]);

        if ($validator->fails()) {
            return response()->json(['error' => $validator->errors()->first()], 422);
        }

        $ids = $request->input('ids');
        $status = $request->input('status');

        LiveclassPhoto::whereIn('id', $ids)->update([
            'status' => $status,
            'reason' => ($status == 'disapproved') ? 'Bulk action disapproval.' : null
        ]);

        return response()->json(['success' => count($ids) . ' items updated successfully.']);
    }

    public function show(LiveclassPhoto $liveclassPhoto)
    {
        return response()->json($liveclassPhoto);
    }


    public function destroy(LiveclassPhoto $liveclassPhoto)
    {
        $liveclassPhoto->delete();

        $message = 'LiveclassPhoto Deleted!';

        return response()->json([
            'success' => $message,
            'status' => 'delete'
        ]);
    }
}
