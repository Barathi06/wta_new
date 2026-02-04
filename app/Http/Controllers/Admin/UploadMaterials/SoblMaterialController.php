<?php

namespace App\Http\Controllers\Admin\UploadMaterials;

use App\Models\Admin\Quiz;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;
use App\Models\Admin\LearningCategory\SoblStage;
use App\Models\Admin\UploadMaterials\SoblMaterial;
use App\Models\Admin\LearningCategory\SoblSyllabus;

class SoblMaterialController extends Controller
{

    public function index(Request $request)
    {
        $perPage = session('sobl_materials_entries', 10);
        $selectedType = session('sobl_materials_type', '');
        $selectedCategory = session('sobl_materials_category', '');
        $selectedStageName = session('sobl_materials_stage_name', '');
        $selectedSyllabusName = session('sobl_materials_syllabus_name', '');
        $currentPage = $request->input('page', session('sobl_materials_current_page', 1));

        $uniqueStageNames = SoblStage::where('status', 'approved')
            ->distinct()->orderBy('order', 'asc')
            ->pluck('stage_name');

        $query = SoblMaterial::orderBy('order', 'asc');

        if (!empty($selectedType)) {
            $query->where('type', $selectedType);
        }

        if (!empty($selectedCategory)) {
            $query->where('category', $selectedCategory);
        }

        if (!empty($selectedStageName)) {
            $query->where('stage_name', $selectedStageName);
        }

        if (!empty($selectedSyllabusName)) {
            $query->where('syllabus_name', $selectedSyllabusName);
        }

        $uploadSoblMaterials = $query->paginate($perPage);

        // If the current page is empty after a change, redirect to the last available page
        if ($uploadSoblMaterials->isEmpty() && $currentPage > 1) {
            $lastPage = $uploadSoblMaterials->lastPage();
            return redirect()->route('sobl-materials.index', ['page' => $lastPage]);
        }

        // Store the current page in the session
        session(['sobl_materials_current_page' => $uploadSoblMaterials->currentPage()]);

        return view('admin.teacher.upload-materials.sobl-materials.index', compact('uploadSoblMaterials', 'perPage', 'uniqueStageNames', 'selectedType', 'selectedCategory',  'selectedStageName', 'selectedSyllabusName'));
    }

    public function filter(Request $request)
    {
        session([
            'sobl_materials_entries' => $request->entries,
            'sobl_materials_type' => $request->type,
            'sobl_materials_category' => $request->category,
            'sobl_materials_stage_name' => $request->stageName,
            'sobl_materials_syllabus_name' => $request->syllabusName,
        ]);

        return response()->json(['success' => true]);
    }

    public function getSubCategories($stage_name, $syllabus_name)
    {
        $soblSubCategories = SoblMaterial::where('stage_name', $stage_name)
            ->where('syllabus_name', $syllabus_name)
            ->whereNotNull('sub_category')
            ->distinct()
            ->pluck('sub_category');

        $quizSubCategories = Quiz::whereHasMorph('quizzable', ['App\Models\Admin\LearningCategory\SoblSyllabus'], function ($query) use ($syllabus_name) {
            $query->where('syllabus_name', $syllabus_name);
        })
            ->whereNotNull('sub_category')
            ->distinct()
            ->pluck('sub_category');

        $allSubCategories = $soblSubCategories->merge($quizSubCategories)->unique()->values();

        return response()->json($allSubCategories);
    }

    public function create()
    {
        $stageNames = SoblStage::where('status', 'approved')->select('stage_name')->distinct()->orderBy('order', 'asc')->pluck('stage_name');
        $syllabusNames = [];

        return view('admin.teacher.upload-materials.sobl-materials.create', compact('stageNames', 'syllabusNames'));
    }

