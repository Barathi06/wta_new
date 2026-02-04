<?php

namespace App\Http\Controllers\Api;

use App\Models\Admin;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Admin\Student\Student;
use App\Models\Admin\SiteMenu\Submenu;
use App\Models\Admin\SiteMenu\Librarytype;
use App\Models\Admin\UploadMaterials\Book;
use App\Models\Admin\ClassEntry\StudeTimetable;
use App\Models\Admin\LearningCategory\SoblStage;
use App\Models\Admin\LearningCategory\OurSyllabus;
use App\Models\Admin\LearningCategory\SoblSyllabus;
use App\Models\Admin\LearningCategory\SamacheerClass;
use App\Models\Admin\LearningCategory\SamacheerSubject;
use App\Models\Admin\LearningCategory\SamacheerSyllabus;

class SyllabusDataController extends Controller
{
    // Stages - Stage Name (from Submenu)
    public function getStages()
    {
        return response()->json(Submenu::where('our_stages', 'yes')->where('status', 'approved')->pluck('name'));
    }

    // Stages - Syllabus
    public function getSyllabiForStage(Request $request)
    {
        $request->validate(['stage_name' => 'required|array']);
        return response()->json(OurSyllabus::whereIn('stage_name', $request->stage_name)->where('status', 'approved')->distinct()->pluck('syllabus_name'));
    }

    // Samacheer - Class
    public function getSamacheerClasses()
    {
        return response()->json(SamacheerClass::where('status', 'approved')->pluck('class_name'));
    }

    // Samacheer - Subject
    public function getSubjectsForClass(Request $request)
    {
        $request->validate(['class_name' => 'required|array']);
        return response()->json(SamacheerSubject::whereIn('class_name', $request->class_name)->where('status', 'approved')->distinct()->pluck('subject_name'));
    }

    // Samacheer - Syllabus
    public function getSyllabiForSubject(Request $request)
    {
        $request->validate(['class_name' => 'required|array', 'subject_name' => 'required|array']);
        return response()->json(SamacheerSyllabus::whereIn('class_name', $request->class_name)->whereIn('subject_name', $request->subject_name)->where('status', 'approved')->distinct()->pluck('syllabus_name'));
    }

    // SOBL - Stage
    public function getSoblStages()
    {
        return response()->json(SoblStage::where('status', 'approved')->pluck('stage_name'));
    }

    // SOBL - Syllabus
    public function getSyllabiForSoblStage(Request $request)
    {
        $request->validate(['stage_name' => 'required|array']);
        return response()->json(SoblSyllabus::whereIn('stage_name', $request->stage_name)->where('status', 'approved')->distinct()->pluck('syllabus_name'));
    }

    // Library Type
    public function getLibraryTypes()
    {
        return response()->json(Librarytype::where('status', 'approved')->pluck('type'));
    }

    // Library - Books
    public function getBooksForType(Request $request)
    {
        $request->validate(['type' => 'required|array']);
        return response()->json(Book::whereIn('type', $request->type)->where('status', 'approved')->distinct()->pluck('book_name'));
    }

    // Teachers
    public function getTeachersForStudent(Request $request, Student $student)
    {
        // Check if the class_type is 'அறிமுக வகுப்பு' (Trial Class)
        if ($request->input('class_type') === 'அறிமுக வகுப்பு') {

            // If it is, fetch all names from the 'admins' table where the role is 'teacher'.
            $all_teachers = Admin::where('role', 'teacher')->pluck('name');

            return response()->json([
                'all_teachers' => $all_teachers
            ]);
        }

        // Otherwise, for regular classes, return the student's assigned preferred/substitute teachers.
        return response()->json([
            'preferred' => $student->preferred_teacher,
            'substitutes' => $student->substitute_teacher,
        ]);
    }

    public function getAssignmentDetails(StudeTimetable $timetable)
    {
        
        $timetable->load('stage', 'samacheer', 'sobl', 'book', 'examDetail');

        $selection = [
            'class_type'   => $timetable->class_type,
            'teacher_name' => $timetable->teacher_name,
            'question_paper_exists' => !empty($timetable->examDetail?->question_paper_path),
            'question_paper_path' => $timetable->examDetail?->question_paper_path,

            'categories' => $timetable->lesson_category ? explode(', ', $timetable->lesson_category) : [],

            'stages' => [
                'stage_name'    => $timetable->stage->pluck('stage_name')->unique()->values(),
                'syllabus_name' => $timetable->stage->pluck('syllabus_name'),
            ],
            'samacheer' => [
                'class_name'    => $timetable->samacheer->pluck('class_name')->unique()->values(),
                'subject_name'  => $timetable->samacheer->pluck('subject_name')->unique()->values(),
                'syllabus_name' => $timetable->samacheer->pluck('syllabus_name'),
            ],
            'sobl' => [
                'stage_name'    => $timetable->sobl->pluck('stage_name')->unique()->values(),
                'syllabus_name' => $timetable->sobl->pluck('syllabus_name'),
            ],
            'library' => [
                'type_name' => $timetable->book->pluck('type')->unique()->values(),
                'book_name' => $timetable->book->pluck('book_name'),
            ]
        ];

        // --- 2. Prepare the 'options' data ---
        // This object contains all possible values that can be selected in the dropdowns.
        $options = [
            'stages'           => Submenu::where('our_stages', 'yes')->where('status', 'approved')->pluck('name'),
            'samacheerClasses' => SamacheerClass::where('status', 'approved')->pluck('class_name'),
            'soblStages'       => SoblStage::where('status', 'approved')->pluck('stage_name'),
            'libraryTypes'     => Librarytype::where('status', 'approved')->pluck('type'),
        ];

        // --- 3. Combine and return the final JSON response ---
        // The frontend will use this structured data to populate the entire modal.
        return response()->json([
            'selection' => $selection,
            'options'   => $options
        ]);
    }

     public function getSyllabusReportDetails(StudeTimetable $timetable)
    {
        $timetable->load('stage', 'samacheer', 'sobl', 'book');

        $reportDetails = [];
        foreach ($timetable->stage as $item) {
            $reportDetails[] = [
                'category' => 'Stage',
                'path'     => "{$item->stage_name} &raquo; <strong>{$item->syllabus_name}</strong>",
                'progress' => $item->progress ?? 0,
                'rating'   => $item->rating ?? 0,
            ];
        }

        foreach ($timetable->samacheer as $item) {
            $reportDetails[] = [
                'category' => 'Samacheer',
                'path'     => "{$item->class_name} &raquo; {$item->subject_name} &raquo; <strong>{$item->syllabus_name}</strong>",
                'progress' => $item->progress ?? 0,
                'rating'   => $item->rating ?? 0,
            ];
        }

        foreach ($timetable->sobl as $item) {
            $reportDetails[] = [
                'category' => 'SOBL',
                'path'     => "{$item->stage_name} &raquo; <strong>{$item->syllabus_name}</strong>",
                'progress' => $item->progress ?? 0,
                'rating'   => $item->rating ?? 0,
            ];
        }

        foreach ($timetable->book as $item) {
            $reportDetails[] = [
                'category' => 'Library',
                'path'     => "{$item->type} &raquo; <strong>{$item->book_name}</strong>",
                'progress' => $item->progress ?? 0,
                'rating'   => $item->rating ?? 0,
            ];
        }
        return response()->json([
            'report_details' => $reportDetails
        ]);
    }
}
