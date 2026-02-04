<?php

namespace App\Http\Controllers\Admin\Homework;

use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Admin\Student\Student;
use App\Models\Admin\Homework\Homework;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Redirect;
use App\Models\Admin\UploadMaterials\Book;
use App\Models\Admin\ClassEntry\TimetableSobl;
use App\Models\Admin\ClassEntry\TimetableStage;
use App\Models\Admin\UploadMaterials\SoblMaterial;
use App\Models\Admin\UploadMaterials\StageContent;
use App\Models\Admin\ClassEntry\TimetableSamacheer;
use App\Models\Admin\UploadMaterials\SamacheerMaterial;

class HomeworkController extends Controller
{
    public function index(Request $request)
    {
        // Use POST request data to update session, otherwise use existing session data
        if ($request->isMethod('post')) {
            session(['homework_filters' => $request->except('_token')]);
        }

        // Retrieve filters from session
        $filters = session('homework_filters', []);

        $perPage = $filters['per_page'] ?? $request->input('per_page', 10);
        $studentId = $filters['student_id'] ?? $request->input('student_id');
        $teacherName = $filters['teacher_name'] ?? $request->input('teacher_name');
        $status = $filters['status'] ?? $request->input('status');

        $query = Homework::with(['student', 'timetable'])->orderBy('t_date', 'desc');

        if (!empty($studentId)) {
            $query->where('student_id', $studentId);
        }

        if (!empty($teacherName)) {
            $query->where('teacher_name', $teacherName);
        }

        if (!empty($status)) {
            $query->where('status', $status);
        }

        // Paginate the results and append the current filters to pagination links
        $homeworks = $query->paginate($perPage)->appends($filters);

        $students = Student::orderBy('student_name')->get();
        $teachers = Homework::select('teacher_name')->whereNotNull('teacher_name')->distinct()->orderBy('teacher_name')->get();

        // The statuses for the dropdown filter
        $statuses = ['Pending Assignment', 'Assigned', 'Submitted', 'Graded'];

        return view('admin.teacher.homework.index', compact('homeworks', 'students', 'teachers', 'statuses', 'perPage'));
    }

    public function edit(Homework $homework)
    {
        $homework->load([
            'timetable.stage',
            'timetable.samacheer',
            'timetable.sobl',
            'timetable.book',
            'stageContents',
            'samacheerMaterials',
            'soblMaterials',
            'books'
        ]);
        $timetable = $homework->timetable;
        $selectedMaterials = [];
        foreach ($homework->stageContents as $item) {
            $selectedMaterials[] = "stage-{$item->id}";
        }
        foreach ($homework->samacheerMaterials as $item) {
            $selectedMaterials[] = "samacheer-{$item->id}";
        }
        foreach ($homework->soblMaterials as $item) {
            $selectedMaterials[] = "sobl-{$item->id}";
        }
        foreach ($homework->books as $item) {
            $selectedMaterials[] = "book-{$item->id}";
        }
        return view('admin.teacher.homework.edit', compact('homework', 'timetable', 'selectedMaterials'));
    }

    public function update(Request $request, Homework $homework)
    {
        $request->validate([
            'custom_instructions' => 'nullable|string',
            'materials' => 'nullable|array',
            'materials.*' => 'string',
        ]);

        $homework->custom_instructions = $request->custom_instructions;

        $hasMaterials = $request->filled('materials') && count($request->materials) > 0;
        $hasInstructions = $request->filled('custom_instructions');
        $isAssigned =  $hasMaterials || $hasInstructions;

        if (!in_array($homework->status, ['Submitted', 'Graded'])) {
            $homework->status = $isAssigned ? 'Assigned' : 'Pending Assignment';
        }
        $homework->save();

        $submittedMaterials = $request->input('materials', []);
        $idMap = ['stage' => [], 'samacheer' => [], 'sobl' => [], 'book' => []];
        foreach ($submittedMaterials as $materialValue) {
            $parts = explode('-', $materialValue, 2);
            if (count($parts) === 2) {
                $type = $parts[0];
                $id = (int)$parts[1];
                if (array_key_exists($type, $idMap)) {
                    $idMap[$type][] = $id;
                }
            }
        }
        $homework->stageContents()->sync($idMap['stage']);
        $homework->samacheerMaterials()->sync($idMap['samacheer']);
        $homework->soblMaterials()->sync($idMap['sobl']);
        $homework->books()->sync($idMap['book']);

        return Redirect::route('homeworks.index')->with('success', 'Homework updated successfully!');
    }