    public function store(Request $request)
    {
        // If a new sub-category is typed, merge it into the main sub_category field.
        if ($request->filled('new_sub_category')) {
            $request->merge(['sub_category' => $request->input('new_sub_category')]);
        }

        $rules = [
            'type' => 'required|string|max:255',
            'category' => 'required|string|max:255',
            'stage_name' => 'required|string|max:500',
            'syllabus_name' => 'required|string|max:500',
            'sub_category' => 'nullable|string|max:255', // ADD VALIDATION FOR SUB CATEGORY
            'heading_ta' => 'required|string|max:500',
            'heading_en' => 'required|string|max:500',
            'thumb_image' => 'required|image|mimes:jpeg,png,jpg,gif|dimensions:width=200,height=200|max:2048',
            'uploaded_by' => 'required|string|max:255',
            'status' => 'required|string|in:pending,approved,rejected',
            'pdf_option' => 'required|in:yes,no',
            'audio_ppt_option' => 'required|in:yes,no',
        ];

        if ($request->pdf_option == 'yes') {
            $rules['pdf'] = 'required|mimes:pdf|max:10240';
        }

        if ($request->audio_ppt_option == 'yes') {
            $rules['audio_ppt'] = 'required|mimes:mp3,wav,ppt,pptx|max:61440';
        }

        $validatedData = $request->validate($rules);

        $catData = explode('|', $request->input('category'));
        $category = $catData[0] ?? null;
        $type = $catData[1] ?? null;

        $validatedData['category'] = $category;
        $validatedData['type'] = $type;

        $validatedData['stage_name'] = $request->stage_name;
        $validatedData['syllabus_name'] = $request->syllabus_name;
        $validatedData['sub_category'] = $request->sub_category; // ASSIGN THE SUB CATEGORY
        $validatedData['heading_ta'] = $request->heading_ta;
        $validatedData['heading_en'] = $request->heading_en;
        $validatedData['uploaded_by'] = $request->uploaded_by;
        $validatedData['status'] = $request->status;

        // ... (THE REST OF YOUR FILE HANDLING LOGIC REMAINS EXACTLY THE SAME) ...

        if ($request->hasFile('thumb_image')) {
            $thumbImage = $request->file('thumb_image');
            $thumbImageName = time() . '_thumb.' . $thumbImage->getClientOriginalExtension();
            $thumbImage->move(public_path('sobl_materials/thumb_image'), $thumbImageName);
            $validatedData['thumb_image'] = 'sobl_materials/thumb_image/' . $thumbImageName;
        }

        $validatedData['pdf_option'] = $request->pdf_option;
        if ($request->pdf_option == 'yes' && $request->hasFile('pdf')) {
            $pdf = $request->file('pdf');
            $pdfName = time() . '_full.' . $pdf->getClientOriginalExtension();
            $pdf->move(public_path('sobl_materials/pdf'), $pdfName);
            $validatedData['pdf'] = 'sobl_materials/pdf/' . $pdfName;
        }

        $validatedData['audio_ppt_option'] = $request->audio_ppt_option;
        if ($request->audio_ppt_option == 'yes' && $request->hasFile('audio_ppt')) {
            $audioPptFile = $request->file('audio_ppt');
            $audioPptFileName = time() . '_audio_ppt.' . $audioPptFile->getClientOriginalExtension();
            $audioPptFile->move(public_path('sobl_materials/audio_ppt'), $audioPptFileName);
            $validatedData['audio_ppt'] = 'sobl_materials/audio_ppt/' . $audioPptFileName;
        } else {
            $validatedData['audio_ppt'] = null;
        }

        SoblMaterial::create($validatedData);

        return redirect()->route('sobl-materials.index')->with('success', 'Sobl Material Uploaded Successfully!');
    }

    public function edit(SoblMaterial $SoblMaterial)
    {
        $stageNames = SoblStage::where('status', 'approved')->select('stage_name')->distinct()->orderBy('order', 'asc')->pluck('stage_name');
        $syllabusNames = [];

        return view('admin.teacher.upload-materials.sobl-materials.edit', compact('SoblMaterial', 'stageNames', 'syllabusNames'));
    }

