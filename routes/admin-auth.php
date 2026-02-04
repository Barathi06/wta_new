<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\QuizController;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\ProfileController;
use App\Http\Controllers\Admin\Fees\FeeController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\PageTitleController;
use App\Http\Controllers\Admin\SchoolDtlController;
use App\Http\Controllers\Admin\Auth\LoginController;
use App\Http\Controllers\Api\SyllabusDataController;
use App\Http\Controllers\Admin\Fees\FeeMailController;
use App\Http\Controllers\Admin\SiteMenu\EventController;
use App\Http\Controllers\Admin\SiteMenu\BannerController;
use App\Http\Controllers\Admin\Student\StudentController;
use App\Http\Controllers\Admin\SiteMenu\SubmenuController;
use App\Http\Controllers\Admin\Homework\HomeworkController;
use App\Http\Controllers\Admin\SiteMenu\MainmenuController;
use App\Http\Controllers\Admin\Fees\FeesStructureController;
use App\Http\Controllers\Admin\Fees\UpdateFeeMailController;
use App\Http\Controllers\Admin\Auth\RegisteredUserController;
use App\Http\Controllers\Admin\Quiz\QuizAssignmentController;
use App\Http\Controllers\Admin\ClassEntry\TimetableController;
use App\Http\Controllers\Admin\SiteMenu\LibrarytypeController;
use App\Http\Controllers\Admin\SiteMenu\StarContentController;
use App\Http\Controllers\Admin\SiteMenu\TestimonialController;
use App\Http\Controllers\Admin\UploadMaterials\BookController;
use App\Http\Controllers\Admin\SiteMenu\BookCategoryController;
use App\Http\Controllers\Admin\SiteMenu\LibraryBannerController;
use App\Http\Controllers\Admin\SiteMenu\LiveclassPhotoController;
use App\Http\Controllers\Admin\SiteMenu\ProcedureContentController;
use App\Http\Controllers\Admin\LearningCategory\SoblStageController;
use App\Http\Controllers\Admin\LearningCategory\OurSyllabusController;
use App\Http\Controllers\Admin\UploadMaterials\SoblMaterialController;
use App\Http\Controllers\Admin\UploadMaterials\StageContentController;
use App\Http\Controllers\Admin\ClassEntry\SyllabusAssignmentController;
use App\Http\Controllers\Admin\LearningCategory\SoblSyllabusController;
use App\Http\Controllers\Admin\LearningCategory\SamacheerClassController;
use App\Http\Controllers\Admin\LearningCategory\SamacheerSubjectController;
use App\Http\Controllers\Admin\UploadMaterials\SamacheerMaterialController;
use App\Http\Controllers\Admin\LearningCategory\SamacheerSyllabusController;

Route::prefix('admin')->middleware('guest:admin')->group(function () {
    Route::get('register', [RegisteredUserController::class, 'create'])
        ->name('admin.register');

    Route::post('register', [RegisteredUserController::class, 'store']);

    Route::get('login', [LoginController::class, 'create'])
        ->name('admin.login');
    Route::post('login', [LoginController::class, 'store']);
});

