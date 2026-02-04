<?php

namespace App\Http\Controllers\Admin\UploadMaterials;

use App\Models\Admin\Quiz;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Admin\SiteMenu\Submenu;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Validator;
use App\Models\Admin\SiteMenu\Librarytype;
use App\Models\Admin\UploadMaterials\Book;
use App\Models\Admin\SiteMenu\BookCategory;
use App\Models\Admin\LearningCategory\OurSyllabus;
use App\Models\Admin\UploadMaterials\StageContent;
use App\Models\Admin\LearningCategory\SoblSyllabus;
use App\Models\Admin\LearningCategory\SamacheerSyllabus;

class StageContentController extends Controller
{

    public function index(Request $request)
    {
        $perPage = session('stage_contents_entries', 10);
        $selectedCategory = session('stage_contents_category', '');
        $selectedStageName = session('stage_contents_stage_name', '');
        $selectedSyllabusName = session('stage_contents_syllabus_name', '');
        $currentPage = $request->input('page', session('stage_contents_current_page', 1));

        $uniqueStageNames = Submenu::where('status', 'approved')->where('our_stages', 'yes')
            ->distinct()
            ->pluck('name');


        $query = StageContent::orderBy('order', 'asc');
        if (!empty($selectedCategory)) {
            $query->where('category', $selectedCategory);
        }

        if (!empty($selectedStageName)) {
            $query->where('stage_name', $selectedStageName);
        }

        if (!empty($selectedSyllabusName)) {
            $query->where('syllabus_name', $selectedSyllabusName);
        }

        $uploadstageContents = $query->paginate($perPage);

        // If the current page is empty after a change, redirect to the last available page
        if ($uploadstageContents->isEmpty() && $currentPage > 1) {
            $lastPage = $uploadstageContents->lastPage();
            return redirect()->route('stage-contents.index', ['page' => $lastPage]);
        }

        // Store the current page in the session
        session(['stage_contents_current_page' => $uploadstageContents->currentPage()]);

        return view('admin.teacher.upload-materials.stage-contents.index', compact('uploadstageContents', 'perPage', 'uniqueStageNames', 'selectedCategory', 'selectedStageName', 'selectedSyllabusName'));
    }

    public function filter(Request $request)
    {
        session([
            'stage_contents_entries' => $request->entries,
            'stage_contents_stage_name' => $request->stageName,
            'stage_contents_syllabus_name' => $request->syllabusName,
            'stage_contents_category' => $request->category,
        ]);

        return response()->json(['success' => true]);
    }

    public function create()
    {
        $stageNames = Submenu::where('status', 'approved')->select('name')->distinct()->pluck('name');
        $syllabuses = [];

        return view('admin.teacher.upload-materials.stage-contents.create', compact('stageNames', 'syllabuses'));
    }

