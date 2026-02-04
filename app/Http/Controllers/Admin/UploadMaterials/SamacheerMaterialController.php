<?php

namespace App\Http\Controllers\Admin\UploadMaterials;

use App\Models\Admin\Quiz;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;
use App\Models\Admin\LearningCategory\SamacheerClass;
use App\Models\Admin\LearningCategory\SamacheerSubject;
use App\Models\Admin\UploadMaterials\SamacheerMaterial;
use App\Models\Admin\LearningCategory\SamacheerSyllabus;

class SamacheerMaterialController extends Controller
{

    public function index(Request $request)
    {
        $perPage = session('samacheer_materials_entries', 10);
        $selectedType = session('samacheer_materials_type', '');
        $selectedCategory = session('samacheer_materials_category', '');
        $selectedClassName = session('samacheer_materials_class_name', '');
        $selectedSubjectName = session('samacheer_materials_subject_name', '');
        $selectedSyllabusName = session('samacheer_materials_syllabus_name', '');
        $currentPage = $request->input('page', session('samacheer_materials_current_page', 1));

        $uniqueClassNames = SamacheerClass::where('status', 'approved')
            ->distinct()->orderBy('order', 'asc')
            ->pluck('class_name');

        $query = SamacheerMaterial::orderBy('order', 'asc');

        if (!empty($selectedType)) {
            $query->where('type', $selectedType);
        }

        if (!empty($selectedCategory)) {
            $query->where('category', $selectedCategory);
        }

        if (!empty($selectedClassName)) {
            $query->where('class_name', $selectedClassName);
        }

        if (!empty($selectedSubjectName)) {
            $query->where('subject_name', $selectedSubjectName);
        }

        if (!empty($selectedSyllabusName)) {
            $query->where('syllabus_name', $selectedSyllabusName);
        }

        $uploadSamacheerMaterials = $query->paginate($perPage);

        // If the current page is empty after a change, redirect to the last available page
        if ($uploadSamacheerMaterials->isEmpty() && $currentPage > 1) {
            $lastPage = $uploadSamacheerMaterials->lastPage();
            return redirect()->route('samacheer-materials.index', ['page' => $lastPage]);
        }

        // Store the current page in the session
        session(['samacheer_materials_current_page' => $uploadSamacheerMaterials->currentPage()]);

        return view('admin.teacher.upload-materials.samacheer-materials.index', compact('uploadSamacheerMaterials', 'perPage', 'uniqueClassNames', 'selectedType', 'selectedCategory', 'selectedClassName', 'selectedSubjectName', 'selectedSyllabusName'));
    }

    public function filter(Request $request)
    {
        session([
            'samacheer_materials_entries' => $request->entries,
            'samacheer_materials_type' => $request->type,
            'samacheer_materials_category' => $request->category,
            'samacheer_materials_class_name' => $request->className,
            'samacheer_materials_subject_name' => $request->subjectName,
            'samacheer_materials_syllabus_name' => $request->syllabusName,
        ]);

        return response()->json(['success' => true]);
    }

    public function getSubCategories($class_name, $subject_name, $syllabus_name)
    {
        $samacheerSubCategories = SamacheerMaterial::where('class_name', $class_name)
            ->where('subject_name', $subject_name)
            ->where('syllabus_name', $syllabus_name)
            ->whereNotNull('sub_category')
            ->distinct()
            ->pluck('sub_category');

        $quizSubCategories = Quiz::whereHasMorph('quizzable', ['App\Models\Admin\LearningCategory\SamacheerSyllabus'], function ($query) use ($syllabus_name) {
            $query->where('syllabus_name', $syllabus_name);
        })
            ->whereNotNull('sub_category')
            ->distinct()
            ->pluck('sub_category');

        $allSubCategories = $samacheerSubCategories->merge($quizSubCategories)->unique()->values();

        return response()->json($allSubCategories);
    }

