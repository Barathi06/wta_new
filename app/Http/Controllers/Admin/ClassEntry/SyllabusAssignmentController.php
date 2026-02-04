<?php

namespace App\Http\Controllers\Admin\ClassEntry;

use Log;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use App\Models\Admin\Student\Student;
use Illuminate\Support\Facades\Storage;
use App\Models\Admin\UploadMaterials\Book;
use App\Models\Admin\ClassEntry\ExamDetail;
use App\Models\Admin\ClassEntry\TimetableBook;
use App\Models\Admin\ClassEntry\TimetableSobl;
use App\Models\Admin\ClassEntry\StudeTimetable;
use App\Models\Admin\ClassEntry\TimetableStage;
use App\Models\Admin\LearningCategory\OurSyllabus;
use App\Models\Admin\ClassEntry\TimetableSamacheer;
use App\Models\Admin\LearningCategory\SoblSyllabus;
use App\Models\Admin\LearningCategory\SamacheerSyllabus;

class SyllabusAssignmentController extends Controller
{
    public function store(Request $request)
    {
        $timetable = StudeTimetable::with('examDetail')->find($request->input('timetable_id'));
        if (!$timetable) {
            return response()->json(['error' => 'Timetable entry not found.'], 404);
        }

        $isExam = in_array($request->input('class_type'), ['தேர்வு', 'ஆண்டுத் தேர்வு']);

        $request->validate([
            'timetable_id' => 'required|exists:stude_timetable,id',
            'class_type' => 'required|string|max:255',
            'teacher_name' => 'required|string|max:255',
            'question_paper' => [
                // MODIFIED: Check against the related examDetail model
                Rule::requiredIf($isExam && !$timetable->examDetail?->question_paper_path),
                'nullable',
                'file',
                'mimes:pdf,doc,docx,jpg,png',
                'max:5120',
            ],
            // Only require syllabus if it's NOT an exam
            'syllabus_categories' => [Rule::requiredIf(!$isExam), 'nullable', 'array', 'min:1'],
            'syllabus_categories.*' => 'in:stages,samacheer,sobl,library',
            'stages_syllabus_name' => [Rule::requiredIf(fn() => !$isExam && in_array('stages', $request->input('syllabus_categories', []))), 'nullable', 'array'],
            'samacheer_syllabus_name' => [Rule::requiredIf(fn() => !$isExam && in_array('samacheer', $request->input('syllabus_categories', []))), 'nullable', 'array'],
            'sobl_syllabus_name' => [Rule::requiredIf(fn() => !$isExam && in_array('sobl', $request->input('syllabus_categories', []))), 'nullable', 'array'],
            'library_book_name' => [Rule::requiredIf(fn() => !$isExam && in_array('library', $request->input('syllabus_categories', []))), 'nullable', 'array'],
        ], [
            'syllabus_categories.required' => 'Please select and assign at least one syllabus category for regular classes.',
            'question_paper.required' => 'A question paper is mandatory for exam classes.',
        ]);

        DB::transaction(function () use ($request, $isExam, $timetable) {

            // Clear existing syllabus details regardless
            $timetable->stage()->delete();
            $timetable->samacheer()->delete();
            $timetable->sobl()->delete();
            $timetable->book()->delete();

            // --- Syllabus Assignment Logic (for non-exam classes) ---

            $categories = $request->input('syllabus_categories', []);
            if (!empty($categories)) {
                // (Your existing syllabus assignment logic is correct, no changes needed here)
                if (in_array('stages', $categories) && $request->has('stages_syllabus_name')) {
                    $syllabi = OurSyllabus::whereIn('stage_name', $request->stages_stage_name)
                        ->whereIn('syllabus_name', $request->stages_syllabus_name)->get();
                    foreach ($syllabi as $stageInfo) {
                        TimetableStage::create(['timetable_id' => $timetable->id, 'stage_name' => $stageInfo->stage_name, 'syllabus_name' => $stageInfo->syllabus_name]);
                    }
                }
                if (in_array('samacheer', $categories) && $request->has('samacheer_syllabus_name')) {
                    $syllabi = SamacheerSyllabus::whereIn('class_name', $request->samacheer_class_name)
                        ->whereIn('subject_name', $request->samacheer_subject_name)
                        ->whereIn('syllabus_name', $request->samacheer_syllabus_name)->get();
                    foreach ($syllabi as $samacheerInfo) {
                        TimetableSamacheer::create(['timetable_id' => $timetable->id, 'class_name' => $samacheerInfo->class_name, 'subject_name' => $samacheerInfo->subject_name, 'syllabus_name' => $samacheerInfo->syllabus_name]);
                    }
                }
                if (in_array('sobl', $categories) && $request->has('sobl_syllabus_name')) {
                    $syllabi = SoblSyllabus::whereIn('stage_name', $request->sobl_stage_name)
                        ->whereIn('syllabus_name', $request->sobl_syllabus_name)->get();
                    foreach ($syllabi as $soblInfo) {
                        TimetableSobl::create(['timetable_id' => $timetable->id, 'stage_name' => $soblInfo->stage_name, 'syllabus_name' => $soblInfo->syllabus_name]);
                    }
                }
                if (in_array('library', $categories) && $request->has('library_book_name')) {
                    $books = Book::whereIn('type', $request->library_type_name)
                        ->whereIn('book_name', $request->library_book_name)->get();
                    foreach ($books as $bookDetails) {
                        TimetableBook::create(['timetable_id' => $timetable->id, 'type' => $bookDetails->type, 'book_name' => $bookDetails->book_name]);
                    }
                }
                $timetable->lesson_category = implode(', ', $categories);
            }



            if ($isExam) {
                $examDetail = ExamDetail::firstOrCreate(['stude_timetable_id' => $timetable->id]);

                if ($request->hasFile('question_paper')) {
                    if ($examDetail->question_paper_path && Storage::disk('public')->exists($examDetail->question_paper_path)) {
                        Storage::disk('public')->delete($examDetail->question_paper_path);
                    }
                    $path = $request->file('question_paper')->store('exams/questions', 'public');
                    $examDetail->question_paper_path = $path;
                    $examDetail->save();
                }
            } else {
                if ($timetable->examDetail) {
                    if ($timetable->examDetail->question_paper_path && Storage::disk('public')->exists($timetable->examDetail->question_paper_path)) {
                        Storage::disk('public')->delete($timetable->examDetail->question_paper_path);
                    }
                    $timetable->examDetail()->delete();
                }
            }


            $timetable->class_type = $request->class_type;
            $timetable->teacher_name = $request->teacher_name;
            $timetable->save();
        });

        return response()->json(['success' => 'Class assignment updated successfully!']);
    }