    public function store(Request $request)
    {

        if ($request->filled('new_sub_category')) {
            $request->merge(['sub_category' => $request->input('new_sub_category')]);
        }

        $rules = [
            'category' => 'required|string|max:255',
            'stage_name' => 'required|string|max:255',
            'syllabus_name' => 'required|string|max:255',
            'sub_category' => 'nullable|string|max:255', // Now this handles both selected and new sub-categories
            'heading_ta' => 'required|string|max:500',
            'heading_en' => 'required|string|max:500',
            'thumb_image' => 'required|image|mimes:jpeg,png,jpg,gif|dimensions:width=200,height=200|max:2048',
            'pdf' => 'required|mimes:pdf|max:10240',
            'uploaded_by' => 'required|string|max:255',
            'status' => 'required|string|in:pending,approved,rejected',
            'audio_ppt_option' => 'required|in:yes,no',
        ];

        // Add conditional validation rule for audio_ppt
        if ($request->audio_ppt_option == 'yes') {
            $rules['audio_ppt'] = 'required|mimes:mp3,wav,ppt,pptx|max:61440';
        }

        // Validate the request data
        $validatedData = $request->validate($rules);

        // The rest of your logic remains the same.
        // '$validatedData' will now contain the correct 'sub_category' value.

        // Handle thumb image upload
        if ($request->hasFile('thumb_image')) {
            $thumbImage = $request->file('thumb_image');
            $thumbImageName = time() . '_thumb.' . $thumbImage->getClientOriginalExtension();
            $thumbImage->move(public_path('stage-contents/thumb_image'), $thumbImageName);
            $validatedData['thumb_image'] = 'stage-contents/thumb_image/' . $thumbImageName;
        }

        // Handle full PDF upload
        if ($request->hasFile('pdf')) {
            $pdf = $request->file('pdf');
            $pdfName = time() . '_full.' . $pdf->getClientOriginalExtension();
            $pdf->move(public_path('stage-contents/pdf'), $pdfName);
            $validatedData['pdf'] = 'stage-contents/pdf/' . $pdfName;
        }

        // Save audio_ppt_option
        $validatedData['audio_ppt_option'] = $request->audio_ppt_option;

        // Handle audio PPT file upload (only if option is yes)
        if ($request->audio_ppt_option == 'yes' && $request->hasFile('audio_ppt')) {
            $audioPptFile = $request->file('audio_ppt');
            $audioPptFileName = time() . '_audio_ppt.' . $audioPptFile->getClientOriginalExtension();
            $audioPptFile->move(public_path('stage-contents/audio_ppt'), $audioPptFileName);
            $validatedData['audio_ppt'] = 'stage-contents/audio_ppt/' . $audioPptFileName;
        } else {
            $validatedData['audio_ppt'] = null;
        }

        // Store into DB
        StageContent::create($validatedData);

        return redirect()->route('stage-contents.index')->with('success', 'Stage Content Uploaded Successfully!');
    }

    public function edit(StageContent $StageContent)
    {
        $stageNames = Submenu::where('status', 'approved')->select('name')->distinct()->pluck('name');
        $syllabuses = [];

        return view('admin.teacher.upload-materials.stage-contents.edit', compact('StageContent', 'stageNames', 'syllabuses'));
    }