    public function create()
    {
        $classNames = SamacheerClass::where('status', 'approved')->select('class_name')->distinct()->orderBy('order', 'asc')->pluck('class_name');
        $subjectNames = [];
        $syllabusNames = [];

        return view('admin.teacher.upload-materials.samacheer-materials.create', compact('classNames', 'subjectNames', 'syllabusNames'));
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
            'class_name' => 'required|string|max:500',
            'subject_name' => 'required|string|max:500',
            'syllabus_name' => 'required|string|max:500',
            'sub_category' => 'nullable|string|max:500', // Added validation for sub_category
            'heading_ta' => 'required|string|max:500',
            'heading_en' => 'required|string|max:500',
            'thumb_image' => 'required|image|mimes:jpeg,png,jpg,gif|dimensions:width=200,height=200|max:2048',
            'uploaded_by' => 'required|string|max:255',
            'status' => 'required|string|in:pending,approved,rejected',
            'pdf_option' => 'required|in:yes,no',
            'audio_ppt_option' => 'required|in:yes,no',
            'ans_pdf_option' => 'required|in:yes,no',
            'ans_audio_ppt_option' => 'required|in:yes,no',
        ];

        if (in_array($request->category, ['துணைப்பாடங்கள்', 'விளக்கப்பாடங்கள்'])) {
            $rules['refer_link'] = 'required|string|max:1500';
        }

        // Add conditional validation rule for audio_ppt
        if ($request->pdf_option == 'yes') {
            $rules['pdf'] = 'required|mimes:pdf|max:10240';
        }

        // Add conditional validation rule for audio_ppt
        if ($request->audio_ppt_option == 'yes') {
            $rules['audio_ppt'] = 'required|mimes:mp3,wav,ppt,pptx|max:61440';
        }

        // Add conditional validation rule for audio_ppt
        if ($request->ans_pdf_option == 'yes') {
            $rules['ans_pdf'] = 'required|mimes:pdf|max:10240';
        }

        // Add conditional validation rule for audio_ppt
        if ($request->ans_audio_ppt_option == 'yes') {
            $rules['ans_audio_ppt'] = 'required|mimes:mp3,wav,ppt,pptx|max:61440';
        }

        // Single validate call to show all errors together
        $validatedData = $request->validate($rules);

        $catData = explode('|', $request->input('category'));
        $category = $catData[0] ?? null;
        $type = $catData[1] ?? null;

        $validatedData['category'] = $category;
        $validatedData['type'] = $type;

        // Assign basic fields manually (if not auto-filled by validate)
        $validatedData['class_name'] = $request->class_name;
        $validatedData['subject_name'] = $request->subject_name;
        $validatedData['syllabus_name'] = $request->syllabus_name;
        $validatedData['sub_category'] = $request->sub_category; // Assign sub_category
        $validatedData['heading_ta'] = $request->heading_ta;
        $validatedData['heading_en'] = $request->heading_en;
        $validatedData['refer_link'] = $request->refer_link;
        $validatedData['uploaded_by'] = $request->uploaded_by;
        $validatedData['status'] = $request->status;

        // Handle thumb image upload
        if ($request->hasFile('thumb_image')) {
            $thumbImage = $request->file('thumb_image');
            $thumbImageName = time() . '_thumb.' . $thumbImage->getClientOriginalExtension();
            $thumbImage->move(public_path('samacheer-materials/thumb_image'), $thumbImageName);
            $validatedData['thumb_image'] = 'samacheer-materials/thumb_image/' . $thumbImageName;
        }

        // Save audio_ppt_option
        $validatedData['pdf_option'] = $request->pdf_option;

        // Handle full PDF upload
        if ($request->pdf_option == 'yes' && $request->hasFile('pdf')) {
            $pdf = $request->file('pdf');
            $pdfName = time() . '_full.' . $pdf->getClientOriginalExtension();
            $pdf->move(public_path('samacheer-materials/pdf'), $pdfName);
            $validatedData['pdf'] = 'samacheer-materials/pdf/' . $pdfName;
        }

        // Save audio_ppt_option
        $validatedData['audio_ppt_option'] = $request->audio_ppt_option;

        // Handle audio PPT file upload (only if option is yes)
        if ($request->audio_ppt_option == 'yes' && $request->hasFile('audio_ppt')) {
            $audioPptFile = $request->file('audio_ppt');
            $audioPptFileName = time() . '_audio_ppt.' . $audioPptFile->getClientOriginalExtension();
            $audioPptFile->move(public_path('samacheer-materials/audio_ppt'), $audioPptFileName);
            $validatedData['audio_ppt'] = 'samacheer-materials/audio_ppt/' . $audioPptFileName;
        } else {
            $validatedData['audio_ppt'] = null;
        }

        // Save audio_ppt_option
        $validatedData['ans_pdf_option'] = $request->ans_pdf_option;