    public function storeOrUpdateAssignment(Request $request)
    {
        // --- 1. Determine the context ---
        $isExam = in_array($request->input('class_type'), ['மாற்றுத் தேர்வு', 'மாற்று ஆண்டுத் தேர்வு']);
        $isUpdate = $request->filled('timetable_id'); 

        // dd($request);

        // --- 2. Dynamic Validation ---
        $request->validate([
            'timetable_id' => 'nullable|integer|exists:stude_timetable,id', 
            'student_id'   => 'required|string|exists:students,student_id',
            'teacher_name' => 'required|string',
            'class_type'   => 'required|string|max:255',

            't_date'       => [Rule::requiredIf(!$isUpdate)],
            't_start_time' => [Rule::requiredIf(!$isUpdate)],

            'syllabus_categories'       => 'required|array|min:1',
            'stages_syllabus_name'      => [Rule::requiredIf(fn() => in_array('stages', $request->input('syllabus_categories', [])))],
            'samacheer_syllabus_name'   => [Rule::requiredIf(fn() => in_array('samacheer', $request->input('syllabus_categories', [])))],
            'sobl_syllabus_name'        => [Rule::requiredIf(fn() => in_array('sobl', $request->input('syllabus_categories', [])))],
            'library_book_name'         => [Rule::requiredIf(fn() => in_array('library', $request->input('syllabus_categories', [])))],

            'question_paper' => [
                Rule::requiredIf(function () use ($isExam, $isUpdate, $request) {
                    if (!$isExam) return false; // Not needed if not an exam
                    if (!$isUpdate) return true; // Required for new exams
                    $timetable = StudeTimetable::with('examDetail')->find($request->input('timetable_id'));
                    return !$timetable->examDetail?->question_paper_path; // Required if updating and no paper exists
                }),
                'nullable',
                'file',
                'mimes:pdf,doc,docx,jpg,png',
                'max:5120',
            ],
        ], [
            'syllabus_categories.required' => 'Please select and assign at least one syllabus category.',
            'question_paper.required' => 'A question paper is mandatory for exam classes.',
            't_date.required' => 'The date is required when assigning a new class.',
            't_start_time.required' => 'The start time is required when assigning a new class.',
        ]);

        try {
            DB::beginTransaction();

            // --- 3. Find Existing Timetable (for Edit) or Create a New One (for Assign) ---
            if ($isUpdate) {
                // This is an EDIT action
                $timetable = StudeTimetable::findOrFail($request->input('timetable_id'));
            } else {
                // This is a CREATE (Assign) action
                $student = Student::where('student_id', $request->student_id)->firstOrFail();
                $classDurationInMinutes = $student->class_duration ?? 60;
                $teacherTimezone = 'Asia/Kolkata';
                $studentTimezone = $student->time_zone;
                $teacherStartDateTime = Carbon::createFromFormat('Y-m-d h:i A', $request->t_date . ' ' . $request->t_start_time, $teacherTimezone);
                $teacherEndDateTime = $teacherStartDateTime->copy()->addMinutes($classDurationInMinutes);
                $studentStartDateTime = $teacherStartDateTime->copy()->setTimezone($studentTimezone);
                $studentEndDateTime = $teacherEndDateTime->copy()->setTimezone($studentTimezone);

                $timetable = new StudeTimetable();
                $timetable->t_date = $teacherStartDateTime->format('Y-m-d');
                $timetable->t_start_time = $teacherStartDateTime->format('h:i A');
                $timetable->t_end_time = $teacherEndDateTime->format('h:i A');
                $timetable->date = $studentStartDateTime->format('Y-m-d');
                $timetable->start_time = $studentStartDateTime->format('h:i A');
                $timetable->end_time = $studentEndDateTime->format('h:i A');
                $timetable->status = 'assign';
            }

            // --- 4. Update Common Fields for both Create and Edit ---
            $timetable->student_id = $request->student_id;
            $timetable->teacher_name = $request->teacher_name;
            $timetable->class_type = $request->class_type;
            $timetable->lesson_category = implode(', ', $request->syllabus_categories);
            $timetable->save(); // Save to get an ID for new records before assigning syllabus

            // --- 5. Clear and Re-assign Syllabus ---
            $timetable->stage()->delete();
            $timetable->samacheer()->delete();
            $timetable->sobl()->delete();
            $timetable->book()->delete();

            // Create new syllabus records based on the form input.
            // Note: We use $request->input('field_name', []) to provide an empty array as a default,
            // which prevents errors if a field is not submitted.

            // Handle 'Stages' syllabus
            if (in_array('stages', $request->input('syllabus_categories', [])) && $request->has('stages_syllabus_name')) {
                foreach ($request->input('stages_stage_name', []) as $stageName) {
                    foreach ($request->input('stages_syllabus_name', []) as $syllabusName) {
                        TimetableStage::create([
                            'timetable_id'  => $timetable->id,
                            'stage_name'    => $stageName,
                            'syllabus_name' => $syllabusName,
                        ]);
                    }
                }
            }

            // Handle 'Samacheer' syllabus
            if (in_array('samacheer', $request->input('syllabus_categories', [])) && $request->has('samacheer_syllabus_name')) {
                foreach ($request->input('samacheer_class_name', []) as $className) {
                    foreach ($request->input('samacheer_subject_name', []) as $subjectName) {
                        foreach ($request->input('samacheer_syllabus_name', []) as $syllabusName) {
                            TimetableSamacheer::create([
                                'timetable_id'  => $timetable->id,
                                'class_name'    => $className,
                                'subject_name'  => $subjectName,
                                'syllabus_name' => $syllabusName,
                            ]);
                        }
                    }
                }
            }

            // Handle 'SOBL' syllabus
            if (in_array('sobl', $request->input('syllabus_categories', [])) && $request->has('sobl_syllabus_name')) {
                foreach ($request->input('sobl_stage_name', []) as $soblStageName) {
                    foreach ($request->input('sobl_syllabus_name', []) as $syllabusName) {
                        TimetableSobl::create([
                            'timetable_id'  => $timetable->id,
                            'stage_name'    => $soblStageName,
                            'syllabus_name' => $syllabusName,
                        ]);
                    }
                }
            }

            // Handle 'Library' books
            if (in_array('library', $request->input('syllabus_categories', [])) && $request->has('library_book_name')) {
                foreach ($request->input('library_type_name', []) as $libraryType) {
                    foreach ($request->input('library_book_name', []) as $bookName) {
                        TimetableBook::create([
                            'timetable_id' => $timetable->id,
                            'type'         => $libraryType,
                            'book_name'    => $bookName,
                        ]);
                    }
                }
            }

            // --- 6. Handle Exam Details ---
            if ($isExam) {
                $examDetail = ExamDetail::firstOrCreate(['stude_timetable_id' => $timetable->id]);
                if ($request->hasFile('question_paper')) {
                    if ($examDetail->question_paper_path && Storage::disk('public')->exists($examDetail->question_paper_path)) {
                        Storage::disk('public')->delete($examDetail->question_paper_path);
                    }
                    $path = $request->file('question_paper')->store('exams/questions', 'public');
                    $examDetail->question_paper_path = $path;
                    $examDetail->save();
                }
            } else {
                if ($timetable->examDetail) {
                    if ($timetable->examDetail->question_paper_path && Storage::disk('public')->exists($timetable->examDetail->question_paper_path)) {
                        Storage::disk('public')->delete($timetable->examDetail->question_paper_path);
                    }
                    $timetable->examDetail()->delete();
                }
            }

            DB::commit();

            $message = $isUpdate ? 'Class assignment updated successfully!' : 'Substitute class has been successfully created!';
            return response()->json(['success' => $message]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['message' => 'An unexpected error occurred. Please try again.'], 500);
        }
    }


