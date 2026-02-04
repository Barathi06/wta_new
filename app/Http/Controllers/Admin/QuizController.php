<?php

namespace App\Http\Controllers\Admin;

use ZipArchive;

use App\Models\Admin\Quiz;
use App\Models\Admin\Option;
use Illuminate\Http\Request;
use App\Imports\QuizzesImport;
use App\Models\Admin\Question;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\File;
use Maatwebsite\Excel\Facades\Excel;
use App\Models\Admin\SiteMenu\Submenu;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use App\Models\Admin\LearningCategory\SoblStage;
use App\Models\Admin\LearningCategory\OurSyllabus;
use App\Models\Admin\LearningCategory\SoblSyllabus;
use App\Models\Admin\LearningCategory\SamacheerClass;
use App\Models\Admin\LearningCategory\SamacheerSubject;
use App\Models\Admin\LearningCategory\SamacheerSyllabus;

class QuizController extends Controller
{
    public function index(Request $request)
    {
        $filters = session('quiz_filters', [
            'category' => null,
            'status' => null,
            'question_type' => null,
            'per_page' => 10,
        ]);

        $perPage = $filters['per_page'];

        $query = Quiz::with(['quizzable', 'questions']);

        if (!empty($filters['category'])) {
            $query->where('quizzable_type', 'like', '%' . $filters['category'] . '%');
        }

        if (!empty($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        if (!empty($filters['question_type'])) {
            $query->whereHas('questions', function ($subQuery) use ($filters) {
                $subQuery->where('q_type', $filters['question_type']);
            });
        }

        $quizzes = $query->orderBy('order', 'asc')->paginate($perPage);

        return view('admin.teacher.quizzes.index', compact('quizzes'));
    }

    public function filter(Request $request)
    {
        session(['quiz_filters' => [
            'category' => $request->input('category'),
            'status' => $request->input('status'),
            'question_type' => $request->input('question_type'),
            'per_page' => $request->input('per_page', 10),
        ]]);

        return response()->json(['success' => true]);
    }

    public function reorder(Request $request)
    {
        // AJAX Requests for Dropdowns
        if ($request->ajax()) {
            if ($request->has('fetch_syllabuses_our')) {
                $syllabuses = OurSyllabus::where('stage_name', $request->stage_name)
                    ->where('status', 'approved')->pluck('syllabus_name');
                return response()->json($syllabuses);
            }
            if ($request->has('fetch_syllabuses_sobl')) {
                $syllabuses = SoblSyllabus::where('stage_name', $request->stage_name)
                    ->where('status', 'approved')->pluck('syllabus_name');
                return response()->json($syllabuses);
            }
            if ($request->has('fetch_subjects')) {
                $subjects = SamacheerSubject::where('class_name', $request->class_name)
                    ->where('status', 'approved')->pluck('subject_name');
                return response()->json($subjects);
            }
            if ($request->has('fetch_syllabuses_samacheer')) {
                $syllabuses = SamacheerSyllabus::where('class_name', $request->class_name)
                    ->where('subject_name', $request->subject_name)
                    ->where('status', 'approved')->pluck('syllabus_name');
                return response()->json($syllabuses);
            }
        }

        // Filtering Quizzes
        $query = Quiz::where('status', 'approved')->orderBy('order', 'asc');

        // Apply filters based on polymorphic type
        if ($request->has('category') && $request->category != '') {
            $categoryMap = [
                'OurSyllabus' => 'App\Models\Admin\LearningCategory\OurSyllabus',
                'SamacheerSyllabus' => 'App\Models\Admin\LearningCategory\SamacheerSyllabus',
                'SoblSyllabus' => 'App\Models\Admin\LearningCategory\SoblSyllabus',
            ];
            $selectedClass = $categoryMap[$request->category] ?? null;

            if ($selectedClass) {
                $query->where('quizzable_type', $selectedClass);

                // Nested filters based on Category
                if ($request->category == 'OurSyllabus') {
                    if ($request->filled('stage_name')) {
                        $query->whereHasMorph('quizzable', [$selectedClass], function ($q) use ($request) {
                            $q->where('stage_name', $request->stage_name);
                            if ($request->filled('syllabus_name')) {
                                $q->where('syllabus_name', $request->syllabus_name);
                            }
                        });
                    }
                } elseif ($request->category == 'SoblSyllabus') {
                    if ($request->filled('stage_name')) {
                        $query->whereHasMorph('quizzable', [$selectedClass], function ($q) use ($request) {
                            $q->where('stage_name', $request->stage_name);
                            if ($request->filled('syllabus_name')) {
                                $q->where('syllabus_name', $request->syllabus_name);
                            }
                        });
                    }
                } elseif ($request->category == 'SamacheerSyllabus') {
                    if ($request->filled('class_name')) {
                        $query->whereHasMorph('quizzable', [$selectedClass], function ($q) use ($request) {
                            $q->where('class_name', $request->class_name);
                            if ($request->filled('subject_name')) {
                                $q->where('subject_name', $request->subject_name);
                            }
                            if ($request->filled('syllabus_name')) {
                                $q->where('syllabus_name', $request->syllabus_name);
                            }
                        });
                    }
                }
            }
        }

        // Initial Data for Dropdowns
        $ourStages = OurSyllabus::select('stage_name')->distinct()->pluck('stage_name');
        $soblStages = SoblStage::select('stage_name')->distinct()->pluck('stage_name');
        $samacheerClasses = SamacheerClass::select('class_name')->distinct()->orderBy('order', 'asc')->pluck('class_name');

        if ($request->ajax()) {
            $quizzes = $query->with('quizzable')->get();
            return view('admin.teacher.quizzes.reorder', compact('quizzes', 'ourStages', 'soblStages', 'samacheerClasses'));
        }

        $quizzes = $query->with('quizzable')->get();
        return view('admin.teacher.quizzes.reorder', compact('quizzes', 'ourStages', 'soblStages', 'samacheerClasses'));
    }

    public function saveOrder(Request $request)
    {
        $request->validate(['order' => 'required|array']);
        foreach ($request->order as $item) {
            Quiz::where('id', $item['id'])->update(['order' => $item['position']]);
        }
        return response()->json(['success' => true]);
    }

    public function reorderQuestions(Quiz $quiz)
    {
        $questions = $quiz->questions()->orderBy('order', 'asc')->get();
        return view('admin.teacher.quizzes.reorder_questions', compact('quiz', 'questions'));
    }

    public function saveQuestionOrder(Request $request)
    {
        $request->validate([
            'order' => 'required|array',
        ]);

        foreach ($request->order as $item) {
            Question::where('id', $item['id'])->update(['order' => $item['position']]);
        }

        return response()->json(['success' => true]);
    }

    // public function applyFilter(Request $request)
    // {

    //     session(['quiz_filters' => [
    //         'category' => $request->input('category'),
    //         'status' => $request->input('status'),
    //         'question_type' => $request->input('question_type'),
    //         'per_page' => $request->input('per_page', 10),
    //     ]]);

    //     return redirect()->route('quizzes.index');
    // }

    public function resetFilter()
    {
        session()->forget('quiz_filters');
        return redirect()->route('quizzes.index');
    }

    public function create()
    {
        $ourStages = Submenu::where('our_stages', 'yes')->where('status', 'approved')->get();
        $samacheerClasses = SamacheerClass::where('status', 'approved')->get();
        $soblStages = SoblStage::where('status', 'approved')->get();

        return view('admin.teacher.quizzes.create', compact('ourStages', 'samacheerClasses', 'soblStages'));
    }

    public function store(Request $request)
    {
        if ($request->filled('new_sub_category')) {
            $request->merge(['sub_category' => $request->input('new_sub_category')]);
        }

        $request->validate([
            'quiz_title' => 'required|string|max:255',
            'sub_category' => 'nullable|string|max:255', // ADDED VALIDATION
            'thumb_image' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
            'active_tab' => 'required|in:our_stages,samacheer,sobl',
            'our_syllabus_id' => 'nullable|required_if:active_tab,our_stages|exists:our_syllabuses,syllabus_name',
            'samacheer_syllabus_id' => 'nullable|required_if:active_tab,samacheer|exists:samacheer_syllabuses,syllabus_name',
            'sobl_syllabus_id' => 'nullable|required_if:active_tab,sobl|exists:sobl_syllabuses,syllabus_name',
            'questions' => 'required|array|min:1',
            'questions.*.q_type' => 'required|string',
            'questions.*.level' => 'required|string|in:easy,medium,hard',
            'questions.*.question_image' => 'nullable|image|mimes:jpeg,png,jpg|max:10240',
            'questions.*.question_audio' => 'nullable|file|mimes:mp3,wav,ogg|max:10240',
            'questions.*.is_correct' => [
                'nullable',
                'required_if:questions.*.q_type,txt,img,imgtxt,txtimg,audtxt,audimg',
            ],
            'questions.*.correct_answer_input' => 'nullable|required_if:questions.*.q_type,txtinput,imginput,audinput',
        ]);

        DB::beginTransaction();
        try {
            $quizzable = null;
            if ($request->active_tab == 'our_stages') {
                $quizzable = OurSyllabus::where('syllabus_name', $request->our_syllabus_id)->firstOrFail();
            } elseif ($request->active_tab == 'samacheer') {
                $quizzable = SamacheerSyllabus::where('syllabus_name', $request->samacheer_syllabus_id)->firstOrFail();
            } else {
                $quizzable = SoblSyllabus::where('syllabus_name', $request->sobl_syllabus_id)->firstOrFail();
            }

            $thumbImagePath = $request->file('thumb_image')->store('quiz_thumbnails', 'public');
            // dd($request->sub_category);

            $quiz = $quizzable->quizzes()->create([
                'quiz_title' => $request->quiz_title,
                'sub_category' => $request->sub_category, // SAVE THE SUB CATEGORY
                'thumb_image' => $thumbImagePath,
            ]);

            foreach ($request->questions as $q_index => $questionData) {
                $questionMediaPath = null;
                $mediaFile = $request->file("questions.{$q_index}.question_image") ?? $request->file("questions.{$q_index}.question_audio");
                if ($mediaFile) {
                    $questionMediaPath = $mediaFile->store("quizzes/{$quiz->id}/questions", 'public');
                }

                $newQuestion = $quiz->questions()->create([
                    'q_type' => $questionData['q_type'],
                    'level' => $questionData['level'],
                    'question_text' => $questionData['question_text'] ?? null,
                    'question_media_path' => $questionMediaPath,
                ]);

                if (isset($questionData['options'])) {
                    foreach ($questionData['options'] as $o_index => $optionData) {
                        $optionMediaPath = null;
                        if ($request->hasFile("questions.{$q_index}.options.{$o_index}.image")) {
                            $optionMediaPath = $request->file("questions.{$q_index}.options.{$o_index}.image")->store("quizzes/{$quiz->id}/options", 'public');
                        }
                        $newQuestion->options()->create([
                            'option_text' => $optionData['text'] ?? null,
                            'option_media_path' => $optionMediaPath,
                            'is_correct' => ($questionData['is_correct'] ?? null) == $o_index,
                        ]);
                    }
                } elseif (isset($questionData['correct_answer_input'])) {
                    $newQuestion->options()->create([
                        'option_text' => $questionData['correct_answer_input'],
                        'is_correct' => true,
                    ]);
                }
            }


            DB::commit();
            return redirect()->route('quizzes.index')->with('success', 'Quiz created successfully!');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withInput()->with('error', 'Failed to create quiz. Error: ' . $e->getMessage());
        }
    }
    public function show(Quiz $quiz)
    {
        $quiz->load('quizzable', 'questions.options');

        return response()->json($quiz);
    }

    public function edit(Quiz $quiz)
    {
        $quiz->load('questions.options', 'quizzable');

        $ourStages = OurSyllabus::select('stage_name as name')->distinct()->get();
        $samacheerClasses = SamacheerSyllabus::select('class_name')->distinct()->get();
        $soblStages = SoblSyllabus::select('stage_name')->distinct()->get();

        $selectedSyllabusType = '';
        $samacheerSubjects = collect();
        $samacheerSyllabi = collect();
        $ourSyllabi = collect();
        $soblSyllabi = collect();

        if ($quiz->quizzable_type === OurSyllabus::class) {
            $selectedSyllabusType = 'our_stages';
            if ($quiz->quizzable && $quiz->quizzable->stage_name) {
                $ourSyllabi = OurSyllabus::where('stage_name', $quiz->quizzable->stage_name)
                    ->pluck('syllabus_name');
            }
        } elseif ($quiz->quizzable_type === SamacheerSyllabus::class) {
            $selectedSyllabusType = 'samacheer';
            if ($quiz->quizzable && $quiz->quizzable->class_name) {
                $samacheerSubjects = SamacheerSyllabus::where('class_name', $quiz->quizzable->class_name)
                    ->select('subject_name')->distinct()->pluck('subject_name');

                if ($quiz->quizzable->subject_name) {
                    $samacheerSyllabi = SamacheerSyllabus::where('class_name', $quiz->quizzable->class_name)
                        ->where('subject_name', $quiz->quizzable->subject_name)
                        ->pluck('syllabus_name');
                }
            }
        } elseif ($quiz->quizzable_type === SoblSyllabus::class) {
            $selectedSyllabusType = 'sobl';
            if ($quiz->quizzable && $quiz->quizzable->stage_name) {
                $soblSyllabi = SoblSyllabus::where('stage_name', $quiz->quizzable->stage_name)
                    ->pluck('syllabus_name');
            }
        }

        $lastQuestionType = $quiz->questions->isNotEmpty() ? $quiz->questions->last()->q_type : '';

        return view('admin.teacher.quizzes.edit', compact(
            'quiz',
            'ourStages',
            'samacheerClasses',
            'soblStages',
            'selectedSyllabusType',
            'ourSyllabi',
            'samacheerSubjects',
            'samacheerSyllabi',
            'soblSyllabi',
            'lastQuestionType'
        ));
    }

    public function update(Request $request, Quiz $quiz)
    {
        if ($request->filled('new_sub_category')) {
            $request->merge(['sub_category' => $request->input('new_sub_category')]);
        }

        $request->validate([
            'quiz_title' => 'required|string|max:255',
            'sub_category' => 'nullable|string|max:255', // Added validation
            'thumb_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'active_tab' => 'required|in:our_stages,samacheer,sobl',
            'our_syllabus_id' => 'nullable|required_if:active_tab,our_stages|exists:our_syllabuses,syllabus_name',
            'samacheer_syllabus_id' => 'nullable|required_if:active_tab,samacheer|exists:samacheer_syllabuses,syllabus_name',
            'sobl_syllabus_id' => 'nullable|required_if:active_tab,sobl|exists:sobl_syllabuses,syllabus_name',
            'questions' => 'required|array|min:1',
            'questions.*.id' => 'nullable|exists:questions,id',
            'questions.*.q_type' => 'required|string',
            'questions.*.level' => 'required|string|in:easy,medium,hard',
            'questions.*.question_text' => 'nullable|string',
            'questions.*.question_image' => 'nullable|file|mimes:jpeg,png,jpg|max:10240',
            'questions.*.question_audio' => 'nullable|file|mimes:mp3,wav,ogg|max:10240',
            'questions.*.is_correct' => 'nullable|required_unless:questions.*.q_type,txtinput,imginput,audinput',
            'questions.*.correct_answer_input' => 'nullable|required_if:questions.*.q_type,txtinput,imginput,audinput',
            'questions.*.options.*.id' => 'nullable|exists:options,id',
        ]);

        DB::beginTransaction();
        try {
            $quizzable = null;
            if ($request->active_tab == 'our_stages') {
                $quizzable = OurSyllabus::where('syllabus_name', $request->our_syllabus_id)->firstOrFail();
            } elseif ($request->active_tab == 'samacheer') {
                $quizzable = SamacheerSyllabus::where('syllabus_name', $request->samacheer_syllabus_id)->firstOrFail();
            } else {
                $quizzable = SoblSyllabus::where('syllabus_name', $request->sobl_syllabus_id)->firstOrFail();
            }

            $quiz->quiz_title = $request->quiz_title;
            $quiz->sub_category = $request->sub_category;
            $quiz->quizzable_id = $quizzable->id;
            $quiz->quizzable_type = get_class($quizzable);
             $quiz->status = "updated_pending";

            if ($request->hasFile('thumb_image')) {
                if ($quiz->thumb_image) {
                    Storage::disk('public')->delete($quiz->thumb_image);
                }
                $quiz->thumb_image = $request->file('thumb_image')->store('quiz_thumbnails', 'public');
            }
            $quiz->save();

            $incomingQuestionIds = [];

            foreach ($request->questions as $q_index => $questionData) {
                $question = Question::findOrNew($questionData['id'] ?? null);
                $question->quiz_id = $quiz->id;
                $question->q_type = $questionData['q_type'];
                $question->level = $questionData['level'];
                $question->question_text = $questionData['question_text'] ?? null;

                $mediaFile = $request->file("questions.{$q_index}.question_image") ?? $request->file("questions.{$q_index}.question_audio");
                if ($mediaFile) {
                    if ($question->question_media_path) {
                        Storage::disk('public')->delete($question->question_media_path);
                    }
                    $question->question_media_path = $mediaFile->store("quizzes/{$quiz->id}/questions", 'public');
                }
                $question->save();

                $incomingQuestionIds[] = $question->id;
                $incomingOptionIds = [];
                $isInputType = str_contains($questionData['q_type'], 'input');

                if ($isInputType) {
                    if (isset($questionData['correct_answer_input'])) {
                        $option = $question->options()->firstOrNew(['id' => $questionData['options'][0]['id'] ?? null]);
                        $option->question_id = $question->id;
                        $option->option_text = $questionData['correct_answer_input'];
                        $option->is_correct = true;
                        $option->option_media_path = null;
                        $option->save();
                        $incomingOptionIds[] = $option->id;
                    }
                } else {
                    if (isset($questionData['options'])) {
                        foreach ($questionData['options'] as $o_index => $optionData) {
                            $option = Option::findOrNew($optionData['id'] ?? null);
                            $option->question_id = $question->id;
                            $option->option_text = $optionData['text'] ?? null;
                            $option->is_correct = isset($questionData['is_correct']) && $questionData['is_correct'] == $o_index;

                            if ($request->hasFile("questions.{$q_index}.options.{$o_index}.image")) {
                                if ($option->option_media_path) {
                                    Storage::disk('public')->delete($option->option_media_path);
                                }
                                $option->option_media_path = $request->file("questions.{$q_index}.options.{$o_index}.image")->store("quizzes/{$quiz->id}/options", 'public');
                            } elseif (empty($optionData['image']) && !empty($option->option_media_path) && empty($optionData['existing_image'])) {
                                Storage::disk('public')->delete($option->option_media_path);
                                $option->option_media_path = null;
                            }

                            $option->save();
                            $incomingOptionIds[] = $option->id;
                        }
                    }
                }

                $question->options()->whereNotIn('id', $incomingOptionIds)->delete();
            }

            $quiz->questions()->whereNotIn('id', $incomingQuestionIds)->delete();

            DB::commit();
            return redirect()->route('quizzes.index')->with('success', 'Quiz updated successfully!');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withInput()->with('error', 'Failed to update quiz. Error: ' . $e->getMessage());
        }
    }

    public function approve(Request $request)
    {
        $activeTab = $request->query('tab', session('quiz_approve_active_tab', 'pending'));
        session(['quiz_approve_active_tab' => $activeTab]);

        $perPage = session('quiz_approve_entries', 10);
        $selectedType = session('quiz_approve_quizzable_type', '');

        $query = Quiz::with('quizzable')->orderBy('order', 'asc');

        if (!empty($selectedType)) {
            $query->where('quizzable_type', 'App\\Models\\Admin\\UploadMaterials\\' . $selectedType);
        }

        $uniqueTypes = Quiz::select('quizzable_type')->distinct()->pluck('quizzable_type')->map(function ($type) {
            return class_basename($type);
        });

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

        return view('admin.hod.upload-materials.quizzes.approve', compact(
            'pendingPages',
            'approvedPages',
            'disapprovedPages',
            'deleteRequestedPages',
            'perPage',
            'uniqueTypes',
            'selectedType',
            'counts',
            'activeTab'
        ));
    }

    public function applyFilters(Request $request)
    {
        session([
            'quiz_approve_entries' => $request->input('entries', 10),
            'quiz_approve_quizzable_type' => $request->input('quizzable_type', ''),
        ]);
        return response()->json(['success' => 'Filters applied.']);
    }

    public function resetFilters()
    {
        session()->forget(['quiz_approve_active_tab', 'quiz_approve_entries', 'quiz_approve_quizzable_type']);
        return redirect()->route('uploadQuiz.approve');
    }

    public function updateStatus(Request $request, Quiz $quiz)
    {
        $request->validate(['status' => 'required|in:pending,approved,disapproved', 'reason' => 'nullable|required_if:status,disapproved|string|max:1000']);
        $quiz->status = $request->status;
        $quiz->reason = ($request->status == 'disapproved') ? $request->reason : null;
        if ($quiz->status == 'approved') {
            $quiz->delete_reason = null;
        }
        $quiz->save();
        $message = match ($request->status) {
            'approved' => 'Quiz approved!',
            'disapproved' => 'Quiz disapproved!',
            'pending' => 'Quiz marked as pending!',
        };
        return response()->json(['success' => $message]);
    }

    public function bulkUpdateStatus(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'ids'   => 'required|array',
            'ids.*' => 'integer|exists:quizzes,id',
            'status' => 'required|string|in:approved,disapproved,pending',
        ]);
        if ($validator->fails()) {
            return response()->json(['error' => $validator->errors()->first()], 422);
        }
        $ids = $request->input('ids');
        $status = $request->input('status');
        Quiz::whereIn('id', $ids)->update(['status' => $status, 'reason' => ($status == 'disapproved') ? 'Bulk action.' : null]);
        return response()->json(['success' => count($ids) . ' quizzes have been updated.']);
    }

