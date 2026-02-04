<?php

namespace App\Http\Controllers\Admin;

use App\Models\Admin;
use App\Models\Admin\Quiz;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use App\Models\Admin\PageTitle;
use App\Models\Admin\SchoolDtl;
use App\Http\Controllers\Controller;
use App\Models\Admin\SiteMenu\Event;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use App\Models\Admin\SiteMenu\Banner;
use App\Models\Admin\Student\Student;
use App\Models\Admin\SiteMenu\Submenu;
use App\Models\Admin\SiteMenu\Mainmenu;
use App\Models\Admin\SiteMenu\Librarytype;
use App\Models\Admin\SiteMenu\StarContent;
use App\Models\Admin\SiteMenu\Testimonial;
use App\Models\Admin\UploadMaterials\Book;
use App\Models\Admin\SiteMenu\BookCategory;
use App\Models\Admin\SiteMenu\LiveclassPhoto;
use App\Models\Admin\ClassEntry\StudeTimetable;
use App\Models\Admin\SiteMenu\ProcedureContent;
use App\Models\Admin\LearningCategory\SoblStage;
use App\Models\Admin\LearningCategory\OurSyllabus;
use App\Models\Admin\UploadMaterials\SoblMaterial;
use App\Models\Admin\UploadMaterials\StageContent;
use App\Models\Admin\LearningCategory\SoblSyllabus;
use App\Models\Admin\LearningCategory\SamacheerClass;
use App\Models\Admin\LearningCategory\SamacheerSubject;
use App\Models\Admin\UploadMaterials\SamacheerMaterial;
use App\Models\Admin\LearningCategory\SamacheerSyllabus;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        if (Gate::allows('isCurriculumAdmin')) {
            $sectionStats = $this->getSectionStats();
            return view('admin.curriculum_admin.dashboard', compact('sectionStats'));
        }

        // 2. PRINCIPAL
        if (Gate::allows('isPrincipal')) {
            return view('admin.principal.dashboard');
        }

        // 3. TEACHER
        if (Gate::allows('isTeacher')) {
            $teacherName = Auth::user()->name;

            $stats = [
                'books_total' => Book::count(),
                'books_new' => Book::where('status', 'pending')->count(),
                'books_recorrect' => Book::where('status', 'updated_pending')->count(),
                'books_rejected' => Book::where('status', 'disapproved')->count(),
                'books_approved' => Book::where('status', 'approved')->count(),
                'books_delete_req' => Book::where('status', 'delete_requested')->count(),

                'stages_total' => StageContent::count(),
                'stages_new' => StageContent::where('status', 'pending')->count(),
                'stages_recorrect' => StageContent::where('status', 'updated_pending')->count(),
                'stages_rejected' => StageContent::where('status', 'disapproved')->count(),
                'stages_approved' => StageContent::where('status', 'approved')->count(),
                'stages_delete_req' => StageContent::where('status', 'delete_requested')->count(),

                'samacheer_total' => SamacheerMaterial::count(),
                'samacheer_new' => SamacheerMaterial::where('status', 'pending')->count(),
                'samacheer_recorrect' => SamacheerMaterial::where('status', 'updated_pending')->count(),
                'samacheer_rejected' => SamacheerMaterial::where('status', 'disapproved')->count(),
                'samacheer_approved' => SamacheerMaterial::where('status', 'approved')->count(),
                'samacheer_delete_req' => SamacheerMaterial::where('status', 'delete_requested')->count(),

                'sobl_total' => SoblMaterial::count(),
                'sobl_new' => SoblMaterial::where('status', 'pending')->count(),
                'sobl_recorrect' => SoblMaterial::where('status', 'updated_pending')->count(),
                'sobl_rejected' => SoblMaterial::where('status', 'disapproved')->count(),
                'sobl_approved' => SoblMaterial::where('status', 'approved')->count(),
                'sobl_delete_req' => SoblMaterial::where('status', 'delete_requested')->count(),
                

                'quiz_total' => Quiz::count(),
                'quiz_new' => Quiz::where('status', 'pending')->count(),
                'quiz_recorrect' => Quiz::where('status', 'updated_pending')->count(),
                'quiz_rejected' => Quiz::where('status', 'disapproved')->count(),
                'quiz_approved' => Quiz::where('status', 'approved')->count(),
                'quiz_delete_req' => Quiz::where('status', 'delete_requested')->count(),
            ];

            $needsAttention = collect();

            $models = [
                ['model' => Book::class, 'name' => 'Book', 'section' => 'Library Content', 'route' => 'books.edit'],
                ['model' => StageContent::class, 'name' => 'Stage Content', 'section' => 'Learning Category', 'route' => 'stage-contents.edit'],
                ['model' => SamacheerMaterial::class, 'name' => 'Samacheer', 'section' => 'Learning Category', 'route' => 'samacheer-materials.edit'],
                ['model' => SoblMaterial::class, 'name' => 'SOBL', 'section' => 'Learning Category', 'route' => 'sobl-materials.edit'],
                ['model' => Quiz::class, 'name' => 'Quiz', 'section' => 'Quiz Section', 'route' => 'quizzes.edit'],
            ];

            foreach ($models as $m) {
                $items = $m['model']::where('status', 'disapproved')->latest()->get();
                foreach ($items as $item) {
                    $title = $item->book_name ?? $item->heading_ta ?? $item->quiz_title ?? 'Untitled';
                    $needsAttention->push([
                        'name' => $title,
                        'section' => $m['section'],
                        'reason' => $item->reason ?? 'Correction Required',
                        'date' => $item->updated_at->format('d M Y'),
                        'action_url' => route($m['route'], $item->id)
                    ]);
                }
            }

            $myStudents = StudeTimetable::where('teacher_name', $teacherName)
                ->select('student_id')
                ->distinct()
                ->get()
                ->pluck('student_id');

            $studentList = Student::whereIn('student_id', $myStudents)->get();

            return view('admin.teacher.dashboard', compact('stats', 'needsAttention', 'studentList'));
        }


        // 4. HOD
        if (Gate::allows('isHod')) {
            $stats = [
                'books_new' => Book::where('status', 'pending')->count(),
                'books_recorrect' => Book::where('status', 'updated_pending')->count(),
                'books_rejected' => Book::where('status', 'disapproved')->count(),
                'books_delete' => Book::where('status', 'delete_requested')->count(),
                'books_approved' => Book::where('status', 'approved')->count(),

                'stages_new' => StageContent::where('status', 'pending')->count(),
                'stages_recorrect' => StageContent::where('status', 'updated_pending')->count(),
                'stages_rejected' => StageContent::where('status', 'disapproved')->count(),
                'stages_delete' => StageContent::where('status', 'delete_requested')->count(),
                'stages_approved' => StageContent::where('status', 'approved')->count(),

                'samacheer_new' => SamacheerMaterial::where('status', 'pending')->count(),
                'samacheer_recorrect' => SamacheerMaterial::where('status', 'updated_pending')->count(),
                'samacheer_rejected' => SamacheerMaterial::where('status', 'disapproved')->count(),
                'samacheer_delete' => SamacheerMaterial::where('status', 'delete_requested')->count(),
                'samacheer_approved' => SamacheerMaterial::where('status', 'approved')->count(),

                'sobl_new' => SoblMaterial::where('status', 'pending')->count(),
                'sobl_recorrect' => SoblMaterial::where('status', 'updated_pending')->count(),
                'sobl_rejected' => SoblMaterial::where('status', 'disapproved')->count(),
                'sobl_delete' => SoblMaterial::where('status', 'delete_requested')->count(),
                'sobl_approved' => SoblMaterial::where('status', 'approved')->count(),

                'quiz_new' => Quiz::where('status', 'pending')->count(),
                'quiz_recorrect' => Quiz::where('status', 'updated_pending')->count(),
                'quiz_rejected' => Quiz::where('status', 'disapproved')->count(),
                'quiz_delete' => Quiz::where('status', 'delete_requested')->count(),
                'quiz_approved' => Quiz::where('status', 'approved')->count(),
            ];

            $stats['books_total'] = $stats['books_new'] + $stats['books_recorrect'] + $stats['books_rejected'] + $stats['books_delete'] + $stats['books_approved'];
            $stats['stages_total'] = $stats['stages_new'] + $stats['stages_recorrect'] + $stats['stages_rejected'] + $stats['stages_delete'] + $stats['stages_approved'];
            $stats['samacheer_total'] = $stats['samacheer_new'] + $stats['samacheer_recorrect'] + $stats['samacheer_rejected'] + $stats['samacheer_delete'] + $stats['samacheer_approved'];
            $stats['sobl_total'] = $stats['sobl_new'] + $stats['sobl_recorrect'] + $stats['sobl_rejected'] + $stats['sobl_delete'] + $stats['sobl_approved'];
            $stats['quiz_total'] = $stats['quiz_new'] + $stats['quiz_recorrect'] + $stats['quiz_rejected'] + $stats['quiz_delete'] + $stats['quiz_approved'];

            $pendingList = collect();
            $deleteList = collect();

            $hodModels = [
                [Book::class, 'book_name', 'Books', 'uploadBooks.approve'],
                [StageContent::class, 'heading_ta', 'Our Stages', 'uploadStageContents.approve'],
                [SamacheerMaterial::class, 'heading_ta', 'Samacheer', 'uploadSamacheer.approve'],
                [SoblMaterial::class, 'heading_ta', 'Seal of Biliteracy', 'uploadSobl.approve'],
                [Quiz::class, 'quiz_title', 'Quiz', 'uploadQuiz.approve'],
            ];

            foreach ($hodModels as $modelData) {
                $pendingItems = $modelData[0]::whereIn('status', ['pending', 'updated_pending'])->latest('updated_at')->take(5)->get();
                foreach ($pendingItems as $item) {
                    $isUpdated = $item->updated_at >= $item->created_at;
                    $pendingList->push([
                        'name' => \Illuminate\Support\Str::limit($item->{$modelData[1]} ?? 'Untitled', 40),
                        'section' => $modelData[2],
                        'display_date' => $item->updated_at->format('d M Y, h:i A'),
                        'route' => route($modelData[3]),
                        'submission_type' => $isUpdated ? 'Recorrect Approval' : 'New Approval',
                        'submission_icon' => $isUpdated ? 'fa-sync-alt' : 'fa-plus-circle'
                    ]);
                }

                $deleteItems = $modelData[0]::where('status', 'delete_requested')->latest('updated_at')->take(5)->get();
                foreach ($deleteItems as $item) {
                    $deleteList->push([
                        'name' => \Illuminate\Support\Str::limit($item->{$modelData[1]} ?? 'Untitled', 40),
                        'section' => $modelData[2],
                        'display_date' => $item->updated_at->format('d M Y, h:i A'),
                        'route' => route($modelData[3]) . '?tab=delete_requested',
                        'reason' => $item->delete_reason ?? 'No reason provided',
                    ]);
                }
            }

            $approvalNotifications = $pendingList->sortByDesc('display_date');
            $deleteNotifications = $deleteList->sortByDesc('display_date');

            return view('admin.hod.dashboard', compact('stats', 'approvalNotifications', 'deleteNotifications'));
        }

        // 5. SITE ADMIN
        if (Gate::allows('isSiteAdmin')) {

            $sectionStats = $this->getSectionStats();

            return view('admin.site_admin.dashboard', compact(
                'sectionStats'
            ));
        }

        return abort(403, 'Unauthorized action.');
    }

    // MAIN STATS FUNCTION - THIS MUST BE EXACT FOR VIEW TO WORK

    public function getStudentStats(Request $request)
    {
        $studentId = $request->student_id;
        $teacherName = Auth::user()->name;
        $today = Carbon::today()->format('Y-m-d');

        $todaysClasses = StudeTimetable::with(['student', 'stage', 'samacheer', 'book'])
            ->where('student_id', $studentId)
            ->where('teacher_name', $teacherName)
            ->where('t_date', $today)
            ->orderBy('t_start_time', 'asc')
            ->get();

        $upcomingClasses = StudeTimetable::where('student_id', $studentId)
            ->where('teacher_name', $teacherName)
            ->where('t_date', '>', $today)
            ->orderBy('t_date', 'asc')
            ->take(3)
            ->get();

        $pastClasses = StudeTimetable::with(['homework', 'quizAssignment'])
            ->where('student_id', $studentId)
            ->where('teacher_name', $teacherName)
            ->where('t_date', '<', $today)
            ->orderBy('t_date', 'desc')
            ->take(10)
            ->get();

        $html = view('layouts.partials.student_performance', compact('todaysClasses', 'upcomingClasses', 'pastClasses'))->render();

        return response()->json(['html' => $html]);
    }

    private function getSectionStats()
    {
        $structure = [
            'Header Section' => [
                'icon' => 'fa-bars',
                'color' => 'bg-blue',
                'modules' => [
                    ['label' => 'Main Menu', 'model' => Mainmenu::class],
                    ['label' => 'Sub Menu', 'model' => Submenu::class],
                ]
            ],
            'Main Section' => [
                'icon' => 'fa-layer-group',
                'color' => 'bg-cyan',
                'modules' => [
                    ['label' => 'Banners', 'model' => Banner::class, 'condition' => ['type' => 'home']],
                    ['label' => 'Live Photos', 'model' => LiveclassPhoto::class],
                    ['label' => 'Events', 'model' => Event::class],
                    ['label' => 'Procedures', 'model' => ProcedureContent::class],
                    ['label' => 'Testimonials', 'model' => Testimonial::class],
                    ['label' => 'Star Content', 'model' => StarContent::class],
                ]
            ],
            'Library Content' => [
                'icon' => 'fa-book-reader',
                'color' => 'bg-green',
                'modules' => [
                    ['label' => 'Library Types', 'model' => Librarytype::class],
                    ['label' => 'Book Categories', 'model' => BookCategory::class],
                    ['label' => 'Library Banners', 'model' => Banner::class, 'condition' => ['type' => 'library']],
                ]
            ],
            'Learning Category' => [
                'icon' => 'fa-graduation-cap',
                'color' => 'bg-purple',
                'modules' => [
                    ['label' => 'Our Syllabuses', 'model' => OurSyllabus::class],
                    ['label' => 'Samacheer Classes', 'model' => SamacheerClass::class],
                    ['label' => 'Samacheer Subjects', 'model' => SamacheerSubject::class],
                    ['label' => 'Samacheer Syllabuses', 'model' => SamacheerSyllabus::class],
                    ['label' => 'SOBL Stages', 'model' => SoblStage::class],
                    ['label' => 'SOBL Syllabuses', 'model' => SoblSyllabus::class],
                ]
            ],
            'Page Titles' => [
                'icon' => 'fa-heading',
                'color' => 'bg-orange',
                'modules' => [
                    ['label' => 'Page Titles', 'model' => PageTitle::class],
                ]
            ]
        ];

        if (Gate::allows('isSiteAdmin')) {
            $structure['User Management'] = [
                'icon' => 'fa-users',
                'color' => 'bg-red', // Uses the red gradient defined in CSS
                'modules' => [
                    ['label' => 'System Users', 'model' => Admin::class],
                ]
            ];
        }

        $finalStats = [];

        foreach ($structure as $sectionName => $data) {
            $sectionTotal = ['pending' => 0, 'approved' => 0, 'disapproved' => 0, 'delete' => 0];
            $moduleDetails = [];

            foreach ($data['modules'] as $module) {
                $query = $module['model']::query();

                if (isset($module['condition'])) {
                    foreach ($module['condition'] as $key => $value) {
                        $query->where($key, $value);
                    }
                }

                $counts = [
                    'pending' => (clone $query)->whereIn('status', ['pending', 'updated_pending'])->count(),
                    'approved' => (clone $query)->where('status', 'approved')->count(),
                    'disapproved' => (clone $query)->where('status', 'disapproved')->count(),
                    'delete' => (clone $query)->where('status', 'delete_requested')->count(),
                ];

                $sectionTotal['pending'] += $counts['pending'];
                $sectionTotal['approved'] += $counts['approved'];
                $sectionTotal['disapproved'] += $counts['disapproved'];
                $sectionTotal['delete'] += $counts['delete'];

                // IMPORTANT: This builds the 'details' array needed by the Blade view
                $moduleDetails[] = [
                    'label' => $module['label'],
                    'counts' => $counts
                ];
            }

            $finalStats[$sectionName] = [
                'icon' => $data['icon'],
                'color' => $data['color'],
                'total' => $sectionTotal,
                'details' => $moduleDetails // Ensure this key exists!
            ];
        }

        return $finalStats;
    }
}