    public function update(Request $request, StageContent $StageContent)
    {
        // If a new sub-category is entered, use it as the main 'sub_category' value.
        if ($request->filled('new_sub_category')) {
            $request->merge(['sub_category' => $request->input('new_sub_category')]);
        }

        $rules = [
            'category' => 'required|string|max:255',
            'stage_name' => 'required|string|max:255',
            'syllabus_name' => 'required|string|max:255',
            'sub_category' => 'nullable|string|max:255',
            'heading_ta' => 'required|string|max:500',
            'heading_en' => 'required|string|max:500',
            'thumb_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|dimensions:width=200,height=200|max:2048',
            'pdf' => 'nullable|mimes:pdf|max:10240',
            'uploaded_by' => 'required|string|max:255',
            'status' => 'required|string|in:pending,approved,disapproved,updated_pending',
            'audio_ppt_option' => 'required|in:yes,no',
        ];

        // Add conditional validation rule for audio_ppt
        if ($request->audio_ppt_option == 'yes') {
            $rules['audio_ppt'] = 'nullable|mimes:mp3,wav,ppt,pptx|max:61440';
            // If 'yes' is selected and there's no existing file, a new one is required.
            if (empty($StageContent->audio_ppt)) {
                $rules['audio_ppt'] = 'required|mimes:mp3,wav,ppt,pptx|max:61440';
            }
        }

        // Single validate call to show all errors together
        $request->validate($rules);

        // Upload and replace files if uploaded
        if ($request->hasFile('thumb_image')) {
            $image = $request->file('thumb_image');
            $imageName = time() . '.' . $image->extension();
            $image->move(public_path('stage-contents/thumb_image'), $imageName);

            if ($StageContent->thumb_image && file_exists(public_path($StageContent->thumb_image))) {
                unlink(public_path($StageContent->thumb_image));
            }

            $StageContent->thumb_image = 'stage-contents/thumb_image/' . $imageName;
        }

        if ($request->hasFile('pdf')) {
            $pdf = $request->file('pdf');
            $pdfName = time() . '_full.' . $pdf->extension();
            $pdf->move(public_path('stage-contents/pdf'), $pdfName);

            if ($StageContent->pdf && file_exists(public_path($StageContent->pdf))) {
                unlink(public_path($StageContent->pdf));
            }

            $StageContent->pdf = 'stage-contents/pdf/' . $pdfName;
        }
        // Handle audio_ppt upload only if option is 'yes'
        if ($request->audio_ppt_option === 'yes' && $request->hasFile('audio_ppt')) {
            $audio = $request->file('audio_ppt');
            $audioName = time() . '_audio.' . $audio->extension();
            $audio->move(public_path('stage-contents/audio_ppt'), $audioName);

            if ($StageContent->audio_ppt && file_exists(public_path($StageContent->audio_ppt))) {
                unlink(public_path($StageContent->audio_ppt));
            }

            $StageContent->audio_ppt = 'stage-contents/audio_ppt/' . $audioName;
        }

        // If option changed to 'no', remove old file
        if ($request->audio_ppt_option === 'no' && $StageContent->audio_ppt) {
            if (file_exists(public_path($StageContent->audio_ppt))) {
                unlink(public_path($StageContent->audio_ppt));
            }
            $StageContent->audio_ppt = null;
        }

        // Update all other fields
        $StageContent->category = $request->category;
        $StageContent->stage_name = $request->stage_name;
        $StageContent->syllabus_name = $request->syllabus_name;
        $StageContent->sub_category = $request->sub_category; // This now correctly handles both selected and new values
        $StageContent->heading_ta = $request->heading_ta;
        $StageContent->heading_en = $request->heading_en;
        $StageContent->uploaded_by = $request->uploaded_by;
        $StageContent->status = $request->status;
        $StageContent->audio_ppt_option = $request->audio_ppt_option;
        $StageContent->save();

        // Store session values
        session([
            'stage_contents_current_page' => $request->input('page', session('stage_contents_current_page', 1)),
            'stage_contents_updated_record_id' => $StageContent->id
        ]);

        return redirect()->route('stage-contents.index', ['page' => session('stage_contents_current_page')])
            ->with('success', 'Stage Content Updated Successfully!');
    }

    public function getSubCategories($stage_name, $syllabus_name)
    {
        // Get sub-categories from StageContent
        $stageContentSubCategories = StageContent::where('stage_name', $stage_name)
            ->where('syllabus_name', $syllabus_name)
            ->whereNotNull('sub_category')
            ->distinct()
            ->pluck('sub_category');

        // Get sub-categories from Quizzes related to OurSyllabus
        $quizSubCategories = Quiz::whereHasMorph('quizzable', ['App\Models\Admin\LearningCategory\OurSyllabus'], function ($query) use ($syllabus_name) {
            $query->where('syllabus_name', $syllabus_name);
        })
            ->whereNotNull('sub_category')
            ->distinct()
            ->pluck('sub_category');

        // Merge and return unique values
        $allSubCategories = $stageContentSubCategories->merge($quizSubCategories)->unique()->values();

        return response()->json($allSubCategories);
    }

    public function requestDelete(Request $request, StageContent $stageContent)
    {
        $request->validate(['reason' => 'required|string|max:1000']);

        $stageContent->status = 'delete_requested';
        $stageContent->delete_reason = $request->reason;
        $stageContent->save();

        return response()->json(['success' => 'Delete request submitted successfully.']);
    }