    public function destroy(Quiz $quiz)
    {
        DB::beginTransaction();
        if ($quiz->thumb_image) {
            Storage::disk('public')->delete($quiz->thumb_image);
        }
        $quizDirectory = "quizzes/{$quiz->id}";
        if (Storage::disk('public')->exists($quizDirectory)) {
            Storage::disk('public')->deleteDirectory($quizDirectory);
        }
        $quiz->delete();
        DB::commit();
        $message = 'Quiz and all its associated files were deleted successfully.';

        return response()->json([
            'success' => $message,
            'status' => 'delete'
        ]);
    }
    public function requestDelete(Request $request, Quiz $quiz)
    {
        $request->validate(['reason' => 'required|string|max:1000']);

        $quiz->status = 'delete_requested';
        $quiz->delete_reason = $request->reason;
        $quiz->save();

        return response()->json(['success' => 'Delete request for the quiz has been submitted.']);
    }


    public function storeQuestions(Request $request, Quiz $quiz)
    {
        $request->validate([
            'questions' => 'required|array|min:1',
            'questions.*.question' => 'required|string',
            'questions.*.option_1' => 'required|string',
            'questions.*.option_2' => 'required|string',
            'questions.*.correct_answer' => 'required|string',
        ]);

        DB::beginTransaction();
        try {
            foreach ($request->questions as $qData) {
                $quiz->questions()->create($qData);
            }
            DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'An error occurred while saving questions.');
        }
        return redirect()->route('quizzes.show', $quiz->id)->with('success', 'New questions added successfully.');
    }

    public function destroyQuestion(Question $question)
    {
        $quizId = $question->quiz_id;
        $question->delete();
        return redirect()->route('quizzes.show', $quizId)->with('success', 'Question deleted successfully.');
    }

    public function exportTemplate()
    {
        return Excel::download(new class implements \Maatwebsite\Excel\Concerns\FromArray {
            public function array(): array
            {
                return [[
                    'quiz_title',
                    'thumb_image',
                    'status',
                    'category',
                    'syllabus_name',
                    'question_type',
                    'question_level',
                    'question_text',
                    'question_media_path',
                    'option_1_text',
                    'option_1_media_path',
                    'option_2_text',
                    'option_2_media_path',
                    'option_3_text',
                    'option_3_media_path',
                    'option_4_text',
                    'option_4_media_path',
                    'correct_answer_index',
                    'correct_answer_input'
                ]];
            }
        }, 'quiz_import_template.xlsx');
    }

    public function import(Request $request)
    {
        $request->validate([
            'import_file' => 'required|mimes:xlsx,csv',
            'media_zip_file' => 'nullable|mimes:zip',
        ]);

        $tempPath = null;
        if ($request->hasFile('media_zip_file')) {
            $zipFile = $request->file('media_zip_file');
            $zip = new ZipArchive;
            $tempPath = storage_path('app/temp_import_' . time());
            File::makeDirectory($tempPath);

            if ($zip->open($zipFile->getRealPath()) === TRUE) {
                $zip->extractTo($tempPath);
                $zip->close();
            } else {
                File::deleteDirectory($tempPath);
                return redirect()->route('quizzes.index')->with('error', 'Failed to extract the zip file.');
            }
        }

        DB::beginTransaction();
        Log::info("Starting Excel import process...");

        Excel::import(new QuizzesImport($tempPath), $request->file('import_file'));
        Log::info("Excel import process finished. Attempting to commit.");

        DB::commit();
        if ($tempPath && File::exists($tempPath)) {
            File::deleteDirectory($tempPath);
        }

        return redirect()->route('quizzes.index')->with('success', 'Quizzes imported successfully!');
    }
}
