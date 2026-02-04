<?php

use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\StudentQuizController;
use App\Http\Controllers\Admin\Fees\FeeController;
use App\Http\Controllers\Api\SyllabusDataController;
use App\Http\Controllers\StudentRegistrationController;
use App\Http\Controllers\Admin\Student\StudentController;
use App\Http\Controllers\Admin\SiteMenu\SubmenuController;
use App\Http\Controllers\Admin\SiteMenu\SupportController;
use App\Http\Controllers\StudentPortal\ClassroomController;
use App\Http\Controllers\Admin\Quiz\QuizAssignmentController;
use App\Http\Controllers\Admin\SiteMenu\StarContentController;
use App\Http\Controllers\Admin\SiteMenu\TestimonialController;
use App\Http\Controllers\Admin\LearningCategory\OurSyllabusController;
use App\Http\Controllers\Admin\UploadMaterials\StageContentController;

Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::match(['get', 'post'], '/materials/view', [StageContentController::class, 'publicMaterials'])
    ->name('materials.show');

// Quiz Routes
Route::get('/quiz/check/{quizId}', [StudentQuizController::class, 'checkAssignments'])->name('quiz.check');
Route::get('/quiz/take/{quizId}', [StudentQuizController::class, 'show'])->name('student.quiz.show');
Route::post('/quiz/submit/{quizId}', [StudentQuizController::class, 'submit'])->name('student.quiz.submit');
Route::get('quiz-assignments/{id}/result', [QuizAssignmentController::class, 'showResult'])->name('quiz-assignments.result');



Route::get('/library', function () {
    return view('frontend.library');
})->name('library');

Route::get('/book-detail', function () {
    return view('frontend.book-detail');
})->name('book-detail');

Route::get('/our-events', function () {
    return view('frontend.events');
})->name('events');

Route::get('/event-details', function () {
    return view('frontend.event-details');
})->name('event-details');

Route::get('/teachers', function () {
    return view('frontend.teachers');
})->name('teachers');

Route::get('/our-testimonials', function () {
    return view('frontend.testimonials');
})->name('our-testimonials');

Route::get('/contacts', function () {
    return view('frontend.contacts');
})->name('contacts');

Route::get('/fee-details', function () {
    return view('frontend.fee-details');
})->name('fee-details');

Route::get('/instructions', function () {
    return view('frontend.instructions');
})->name('instructions');

Route::get('/mobile-app', function () {
    return view('frontend.mobile-app');
})->name('mobile-app');

Route::get('/wishes-points', function () {
    return view('frontend.wishes-points');
})->name('wishes-points');

Route::get('/about-class', function () {
    return view('frontend.about-class');
})->name('about-class');

Route::get('/liveclass', function () {
    return view('frontend.about-class');
})->name('liveclass');

Route::get('/learn-tamil', function () {
    return view('frontend.learn-tamil');
})->name('learn-tamil');

Route::get('/about-us', function () {
    return view('frontend.about-us');
})->name('about-us');

Route::get('/sitemap', function () {
    return view('frontend.sitemap');
})->name('sitemap');

Route::get('student/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth:student,parent']) // Apply the multi-guard auth middleware
    ->name('dashboard');

Route::middleware(['auth:student,parent'])->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::get('student/my-classroom', [ClassroomController::class, 'index'])->name('classroom.index');
    Route::post('/student/{student}/upload-picture', [StudentController::class, 'uploadProfilePicture'])
        ->name('student.upload.picture');
    Route::get('student/my-reports', [ClassroomController::class, 'myReports'])->name('student.my-reports');
    Route::get('student/my-courses', [ClassroomController::class, 'myCourses'])->name('student.my-courses');
    Route::post('/student/homework/upload/{id}', [ClassroomController::class, 'uploadHomework'])
        ->name('student.homework.upload');
    Route::get('/student/quiz/report/{assignmentId}/{quizId?}', [StudentQuizController::class, 'viewReport'])->name('student.quiz.report');
    Route::get('student/my-assignments', [ClassroomController::class, 'myAssignments'])->name('student.assignments');
    Route::get('student/student-event', [ClassroomController::class, 'studentEvent'])->name('student-event');
    Route::get('student/get-events-by-date', [ClassroomController::class, 'getEventsByDate'])->name('student.get-events');
    Route::get('student/star-contents', [StarContentController::class, 'studentView'])->name('student.star-contents');
    Route::get('student/payments', [FeeController::class, 'studentFeeDetails'])->name('student.payments');
    Route::get('student/write-review', [TestimonialController::class, 'studentIndex'])->name('student.write-review.create');
    Route::post('student/write-review/store', [TestimonialController::class, 'studentStore'])->name('student.write-review.store');
    Route::get('student/support', [SupportController::class, 'create'])->name('student.support.create');
    Route::post('student/support/store', [SupportController::class, 'store'])->name('student.support.store');
});


Route::prefix('api/syllabus-data')->group(function () {
    // Stages
    Route::get('/stages', [SyllabusDataController::class, 'getStages'])->name('api.syllabus.stages');
    Route::get('/stages/syllabi', [SyllabusDataController::class, 'getSyllabiForStage'])->name('api.syllabus.syllabiForStage');

    // Samacheer
    Route::get('/samacheer/classes', [SyllabusDataController::class, 'getSamacheerClasses'])->name('api.syllabus.samacheerClasses');
    Route::get('/samacheer/subjects', [SyllabusDataController::class, 'getSubjectsForClass'])->name('api.syllabus.subjectsForClass');
    Route::get('/samacheer/syllabi', [SyllabusDataController::class, 'getSyllabiForSubject'])->name('api.syllabus.syllabiForSubject');

    // SOBL
    Route::get('/sobl/stages', [SyllabusDataController::class, 'getSoblStages'])->name('api.syllabus.soblStages');
    Route::get('/sobl/syllabi', [SyllabusDataController::class, 'getSyllabiForSoblStage'])->name('api.syllabus.syllabiForSoblStage');

    // Library (Placeholder)
    Route::get('/library/types', [SyllabusDataController::class, 'getLibraryTypes'])->name('api.syllabus.libraryTypes');
    Route::get('/library/books', [SyllabusDataController::class, 'getBooksForType'])->name('api.syllabus.booksForType');
    Route::get('/timetable/{timetable}/details', [SyllabusDataController::class, 'getAssignmentDetails'])->name('api.timetable.details');
    Route::get('/syllabus-report/timetable/{timetable}/details', [SyllabusDataController::class, 'getSyllabusReportDetails']);

    // Teachers
    Route::get('/students/{student}/teachers', [SyllabusDataController::class, 'getTeachersForStudent'])->name('api.syllabus.teachersForStudent');
});


Route::get('/student-register', [StudentRegistrationController::class, 'showForm'])->name('student.register');
Route::post('/student-register', [StudentRegistrationController::class, 'submitForm']);

Route::get('/our-syllabuses', [OurSyllabusController::class, 'showForm']);
Route::get('/stages', [SubmenuController::class, 'showLearningStages'])->name('stages');
Route::get('/stage-syllabuses/{id}', [OurSyllabusController::class, 'showStageSyllabuses'])->name('stage-syllabuses');



require __DIR__ . '/auth.php';

require __DIR__ . '/admin-auth.php';