    // **REWRITTEN LOGIC**
    public function getMaterialsForSyllabus(Request $request, $type, $syllabusId)
    {
        $materials = collect();
        // dd($type);

        switch ($type) {
            case 'stage':
                $syllabus = TimetableStage::find($syllabusId);
                if ($syllabus) {
                    $materials = StageContent::where('stage_name', $syllabus->stage_name)
                        ->where('syllabus_name', $syllabus->syllabus_name)->get();
                }
                break;
            case 'samacheer':
                $syllabus = TimetableSamacheer::find($syllabusId);
                if ($syllabus) {
                    $materials = SamacheerMaterial::where('class_name', $syllabus->class_name)
                        ->where('subject_name', $syllabus->subject_name)
                        ->where('syllabus_name', $syllabus->syllabus_name)->get();
                }
                break;
            case 'sobl':
                $syllabus = TimetableSobl::find($syllabusId);
                if ($syllabus) {
                    $materials = SoblMaterial::where('stage_name', $syllabus->stage_name)
                        ->where('syllabus_name', $syllabus->syllabus_name)->get();
                }
                break;
        }

        // Create the response object
        $response = [
            'materials' => $materials,
            'filters' => [
                // Get all unique, non-empty 'type' values from the collection
                'types' => $materials->pluck('type')->filter()->unique()->values(),
                // Get all unique, non-empty 'category' values
                'categories' => $materials->pluck('category')->filter()->unique()->values(),
            ]
        ];

        return response()->json($response);
    }


    public function searchBooks(Request $request)
    {
        $query = $request->input('query');
        $booksQuery = Book::query();
        if ($query) {
            $booksQuery->where(function ($q) use ($query) {
                $q->where('book_name', 'LIKE', "%{$query}%")->orWhere('author_name', 'LIKE', "%{$query}%");
            });
        }
        $books = $booksQuery->latest()->paginate(20, ['id', 'book_name', 'author_name', 'thumb_image', 'pdf', 'type']);
        return response()->json($books);
    }

    public function grade(Homework $homework)
    {
        return view('admin.teacher.homework.grade', compact('homework'));
    }

    /**
     * Update the grade and status of a homework submission.
     */
    public function updateGrade(Request $request, Homework $homework)
    {
        // Define validation rules based on completion status
        $request->validate([
            'completion_status' => 'required|in:completed,not_completed',
            'reason_for_incomplete' => 'required_if:completion_status,not_completed|string|nullable',
            'corrected_image_base64' => 'string|nullable',
            'notes' => 'string|nullable',
            'rating' => 'required_if:completion_status,completed|integer|min:1|max:5|nullable',
            'performance' => 'required_if:completion_status,completed|string|nullable',
        ]);

        if ($request->completion_status === 'completed') {
            // Logic for 'Completed' homework
            $homework->is_completed = true;
            $homework->reason_for_incomplete = null; // Clear reason if it was previously set
            $homework->notes = $request->notes;
            $homework->rating = $request->rating;
            $homework->performance = $request->performance;
            $homework->status = 'graded'; // Mark status as 'graded'

            // Handle the uploaded/edited image
            if ($request->filled('corrected_image_base64')) {
                // Delete the old image if it exists
                if ($homework->corrected_image && Storage::disk('public')->exists($homework->corrected_image)) {
                    Storage::disk('public')->delete($homework->corrected_image);
                }

                // Decode and store the new base64 image
                $imageData = $request->corrected_image_base64;
                // Check if the base64 string has a prefix (e.g., "data:image/png;base64,") and remove it
                if (strpos($imageData, ',') !== false) {
                    list(, $imageData) = explode(',', $imageData);
                }
                $imageData = base64_decode($imageData);
                $imageName = 'homeworks/corrected/' . Str::random(40) . '.png';
                Storage::disk('public')->put($imageName, $imageData);
                $homework->corrected_image = $imageName;
            }
        } else {
            // Logic for 'Not Completed' homework
            $homework->is_completed = false;
            $homework->reason_for_incomplete = $request->reason_for_incomplete; // This line correctly assigns the reason

            // Nullify fields that are not applicable
            $homework->notes = null;
            $homework->rating = null;
            $homework->performance = null;
            $homework->status = 'submitted'; // A "Not Completed" assignment is still considered graded by the teacher

            // Delete any corrected image if it exists, as it's not relevant
            if ($homework->corrected_image && Storage::disk('public')->exists($homework->corrected_image)) {
                Storage::disk('public')->delete($homework->corrected_image);
                $homework->corrected_image = null;
            }
        }

        // Save all changes to the database
        $homework->save();

        return Redirect::route('homeworks.index')->with('success', 'Homework graded successfully!');
    }

    public function revertGrade(Homework $homework)
    {
        // Delete the corrected image from storage if it exists
        if ($homework->corrected_image && Storage::disk('public')->exists($homework->corrected_image)) {
            Storage::disk('public')->delete($homework->corrected_image);
        }

        // Reset all grading-related fields to null
        $homework->is_completed = null;
        $homework->reason_for_incomplete = null;
        $homework->notes = null;
        $homework->rating = null;
        $homework->performance = null;
        $homework->corrected_image = null;

        // **IMPORTANT**: Revert the status. 'submitted' is a safe default
        // if the student had already submitted. If not, it becomes ready for submission again.
        $homework->status = 'submitted';

        $homework->save();

        return Redirect::route('homeworks.index')->with('success', 'Homework grade has been reverted.');
    }
}
