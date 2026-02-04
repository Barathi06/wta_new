<?php

namespace App\Http\Controllers\Admin\LearningCategory;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Admin\LearningCategory\SamacheerClass;
use App\Models\Admin\LearningCategory\SamacheerSubject;
use App\Models\Admin\LearningCategory\SamacheerSyllabus;

class SamacheerSyllabusController extends Controller
{
    public function index(Request $request)
    {
        $perPage = session('samacheer_syllabus_entries', 10);
        $selectedClassName = session('samacheer_syllabus_class_name', '');
        $selectedSubjectName = session('samacheer_syllabus_subject_name', '');
        $status = session('samacheer_syllabus_status', 'all');
        $currentPage = $request->input('page', session('samacheer_syllabus_current_page', 1));

        $uniqueClassNames = SamacheerClass::select('class_name')->distinct()->orderBy('id', 'asc')->pluck('class_name');

        $query = SamacheerSyllabus::orderBy('id', 'desc');

        if (!empty($selectedClassName)) {
            $query->where('class_name', $selectedClassName);
        }
        if (!empty($selectedSubjectName)) {
            $query->where('subject_name', $selectedSubjectName);
        }
        if ($status && $status !== 'all') {
            $query->where('status', $status);
        }

        $samacheerSyllabuses = $query->paginate($perPage);

        if ($samacheerSyllabuses->isEmpty() && $currentPage > 1) {
            $lastPage = $samacheerSyllabuses->lastPage();
            return redirect()->route('samacheer_syllabuses.index', ['page' => $lastPage]);
        }

        session(['samacheer_syllabus_current_page' => $samacheerSyllabuses->currentPage()]);

        $countQuery = SamacheerSyllabus::query();
        if (!empty($selectedClassName)) {
            $countQuery->where('class_name', $selectedClassName);
        }
        if (!empty($selectedSubjectName)) {
            $countQuery->where('subject_name', $selectedSubjectName);
        }

        $counts = [
            'all' => (clone $countQuery)->count(),
            'pending' => (clone $countQuery)->where('status', 'pending')->count(),
            'approved' => (clone $countQuery)->where('status', 'approved')->count(),
            'disapproved' => (clone $countQuery)->where('status', 'disapproved')->count(),
            'delete_requested' => (clone $countQuery)->where('status', 'delete_requested')->count(),
        ];

        return view('admin.curriculum_admin.learning_categories.samacheer_syllabuses.index', compact('samacheerSyllabuses', 'perPage', 'uniqueClassNames', 'selectedClassName', 'selectedSubjectName', 'counts'));
    }

    public function filter(Request $request)
    {
        session([
            'samacheer_syllabus_entries' => $request->entries,
            'samacheer_syllabus_class_name' => $request->class_name,
            'samacheer_syllabus_subject_name' => $request->subject_name,
            'samacheer_syllabus_status' => $request->status,
        ]);

        if ($request->ajax() && $request->has('class_name') && !$request->has('entries') && !$request->has('status')) {
            $subjectNames = SamacheerSubject::where('class_name', $request->class_name)
                ->where('status', 'approved')
                ->pluck('subject_name');
            return response()->json(['subjectNames' => $subjectNames]);
        }

        return response()->json(['success' => true]);
    }
    public function reorder(Request $request)
    {
        if ($request->ajax() && $request->has('get_subjects')) {
            $subjects = SamacheerSubject::where('class_name', $request->class_name)
                ->where('status', 'approved')
                ->pluck('subject_name');
            return response()->json($subjects);
        }

        $query = SamacheerSyllabus::where('status', 'approved')->orderBy('order', 'asc');

        if ($request->has('class_name') && !empty($request->class_name)) {
            $query->where('class_name', $request->class_name);
        }

        if ($request->has('subject_name') && !empty($request->subject_name)) {
            $query->where('subject_name', $request->subject_name);
        }

        $samacheerSyllabuses = $query->get();

        if ($request->ajax()) {
            return response()->json($samacheerSyllabuses);
        }

        $uniqueClassNames = SamacheerClass::select('class_name')->distinct()->orderBy('id', 'asc')->pluck('class_name');

        return view('admin.curriculum_admin.learning_categories.samacheer_syllabuses.reorder', compact('samacheerSyllabuses', 'uniqueClassNames'));
    }
    public function saveOrder(Request $request)
    {
        $request->validate([
            'order' => 'required|array',
        ]);

        foreach ($request->order as $item) {
            SamacheerSyllabus::where('id', $item['id'])->update(['order' => $item['position']]);
        }

        return response()->json(['success' => true]);
    }

