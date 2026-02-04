<?php

namespace App\Providers;

use App\Models\Admin;
use App\Models\Admin\Quiz;
use Illuminate\Support\Carbon;
use App\Models\Admin\PageTitle;
use App\Models\Admin\SchoolDtl;
use App\Models\Admin\SiteMenu\Event;

use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\View;
use App\Models\Admin\SiteMenu\Banner;
use App\Models\Admin\SiteMenu\Submenu;
use App\Models\Admin\SiteMenu\Mainmenu;
use Illuminate\Support\ServiceProvider;
use App\Models\Admin\SiteMenu\Librarytype;
use App\Models\Admin\SiteMenu\StarContent;
use App\Models\Admin\SiteMenu\Testimonial;
use App\Models\Admin\UploadMaterials\Book;
use App\Models\Admin\SiteMenu\BookCategory;
use App\Models\Admin\SiteMenu\LiveclassPhoto;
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

class AppServiceProvider extends ServiceProvider
{
    public function register(): void {}

    public function boot(): void
    {
        Paginator::useBootstrapFive();

        Gate::define('isCurriculumAdmin', fn($user) => $user->role == 'curriculum_admin');
        Gate::define('isSiteAdmin', fn($user) => $user->role == 'site_admin');
        Gate::define('isPrincipal', fn($user) => $user->role == 'principal');
        Gate::define('isTeacher', fn($user) => $user->role == 'teacher');
        Gate::define('isHod', fn($user) => $user->role == 'hod');

        View::composer('*', function ($view) {
            if (!Auth::guard('admin')->check()) {
                return;
            }

            $user = Auth::guard('admin')->user();
            $today = Carbon::today();

            $models = [
                [Mainmenu::class, 'name', 'Header Section', 'mainmenus'],
                [Submenu::class, 'name', 'Header Section', 'submenus'],
                [Banner::class, 'type', 'Main Section', 'banners', 'home'],
                [Banner::class, 'type', 'Library Content', 'librarybanners', 'library'],
                [LiveclassPhoto::class, 'id', 'Main Section', 'liveclassPhotos'],
                [Event::class, 'heading', 'Main Section', 'events'],
                [ProcedureContent::class, 'procedure_for', 'Main Section', 'procedureContents'],
                [Testimonial::class, 'name', 'Main Section', 'testimonials'],
                [Librarytype::class, 'type', 'Library Content', 'librarytypes'],
                [BookCategory::class, 'category', 'Library Content', 'bookcategories'],
                [StarContent::class, 'name', 'Library Content', 'starcontents'],
                [OurSyllabus::class, 'syllabus_name', 'Learning Category', 'our_syllabuses'],
                [SamacheerClass::class, 'class_name', 'Learning Category', 'samacheer_classes'],
                [SamacheerSubject::class, 'subject_name', 'Learning Category', 'samacheer_subjects'],
                [SamacheerSyllabus::class, 'syllabus_name', 'Learning Category', 'samacheer_syllabuses'],
                [SoblStage::class, 'stage_name', 'Learning Category', 'sobl_stages'],
                [SoblSyllabus::class, 'syllabus_name', 'Learning Category', 'sobl_syllabuses'],
                [PageTitle::class, 'name', 'Page Titles', 'pagetitles'],
            ];

            if ($user->role == 'site_admin') {
                $approvalNotifications = collect();
                $deleteNotifications = collect();

                $adminModels = array_merge($models, [
                    [Admin::class, 'name', 'User Mgmt', 'users'],
                    [SchoolDtl::class, 'school_name', 'User Mgmt', 'users']
                ]);

                foreach ($adminModels as $modelData) {
                    try {
                        $query = $modelData[0]::whereIn('status', ['pending', 'inactive']);
                        
                        if (isset($modelData[4])) {
                            $query->where('type', $modelData[4]);
                        }

                        $pendingItems = $query->get();

                        foreach ($pendingItems as $item) {
                            $displayName = $item->{$modelData[1]} ?? 'Untitled';
                            if ($modelData[0] === Banner::class && isset($modelData[4])) {
                                $displayName = ucfirst($modelData[4]) . ' Banner';
                            }

                            $approvalNotifications->push([
                                'name' => \Illuminate\Support\Str::limit($displayName, 40),
                                'section' => $modelData[2],
                                'display_date' => $item->updated_at->format('d M Y, h:i A'),
                                'route' => route($modelData[3] . '.approve'),
                                'submission_type' => $item->updated_at > $item->created_at ? 'Recorrect Approval' : 'New Approval',
                            ]);
                        }

                        $deleteQuery = $modelData[0]::where('status', 'delete_requested');
                        if (isset($modelData[4])) {
                            $deleteQuery->where('type', $modelData[4]);
                        }
                        $deleteItems = $deleteQuery->get();

                        foreach ($deleteItems as $item) {
                            $displayName = $item->{$modelData[1]} ?? 'Untitled';
                            if ($modelData[0] === Banner::class && isset($modelData[4])) {
                                $displayName = ucfirst($modelData[4]) . ' Banner';
                            }

                            $deleteNotifications->push([
                                'name' => \Illuminate\Support\Str::limit($displayName, 40),
                                'section' => $modelData[2],
                                'display_date' => $item->updated_at->format('d M Y, h:i A'),
                                'route' => route($modelData[3] . '.approve') . '?tab=delete_requested',
                                'reason' => $item->delete_reason ?? 'No reason provided',
                            ]);
                        }
                    } catch (\Exception $e) {
                        continue;
                    }
                }
                $view->with([
                    'approvalNotifications' => $approvalNotifications->sortByDesc('display_date'),
                    'deleteNotifications' => $deleteNotifications->sortByDesc('display_date')
                ]);
            }

            if ($user->role == 'curriculum_admin') {
                $approvedToday = collect();
                $disapprovedList = collect();

                foreach ($models as $modelData) {
                    try {
                        $sectionName = $modelData[2];

                        $query = $modelData[0]::where('status', 'approved')->whereDate('updated_at', $today);
                        if (isset($modelData[4])) {
                            $query->where('type', $modelData[4]);
                        }
                        $todayCount = $query->count();

                        if ($todayCount > 0) {
                            $items = $query->get();
                            foreach ($items as $item) {
                                $displayName = $item->{$modelData[1]} ?? 'Untitled';
                                if ($modelData[0] === Banner::class && isset($modelData[4])) {
                                    $displayName = ucfirst($modelData[4]) . ' Banner';
                                }

                                $approvedToday->push([
                                    'name' => \Illuminate\Support\Str::limit($displayName, 40),
                                    'section' => $sectionName,
                                    'display_date' => $item->updated_at->format('h:i A'),
                                    'route' => route($modelData[3] . '.index'),
                                ]);
                            }
                        }

                        $disapprovedQuery = $modelData[0]::where('status', 'disapproved');
                        if (isset($modelData[4])) {
                            $disapprovedQuery->where('type', $modelData[4]);
                        }
                        $disapprovedItems = $disapprovedQuery->get();

                        foreach ($disapprovedItems as $item) {
                            $displayName = $item->{$modelData[1]} ?? 'Untitled';
                            if ($modelData[0] === Banner::class && isset($modelData[4])) {
                                    $displayName = ucfirst($modelData[4]) . ' Banner';
                            }

                            $disapprovedList->push([
                                'name' => \Illuminate\Support\Str::limit($displayName, 40),
                                'section' => $sectionName,
                                'display_date' => $item->updated_at->format('d M Y'),
                                'route' => route($modelData[3] . '.edit', $item->id),
                                'reason' => $item->reason ?? 'Correction required',
                            ]);
                        }
                    } catch (\Exception $e) {
                        continue;
                    }
                }

                $view->with([
                    'currApproved' => $approvedToday->sortByDesc('display_date'),
                    'currDisapproved' => $disapprovedList->sortByDesc('display_date')
                ]);
            }
            if ($user->role == 'hod') {
                $hodApprovalNotifications = collect();
                $hodDeleteNotifications = collect();

                $hodModels = [
                    ['key' => 'Books', 'model' => Book::class, 'field' => 'book_name', 'route' => 'uploadBooks.approve'],
                    ['key' => 'Our Stages', 'model' => StageContent::class, 'field' => 'heading_ta', 'route' => 'uploadStageContents.approve'],
                    ['key' => 'Samacheer', 'model' => SamacheerMaterial::class, 'field' => 'heading_ta', 'route' => 'uploadSamacheer.approve'],
                    ['key' => 'Seal of Biliteracy', 'model' => SoblMaterial::class, 'field' => 'heading_ta', 'route' => 'uploadSobl.approve'],
                    ['key' => 'Quizzes', 'model' => Quiz::class, 'field' => 'quiz_title', 'route' => 'uploadQuiz.approve'],
                ];

                foreach ($hodModels as $data) {
                    try {
                        $pendingItems = $data['model']::whereIn('status', ['pending', 'updated_pending'])->get();
                        foreach ($pendingItems as $item) {
                            $hodApprovalNotifications->push([
                                'name' => \Illuminate\Support\Str::limit($item->{$data['field']} ?? 'Untitled', 40),
                                'section' => $data['key'],
                                'display_date' => $item->updated_at->format('d M, h:i A'),
                                'route' => route($data['route']),
                                'submission_type' => $item->status == 'updated_pending' ? 'Recorrect Approval' : 'New Approval',
                            ]);
                        }

                        $deleteItems = $data['model']::where('status', 'delete_requested')->get();
                        foreach ($deleteItems as $item) {
                            $hodDeleteNotifications->push([
                                'name' => \Illuminate\Support\Str::limit($item->{$data['field']} ?? 'Untitled', 40),
                                'section' => $data['key'],
                                'display_date' => $item->updated_at->format('d M, h:i A'),
                                'route' => route($data['route']) . '?tab=delete_requested',
                                'reason' => $item->delete_reason ?? 'No reason provided',
                            ]);
                        }
                    } catch (\Exception $e) {
                        continue;
                    }
                }

                $view->with([
                    'hodApprovalNotifications' => $hodApprovalNotifications->sortByDesc('display_date'),
                    'hodDeleteNotifications' => $hodDeleteNotifications->sortByDesc('display_date')
                ]);
            }
        });

        View::composer('*', function ($view) {
            $schoolDtl = SchoolDtl::first();
            $view->with('schoolDtl', $schoolDtl);
        });

        View::composer('*', function ($view) {
            $schoolDtl = SchoolDtl::first();
            $mainMenusFromDb = Mainmenu::where('status', 'approved')
                ->with(['submenus' => function ($query) {
                    $query->where('status', 'approved');
                }])->get();

            $navigationMenu = [];
            foreach ($mainMenusFromDb as $main) {
                $mainLink = '#';
                if ($main->name == 'தமிழ் முகப்பு' || $main->name == 'Home') $mainLink = url('/');
                elseif ($main->name == 'கற்றல் நிலைகள்' || $main->name == 'Stages') $mainLink = route('stages');

                $formattedSubmenus = [];
                if ($main->submenus) {
                    foreach ($main->submenus as $sub) {
                        $subLink = $sub->our_stages == 'yes' ? route('stage-syllabuses', ['id' => $sub->id]) : match ($sub->name) {
                            'வகுப்பை பற்றி' => route('about-class'),
                            'கல்விக்கழக நிகழ்வுகள்' => route('events'),
                            'புதிதாக இணைய' => route('student.register'),
                            'வழிமுறைகள்' => route('instructions'),
                            'பாராட்டுப் புள்ளிகள்' => route('wishes-points'),
                            'கட்டண விபரங்கள்' => route('fee-details'),
                            'மொபைல் செயலி' => route('mobile-app'),
                            'ஆசிரியர்களைப் பற்றி' => route('teachers'),
                            'நற்சான்றுகள்' => route('our-testimonials'),
                            'தொடர்பு கொள்ள' => route('contacts'),
                            default => '#',
                        };
                        $formattedSubmenus[] = ['title' => $sub->name, 'link' => $subLink, 'icon' => asset($sub->image)];
                    }
                }
                $navigationMenu[] = ['title' => $main->name, 'link' => $mainLink, 'icon' => asset($main->image), 'submenu' => $formattedSubmenus];
            }
            $view->with('schoolDtl', $schoolDtl)->with('navigationMenu', $navigationMenu);
        });
    }
}