    // public function storeReschedule(Request $request)
    // {
    //     // --- 1. Determine if it's an exam type ---
    //     $isExam = in_array($request->input('class_type'), ['மாற்று தேர்வு', 'மாற்று ஆண்டு தேர்வு']);

    //     // --- 2. MODIFIED: Updated Dynamic Validation ---
    //     $validatedData = $request->validate([
    //         'original_timetable_id' => 'required|integer|exists:stude_timetable,id',
    //         'student_id'      => 'required|string|exists:students,student_id',
    //         't_date'          => 'required|date',
    //         't_start_time'    => 'required',
    //         'teacher_name'    => 'required|string',
    //         'class_type'      => 'required|string|in:மாற்று வகுப்பு,மாற்று தேர்வு,மாற்று ஆண்டு தேர்வு',

    //         // --- Syllabus validation (NOW REQUIRED for ALL types) ---
    //         'syllabus_categories'       => 'required|array|min:1',
    //         'stages_stage_name'         => 'required_if:syllabus_categories.*,stages|array',
    //         'stages_syllabus_name'      => 'required_if:syllabus_categories.*,stages|array',
    //         'samacheer_class_name'      => 'required_if:syllabus_categories.*,samacheer|array',
    //         'samacheer_subject_name'    => 'required_if:syllabus_categories.*,samacheer|array',
    //         'samacheer_syllabus_name'   => 'required_if:syllabus_categories.*,samacheer|array',
    //         'sobl_stage_name'           => 'required_if:syllabus_categories.*,sobl|array',
    //         'sobl_syllabus_name'        => 'required_if:syllabus_categories.*,sobl|array',
    //         'library_type_name'         => 'required_if:syllabus_categories.*,library|array',
    //         'library_book_name'         => 'required_if:syllabus_categories.*,library|array',

