<?php

namespace App\Http\Controllers\Admin\SiteMenu;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Admin\SiteMenu\ProcedureContent;

class ProcedureContentController extends Controller
{
    public function index(Request $request)
    {
        $perPage = session('procontent_entries', 10);
        $selectedprocedureFor = session('procontent_procedure_for', '');
        $status = session('procontent_status', 'all');
        $currentPage = $request->input('page', session('procontent_current_page', 1));

        $uniqueprocedureFor = ProcedureContent::select('procedure_for')->distinct()->pluck('procedure_for');

        $query = ProcedureContent::orderBy('order', 'asc');

        if (!empty($selectedprocedureFor)) {
            $query->where('procedure_for', $selectedprocedureFor);
        }

        if ($status && $status !== 'all') {
            $query->where('status', $status);
        }

        $procedureContents = $query->paginate($perPage);

        if ($procedureContents->isEmpty() && $currentPage > 1) {
            $lastPage = $procedureContents->lastPage();
            return redirect()->route('procedureContents.index', ['page' => $lastPage]);
        }

        session(['procontent_current_page' => $procedureContents->currentPage()]);

        $countQuery = ProcedureContent::query();
        if (!empty($selectedprocedureFor)) {
            $countQuery->where('procedure_for', $selectedprocedureFor);
        }

        $counts = [
            'all' => (clone $countQuery)->count(),
            'pending' => (clone $countQuery)->where('status', 'pending')->count(),
            'approved' => (clone $countQuery)->where('status', 'approved')->count(),
            'disapproved' => (clone $countQuery)->where('status', 'disapproved')->count(),
            'delete_requested' => (clone $countQuery)->where('status', 'delete_requested')->count(),
        ];

        return view('admin.curriculum_admin.site_menus.procedureContents.index', compact('procedureContents', 'perPage', 'uniqueprocedureFor', 'selectedprocedureFor', 'counts'));
    }

    public function filter(Request $request)
    {
        session([
            'procontent_entries' => $request->entries,
            'procontent_procedure_for' => $request->procedure_for,
            'procontent_status' => $request->status,
        ]);

        return response()->json(['success' => true]);
    }

    public function reorder(Request $request)
    {
        $selectedProcedure = $request->get('procedure_for');

        $query = ProcedureContent::where('status', 'approved')->orderBy('order', 'asc');

        if (!empty($selectedProcedure)) {
            $query->where('procedure_for', $selectedProcedure);
        }

        $procedureContents = $query->get();

        if ($request->ajax()) {
            return response()->json($procedureContents);
        }

        $uniqueProcedures = ProcedureContent::where('status', 'approved')
            ->select('procedure_for')
            ->distinct()
            ->pluck('procedure_for');

        return view('admin.curriculum_admin.site_menus.procedureContents.reorder', compact('procedureContents', 'uniqueProcedures'));
    }


    public function saveOrder(Request $request)
    {
        $request->validate([
            'order' => 'required|array',
        ]);

        foreach ($request->order as $item) {
            ProcedureContent::where('id', $item['id'])->update(['order' => $item['position']]);
        }

        return response()->json(['success' => true]);
    }

    public function requestDelete(Request $request, ProcedureContent $procedureContent)
    {
        $request->validate(['reason' => 'required|string|max:1000']);

        $procedureContent->status = 'delete_requested';
        $procedureContent->delete_reason = $request->reason;
        $procedureContent->save();

        return response()->json(['success' => 'Delete request submitted successfully.']);
    }

    public function create()
    {
        return view('admin.curriculum_admin.site_menus.procedureContents.create');
    }

    public function store(Request $request)
    {

        // dd($request);

        $request->validate([
            'contents' => 'required',
            'procedure_for' => 'required|max:255',
            'image' => 'required|mimes:jpg,webp,png,jpeg|max:10000|dimensions:width=660,height=575',
        ]);

        $imageName = time() . "." . $request->image->extension();
        $request->image->move(public_path('procedure_contents'), $imageName);

        ProcedureContent::create([
            'contents' => $request->contents,
            'procedure_for' => $request->procedure_for,
            'image' => 'procedure_contents/' . $imageName,
            'status' => $request->status,

        ]);

        return redirect()->route('procedureContents.index')->with('success', 'Procedure Content Added Successfully!');
    }

    public function edit(ProcedureContent $procedureContent)
    {
        return view('admin.curriculum_admin.site_menus.procedureContents.edit', compact('procedureContent'));
    }