Route::middleware('auth:admin')->prefix('admin')->group(function () {

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('admin.dashboard');
    Route::get('/profile', [ProfileController::class, 'index'])->name('admin.profile');
    Route::put('/{user}/update-password', [ProfileController::class, 'updatePassword'])->name('admin.update-password');
    Route::put('/update-image/{user}', [ProfileController::class, 'updateImage'])->name('admin.update-image');

    Route::get('/samacheer_subjects/getSubjects/{class_name}', [SamacheerSubjectController::class, 'getSubjects'])->name('samacheer_subjects.getSubjects');
    Route::get('/samacheer_syllabuses/getSyllabuses/{class_name}/{subject_name}', [SamacheerSyllabusController::class, 'getSyllabuses'])->name('samacheer_syllabuses.getSyllabuses');

    Route::get('/our_syllabuses/getSyllabuses/{stage_name}', [OurSyllabusController::class, 'getSyllabuses'])->name('our_syllabuses.getSyllabuses');
    Route::get('/sobl_syllabuses/getSyllabuses/{stage_name}', [SoblSyllabusController::class, 'getSyllabuses'])->name('sobl_syllabuses.getSyllabuses');


    Route::middleware(['auth:admin', 'role:site_admin'])->group(function () {

        Route::prefix('/pagetitles')->name('pagetitles.')->group(function () {
            Route::get('/approve', [PageTitleController::class, 'approve'])->name('approve');
            Route::post('/approve/filter', [PageTitleController::class, 'applyFilters'])->name('applyFilters');
            Route::post('/updateStatus/{pagetitle}', [PageTitleController::class, 'updateStatus'])->name('updateStatus');
            Route::delete('/{pagetitle}', [PageTitleController::class, 'destroy'])->name('destroy');
            Route::post('/approve/bulkStatus', [PageTitleController::class, 'bulkUpdateStatus'])->name('bulkUpdateStatus');
        });

        Route::prefix('/mainmenus')->name('mainmenus.')->group(function () {
            Route::get('/approve', [MainmenuController::class, 'approve'])->name('approve');
            Route::post('/approve/filter', [MainmenuController::class, 'applyFilters'])->name('applyFilters');
            Route::post('/updateStatus/{mainmenu}', [MainmenuController::class, 'updateStatus'])->name('updateStatus');
            Route::delete('/{mainmenu}', [MainmenuController::class, 'destroy'])->name('destroy');
            Route::post('/approve/bulkStatus', [MainmenuController::class, 'bulkUpdateStatus'])->name('bulkUpdateStatus');
        });

        Route::prefix('/submenus')->name('submenus.')->group(function () {
            Route::get('/approve', [SubmenuController::class, 'approve'])->name('approve');
            Route::post('/approve/filter', [SubmenuController::class, 'applyFilters'])->name('applyFilters');
            Route::post('/updateStatus/{submenu}', [SubmenuController::class, 'updateStatus'])->name('updateStatus');
            Route::delete('/{submenu}', [SubmenuController::class, 'destroy'])->name('destroy');
            Route::post('/approve/bulkStatus', [SubmenuController::class, 'bulkUpdateStatus'])->name('bulkUpdateStatus');
        });

        Route::prefix('/banners')->name('banners.')->group(function () {
            Route::get('/approve', [BannerController::class, 'approve'])->name('approve');
            Route::post('/approve/filter', [BannerController::class, 'applyFilters'])->name('applyFilters');
            Route::post('/updateStatus/{banner}', [BannerController::class, 'updateStatus'])->name('updateStatus');
            Route::delete('/{banner}', [BannerController::class, 'destroy'])->name('destroy');
            Route::post('/approve/bulkStatus', [BannerController::class, 'bulkUpdateStatus'])->name('bulkUpdateStatus');
        });

        Route::prefix('/liveclassPhotos')->name('liveclassPhotos.')->group(function () {
            Route::get('/approve', [LiveclassPhotoController::class, 'approve'])->name('approve');
            Route::post('/approve/filter', [LiveclassPhotoController::class, 'applyFilters'])->name('applyFilters');
            Route::post('/updateStatus/{liveclassPhoto}', [LiveclassPhotoController::class, 'updateStatus'])->name('updateStatus');
            Route::delete('/{liveclassPhoto}', [LiveclassPhotoController::class, 'destroy'])->name('destroy');
            Route::post('/approve/bulkStatus', [LiveclassPhotoController::class, 'bulkUpdateStatus'])->name('bulkUpdateStatus');
        });

        Route::prefix('/events')->name('events.')->group(function () {
            Route::get('/approve', [EventController::class, 'approve'])->name('approve');
            Route::post('/approve/filter', [EventController::class, 'applyFilters'])->name('applyFilters');
            Route::post('/updateStatus/{event}', [EventController::class, 'updateStatus'])->name('updateStatus');
            Route::delete('/{event}', [EventController::class, 'destroy'])->name('destroy');
            Route::post('/approve/bulkStatus', [EventController::class, 'bulkUpdateStatus'])->name('bulkUpdateStatus');
        });

        Route::prefix('/procedureContents')->name('procedureContents.')->group(function () {
            Route::get('/approve', [ProcedureContentController::class, 'approve'])->name('approve');
            Route::post('/approve/filter', [ProcedureContentController::class, 'applyFilters'])->name('applyFilters');
            Route::post('/updateStatus/{procedureContent}', [ProcedureContentController::class, 'updateStatus'])->name('updateStatus');
            Route::delete('/{procedureContent}', [ProcedureContentController::class, 'destroy'])->name('destroy');
            Route::post('/approve/bulkStatus', [ProcedureContentController::class, 'bulkUpdateStatus'])->name('bulkUpdateStatus');
        });

        Route::prefix('/testimonials')->name('testimonials.')->group(function () {
            Route::get('/approve', [TestimonialController::class, 'approve'])->name('approve');
            Route::post('/approve/filter', [TestimonialController::class, 'applyFilters'])->name('applyFilters');
            Route::post('/updateStatus/{testimonial}', [TestimonialController::class, 'updateStatus'])->name('updateStatus');
            Route::delete('/{testimonial}', [TestimonialController::class, 'destroy'])->name('destroy');
            Route::post('/approve/bulkStatus', [TestimonialController::class, 'bulkUpdateStatus'])->name('bulkUpdateStatus');
        });

        Route::prefix('/librarytypes')->name('librarytypes.')->group(function () {
            Route::get('/approve', [LibrarytypeController::class, 'approve'])->name('approve');
            Route::post('/approve/filter', [LibrarytypeController::class, 'applyFilters'])->name('applyFilters');
            Route::post('/updateStatus/{librarytype}', [LibrarytypeController::class, 'updateStatus'])->name('updateStatus');
            Route::delete('/{librarytype}', [LibrarytypeController::class, 'destroy'])->name('destroy');
            Route::post('/approve/bulkStatus', [LibrarytypeController::class, 'bulkUpdateStatus'])->name('bulkUpdateStatus');
        });

        Route::prefix('/librarybanners')->name('librarybanners.')->group(function () {
            Route::get('/approve', [LibraryBannerController::class, 'approve'])->name('approve');
            Route::post('/approve/filter', [LibraryBannerController::class, 'applyFilters'])->name('applyFilters');
            Route::post('/updateStatus/{librarybanner}', [LibraryBannerController::class, 'updateStatus'])->name('updateStatus');
            Route::delete('/{librarybanner}', [LibraryBannerController::class, 'destroy'])->name('destroy');
            Route::post('/approve/bulkStatus', [LibraryBannerController::class, 'bulkUpdateStatus'])->name('bulkUpdateStatus');
        });

        Route::prefix('/bookcategories')->name('bookcategories.')->group(function () {
            Route::get('/approve', [BookCategoryController::class, 'approve'])->name('approve');
            Route::post('/approve/filter', [BookCategoryController::class, 'applyFilters'])->name('applyFilters');
            Route::post('/updateStatus/{bookcategory}', [BookCategoryController::class, 'updateStatus'])->name('updateStatus');
            Route::delete('/{bookcategory}', [BookCategoryController::class, 'destroy'])->name('destroy');
            Route::post('/approve/bulkStatus', [BookCategoryController::class, 'bulkUpdateStatus'])->name('bulkUpdateStatus');
        });

        Route::prefix('/starcontents')->name('starcontents.')->group(function () {
            Route::get('/approve', [StarContentController::class, 'approve'])->name('approve');
            Route::post('/approve/filter', [StarContentController::class, 'applyFilters'])->name('applyFilters');
            Route::post('/updateStatus/{starcontent}', [StarContentController::class, 'updateStatus'])->name('updateStatus');
            Route::delete('/{starcontent}', [StarContentController::class, 'destroy'])->name('destroy');
            Route::post('/approve/bulkStatus', [StarContentController::class, 'bulkUpdateStatus'])->name('bulkUpdateStatus');
        });

        Route::prefix('/our_syllabuses')->name('our_syllabuses.')->group(function () {
            Route::get('/approve', [OurSyllabusController::class, 'approve'])->name('approve');
            Route::post('/approve/filter', [OurSyllabusController::class, 'applyFilters'])->name('applyFilters');
            Route::post('/updateStatus/{ourSyllabus}', [OurSyllabusController::class, 'updateStatus'])->name('updateStatus');
            Route::delete('/{ourSyllabus}', [OurSyllabusController::class, 'destroy'])->name('destroy');
            Route::post('/approve/bulkStatus', [OurSyllabusController::class, 'bulkUpdateStatus'])->name('bulkUpdateStatus');
        });

        Route::prefix('/samacheer_classes')->name('samacheer_classes.')->group(function () {
            Route::get('/approve', [SamacheerClassController::class, 'approve'])->name('approve');
            Route::post('/approve/filter', [SamacheerClassController::class, 'applyFilters'])->name('applyFilters');
            Route::post('/updateStatus/{samacheer_class}', [SamacheerClassController::class, 'updateStatus'])->name('updateStatus');
            Route::delete('/{samacheer_class}', [SamacheerClassController::class, 'destroy'])->name('destroy');
            Route::post('/approve/bulkStatus', [SamacheerClassController::class, 'bulkUpdateStatus'])->name('bulkUpdateStatus');
        });

        Route::prefix('/samacheer_subjects')->name('samacheer_subjects.')->group(function () {
            Route::get('/approve', [SamacheerSubjectController::class, 'approve'])->name('approve');
            Route::post('/approve/filter', [SamacheerSubjectController::class, 'applyFilters'])->name('applyFilters');
            Route::post('/updateStatus/{samacheer_subject}', [SamacheerSubjectController::class, 'updateStatus'])->name('updateStatus');
            Route::delete('/{samacheer_subject}', [SamacheerSubjectController::class, 'destroy'])->name('destroy');
            Route::post('/approve/bulkStatus', [SamacheerSubjectController::class, 'bulkUpdateStatus'])->name('bulkUpdateStatus');
        });

        Route::prefix('/samacheer_syllabuses')->name('samacheer_syllabuses.')->group(function () {
            Route::get('/approve', [SamacheerSyllabusController::class, 'approve'])->name('approve');
            Route::post('/approve/filter', [SamacheerSyllabusController::class, 'applyFilters'])->name('applyFilters');
            Route::post('/updateStatus/{samacheer_syllabus}', [SamacheerSyllabusController::class, 'updateStatus'])->name('updateStatus');
            Route::delete('/{samacheer_syllabus}', [SamacheerSyllabusController::class, 'destroy'])->name('destroy');
            Route::post('/approve/bulkStatus', [SamacheerSyllabusController::class, 'bulkUpdateStatus'])->name('bulkUpdateStatus');
        });

        Route::prefix('/sobl_stages')->name('sobl_stages.')->group(function () {
            Route::get('/approve', [SoblStageController::class, 'approve'])->name('approve');
            Route::post('/approve/filter', [SoblStageController::class, 'applyFilters'])->name('applyFilters');
            Route::post('/updateStatus/{sobl_stage}', [SoblStageController::class, 'updateStatus'])->name('updateStatus');
            Route::delete('/{sobl_stage}', [SoblStageController::class, 'destroy'])->name('destroy');
            Route::post('/approve/bulkStatus', [SoblStageController::class, 'bulkUpdateStatus'])->name('bulkUpdateStatus');
        });

        Route::prefix('/sobl_syllabuses')->name('sobl_syllabuses.')->group(function () {
            Route::get('/approve', [SoblSyllabusController::class, 'approve'])->name('approve');
            Route::post('/approve/filter', [SoblSyllabusController::class, 'applyFilters'])->name('applyFilters');
            Route::post('/updateStatus/{sobl_syllabus}', [SoblSyllabusController::class, 'updateStatus'])->name('updateStatus');
            Route::delete('/{sobl_syllabus}', [SoblSyllabusController::class, 'destroy'])->name('destroy');
            Route::post('/approve/bulkStatus', [SoblSyllabusController::class, 'bulkUpdateStatus'])->name('bulkUpdateStatus');
        });


        Route::post('/users/updateStatus', [AdminController::class, 'updateStatus'])->name('users.updateStatus');
        Route::post('/schools/updateStatus', [SchoolDtlController::class, 'updateStatus'])->name('schools.updateStatus');

        Route::resource('pagetitles', PageTitleController::class)->only(['destroy']);
        Route::resource('mainmenus', MainmenuController::class)->only(['destroy']);
        Route::resource('submenus', SubmenuController::class)->only(['destroy']);
        Route::resource('banners', BannerController::class)->only(['destroy']);
        Route::resource('liveclassPhotos', LiveclassPhotoController::class)->only(['destroy']);
        Route::resource('events', EventController::class)->only(['destroy']);
        Route::resource('librarytypes', LibrarytypeController::class)->only(['destroy']);
        Route::resource('bookcategories', BookCategoryController::class)->only(['destroy']);
        Route::resource('librarybanners', LibraryBannerController::class)->only(['destroy']);
        Route::resource('testimonials', TestimonialController::class)->only(['destroy']);
        Route::resource('procedureContents', ProcedureContentController::class)->only(['destroy']);
        Route::resource('our_syllabuses', OurSyllabusController::class)->only(['destroy']);
        Route::resource('samacheer_classes', SamacheerClassController::class)->only(['destroy']);
        Route::resource('samacheer_subjects', SamacheerSubjectController::class)->only(['destroy']);
        Route::resource('samacheer_syllabuses', SamacheerSyllabusController::class)->only(['destroy']);
        Route::resource('sobl_stages', SoblStageController::class)->only(['destroy']);
        Route::resource('sobl_syllabuses', SoblSyllabusController::class)->only(['destroy']);
        Route::resource('starcontents', StarContentController::class)->only(['destroy']);
        Route::resource('users', AdminController::class);
        Route::resource('schools', SchoolDtlController::class);
        Route::post('/user/filter', [AdminController::class, 'filter'])->name('users.filter');
        Route::post('/school/filter', [SchoolDtlController::class, 'filter'])->name('schools.filter');
    });

    Route::middleware(['auth:admin', 'role:curriculum_admin'])->group(function () {

        Route::resource('pagetitles', PageTitleController::class)->except(['destroy']);
        Route::resource('mainmenus', MainmenuController::class)->except(['destroy']);
        Route::resource('submenus', SubmenuController::class)->except(['destroy']);
        Route::resource('banners', BannerController::class)->except(['destroy']);
        Route::resource('liveclassPhotos', LiveclassPhotoController::class)->except(['destroy']);
        Route::resource('events', EventController::class)->except(['destroy']);
        Route::resource('librarytypes', LibrarytypeController::class)->except(['destroy']);
        Route::resource('bookcategories', BookCategoryController::class)->except(['destroy']);
        Route::resource('librarybanners', LibraryBannerController::class)->except(['destroy']);
        Route::resource('testimonials', TestimonialController::class)->except(['destroy']);
        Route::resource('procedureContents', ProcedureContentController::class)->except(['destroy']);
        Route::resource('our_syllabuses', OurSyllabusController::class)->except(['destroy']);
        Route::resource('samacheer_classes', SamacheerClassController::class)->except(['destroy']);
        Route::resource('samacheer_subjects', SamacheerSubjectController::class)->except(['destroy']);
        Route::resource('samacheer_syllabuses', SamacheerSyllabusController::class)->except(['destroy']);
        Route::resource('sobl_stages', SoblStageController::class)->except(['destroy']);
        Route::resource('sobl_syllabuses', SoblSyllabusController::class)->except(['destroy']);
        Route::resource('starcontents', StarContentController::class)->except(['destroy']);

        // Filter Post Routes
        Route::post('/pagetitles/filter', [PageTitleController::class, 'filter'])->name('pagetitles.filter');
        Route::post('/mainmenus/filter', [MainmenuController::class, 'filter'])->name('mainmenus.filter');
        Route::post('/submenus/filter', [SubmenuController::class, 'filter'])->name('submenus.filter');
        Route::post('/banners/filter', [BannerController::class, 'filter'])->name('banners.filter');
        Route::post('/liveclassPhotos/filter', [LiveclassPhotoController::class, 'filter'])->name('liveclassPhotos.filter');
        Route::post('/events/filter', [EventController::class, 'filter'])->name('events.filter');
        Route::post('/librarytypes/filter', [LibrarytypeController::class, 'filter'])->name('librarytypes.filter');
        Route::post('/bookcategories/filter', [BookCategoryController::class, 'filter'])->name('bookcategories.filter');
        Route::post('/librarybanners/filter', [LibraryBannerController::class, 'filter'])->name('librarybanners.filter');
        Route::post('/testimonials/filter', [TestimonialController::class, 'filter'])->name('testimonials.filter');
        Route::post('/procedureContents/filter', [ProcedureContentController::class, 'filter'])->name('procedureContents.filter');
        Route::post('/our_syllabuses/filter', [OurSyllabusController::class, 'filter'])->name('our_syllabuses.filter');
        Route::post('/samacheer_classes/filter', [SamacheerClassController::class, 'filter'])->name('samacheer_classes.filter');
        Route::post('/samacheer_subjects/filter', [SamacheerSubjectController::class, 'filter'])->name('samacheer_subjects.filter');
        Route::post('/samacheer_syllabuses/filter', [SamacheerSyllabusController::class, 'filter'])->name('samacheer_syllabuses.filter');
        Route::post('/sobl_stages/filter', [SoblStageController::class, 'filter'])->name('sobl_stages.filter');
        Route::post('/sobl_syllabuses/filter', [SoblSyllabusController::class, 'filter'])->name('sobl_syllabuses.filter');
        Route::post('/starcontents/filter', [StarContentController::class, 'filter'])->name('starcontents.filter');

        Route::get('pagetitles-reorder', [PageTitleController::class, 'reorder'])->name('pagetitles.reorder');
        Route::post('pagetitles-save-order', [PageTitleController::class, 'saveOrder'])->name('pagetitles.save-order');
        Route::post('pagetitles/{pagetitle}/request-delete', [PageTitleController::class, 'requestDelete'])->name('pagetitles.request-delete');

        Route::get('/main-menus/reorder', [MainmenuController::class, 'reorder'])->name('mainmenus.reorder');
        Route::post('/main-menus/save-order', [MainmenuController::class, 'saveOrder'])->name('mainmenus.save-order');
        Route::post('/main-menus/{mainmenu}/request-delete', [MainmenuController::class, 'requestDelete'])->name('mainmenus.request-delete');

        Route::get('sub-menus/reorder', [SubmenuController::class, 'reorder'])->name('submenus.reorder');
        Route::post('sub-menus/save-order', [SubmenuController::class, 'saveOrder'])->name('submenus.save-order');
        Route::post('sub-menus/{submenu}/request-delete', [SubmenuController::class, 'requestDelete'])->name('submenus.request-delete');

        Route::get('banners-reorder', [BannerController::class, 'reorder'])->name('banners.reorder');
        Route::post('banners-save-order', [BannerController::class, 'saveOrder'])->name('banners.save-order');
        Route::post('banners/{banner}/request-delete', [BannerController::class, 'requestDelete'])->name('banners.request-delete');

        Route::get('liveclassPhotos-reorder', [LiveclassPhotoController::class, 'reorder'])->name('liveclassPhotos.reorder');
        Route::post('liveclassPhotos-save-order', [LiveclassPhotoController::class, 'saveOrder'])->name('liveclassPhotos.save-order');
        Route::post('liveclassPhotos/{liveclassPhoto}/request-delete', [LiveclassPhotoController::class, 'requestDelete'])->name('liveclassPhotos.request-delete');

        Route::get('events-reorder', [EventController::class, 'reorder'])->name('events.reorder');
        Route::post('events-save-order', [EventController::class, 'saveOrder'])->name('events.save-order');
        Route::post('events/{event}/request-delete', [EventController::class, 'requestDelete'])->name('events.request-delete');

        Route::get('procedureContents-reorder', [ProcedureContentController::class, 'reorder'])->name('procedureContents.reorder');
        Route::post('procedureContents-save-order', [ProcedureContentController::class, 'saveOrder'])->name('procedureContents.save-order');
        Route::post('procedureContents/{procedureContent}/request-delete', [ProcedureContentController::class, 'requestDelete'])->name('procedureContents.request-delete');

        Route::get('testimonials-reorder', [TestimonialController::class, 'reorder'])->name('testimonials.reorder');
        Route::post('testimonials-save-order', [TestimonialController::class, 'saveOrder'])->name('testimonials.save-order');
        Route::post('testimonials/{testimonial}/request-delete', [TestimonialController::class, 'requestDelete'])->name('testimonials.request-delete');

        Route::get('librarytypes-reorder', [LibrarytypeController::class, 'reorder'])->name('librarytypes.reorder');
        Route::post('librarytypes-save-order', [LibrarytypeController::class, 'saveOrder'])->name('librarytypes.save-order');
        Route::post('librarytypes/{librarytype}/request-delete', [LibrarytypeController::class, 'requestDelete'])->name('librarytypes.request-delete');

        Route::get('librarybanners-reorder', [LibraryBannerController::class, 'reorder'])->name('librarybanners.reorder');
        Route::post('librarybanners-save-order', [LibraryBannerController::class, 'saveOrder'])->name('librarybanners.save-order');
        Route::post('librarybanners/{librarybanner}/request-delete', [LibraryBannerController::class, 'requestDelete'])->name('librarybanners.request-delete');

        Route::get('bookcategories-reorder', [BookCategoryController::class, 'reorder'])->name('bookcategories.reorder');
        Route::post('bookcategories-save-order', [BookCategoryController::class, 'saveOrder'])->name('bookcategories.save-order');
        Route::post('bookcategories/{bookcategory}/request-delete', [BookCategoryController::class, 'requestDelete'])->name('bookcategories.request-delete');

        Route::get('starcontents-reorder', [StarContentController::class, 'reorder'])->name('starcontents.reorder');
        Route::post('starcontents-save-order', [StarContentController::class, 'saveOrder'])->name('starcontents.save-order');
        Route::post('starcontents/{id}/request-delete', [StarContentController::class, 'requestDelete'])->name('starcontents.request-delete');

        Route::get('our_syllabuses-reorder', [OurSyllabusController::class, 'reorder'])->name('our_syllabuses.reorder');
        Route::post('our_syllabuses-save-order', [OurSyllabusController::class, 'saveOrder'])->name('our_syllabuses.save-order');
        Route::post('our_syllabuses/{ourSyllabus}/request-delete', [OurSyllabusController::class, 'requestDelete'])->name('our_syllabuses.request-delete');

        Route::get('samacheer_classes-reorder', [SamacheerClassController::class, 'reorder'])->name('samacheer_classes.reorder');
        Route::post('samacheer_classes-save-order', [SamacheerClassController::class, 'saveOrder'])->name('samacheer_classes.save-order');
        Route::post('samacheer_classes/{samacheerClass}/request-delete', [SamacheerClassController::class, 'requestDelete'])->name('samacheer_classes.request-delete');

        Route::get('samacheer_subjects-reorder', [SamacheerSubjectController::class, 'reorder'])->name('samacheer_subjects.reorder');
        Route::post('samacheer_subjects-save-order', [SamacheerSubjectController::class, 'saveOrder'])->name('samacheer_subjects.save-order');
        Route::post('samacheer_subjects/{samacheerSubject}/request-delete', [SamacheerSubjectController::class, 'requestDelete'])->name('samacheer_subjects.request-delete');

        Route::get('samacheer_syllabuses-reorder', [SamacheerSyllabusController::class, 'reorder'])->name('samacheer_syllabuses.reorder');
        Route::post('samacheer_syllabuses-save-order', [SamacheerSyllabusController::class, 'saveOrder'])->name('samacheer_syllabuses.save-order');
        Route::post('samacheer_syllabuses/{samacheerSyllabus}/request-delete', [SamacheerSyllabusController::class, 'requestDelete'])->name('samacheer_syllabuses.request-delete');

        Route::get('sobl_stages-reorder', [SoblStageController::class, 'reorder'])->name('sobl_stages.reorder');
        Route::post('sobl_stages-save-order', [SoblStageController::class, 'saveOrder'])->name('sobl_stages.save-order');
        Route::post('sobl_stages/{soblStage}/request-delete', [SoblStageController::class, 'requestDelete'])->name('sobl_stages.request-delete');

        Route::get('sobl-syllabuses-reorder', [SoblSyllabusController::class, 'reorder'])->name('sobl_syllabuses.reorder');
        Route::post('sobl-syllabuses-save-order', [SoblSyllabusController::class, 'saveOrder'])->name('sobl_syllabuses.save-order');
        Route::post('sobl_syllabuses/{soblSyllabus}/request-delete', [SoblSyllabusController::class, 'requestDelete'])->name('sobl_syllabuses.request-delete');
    });

    Route::middleware(['auth:admin', 'role:principal'])->group(function () {

        Route::prefix('students')->group(function () {
            Route::resource('students', StudentController::class);
            Route::get('/registered', [StudentController::class, 'registered'])->name('students.registered');
            Route::post('/registered-filter', [StudentController::class, 'RegisteredFilter'])->name('students.registered-filter');
            Route::post('/students/schedule-trial', [StudentController::class, 'scheduleTrial'])->name('students.scheduleTrial');
            Route::post('/updateStatus/{student}', [StudentController::class, 'updateStatus'])->name('students.updateStatus');
            Route::get('/activated', [StudentController::class, 'activated'])->name('students.activated');
            Route::post('/activated-filter', [StudentController::class, 'ActivatedFilter'])->name('students.activated-filter');
            Route::post('/get-fee-amount', [StudentController::class, 'getFeeAmount'])->name('get.fee.amount');
            Route::get('/deactivated', [StudentController::class, 'deactivated'])->name('students.deactivated');
            Route::post('/deactivated-filter', [StudentController::class, 'DeactivatedFilter'])->name('students.deactivated-filter');
            Route::post('/{student}/long-leave', [StudentController::class, 'submitLongLeave'])->name('students.submitLongLeave');
            Route::get('/long-leave-list', [StudentController::class, 'longLeaveList'])->name('students.longLeaveList');
            Route::post('/{student}/rejoin', [StudentController::class, 'rejoinStudent'])->name('students.rejoinStudent');
            Route::get('/assign-teacher', [StudentController::class, 'showAssignTeacher'])->name('students.showAssignTeacher');
            Route::post('/assign-teacher', [StudentController::class, 'assignTeacher'])->name('students.assignTeacher');
        });

        Route::prefix('fees')->group(function () {

            Route::resource('fees-structure', FeesStructureController::class);
            Route::post('/fees-structure/filter', [FeesStructureController::class, 'filter'])->name('fees-structure.filter');

            Route::resource('fees-entry', FeeController::class)->except(['show']);
            Route::post('/fees-entry/filter', [FeeController::class, 'filter'])->name('fees-entry.filter');
            Route::get('/get-student-details/{id}', [FeeController::class, 'getStudentDetails'])->name('get.student.details');
            Route::get('/fees-entry/payment-update', [FeeController::class, 'paymentUpdate'])->name('fees-entry.payment-update');
            Route::get('fees-entry/fetch-fee-form/{parent_email}', [FeeController::class, 'fetchFeeForm'])->name('fees-entry.fetch-fee-form');

            Route::put('/fees-entry/payment-save/{fees_entry}', [FeeController::class, 'paymentSave'])->name('fees-entry.payment-save');
            Route::resource('fees-mail', FeeMailController::class)->except(['show']);
            Route::post('/fees-mail/filter', [FeeMailController::class, 'filter'])->name('fees-mail.filter');
            Route::get('/fees-mail/options', [FeeMailController::class, 'options'])->name('fees-mail.options');
            Route::resource('update-fees-mail', UpdateFeeMailController::class)->except(['show']);
            Route::post('/update-fees-mail/filter', [UpdateFeeMailController::class, 'filter'])->name('update-fees-mail.filter');
            Route::get('/fees-mail/preview/{id}', [FeeMailController::class, 'preview'])->name('fees-mail.preview');
            Route::get('/update-fees-mail/preview/{id}', [UpdateFeeMailController::class, 'preview'])->name('update-fees-mail.preview');
            Route::post('/fees-mail/send-mail/{id}', [FeeMailController::class, 'sendMail'])->name('fees-mail.send');
            Route::post('/update-fees-mail/send-mail/{id}', [UpdateFeeMailController::class, 'sendMail'])->name('update-fees-mail.send');
        });
    });

    Route::middleware(['auth:admin', 'role:teacher'])->group(function () {
        Route::prefix('upload-materials')->group(function () {

            Route::resource('books', BookController::class)->except(['show']);
            Route::post('/books/filter', [BookController::class, 'filter'])->name('books.filter');
            Route::post('books/{book}/request-delete', [BookController::class, 'requestDelete'])->name('books.request-delete');
            Route::get('books/reorder', [BookController::class, 'reorder'])->name('books.reorder');
            Route::post('books/save-order', [BookController::class, 'saveOrder'])->name('books.save-order');

            Route::resource('stage-contents', StageContentController::class)->except(['show']);
            Route::post('/stage-contents/filter', [StageContentController::class, 'filter'])->name('stage-contents.filter');
            Route::post('stage-contents/{stageContent}/request-delete', [StageContentController::class, 'requestDelete'])->name('stage-contents.request-delete');
            Route::get('/get-sub-categories/{stage_name}/{syllabus_name}', [StageContentController::class, 'getSubCategories'])->name('stage_contents.getSubCategories');
            Route::get('stage-contents/reorder', [StageContentController::class, 'reorder'])->name('stage-contents.reorder');
            Route::post('stage-contents/save-order', [StageContentController::class, 'saveOrder'])->name('stage-contents.save-order');

            Route::resource('samacheer-materials', SamacheerMaterialController::class)->except(['show']);
            Route::post('/samacheer-materials/filter', [SamacheerMaterialController::class, 'filter'])->name('samacheer-materials.filter');
            Route::post('samacheer-materials/{samacheerMaterial}/request-delete', [SamacheerMaterialController::class, 'requestDelete'])->name('samacheer-materials.request-delete');
            Route::get('/admin/get-samacheer-subcategories/{class_name}/{subject_name}/{syllabus_name}', [SamacheerMaterialController::class, 'getSubCategories'])->name('samacheer-materials.getSubCategories');
            Route::get('samacheer-materials/reorder', [SamacheerMaterialController::class, 'reorder'])->name('samacheer-materials.reorder');
            Route::post('samacheer-materials/save-order', [SamacheerMaterialController::class, 'saveOrder'])->name('samacheer-materials.save-order');


            Route::resource('sobl-materials', SoblMaterialController::class)->except(['show']);
            Route::post('/sobl-materials/filter', [SoblMaterialController::class, 'filter'])->name('sobl-materials.filter');
            Route::post('sobl-materials/{soblMaterial}/request-delete', [SoblMaterialController::class, 'requestDelete'])->name('sobl-materials.request-delete');
            Route::get('/admin/get-sobl-subcategories/{stage_name}/{syllabus_name}', [SoblMaterialController::class, 'getSubCategories'])->name('sobl-materials.getSubCategories');
            Route::get('sobl-materials/reorder', [SoblMaterialController::class, 'reorder'])->name('sobl-materials.reorder');
            Route::post('sobl-materials/save-order', [SoblMaterialController::class, 'saveOrder'])->name('sobl-materials.save-order');
        });

        Route::get('/teacher/student-stats', [DashboardController::class, 'getStudentStats'])->name('teacher.student.stats');

        Route::post('/teacher/syllabus/store', [SyllabusAssignmentController::class, 'store'])->name('teacher.syllabus.store');

        // View Timetable Routes
        Route::get('/upcoming-classes', [TimetableController::class, 'upcomingClasses'])->name('upcomingClasses.view');
        Route::match(['get', 'post'], '/view-timetable', [TimetableController::class, 'index'])->name('timetable.view');
        Route::match(['get', 'post'], '/exam-logs', [TimetableController::class, 'examLogs'])->name('timetable.exam_logs');
        Route::post('/view-timetable/filter', [TimetableController::class, 'filter'])->name('timetable.filter');
        Route::post('/timetable/{id}/send-reminder', [TimetableController::class, 'sendReminder'])->name('timetable.sendReminder');

        Route::get('/timetable/{timetable}/edit', function ($timetable) { /* Edit logic here */
        })->name('timetable.edit');
        Route::delete('/timetable/{timetable}', function ($timetable) { /* Delete logic here */
        })->name('timetable.destroy');

        Route::get('/timetable/{id}/report', [TimetableController::class, 'editReport'])->name('timetable.report.edit');
        Route::post('/timetable/{id}/report', [TimetableController::class, 'updateReport'])->name('timetable.report.update');
        Route::post('/cancellation-reasons/store', [TimetableController::class, 'storeReason'])->name('timetable.reasons.store');
        Route::post('/report/{id}/revert', [TimetableController::class, 'revertReport'])->name('timetable.report.revert');
        Route::get('/timetable/reschedule', [TimetableController::class, 'createReschedule'])->name('timetable.reschedule.create');
        Route::post('/timetable/reschedule', [SyllabusAssignmentController::class, 'storeOrUpdateAssignment'])->name('timetable.reschedule.store');
        Route::get('/timetable/eligible-reschedule-dates/{student_id}', [TimetableController::class, 'getEligibleRescheduleDates'])
            ->name('api.timetable.eligibleRescheduleDates');
        Route::post('/teacher/timetable/store-extra-class', [TimetableController::class, 'storeExtraClass'])->name('timetable.store-extra-class');

        Route::match(['get', 'post'], '/view-homeworks', [HomeworkController::class, 'index'])->name('homeworks.index');
        Route::get('/{homework}/edit', [HomeworkController::class, 'edit'])->name('homeworks.edit');
        Route::put('/{homework}', [HomeworkController::class, 'update'])->name('homeworks.update');
        Route::get('/search-books', [HomeworkController::class, 'searchBooks'])->name('homeworks.searchBooks');
        Route::get('/get-materials/{type}/{syllabusId}', [HomeworkController::class, 'getMaterialsForSyllabus'])->name('homeworks.getMaterialsForSyllabus');
        Route::get('homeworks/{homework}/grade', [HomeworkController::class, 'grade'])->name('homeworks.grade');
        Route::post('homeworks/{homework}/grade', [HomeworkController::class, 'updateGrade'])->name('homeworks.updateGrade');
        Route::post('homeworks/{homework}/revert', [HomeworkController::class, 'revertGrade'])->name('homeworks.revertGrade');

        Route::match(['get', 'post'], '/quiz-assignments', [QuizAssignmentController::class, 'index'])->name('quiz-assignments.index');
        Route::resource('quiz-assignments', QuizAssignmentController::class)->only(['edit', 'update']);
        Route::get('quiz-assignments/get-quizzes/{type}/{id}', [QuizAssignmentController::class, 'getQuizzesForSyllabus'])->name('quiz-assignments.getQuizzesForSyllabus');
        Route::post('quiz-assignments/{id}/revert', [QuizAssignmentController::class, 'revertGrade'])->name('quiz-assignments.revertGrade');
        Route::get('quiz-assignments/{id}/result', [QuizAssignmentController::class, 'showResult'])
            ->name('quiz-assignments.showResult');
        Route::post('quiz-assignments/mark-incomplete', [QuizAssignmentController::class, 'markIncomplete'])->name('quiz-assignments.mark_incomplete');


        Route::post('quizzes/filter', [QuizController::class, 'filter'])->name('quizzes.filter');
        Route::get('quizzes/reset', [QuizController::class, 'resetFilter'])->name('quizzes.resetFilter');
        Route::get('/quizzes/export-template', [QuizController::class, 'exportTemplate'])->name('quizzes.exportTemplate');
        Route::post('/quizzes/import', [QuizController::class, 'import'])->name('quizzes.import');
        Route::resource('quizzes', QuizController::class)->except(['show']);

        Route::post('quizzes/{quiz}/questions', [QuizController::class, 'addQuestion'])->name('quizzes.questions.add');
        Route::post('quizzes/{quiz}/request-delete', [QuizController::class, 'requestDelete'])->name('quizzes.request-delete');
        Route::get('quizzes/reorder', [QuizController::class, 'reorder'])->name('quizzes.reorder');
        Route::post('quizzes/save-order', [QuizController::class, 'saveOrder'])->name('quizzes.save-order');
        Route::get('quizzes/{quiz}/reorder-questions', [QuizController::class, 'reorderQuestions'])->name('quizzes.reorder-questions');
        Route::post('quizzes/save-question-order', [QuizController::class, 'saveQuestionOrder'])->name('quizzes.save-question-order');
    });

    Route::middleware(['auth:admin', 'role:hod'])->group(function () {
        Route::prefix('uploadMaterials')->group(function () {
            Route::prefix('/uploadBooks')->name('uploadBooks.')->group(function () {
                Route::get('/approve', [BookController::class, 'approve'])->name('approve');
                Route::post('/approve/filter', [BookController::class, 'applyFilters'])->name('applyFilters');
                Route::get('/resetFilters', [BookController::class, 'resetFilters'])->name('resetFilters');
                Route::post('/updateStatus/{book}', [BookController::class, 'updateStatus'])->name('updateStatus');
                Route::delete('/{book}', [BookController::class, 'destroy'])->name('destroy');
                Route::post('/approve/bulkStatus', [BookController::class, 'bulkUpdateStatus'])->name('bulkUpdateStatus');
            });

            Route::prefix('/uploadStageContents')->name('uploadStageContents.')->group(function () {
                Route::get('approve', [StageContentController::class, 'approve'])->name('approve');
                Route::post('/approve/filter', [StageContentController::class, 'applyFilters'])->name('applyFilters');

                Route::get('/resetApprovalFilters', [StageContentController::class, 'resetFilters'])->name('resetFilters');
                Route::post('approve/{stageContent}/status', [StageContentController::class, 'updateStatus'])->name('updateStatus');
                Route::delete('approve/{stageContent}', [StageContentController::class, 'destroy'])->name('destroy');
                Route::post('/approve/bulkStatus', [StageContentController::class, 'bulkUpdateStatus'])->name('bulkUpdateStatus');
            });

            Route::prefix('/uploadSamacheer')->middleware(['auth'])->name('uploadSamacheer.')
                ->group(function () {

                    Route::get('/approve', [SamacheerMaterialController::class, 'approve'])->name('approve');

                    Route::post('/approveSamacheer/filter', [SamacheerMaterialController::class, 'applyFilters'])->name('applyFilters');

                    Route::get('/resetFilters', [SamacheerMaterialController::class, 'resetFilters'])->name('resetFilters');

                    Route::post('/approveSamacheer/{samacheerMaterial}/status', [SamacheerMaterialController::class, 'updateStatus'])->name('updateStatus');

                    Route::delete('/approveSamacheer/{samacheerMaterial}', [SamacheerMaterialController::class, 'destroy'])->name('destroy');

                    Route::post('/approveSamacheer/bulk-status', [SamacheerMaterialController::class, 'bulkUpdateStatus'])->name('bulkUpdateStatus');
                });
            Route::prefix('/uploadSobl')->middleware(['auth'])->name('uploadSobl.')->group(function () {

                Route::get('/approve', [SoblMaterialController::class, 'approve'])->name('approve');

                Route::post('/approve/filter', [SoblMaterialController::class, 'applyFilters'])->name('applyFilters');

                Route::get('/resetFilters', [SoblMaterialController::class, 'resetFilters'])->name('resetFilters');

                Route::get('/approve/{soblMaterial}', [SoblMaterialController::class, 'show'])->name('show');

                Route::post('/approve/{soblMaterial}/status', [SoblMaterialController::class, 'updateStatus'])->name('updateStatus');

                Route::delete('/approve/{soblMaterial}', [SoblMaterialController::class, 'destroy'])->name('destroy');

                Route::post('/approve/bulkStatus', [SoblMaterialController::class, 'bulkUpdateStatus'])->name('bulkUpdateStatus');
            });

            Route::prefix('/uploadQuiz')->middleware(['auth'])->name('uploadQuiz.')->group(function () {

                Route::get('/approve', [QuizController::class, 'approve'])->name('approve');
                Route::post('/approve/filter', [QuizController::class, 'applyFilters'])->name('applyFilters');
                Route::get('/resetFilters', [QuizController::class, 'resetFilters'])->name('resetFilters');
                Route::post('/approve/{quiz}/status', [QuizController::class, 'updateStatus'])->name('updateStatus');
                Route::delete('/approve/{quiz}', [QuizController::class, 'destroy'])->name('destroy');
                Route::post('/approve/bulkStatus', [QuizController::class, 'bulkUpdateStatus'])->name('bulkUpdateStatus');
            });
        });
    });
    Route::resource('pagetitles', PageTitleController::class)->only(['show']);
    Route::resource('mainmenus', MainmenuController::class)->only(['show']);
    Route::resource('submenus', SubmenuController::class)->only(['show']);
    Route::resource('banners', BannerController::class)->only(['show']);
    Route::resource('liveclassPhotos', LiveclassPhotoController::class)->only(['show']);
    Route::resource('events', EventController::class)->only(['show']);
    Route::resource('librarytypes', LibrarytypeController::class)->only(['show']);
    Route::resource('bookcategories', BookCategoryController::class)->only(['show']);
    Route::resource('librarybanners', LibraryBannerController::class)->only(['show']);
    Route::resource('testimonials', TestimonialController::class)->only(['show']);
    Route::resource('procedureContents', ProcedureContentController::class)->only(['show']);
    Route::resource('our_syllabuses', OurSyllabusController::class)->only(['show']);
    Route::resource('samacheer_classes', SamacheerClassController::class)->only(['show']);
    Route::resource('samacheer_subjects', SamacheerSubjectController::class)->only(['show']);
    Route::resource('samacheer_syllabuses', SamacheerSyllabusController::class)->only(['show']);
    Route::resource('sobl_stages', SoblStageController::class)->only(['show']);
    Route::resource('sobl_syllabuses', SoblSyllabusController::class)->only(['show']);
    Route::resource('fees-entry', FeeController::class)->only(['show']);
    Route::resource('books', BookController::class)->only(['show']);
    Route::resource('stage-contents', StageContentController::class)->only(['show']);
    Route::resource('samacheer-materials', SamacheerMaterialController::class)->only(['show']);
    Route::resource('sobl-materials', SoblMaterialController::class)->only(['show']);
    Route::resource('quizzes', QuizController::class)->only(['show']);


    // Logout Route
    Route::post('logout', [LoginController::class, 'destroy'])->name('admin.logout');
});