        // Handle full PDF upload
        if ($request->ans_pdf_option == 'yes' && $request->hasFile('ans_pdf')) {
            $ans_pdf = $request->file('ans_pdf');
            $AnspdfName = time() . '_full.' . $ans_pdf->getClientOriginalExtension();
            $ans_pdf->move(public_path('samacheer-materials/ans_pdf'), $AnspdfName);
            $validatedData['ans_pdf'] = 'samacheer-materials/ans_pdf/' . $AnspdfName;
        }

        // Save audio_ppt_option
        $validatedData['ans_audio_ppt_option'] = $request->ans_audio_ppt_option;

        // Handle audio PPT file upload (only if option is yes)
        if ($request->ans_audio_ppt_option == 'yes' && $request->hasFile('ans_audio_ppt')) {
            $AnsaudioPptFile = $request->file('ans_audio_ppt');
            $AnsaudioPptFileName = time() . '_ans_audio_ppt.' . $AnsaudioPptFile->getClientOriginalExtension();
            $AnsaudioPptFile->move(public_path('samacheer-materials/ans_audio_ppt'), $AnsaudioPptFileName);
            $validatedData['ans_audio_ppt'] = 'samacheer-materials/ans_audio_ppt/' . $AnsaudioPptFileName;
        } else {
            $validatedData['ans_audio_ppt'] = null;
        }

        // Store into DB
        SamacheerMaterial::create($validatedData);