    public function approve(Request $request)
    {
        if ($request->has('tab')) {
            $activeTab = $request->query('tab');
            session(['stage_content_approve_active_tab' => $activeTab]);
        } else {
            $activeTab = session('stage_content_approve_active_tab', 'pending');
        }

        $perPage = $request->query('entries', session('stage_content_approve_entries', 10));
        $selectedCategory = $request->query('category', session('stage_content_approve_category', ''));
        $selectedStageName = $request->query('stage_name', session('stage_content_approve_stage_name', ''));
        $selectedSyllabus = $request->query('syllabus', session('stage_content_approve_syllabus', ''));

        session([
            'stage_content_approve_entries' => $perPage,
            'stage_content_approve_category' => $selectedCategory,
            'stage_content_approve_stage_name' => $selectedStageName,
            'stage_content_approve_syllabus' => $selectedSyllabus,
        ]);

        $uniqueCategories = StageContent::select('category')->distinct()->pluck('category');
        $uniqueStageNames = StageContent::select('stage_name')->distinct()->pluck('stage_name');
        $uniqueSyllabuses = StageContent::select('syllabus_name')->distinct()->pluck('syllabus_name');

        $query = StageContent::orderBy('order', 'asc');

        if (!empty($selectedCategory)) {
            $query->where('category', $selectedCategory);
        }
        if (!empty($selectedStageName)) {
            $query->where('stage_name', $selectedStageName);
        }
        if (!empty($selectedSyllabus)) {
            $query->where('syllabus_name', $selectedSyllabus);
        }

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

        return view('admin.hod.upload-materials.stage-contents.approve', compact(
            'pendingPages',
            'approvedPages',
            'disapprovedPages',
            'deleteRequestedPages',
            'perPage',
            'uniqueCategories',
            'uniqueStageNames',
            'uniqueSyllabuses',
            'selectedCategory',
            'selectedStageName',
            'selectedSyllabus',
            'counts',
            'activeTab'
        ));
    }

    public function applyFilters(Request $request)
    {
        session([
            'stage_content_approve_entries' => $request->input('entries', 10),
            'stage_content_approve_category' => $request->input('category', ''),
            'stage_content_approve_stage_name' => $request->input('stage_name', ''),
            'stage_content_approve_syllabus' => $request->input('syllabus', ''),
        ]);

        return response()->json(['success' => 'Filters applied successfully.']);
    }

    /**
     * Reset all filters from the session.
     */
    public function resetFilters()
    {
        session()->forget([
            'stage_content_approve_active_tab',
            'stage_content_approve_entries',
            'stage_content_approve_category',
            'stage_content_approve_stage_name',
            'stage_content_approve_syllabus',
        ]);
        // Redirect to the clean URL
        return redirect()->route('uploadStageContents.approve');
    }

    /**
     * Update the status of a single stage content.
     */
    public function updateStatus(Request $request, StageContent $stageContent)
    {
        $request->validate([
            'status' => 'required|in:pending,approved,disapproved',
            'reason' => 'nullable|required_if:status,disapproved|string|max:1000',
        ]);

        $stageContent->status = $request->status;
        $stageContent->reason = ($request->status == 'disapproved') ? $request->reason : null;
        if ($stageContent->status == 'approved') {
            $stageContent->delete_reason = null; // Clear delete reason on re-approval
        }
        $stageContent->save();

        $message = match ($request->status) {
            'approved' => 'Content has been approved!',
            'disapproved' => 'Content has been disapproved!',
            'pending' => 'Content marked as pending!',
        };

        return response()->json(['success' => $message]);
    }