    public function update(Request $request, SoblMaterial $SoblMaterial)
    {
        // If a new sub-category is typed, merge it into the main sub_category field.
        if ($request->filled('new_sub_category')) {
            $request->merge(['sub_category' => $request->input('new_sub_category')]);
        }

        $rules = [
            'type' => 'required|string|max:255',
            'category' => 'required|string|max:255',
            'stage_name' => 'required|string|max:500',
            'syllabus_name' => 'required|string|max:500',
            'sub_category' => 'nullable|string|max:255', // ADDED VALIDATION
            'heading_ta' => 'required|string|max:500',
            'heading_en' => 'required|string|max:500',
            'thumb_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|dimensions:width=200,height=200|max:2048',
            'uploaded_by' => 'required|string|max:255',
            'status' => 'required|string|in:pending,approved,disapproved,updated_pending',
            'pdf_option' => 'required|in:yes,no',
            'audio_ppt_option' => 'required|in:yes,no',
        ];

        if ($request->pdf_option == 'yes') {
            $rules['pdf'] = 'nullable|mimes:pdf|max:10240';
            if (empty($SoblMaterial->pdf)) {
                $rules['pdf'] = 'required';
            }
        }

        if ($request->audio_ppt_option == 'yes') {
            $rules['audio_ppt'] = 'nullable|mimes:mp3,wav,ppt,pptx|max:61440';
            if (empty($SoblMaterial->audio_ppt)) {
                $rules['audio_ppt'] = 'required';
            }
        }

        $request->validate($rules);

        if ($request->hasFile('thumb_image')) {
            $image = $request->file('thumb_image');
            $imageName = time() . '.' . $image->extension();
            $image->move(public_path('sobl_materials/thumb_image'), $imageName);
            if ($SoblMaterial->thumb_image && file_exists(public_path($SoblMaterial->thumb_image))) {
                unlink(public_path($SoblMaterial->thumb_image));
            }
            $SoblMaterial->thumb_image = 'sobl_materials/thumb_image/' . $imageName;
        }
        if ($request->pdf_option === 'yes' && $request->hasFile('pdf')) {
            $pdf = $request->file('pdf');
            $pdfName = time() . '_full.' . $pdf->extension();
            $pdf->move(public_path('sobl_materials/pdf'), $pdfName);
            if ($SoblMaterial->pdf && file_exists(public_path($SoblMaterial->pdf))) {
                unlink(public_path($SoblMaterial->pdf));
            }
            $SoblMaterial->pdf = 'sobl_materials/pdf/' . $pdfName;
        }
        if ($request->pdf_option === 'no' && $SoblMaterial->pdf) {
            if (file_exists(public_path($SoblMaterial->pdf))) {
                unlink(public_path($SoblMaterial->pdf));
            }
            $SoblMaterial->pdf = null;
        }
        if ($request->audio_ppt_option === 'yes' && $request->hasFile('audio_ppt')) {
            $audio = $request->file('audio_ppt');
            $audioName = time() . '_audio.' . $audio->extension();
            $audio->move(public_path('sobl_materials/audio_ppt'), $audioName);
            if ($SoblMaterial->audio_ppt && file_exists(public_path($SoblMaterial->audio_ppt))) {
                unlink(public_path($SoblMaterial->audio_ppt));
            }
            $SoblMaterial->audio_ppt = 'sobl_materials/audio_ppt/' . $audioName;
        }
        if ($request->audio_ppt_option === 'no' && $SoblMaterial->audio_ppt) {
            if (file_exists(public_path($SoblMaterial->audio_ppt))) {
                unlink(public_path($SoblMaterial->audio_ppt));
            }
            $SoblMaterial->audio_ppt = null;
        }

        $catData = explode('|', $request->input('category'));
        $category = $catData[0] ?? null;
        $type = $catData[1] ?? null;

        $SoblMaterial->category = $category;
        $SoblMaterial->type = $type;

        // Update all other fields
        $SoblMaterial->stage_name = $request->stage_name;
        $SoblMaterial->syllabus_name = $request->syllabus_name;
        $SoblMaterial->sub_category = $request->sub_category; // ADDED THIS LINE
        $SoblMaterial->heading_ta = $request->heading_ta;
        $SoblMaterial->heading_en = $request->heading_en;
        $SoblMaterial->uploaded_by = $request->uploaded_by;
        $SoblMaterial->status = $request->status;
        $SoblMaterial->pdf_option = $request->pdf_option;
        $SoblMaterial->audio_ppt_option = $request->audio_ppt_option;
        $SoblMaterial->save();

        session([
            'sobl_materials_current_page' => $request->input('page', session('sobl_materials_current_page', 1)),
            'sobl_materials_updated_record_id' => $SoblMaterial->id
        ]);

        return redirect()->route('sobl-materials.index', ['page' => session('sobl_materials_current_page')])
            ->with('success', 'Sobl Material Updated Successfully!');
    }