    public function requestDelete(Request $request, SamacheerSyllabus $samacheerSyllabus)
    {
        $request->validate(['reason' => 'required|string|max:1000']);

        $samacheerSyllabus->status = 'delete_requested';
        $samacheerSyllabus->delete_reason = $request->reason;
        $samacheerSyllabus->save();

        return response()->json(['success' => 'Delete request submitted successfully.']);
    }

    public function getSyllabuses($class_name, $subject_name)
    {
        $syllabuses = SamacheerSyllabus::where('class_name', $class_name)->where('subject_name', $subject_name)
            ->where('status', 'approved')
            ->pluck('syllabus_name');

        return response()->json($syllabuses);
    }




    public function create()
    {
        $classNames = SamacheerClass::where('status', 'approved')->select('class_name')->orderBy('id', 'asc')->distinct()->pluck('class_name');
        $subjects = [];
        return view('admin.curriculum_admin.learning_categories.samacheer_syllabuses.create', compact('classNames', 'subjects'));
    }

    public function store(Request $request)
    {

        // dd($request);

        $request->validate([
            'class_name' => 'required|max:255',
            'subject_name' => 'required|max:255',
            'syllabus_name' => 'required|max:255',
            'thumb_image' => 'required|mimes:webp,png,jpeg,jpg|max:10000|dimensions:width=150,height=150',
        ]);

        $imageName = time() . "." . $request->thumb_image->extension();
        $request->thumb_image->move(public_path('samacheer_syllabuses'), $imageName);

        SamacheerSyllabus::create([
            'class_name' => $request->class_name,
            'subject_name' => $request->subject_name,
            'syllabus_name' => $request->syllabus_name,
            'thumb_image' => 'samacheer_syllabuses/' . $imageName,
            'status' => $request->status,
        ]);


        return redirect()->route('samacheer_syllabuses.index')->with('success', 'Samacheer Syllabus Added Successfully!');
    }