    //         // --- Question paper validation (still only for exam types) ---
    //         'question_paper' => [
    //             Rule::requiredIf($isExam),
    //             'nullable',
    //             'file',
    //             'mimes:pdf,doc,docx,jpg,png',
    //             'max:5120', // 5MB
    //         ],
    //     ], [
    //         // Updated messages
    //         'syllabus_categories.required' => 'Please select and assign at least one syllabus category.',
    //         'question_paper.required' => 'A question paper is mandatory for substitute exam types.',
    //     ]);

    //     try {
    //         DB::beginTransaction();

    //         // --- 3. Fetch Core Data Models ---
    //         $student = Student::where('student_id', $validatedData['student_id'])->firstOrFail();

    //         // --- 4. Time Calculations ---
    //         $classDurationInMinutes = $student->class_duration ?? 60;
    //         $teacherTimezone = 'Asia/Kolkata';
    //         $studentTimezone = $student->time_zone;
    //         $teacherStartDateTime = Carbon::createFromFormat('Y-m-d h:i A', $validatedData['t_date'] . ' ' . $validatedData['t_start_time'], $teacherTimezone);
    //         $teacherEndDateTime = $teacherStartDateTime->copy()->addMinutes($classDurationInMinutes);
    //         $studentStartDateTime = $teacherStartDateTime->copy()->setTimezone($studentTimezone);
    //         $studentEndDateTime = $teacherEndDateTime->copy()->setTimezone($studentTimezone);