    public function approve(Request $request)
    {
        $activeTab = $request->query('tab', session('sobl_approve_active_tab', 'pending'));
        session(['sobl_approve_active_tab' => $activeTab]);

        // Read all filters from the session
        $perPage = session('sobl_approve_entries', 10);
        $selectedType = session('sobl_approve_type', '');
        $selectedCategory = session('sobl_approve_category', '');
        $selectedStage = session('sobl_approve_stage', '');
        $selectedSyllabus = session('sobl_approve_syllabus', '');

        $query = SoblMaterial::orderBy('order', 'asc');

        // Apply filters
        if (!empty($selectedType)) $query->where('type', $selectedType);
        if (!empty($selectedCategory)) $query->where('category', $selectedCategory);
        if (!empty($selectedStage)) $query->where('stage_name', $selectedStage);
        if (!empty($selectedSyllabus)) $query->where('syllabus_name', $selectedSyllabus);

        // Fetch unique values for filter dropdowns
        $uniqueTypes = SoblMaterial::select('type')->distinct()->pluck('type');
        $uniqueCategories = SoblMaterial::select('category')->distinct()->pluck('category');
        $uniqueStages = SoblMaterial::select('stage_name')->distinct()->pluck('stage_name');
        $uniqueSyllabuses = SoblMaterial::select('syllabus_name')->distinct()->pluck('syllabus_name');

        // Paginate results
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

        return view('admin.hod.upload-materials.sobl-materials.approve', compact(
            'pendingPages',
            'approvedPages',
            'disapprovedPages',
            'deleteRequestedPages',
            'perPage',
            'uniqueTypes',
            'uniqueCategories',
            'uniqueStages',
            'uniqueSyllabuses',
            'selectedType',
            'selectedCategory',
            'selectedStage',
            'selectedSyllabus',
            'counts',
            'activeTab'
        ));
    }

    /**
     * Apply and save filters to the session via AJAX.
     */
    public function applyFilters(Request $request)
    {
        session([
            'sobl_approve_entries' => $request->input('entries', 10),
            'sobl_approve_type' => $request->input('type', ''),
            'sobl_approve_category' => $request->input('category', ''),
            'sobl_approve_stage' => $request->input('stage_name', ''),
            'sobl_approve_syllabus' => $request->input('syllabus_name', ''),
        ]);
        return response()->json(['success' => 'Filters applied successfully.']);
    }

    /**
     * Reset all filters from the session.
     */
    public function resetFilters()
    {
        session()->forget([
            'sobl_approve_active_tab',
            'sobl_approve_entries',
            'sobl_approve_type',
            'sobl_approve_category',
            'sobl_approve_stage',
            'sobl_approve_syllabus'
        ]);
        return redirect()->route('uploadSobl.approve');
    }