        return redirect()->route('samacheer-materials.index')->with('success', 'Samacheer Material Uploaded Successfully!');
    }

    public function edit(SamacheerMaterial $SamacheerMaterial)
    {
        $classNames = SamacheerClass::where('status', 'approved')->select('class_name')->distinct()->orderBy('order', 'asc')->pluck('class_name');
        $subjectNames = [];
        $syllabusNames = [];

        return view('admin.teacher.upload-materials.samacheer-materials.edit', compact('SamacheerMaterial', 'classNames', 'subjectNames', 'syllabusNames'));
    }

    public function update(Request $request, SamacheerMaterial $SamacheerMaterial)
    {
        // If a new sub-category is typed, merge it into the main sub_category field.
        if ($request->filled('new_sub_category')) {
            $request->merge(['sub_category' => $request->input('new_sub_category')]);
        }

        $rules = [
            'type' => 'required|string|max:255',
            'category' => 'required|string|max:255',
            'class_name' => 'required|string|max:500',
            'subject_name' => 'required|string|max:500',
            'syllabus_name' => 'required|string|max:500',
            'sub_category' => 'nullable|string|max:255', // ADDED VALIDATION
            'heading_ta' => 'required|string|max:500',
            'heading_en' => 'required|string|max:500',
            'thumb_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|dimensions:width=200,height=200|max:2048',
            'uploaded_by' => 'required|string|max:255',
            'status' => 'required|string|in:pending,approved,disapproved,updated_pending',
            'pdf_option' => 'required|in:yes,no',
            'audio_ppt_option' => 'required|in:yes,no',
            'ans_pdf_option' => 'required|in:yes,no',
            'ans_audio_ppt_option' => 'required|in:yes,no',
        ];

        if (in_array($request->category, ['துணைப்பாடங்கள்', 'விளக்கப்பாடங்கள்'])) {
            $rules['refer_link'] = 'required|string|max:1500';
        }

        if ($request->pdf_option == 'yes') {
            $rules['pdf'] = 'nullable|mimes:pdf|max:10240';
            if (empty($SamacheerMaterial->pdf)) {
                $rules['pdf'] = 'required';
            }
        }

        if ($request->audio_ppt_option == 'yes') {
            $rules['audio_ppt'] = 'nullable|mimes:mp3,wav,ppt,pptx|max:61440';
            if (empty($SamacheerMaterial->audio_ppt)) {
                $rules['audio_ppt'] = 'required';
            }
        }

        if ($request->ans_pdf_option == 'yes') {
            $rules['ans_pdf'] = 'nullable|mimes:pdf|max:10240';
            if (empty($SamacheerMaterial->ans_pdf)) {
                $rules['ans_pdf'] = 'required';
            }
        }

        if ($request->ans_audio_ppt_option == 'yes') {
            $rules['ans_audio_ppt'] = 'nullable|mimes:mp3,wav,ppt,pptx|max:61440';
            if (empty($SamacheerMaterial->ans_audio_ppt)) {
                $rules['ans_audio_ppt'] = 'required';
            }
        }

        $request->validate($rules);

        if ($request->hasFile('thumb_image')) {
            $image = $request->file('thumb_image');
            $imageName = time() . '.' . $image->extension();
            $image->move(public_path('samacheer-materials/thumb_image'), $imageName);
            if ($SamacheerMaterial->thumb_image && file_exists(public_path($SamacheerMaterial->thumb_image))) {
                unlink(public_path($SamacheerMaterial->thumb_image));
            }
            $SamacheerMaterial->thumb_image = 'samacheer-materials/thumb_image/' . $imageName;
        }
        if ($request->pdf_option === 'yes' && $request->hasFile('pdf')) {
            $pdf = $request->file('pdf');
            $pdfName = time() . '_full.' . $pdf->extension();
            $pdf->move(public_path('samacheer-materials/pdf'), $pdfName);
            if ($SamacheerMaterial->pdf && file_exists(public_path($SamacheerMaterial->pdf))) {
                unlink(public_path($SamacheerMaterial->pdf));
            }
            $SamacheerMaterial->pdf = 'samacheer-materials/pdf/' . $pdfName;
        }
        if ($request->pdf_option === 'no' && $SamacheerMaterial->pdf) {
            if (file_exists(public_path($SamacheerMaterial->pdf))) {
                unlink(public_path($SamacheerMaterial->pdf));
            }
            $SamacheerMaterial->pdf = null;
        }
        if ($request->audio_ppt_option === 'yes' && $request->hasFile('audio_ppt')) {
            $audio = $request->file('audio_ppt');
            $audioName = time() . '_audio.' . $audio->extension();
            $audio->move(public_path('samacheer-materials/audio_ppt'), $audioName);
            if ($SamacheerMaterial->audio_ppt && file_exists(public_path($SamacheerMaterial->audio_ppt))) {
                unlink(public_path($SamacheerMaterial->audio_ppt));
            }
            $SamacheerMaterial->audio_ppt = 'samacheer-materials/audio_ppt/' . $audioName;
        }
        if ($request->audio_ppt_option === 'no' && $SamacheerMaterial->audio_ppt) {
            if (file_exists(public_path($SamacheerMaterial->audio_ppt))) {
                unlink(public_path($SamacheerMaterial->audio_ppt));
            }
            $SamacheerMaterial->audio_ppt = null;
        }
        if ($request->ans_pdf_option === 'yes' && $request->hasFile('ans_pdf')) {
            $ans_pdf = $request->file('ans_pdf');
            $ansPdfName = time() . '_full.' . $ans_pdf->extension();
            $ans_pdf->move(public_path('samacheer-materials/ans_pdf'), $ansPdfName);
            if ($SamacheerMaterial->ans_pdf && file_exists(public_path($SamacheerMaterial->ans_pdf))) {
                unlink(public_path($SamacheerMaterial->ans_pdf));
            }
            $SamacheerMaterial->ans_pdf = 'samacheer-materials/ans_pdf/' . $ansPdfName;
        }
        if ($request->ans_pdf_option === 'no' && $SamacheerMaterial->ans_pdf) {
            if (file_exists(public_path($SamacheerMaterial->ans_pdf))) {
                unlink(public_path($SamacheerMaterial->ans_pdf));
            }
            $SamacheerMaterial->ans_pdf = null;
        }
        if ($request->ans_audio_ppt_option === 'yes' && $request->hasFile('ans_audio_ppt')) {
            $ans_audio = $request->file('ans_audio_ppt');
            $ansAudioName = time() . '_ans_audio.' . $ans_audio->extension();
            $ans_audio->move(public_path('samacheer-materials/ans_audio_ppt'), $ansAudioName);
            if ($SamacheerMaterial->ans_audio_ppt && file_exists(public_path($SamacheerMaterial->ans_audio_ppt))) {
                unlink(public_path($SamacheerMaterial->ans_audio_ppt));
            }
            $SamacheerMaterial->ans_audio_ppt = 'samacheer-materials/ans_audio_ppt/' . $ansAudioName;
        }
        if ($request->ans_audio_ppt_option === 'no' && $SamacheerMaterial->ans_audio_ppt) {
            if (file_exists(public_path($SamacheerMaterial->ans_audio_ppt))) {
                unlink(public_path($SamacheerMaterial->ans_audio_ppt));
            }
            $SamacheerMaterial->ans_audio_ppt = null;
        }

        $catData = explode('|', $request->input('category'));
        $category = $catData[0] ?? null;
        $type = $catData[1] ?? null;

        $SamacheerMaterial->category = $category;
        $SamacheerMaterial->type = $type;

        // Update all other fields
        $SamacheerMaterial->class_name = $request->class_name;
        $SamacheerMaterial->subject_name = $request->subject_name;
        $SamacheerMaterial->syllabus_name = $request->syllabus_name;
        $SamacheerMaterial->sub_category = $request->sub_category; // ADDED THIS LINE
        $SamacheerMaterial->heading_ta = $request->heading_ta;
        $SamacheerMaterial->heading_en = $request->heading_en;
        $SamacheerMaterial->uploaded_by = $request->uploaded_by;
        $SamacheerMaterial->status = $request->status;
        $SamacheerMaterial->pdf_option = $request->pdf_option;
        $SamacheerMaterial->audio_ppt_option = $request->audio_ppt_option;
        $SamacheerMaterial->ans_pdf_option = $request->ans_pdf_option;
        $SamacheerMaterial->ans_audio_ppt_option = $request->ans_audio_ppt_option;
        $SamacheerMaterial->refer_link = $request->refer_link;
        $SamacheerMaterial->save();

        session([
            'samacheer_materials_current_page' => $request->input('page', session('samacheer_materials_current_page', 1)),
            'samacheer_materials_updated_record_id' => $SamacheerMaterial->id
        ]);

        return redirect()->route('samacheer-materials.index', ['page' => session('samacheer_materials_current_page')])
            ->with('success', 'Samacheer Material Updated Successfully!');
    }

    public function approve(Request $request)
    {
        $activeTab = $request->query('tab', session('samacheer_approve_active_tab', 'pending'));
        session(['samacheer_approve_active_tab' => $activeTab]);

        // Read all filters from the session
        $perPage = session('samacheer_approve_entries', 10);
        $selectedType = session('samacheer_approve_type', '');
        $selectedClass = session('samacheer_approve_class', '');
        $selectedSubject = session('samacheer_approve_subject', '');
        $selectedSyllabus = session('samacheer_approve_syllabus', '');

        $query = SamacheerMaterial::orderBy('order', 'asc');

        // Apply filters
        if (!empty($selectedType)) $query->where('type', $selectedType);
        if (!empty($selectedClass)) $query->where('class_name', $selectedClass);
        if (!empty($selectedSubject)) $query->where('subject_name', $selectedSubject);
        if (!empty($selectedSyllabus)) $query->where('syllabus_name', $selectedSyllabus);

        // Fetch unique values for filter dropdowns
        $uniqueTypes = SamacheerMaterial::select('type')->distinct()->pluck('type');
        $uniqueClasses = SamacheerMaterial::select('class_name')->distinct()->pluck('class_name');
        $uniqueSubjects = SamacheerMaterial::select('subject_name')->distinct()->pluck('subject_name');
        $uniqueSyllabuses = SamacheerMaterial::select('syllabus_name')->distinct()->pluck('syllabus_name');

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

        return view('admin.hod.upload-materials.samacheer-materials.approve', compact(
            'pendingPages',
            'approvedPages',
            'disapprovedPages',
            'deleteRequestedPages',
            'perPage',
            'uniqueTypes',
            'uniqueClasses',
            'uniqueSubjects',
            'uniqueSyllabuses',
            'selectedType',
            'selectedClass',
            'selectedSubject',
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
            'samacheer_approve_entries' => $request->input('entries', 10),
            'samacheer_approve_type' => $request->input('type', ''),
            'samacheer_approve_class' => $request->input('class_name', ''),
            'samacheer_approve_subject' => $request->input('subject_name', ''),
            'samacheer_approve_syllabus' => $request->input('syllabus_name', ''),
        ]);
        return response()->json(['success' => 'Filters applied successfully.']);
    }

    /**
     * Reset all filters from the session.
     */
    public function resetFilters()
    {
        session()->forget([
            'samacheer_approve_active_tab',
            'samacheer_approve_entries',
            'samacheer_approve_type',
            'samacheer_approve_class',
            'samacheer_approve_subject',
            'samacheer_approve_syllabus'
        ]);
        return redirect()->route('uploadSamacheer.approve');
    }

    /**
     * Update the status of a single material.
     */
    public function updateStatus(Request $request, SamacheerMaterial $samacheerMaterial)
    {
        $request->validate([
            'status' => 'required|in:pending,approved,disapproved',
            'reason' => 'nullable|required_if:status,disapproved|string|max:1000',
        ]);
        $samacheerMaterial->status = $request->status;
        $samacheerMaterial->reason = ($request->status == 'disapproved') ? $request->reason : null;
        if ($samacheerMaterial->status == 'approved') {
            $samacheerMaterial->delete_reason = null;
        }
        $samacheerMaterial->save();
        $message = match ($request->status) {
            'approved' => 'Material has been approved!',
            'disapproved' => 'Material has been disapproved!',
            'pending' => 'Material marked as pending!',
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
            'ids.*' => 'integer|exists:samacheer_materials,id',
            'status' => 'required|string|in:approved,disapproved,pending',
        ]);
        if ($validator->fails()) {
            return response()->json(['error' => $validator->errors()->first()], 422);
        }
        $ids = $request->input('ids');
        $status = $request->input('status');
        SamacheerMaterial::whereIn('id', $ids)->update([
            'status' => $status,
            'reason' => ($status == 'disapproved') ? 'Bulk action disapproval.' : null
        ]);
        return response()->json(['success' => count($ids) . ' materials have been updated.']);
    }

    public function requestDelete(Request $request, SamacheerMaterial $samacheerMaterial)
    {

        $request->validate(['reason' => 'required|string|max:1000']);

        $samacheerMaterial->status = 'delete_requested';
        $samacheerMaterial->delete_reason = $request->reason;
        $samacheerMaterial->save();

        return response()->json(['success' => 'Delete request has been submitted successfully.']);
    }

    /**
     * Delete a material permanently.
     */
    public function destroy(SamacheerMaterial $samacheerMaterial)
    {
        $samacheerMaterial->delete();
        return response()->json(['success' => 'Material has been permanently deleted!']);
    }

    /**
     * Show material details.
     */
    public function show(SamacheerMaterial $samacheerMaterial)
    {
        return response()->json($samacheerMaterial);
    }

    public function reorder(Request $request)
    {
        if ($request->ajax()) {
            if ($request->has('fetch_subjects')) {
                $subjects = SamacheerSubject::where('class_name', $request->class_name)
                    ->where('status', 'approved')
                    ->pluck('subject_name');
                return response()->json($subjects);
            }

            if ($request->has('fetch_syllabuses')) {
                $syllabuses = SamacheerSyllabus::where('class_name', $request->class_name)
                    ->where('subject_name', $request->subject_name)
                    ->where('status', 'approved')
                    ->pluck('syllabus_name');
                return response()->json($syllabuses);
            }
        }

        $query = SamacheerMaterial::where('status', 'approved')->orderBy('order', 'asc');

        if ($request->has('type') && $request->type != '') {
            $query->where('type', $request->type);
        }
        if ($request->has('category') && $request->category != '') {
            $query->where('category', $request->category);
        }
        if ($request->has('class_name') && $request->class_name != '') {
            $query->where('class_name', $request->class_name);
        }
        if ($request->has('subject_name') && $request->subject_name != '') {
            $query->where('subject_name', $request->subject_name);
        }
        if ($request->has('syllabus_name') && $request->syllabus_name != '') {
            $query->where('syllabus_name', $request->syllabus_name);
        }

        $uniqueClassNames = SamacheerClass::where('status', 'approved')->orderBy('order', 'asc')->pluck('class_name');

        if ($request->ajax()) {
            $samacheerMaterials = $query->get();
            return view('admin.teacher.upload-materials.samacheer-materials.reorder', compact('samacheerMaterials', 'uniqueClassNames'));
        }

        $samacheerMaterials = $query->get();

        return view('admin.teacher.upload-materials.samacheer-materials.reorder', compact('samacheerMaterials', 'uniqueClassNames'));
    }

    public function saveOrder(Request $request)
    {
        $request->validate([
            'order' => 'required|array',
        ]);

        foreach ($request->order as $item) {
            SamacheerMaterial::where('id', $item['id'])->update(['order' => $item['position']]);
        }

        return response()->json(['success' => true]);
    }
}