    //         // --- 5. Create the New Timetable Entry ---
    //         $newTimetable = StudeTimetable::create([
    //             'student_id'      => $validatedData['student_id'],
    //             'teacher_name'    => $validatedData['teacher_name'],
    //             'class_type'      => $validatedData['class_type'],
    //             // MODIFIED: 'lesson_category' is now always based on the syllabus
    //             'lesson_category' => implode(', ', $validatedData['syllabus_categories']),
    //             'status'          => 'assign',
    //             't_date'          => $teacherStartDateTime->format('Y-m-d'),
    //             't_start_time'    => $teacherStartDateTime->format('h:i A'),
    //             't_end_time'      => $teacherEndDateTime->format('h:i A'),
    //             'date'            => $studentStartDateTime->format('Y-m-d'),
    //             'start_time'      => $studentStartDateTime->format('h:i A'),
    //             'end_time'        => $studentEndDateTime->format('h:i A'),
    //         ]);

    //         // --- 6. MODIFIED: Handle Syllabus Creation for ALL Types ---
    //         // This logic is now outside the if/else block and will run every time.
    //         $categories = $validatedData['syllabus_categories'];
    //         if (in_array('stages', $categories) && $request->has('stages_syllabus_name')) {
    //             foreach ($request->stages_stage_name as $stageName) {
    //                 foreach ($request->stages_syllabus_name as $syllabusName) {
    //                     TimetableStage::create(['timetable_id' => $newTimetable->id, 'stage_name' => $stageName, 'syllabus_name' => $syllabusName]);
    //                 }
    //             }
    //         }
    //         if (in_array('samacheer', $categories) && $request->has('samacheer_syllabus_name')) {
    //             foreach ($request->samacheer_class_name as $className) {
    //                 foreach ($request->samacheer_subject_name as $subjectName) {
    //                     foreach ($request->samacheer_syllabus_name as $syllabusName) {
    //                         TimetableSamacheer::create(['timetable_id' => $newTimetable->id, 'class_name' => $className, 'subject_name' => $subjectName, 'syllabus_name' => $syllabusName]);
    //                     }
    //                 }
    //             }
    //         }
    //         if (in_array('sobl', $categories) && $request->has('sobl_syllabus_name')) {
    //             foreach ($request->sobl_stage_name as $soblStageName) {
    //                 foreach ($request->sobl_syllabus_name as $syllabusName) {
    //                     TimetableSobl::create(['timetable_id' => $newTimetable->id, 'stage_name' => $soblStageName, 'syllabus_name' => $syllabusName]);
    //                 }
    //             }
    //         }
    //         if (in_array('library', $categories) && $request->has('library_book_name')) {
    //             foreach ($request->library_type_name as $libraryType) {
    //                 foreach ($request->library_book_name as $bookName) {
    //                     TimetableBook::create(['timetable_id' => $newTimetable->id, 'type' => $libraryType, 'book_name' => $bookName]);
    //                 }
    //             }
    //         }

    //         // --- 7. MODIFIED: Handle Exam Paper Upload (IN ADDITION to syllabus) ---
    //         // This now only runs if it's an exam type. The `else` block was removed.
    //         if ($isExam) {
    //             if ($request->hasFile('question_paper')) {
    //                 $path = $request->file('question_paper')->store('exams/questions', 'public');
    //                 ExamDetail::create([
    //                     'stude_timetable_id'  => $newTimetable->id,
    //                     'question_paper_path' => $path,
    //                 ]);
    //             }
    //         }

    //         // --- 8. Commit and Respond ---
    //         DB::commit();
    //         return response()->json(['success' => 'Substitute class has been successfully created!']);
    //     } catch (\Exception $e) {
    //         DB::rollBack();
    //         return response()->json(['message' => 'An unexpected error occurred. Please try again.'], 500);
    //     }
    // }
}