    /**
     * Update the status of a single material.
     */
    public function updateStatus(Request $request, SoblMaterial $soblMaterial)
    {
        $request->validate([
            'status' => 'required|in:pending,approved,disapproved',
            'reason' => 'nullable|required_if:status,disapproved|string|max:1000',
        ]);
        $soblMaterial->status = $request->status;
        $soblMaterial->reason = ($request->status == 'disapproved') ? $request->reason : null;
        if ($soblMaterial->status == 'approved') {
            $soblMaterial->delete_reason = null;
        }
        $soblMaterial->save();
        $message = match ($request->status) {
            'approved' => 'SOBL Material has been approved!',
            'disapproved' => 'SOBL Material has been disapproved!',
            'pending' => 'SOBL Material marked as pending!',
        };
        return response()->json(['success' => $message]);
    }

    /**
     * Handle bulk status updates.
     */
    public function bulkUpdateStatus(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'ids'   => 'required|array',
            'ids.*' => 'integer|exists:sobl_materials,id',
            'status' => 'required|string|in:approved,disapproved,pending',
        ]);
        if ($validator->fails()) {
            return response()->json(['error' => $validator->errors()->first()], 422);
        }
        $ids = $request->input('ids');
        $status = $request->input('status');
        SoblMaterial::whereIn('id', $ids)->update([
            'status' => $status,
            'reason' => ($status == 'disapproved') ? 'Bulk action disapproval.' : null
        ]);
        return response()->json(['success' => count($ids) . ' materials have been updated.']);
    }

    public function show(SoblMaterial $SoblMaterial)
    {
        return response()->json($SoblMaterial);
    }

    public function requestDelete(Request $request, SoblMaterial $soblMaterial)
    {

        $request->validate(['reason' => 'required|string|max:1000']);

        $soblMaterial->status = 'delete_requested';
        $soblMaterial->delete_reason = $request->reason;
        $soblMaterial->save();

        return response()->json(['success' => 'Delete request has been submitted successfully.']);
    }

    public function destroy(SoblMaterial $soblMaterial)
    {
        $soblMaterial->delete();
        return response()->json(['success' => 'SOBL Material has been permanently deleted!']);
    }

    public function reorder(Request $request)
    {
        if ($request->ajax()) {
            if ($request->has('fetch_syllabuses')) {
                $syllabuses = SoblSyllabus::where('stage_name', $request->stage_name)
                    ->where('status', 'approved')
                    ->pluck('syllabus_name');
                return response()->json($syllabuses);
            }
        }

        $query = SoblMaterial::where('status', 'approved')->orderBy('order', 'asc');

        if ($request->has('type') && $request->type != '') {
            $query->where('type', $request->type);
        }
        if ($request->has('category') && $request->category != '') {
            $query->where('category', $request->category);
        }
        if ($request->has('stage_name') && $request->stage_name != '') {
            $query->where('stage_name', $request->stage_name);
        }
        if ($request->has('syllabus_name') && $request->syllabus_name != '') {
            $query->where('syllabus_name', $request->syllabus_name);
        }

        $uniqueStageNames = SoblStage::where('status', 'approved')->orderBy('order', 'asc')->pluck('stage_name');

        if ($request->ajax()) {
            $soblMaterials = $query->get();
            return view('admin.teacher.upload-materials.sobl-materials.reorder', compact('soblMaterials', 'uniqueStageNames'));
        }

        $soblMaterials = $query->get();
        return view('admin.teacher.upload-materials.sobl-materials.reorder', compact('soblMaterials', 'uniqueStageNames'));
    }

    public function saveOrder(Request $request)
    {
        $request->validate([
            'order' => 'required|array',
        ]);

        foreach ($request->order as $item) {
            SoblMaterial::where('id', $item['id'])->update(['order' => $item['position']]);
        }

        return response()->json(['success' => true]);
    }
}