    /**
     * Show the form for editing the specified resource.
     */
    public function edit(SamacheerSyllabus $samacheerSyllabus)
    {
        $classNames = SamacheerClass::where('status', 'approved')->select('class_name')->distinct()->orderBy('id', 'asc')->pluck('class_name');
        $subjects = [];
        return view('admin.curriculum_admin.learning_categories.samacheer_syllabuses.edit', compact('samacheerSyllabus', 'classNames', 'subjects'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, SamacheerSyllabus $samacheerSyllabus)
    {
        $request->validate([
            'class_name' => 'required|max:255',
            'subject_name' => 'required|max:255',
            'syllabus_name' => 'required|max:255',
            'thumb_image' => 'nullable|mimes:webp,png,jpeg,jpg|max:10000|dimensions:width=150,height=150',
        ]);

        if ($request->hasFile('thumb_image')) {
            $image = $request->file('thumb_image');
            $imageName = time() . "." . $image->extension();
            $image->move(public_path('samacheer_syllabuses'), $imageName);

            // Delete old image (if exists)
            if ($samacheerSyllabus->thumb_image) {
                $oldImagePath = public_path($samacheerSyllabus->thumb_image);
                if (file_exists($oldImagePath)) {
                    unlink($oldImagePath);
                }
            }
            $samacheerSyllabus->thumb_image = 'samacheer_syllabuses/' . $imageName;
        }

        // Update fields
        $samacheerSyllabus->update([
            'class_name' => $request->class_name,
            'subject_name' => $request->subject_name,
            'syllabus_name' => $request->syllabus_name,
            'thumb_image' => $samacheerSyllabus->thumb_image,
            'status' => $request->status,
        ]);

        // Store the updated record ID and current page in the session
        session([
            'samacheer_syllabus_current_page' => request()->input('page', session('samacheer_syllabus_current_page', 1)),
            'samacheer_syllabus_updated_record_id' => $samacheerSyllabus->id
        ]);

        return redirect()->route('samacheer_syllabuses.index', ['page' => session('samacheer_syllabus_current_page')])
            ->with('success', 'Samacheer Syllabus Updated Successfully!');
    }

   public function approve(Request $request)
    {
        $activeTab = $request->query('tab', session('samacheer_syllabus_approve_active_tab', 'pending'));
        session(['samacheer_syllabus_approve_active_tab' => $activeTab]);

        $perPage = session('samacheer_syllabus_approve_entries', 10);
        $selectedClassName = session('samacheer_syllabus_approve_class_name', '');
        $selectedSubjectName = session('samacheer_syllabus_approve_subject_name', '');

        $query = SamacheerSyllabus::orderBy('id', 'desc');

        if (!empty($selectedClassName)) {
            $query->where('class_name', $selectedClassName);
        }
        if (!empty($selectedSubjectName)) {
            $query->where('subject_name', $selectedSubjectName);
        }

        $uniqueClassNames = SamacheerClass::select('class_name')->distinct()->orderBy('id', 'asc')->pluck('class_name');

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

        return view('admin.site_admin.learning_categories.samacheer_syllabuses.approve', compact(
            'pendingPages',
            'approvedPages',
            'disapprovedPages',
            'deleteRequestedPages',
            'perPage',
            'uniqueClassNames',
            'selectedClassName',
            'selectedSubjectName',
            'counts',
            'activeTab'
        ));
    }

    public function applyFilters(Request $request)
    {
        session([
            'samacheer_syllabus_approve_entries' => $request->input('entries', 10),
            'samacheer_syllabus_approve_class_name' => $request->input('class_name', ''),
            'samacheer_syllabus_approve_subject_name' => $request->input('subject_name', ''),
        ]);

        if ($request->ajax() && $request->has('class_name') && !$request->has('entries')) {
            $subjectNames = SamacheerSubject::where('class_name', $request->class_name)
                ->where('status', 'approved')
                ->pluck('subject_name');
            return response()->json(['subjectNames' => $subjectNames]);
        }

        return response()->json(['success' => 'Filters applied successfully.']);
    }

    public function updateStatus(Request $request, SamacheerSyllabus $samacheerSyllabus)
    {
        $request->validate([
            'status' => 'required|in:pending,approved,disapproved',
            'reason' => 'nullable|required_if:status,disapproved|string|max:1000',
        ]);

        $samacheerSyllabus->status = $request->status;
        $samacheerSyllabus->reason = ($request->status == 'disapproved') ? $request->reason : null;
        if ($samacheerSyllabus->status == 'approved') {
            $samacheerSyllabus->delete_reason = null;
        }
        $samacheerSyllabus->save();

        $message = match ($request->status) {
            'approved' => 'Samacheer Syllabus has been approved!',
            'disapproved' => 'Samacheer Syllabus has been disapproved!',
            'pending' => 'Samacheer Syllabus marked as pending!',
        };

        return response()->json(['success' => $message]);
    }

    public function bulkUpdateStatus(Request $request)
    {
        $validator = \Illuminate\Support\Facades\Validator::make($request->all(), [
            'ids'   => 'required|array',
            'ids.*' => 'integer|exists:samacheer_syllabuses,id',
            'status' => 'required|string|in:approved,disapproved,pending',
        ]);

        if ($validator->fails()) {
            return response()->json(['error' => $validator->errors()->first()], 422);
        }

        $ids = $request->input('ids');
        $status = $request->input('status');

        SamacheerSyllabus::whereIn('id', $ids)->update([
            'status' => $status,
            'reason' => ($status == 'disapproved') ? 'Bulk action disapproval.' : null
        ]);

        return response()->json(['success' => count($ids) . ' items updated successfully.']);
    }
    public function show(SamacheerSyllabus $samacheerSyllabus)
    {
        return response()->json($samacheerSyllabus);
    }


    public function destroy(SamacheerSyllabus $samacheer_syllabus)
    {
        $samacheer_syllabus->delete();

        $message = 'Samacheer Syllabus Deleted!';

        return response()->json([
            'success' => $message,
            'status' => 'delete'
        ]);
    }
}