    /**
     * Handle bulk status updates for multiple records.
     */
    public function bulkUpdateStatus(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'ids'   => 'required|array',
            'ids.*' => 'integer|exists:stage_contents,id',
            'status' => 'required|string|in:approved,disapproved,pending',
        ]);

        if ($validator->fails()) {
            return response()->json(['error' => $validator->errors()->first()], 422);
        }

        $ids = $request->input('ids');
        $status = $request->input('status');

        StageContent::whereIn('id', $ids)->update([
            'status' => $status,
            'reason' => ($status == 'disapproved') ? 'Bulk action disapproval.' : null
        ]);

        return response()->json(['success' => count($ids) . ' records have been updated successfully.']);
    }

    public function show(StageContent $stageContent)
    {
        return response()->json($stageContent);
    }

    public function destroy(Request $request, StageContent $stageContent)
    {
        if ($stageContent->status != 'delete_requested') {
            return response()->json(['error' => 'This content was not requested for deletion.'], 400);
        }

        $stageContent->delete();

        return response()->json(['success' => 'Stage Content Permanently Deleted!', 'status' => 'delete']);
    }

    public function publicMaterials(Request $request)
    {
        // 1. Session & Request Handling
        if ($request->isMethod('post')) {
            $stage_name = $request->input('stage_name');
            $syllabus_name = $request->input('syllabus_name');
            $selected_category = $request->input('category', 'All');
            $selected_sub_category = $request->input('sub_category');

            Session::put('current_stage', $stage_name);
            Session::put('current_syllabus', $syllabus_name);
            Session::put('current_category', $selected_category);
            Session::put('current_sub_category', $selected_sub_category);
        } else {
            $stage_name = Session::get('current_stage');
            $syllabus_name = Session::get('current_syllabus');
            $selected_category = Session::get('current_category', 'All');
            $selected_sub_category = Session::get('current_sub_category');
        }

        if (!$stage_name || !$syllabus_name) {
            return redirect()->route('home');
        }

        // 2. Fetch All Distinct Main Categories (Standard Materials)
        $allCategories = StageContent::where('stage_name', $stage_name)
            ->where('syllabus_name', $syllabus_name)
            ->where('status', 'approved')
            ->select('category')
            ->distinct()
            ->orderBy('category', 'asc')
            ->pluck('category');

        // --- 3. FIND THE CORRECT SYLLABUS MODEL (FIXED LOGIC) ---
        // We check one by one. If found, we stop checking.

        $syllabusModel = null;

        // Try OurSyllabus
        $check1 = OurSyllabus::where('syllabus_name', $syllabus_name)->where('stage_name', $stage_name)->first();
        if ($check1) {
            $syllabusModel = $check1;
        } else {
            // If not found, Try SamacheerSyllabus
            $check2 = SamacheerSyllabus::where('syllabus_name', $syllabus_name)->where('stage_name', $stage_name)->first();
            if ($check2) {
                $syllabusModel = $check2;
            } else {
                // If not found, Try SoblSyllabus
                $check3 = SoblSyllabus::where('syllabus_name', $syllabus_name)->where('stage_name', $stage_name)->first();
                if ($check3) {
                    $syllabusModel = $check3;
                }
            }
        }

        // --- 4. FETCH SUB CATEGORIES & MATERIALS ---
        $materials = collect();
        $subCategories = collect();

        // CHECK IF CATEGORY IS "வினாக்கள்" (Make sure to copy-paste this Tamil string exactly)
        if ($selected_category == 'வினாக்கள்') {

            if ($syllabusModel) {
                // Base Query
                $query = Quiz::where('quizzable_id', $syllabusModel->id)
                    ->where('quizzable_type', get_class($syllabusModel)) // Matches 'App\Models\Admin\LearningCategory\...'
                    ->where('status', 'approved'); // <--- FIXED: Database screenshot says 'approved', not '1'

                // 4a. Get Sub Categories for Dropdown
                $subCatQuery = clone $query; // Clone to avoid messing up main query
                $subCategories = $subCatQuery->select('sub_category')
                    ->whereNotNull('sub_category')
                    ->where('sub_category', '!=', '')
                    ->distinct()
                    ->orderBy('sub_category', 'asc')
                    ->pluck('sub_category');

                // 4b. Apply Sub Category Filter to Main Query
                if (!empty($selected_sub_category)) {
                    $query->where('sub_category', $selected_sub_category);
                }

                // 4c. Fetch Results
                $materials = $query->orderBy('order', 'asc')->paginate(12);
            } else {
                // Syllabus not found in any table
                $materials = Quiz::where('id', 0)->paginate(12);
            }
        } else {
            // --- STANDARD MATERIALS LOGIC ---

            // Sub Categories
            $subCatQuery = StageContent::where('stage_name', $stage_name)
                ->where('syllabus_name', $syllabus_name)
                ->where('status', 'approved');

            if ($selected_category !== 'All') {
                $subCatQuery->where('category', $selected_category);
            }

            $subCategories = $subCatQuery->select('sub_category')
                ->whereNotNull('sub_category')
                ->where('sub_category', '!=', '')
                ->distinct()
                ->orderBy('sub_category', 'asc')
                ->pluck('sub_category');

            // Main Query
            $query = StageContent::where('stage_name', $stage_name)
                ->where('syllabus_name', $syllabus_name)
                ->where('status', 'approved');

            if ($selected_category !== 'All') {
                $query->where('category', $selected_category);
            }

            if (!empty($selected_sub_category)) {
                $query->where('sub_category', $selected_sub_category);
            }

            $materials = $query->orderBy('order', 'asc')->paginate(12);
        }

        // 6. Sidebar Data
        $relatedSyllabus = StageContent::where('stage_name', $stage_name)
            ->select('syllabus_name')
            ->distinct()
            ->pluck('syllabus_name');

        // 7. View Title Object
        $syllabus = (object) [
            'syllabus_name' => $syllabus_name,
            'stage_name' => $stage_name
        ];

        return view('frontend.materials', compact(
            'materials',
            'allCategories',
            'subCategories',
            'selected_category',
            'selected_sub_category',
            'syllabus',
            'relatedSyllabus'
        ));
    }

    public function reorder(Request $request)
    {
        // For dependent dropdown (fetching syllabuses JSON)
        if ($request->ajax() && $request->has('fetch_syllabuses')) {
            $syllabuses = OurSyllabus::where('stage_name', $request->stage_name)
                ->where('status', 'approved')
                ->pluck('syllabus_name');
            return response()->json($syllabuses);
        }

        // Common Query for both full page and filtering
        $query = StageContent::where('status', 'approved')->orderBy('order', 'asc');

        if ($request->has('category') && $request->category != '') {
            $query->where('category', $request->category);
        }
        if ($request->has('stage_name') && $request->stage_name != '') {
            $query->where('stage_name', $request->stage_name);
        }
        if ($request->has('syllabus_name') && $request->syllabus_name != '') {
            $query->where('syllabus_name', $request->syllabus_name);
        }

        // Fetch Dropdown Data (Required for both View and AJAX-View)
        $uniqueStageNames = Submenu::where('status', 'approved')->where('our_stages', 'yes')
            ->distinct()
            ->pluck('name');

        $uniqueSyllabusNames = StageContent::where('status', 'approved')
            ->select('syllabus_name')
            ->distinct()
            ->pluck('syllabus_name');

        // Execute Query
        $stageContents = $query->get();

        // If AJAX Filter request, return the view with necessary data
        if ($request->ajax()) {
            return view('admin.teacher.upload-materials.stage-contents.reorder', compact('stageContents', 'uniqueStageNames', 'uniqueSyllabusNames'));
        }

        // Full Page Load
        return view('admin.teacher.upload-materials.stage-contents.reorder', compact('stageContents', 'uniqueStageNames', 'uniqueSyllabusNames'));
    }

    public function saveOrder(Request $request)
    {
        $request->validate([
            'order' => 'required|array',
        ]);

        foreach ($request->order as $item) {
            StageContent::where('id', $item['id'])->update(['order' => $item['position']]);
        }

        return response()->json(['success' => true]);
    }
}