    public function update(Request $request, ProcedureContent $procedureContent)
    {
        $request->validate([
            'contents' => 'required',
            'procedure_for' => 'required|max:255',
            'image' => 'nullable|mimes:jpg,webp,png,jpeg|max:10000|dimensions:width=660,height=575',
        ]);

        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $imageName = time() . "." . $image->extension();
            $image->move(public_path('procedure_contents'), $imageName);

            // Delete old image (if exists)
            if ($procedureContent->image) {
                $oldImagePath = public_path($procedureContent->image);
                if (file_exists($oldImagePath)) {
                    unlink($oldImagePath);
                }
            }
            $procedureContent->image = 'procedure_contents/' . $imageName;
        }

        // Update fields
        $procedureContent->update([
            'contents' => $request->contents,
            'procedure_for' => $request->procedure_for,
            'image' => $procedureContent->image,
            'status' => $request->status,
        ]);

        // Store the updated record ID and current page in the session
        session([
            'procontent_current_page' => request()->input('page', session('procontent_current_page', 1)),
            'procontent_updated_record_id' => $procedureContent->id
        ]);

        return redirect()->route('procedureContents.index', ['page' => session('procontent_current_page')])
            ->with('success', 'Procedure Content Updated Successfully!');
    }

    public function approve(Request $request)
    {
        $activeTab = $request->query('tab', session('procedureContent_approve_active_tab', 'pending'));
        session(['procedureContent_approve_active_tab' => $activeTab]);

        $perPage = session('procedureContent_approve_entries', 10);
        $selectedprocedureFor = session('procedureContent_approve_procedureFor', '');

        $query = ProcedureContent::orderBy('order', 'asc');

        if (!empty($selectedprocedureFor)) {
            $query->where('procedure_for', $selectedprocedureFor);
        }

        $uniqueprocedureFor = ProcedureContent::select('procedure_for')->distinct()->pluck('procedure_for');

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

        return view('admin.site_admin.site_menus.procedureContents.approve', compact(
            'pendingPages',
            'approvedPages',
            'disapprovedPages',
            'deleteRequestedPages',
            'perPage',
            'uniqueprocedureFor',
            'selectedprocedureFor',
            'counts',
            'activeTab'
        ));
    }

    public function applyFilters(Request $request)
    {
        session([
            'procedureContent_approve_entries' => $request->input('entries', 10),
            'procedureContent_approve_procedureFor' => $request->input('procedure_for', ''),
        ]);

        return response()->json(['success' => 'Filters applied successfully.']);
    }

    public function updateStatus(Request $request, ProcedureContent $procedureContent)
    {
        $request->validate([
            'status' => 'required|in:pending,approved,disapproved',
            'reason' => 'nullable|required_if:status,disapproved|string|max:1000',
        ]);

        $procedureContent->status = $request->status;
        $procedureContent->reason = ($request->status == 'disapproved') ? $request->reason : null;
        if ($procedureContent->status == 'approved') {
            $procedureContent->delete_reason = null;
        }
        $procedureContent->save();

        $message = match ($request->status) {
            'approved' => 'Procedure Content has been approved!',
            'disapproved' => 'Procedure Content has been disapproved!',
            'pending' => 'Procedure Content marked as pending!',
        };

        return response()->json(['success' => $message]);
    }

    public function bulkUpdateStatus(Request $request)
    {
        $validator = \Illuminate\Support\Facades\Validator::make($request->all(), [
            'ids'   => 'required|array',
            'ids.*' => 'integer|exists:procedure_contents,id',
            'status' => 'required|string|in:approved,disapproved,pending',
        ]);

        if ($validator->fails()) {
            return response()->json(['error' => $validator->errors()->first()], 422);
        }

        $ids = $request->input('ids');
        $status = $request->input('status');

        ProcedureContent::whereIn('id', $ids)->update([
            'status' => $status,
            'reason' => ($status == 'disapproved') ? 'Bulk action disapproval.' : null
        ]);

        return response()->json(['success' => count($ids) . ' items updated successfully.']);
    }

    public function show(ProcedureContent $procedureContent)
    {
        return response()->json($procedureContent);
    }


    public function destroy(ProcedureContent $procedureContent)
    {
        $procedureContent->delete();

        $message = 'ProcedureContent Deleted!';

        return response()->json([
            'success' => $message,
            'status' => 'delete'
        ]);
    }
}
