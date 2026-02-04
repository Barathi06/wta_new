<?php

namespace App\Http\Controllers\Admin\SiteMenu;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Admin\SiteMenu\BookCategory;

class BookCategoryController extends Controller
{
    public function index(Request $request)
    {
        $perPage = session('bookcate_entries', 10);
        $status = session('bookcate_status', 'all');
        $currentPage = $request->input('page', session('bookcate_current_page', 1));

        $query = BookCategory::orderBy('order', 'asc');

        if ($status && $status !== 'all') {
            $query->where('status', $status);
        }

        $bookcategories = $query->paginate($perPage);

        if ($bookcategories->isEmpty() && $currentPage > 1) {
            $lastPage = $bookcategories->lastPage();
            return redirect()->route('bookcategories.index', ['page' => $lastPage]);
        }

        session(['bookcate_current_page' => $bookcategories->currentPage()]);

        $countQuery = BookCategory::query();

        $counts = [
            'all' => (clone $countQuery)->count(),
            'pending' => (clone $countQuery)->where('status', 'pending')->count(),
            'approved' => (clone $countQuery)->where('status', 'approved')->count(),
            'disapproved' => (clone $countQuery)->where('status', 'disapproved')->count(),
            'delete_requested' => (clone $countQuery)->where('status', 'delete_requested')->count(),
        ];

        return view('admin.curriculum_admin.site_menus.bookcategories.index', compact('bookcategories', 'perPage', 'counts'));
    }

    public function filter(Request $request)
    {
        session([
            'bookcate_entries' => $request->entries,
            'bookcate_status' => $request->status,
        ]);

        return response()->json(['success' => true]);
    }

    public function reorder()
    {
        $bookcategories = BookCategory::where('status', 'approved')->orderBy('order', 'asc')->get();
        return view('admin.curriculum_admin.site_menus.bookcategories.reorder', compact('bookcategories'));
    }

    public function saveOrder(Request $request)
    {
        $request->validate([
            'order' => 'required|array',
        ]);

        foreach ($request->order as $item) {
            BookCategory::where('id', $item['id'])->update(['order' => $item['position']]);
        }

        return response()->json(['success' => true]);
    }

    public function requestDelete(Request $request, BookCategory $bookcategory)
    {
        $request->validate(['reason' => 'required|string|max:1000']);

        $bookcategory->status = 'delete_requested';
        $bookcategory->delete_reason = $request->reason;
        $bookcategory->save();

        return response()->json(['success' => 'Delete request submitted successfully.']);
    }

    public function create()
    {
        return view('admin.curriculum_admin.site_menus.bookcategories.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'category' => 'required|max:255',
        ]);

        BookCategory::create($request->only(['category', 'status']));

        return redirect()->route('bookcategories.index')->with('success', 'Book Category Added Successfully!');
    }

    public function edit(BookCategory $bookcategory)
    {
        return view('admin.curriculum_admin.site_menus.bookcategories.edit', compact('bookcategory'));
    }

    public function update(Request $request, BookCategory $bookcategory)
    {
        $request->validate([
            'category' => 'required|max:255',
        ]);

        $bookcategory->update($request->only(['category', 'status']));

        // Store the updated record ID and current page in the session
        session([
            'bookcate_current_page' => request()->input('page', session('bookcate_current_page', 1)),
            'bookcate_updated_record_id' => $bookcategory->id
        ]);

        return redirect()->route('bookcategories.index', ['page' => session('bookcate_current_page')])
            ->with('success', 'Book Category Updated Successfully!');
    }

    public function approve(Request $request)
    {
        $activeTab = $request->query('tab', session('bookcate_approve_active_tab', 'pending'));
        session(['bookcate_approve_active_tab' => $activeTab]);

        $perPage = session('bookcate_approve_entries', 10);
        $selectedCategory = session('bookcate_approve_category', '');

        $query = BookCategory::orderBy('order', 'asc');

        if (!empty($selectedCategory)) {
            $query->where('category', $selectedCategory);
        }

        $uniqueCategories = BookCategory::select('category')->distinct()->pluck('category');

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

        return view('admin.site_admin.site_menus.bookcategories.approve', compact(
            'pendingPages',
            'approvedPages',
            'disapprovedPages',
            'deleteRequestedPages',
            'perPage',
            'uniqueCategories',
            'selectedCategory',
            'counts',
            'activeTab'
        ));
    }

    public function applyFilters(Request $request)
    {
        session([
            'bookcate_approve_entries' => $request->input('entries', 10),
            'bookcate_approve_category' => $request->input('category', ''),
        ]);

        return response()->json(['success' => 'Filters applied successfully.']);
    }


    public function updateStatus(Request $request, BookCategory $bookcategory)
    {
        $request->validate([
            'status' => 'required|in:pending,approved,disapproved',
            'reason' => 'nullable|required_if:status,disapproved|string|max:1000',
        ]);

        $bookcategory->status = $request->status;
        $bookcategory->reason = ($request->status == 'disapproved') ? $request->reason : null;
        if ($bookcategory->status == 'approved') {
            $bookcategory->delete_reason = null;
        }
        $bookcategory->save();

        $message = match ($request->status) {
            'approved' => 'Book Category has been approved!',
            'disapproved' => 'Book Category has been disapproved!',
            'pending' => 'Book Category marked as pending!',
        };

        return response()->json(['success' => $message]);
    }

    public function bulkUpdateStatus(Request $request)
    {
        $validator = \Illuminate\Support\Facades\Validator::make($request->all(), [
            'ids'   => 'required|array',
            'ids.*' => 'integer|exists:bookcategories,id',
            'status' => 'required|string|in:approved,disapproved,pending',
        ]);

        if ($validator->fails()) {
            return response()->json(['error' => $validator->errors()->first()], 422);
        }

        $ids = $request->input('ids');
        $status = $request->input('status');

        BookCategory::whereIn('id', $ids)->update([
            'status' => $status,
            'reason' => ($status == 'disapproved') ? 'Bulk action disapproval.' : null
        ]);

        return response()->json(['success' => count($ids) . ' items updated successfully.']);
    }

    public function show(BookCategory $bookcategory)
    {
        return response()->json($bookcategory);
    }


    public function destroy(BookCategory $bookcategory)
    {
        $bookcategory->delete();

        $message = 'BookCategory Deleted!';

        return response()->json([
            'success' => $message,
            'status' => 'delete'
        ]);
    }
}
