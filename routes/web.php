<?php

use App\Http\Controllers\Admin;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Company;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\MessageController;
use App\Http\Controllers\NoticeController;
use App\Http\Controllers\Student;
use App\Http\Controllers\Supervisor;
use App\Http\Middleware\Role;
use Illuminate\Support\Facades\Route;

/* ---------- عام ---------- */
Route::get('/', [HomeController::class, 'index'])->name('home');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:8,1');
    Route::get('/register/{type}', [AuthController::class, 'showRegister'])->whereIn('type', ['student', 'company'])->name('register');
    Route::post('/register/{type}', [AuthController::class, 'register'])->whereIn('type', ['student', 'company']);
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/dashboard', [HomeController::class, 'dashboard'])->name('dashboard');

    Route::get('/messages', [MessageController::class, 'index'])->name('messages.index');
    Route::get('/messages/{user}', [MessageController::class, 'show'])->name('messages.show');
    Route::post('/messages/{user}', [MessageController::class, 'store'])->name('messages.store')->middleware('throttle:30,1');

    Route::get('/notices', [NoticeController::class, 'index'])->name('notices.index');
    Route::get('/notices/{notice}', [NoticeController::class, 'open'])->name('notices.open');
    Route::post('/notices/read-all', [NoticeController::class, 'readAll'])->name('notices.readAll');

    /* ---------- الطالب ---------- */
    Route::prefix('student')->name('student.')->middleware(Role::class . ':student')->group(function () {
        Route::get('/', [Student\DashboardController::class, 'index'])->name('dashboard');
        Route::get('/opportunities', [Student\OpportunityController::class, 'index'])->name('opportunities');
        Route::get('/opportunities/{opportunity}', [Student\OpportunityController::class, 'show'])->name('opportunities.show');
        Route::post('/opportunities/{opportunity}/apply', [Student\OpportunityController::class, 'apply'])->name('opportunities.apply');
        Route::get('/applications', [Student\ApplicationController::class, 'index'])->name('applications');
        Route::post('/applications/{application}/withdraw', [Student\ApplicationController::class, 'withdraw'])->name('applications.withdraw');
        Route::get('/training', [Student\TrainingController::class, 'show'])->name('training');
        Route::post('/training/attendance', [Student\TrainingController::class, 'storeAttendance'])->name('attendance.store');
        Route::post('/training/reports', [Student\TrainingController::class, 'storeReport'])->name('reports.store');
        Route::get('/training/reports/{report}/file', [Student\TrainingController::class, 'downloadReport'])->name('reports.file');
    });

    /* ---------- الشركة ---------- */
    Route::prefix('company')->name('company.')->middleware(Role::class . ':company')->group(function () {
        Route::get('/pending', [Company\DashboardController::class, 'pending'])->name('pending');
        Route::get('/', [Company\DashboardController::class, 'index'])->name('dashboard');
        Route::get('/profile', [Company\DashboardController::class, 'profile'])->name('profile');
        Route::put('/profile', [Company\DashboardController::class, 'updateProfile'])->name('profile.update');
        Route::resource('opportunities', Company\OpportunityController::class)->except('show');
        Route::get('/applicants', [Company\ApplicantController::class, 'index'])->name('applicants');
        Route::post('/applicants/{application}/{decision}', [Company\ApplicantController::class, 'decide'])->whereIn('decision', ['accept', 'reject'])->name('applicants.decide');
        Route::get('/trainees', [Company\TraineeController::class, 'index'])->name('trainees');
        Route::get('/trainees/{training}', [Company\TraineeController::class, 'show'])->name('trainees.show');
        Route::post('/attendance/{attendance}/{decision}', [Company\TraineeController::class, 'attendance'])->whereIn('decision', ['approve', 'reject'])->name('attendance.decide');
        Route::post('/trainees/{training}/evaluate', [Company\TraineeController::class, 'evaluate'])->name('trainees.evaluate');
    });

    /* ---------- المشرف الأكاديمي ---------- */
    Route::prefix('supervisor')->name('supervisor.')->middleware(Role::class . ':supervisor')->group(function () {
        Route::get('/', [Supervisor\StudentController::class, 'index'])->name('dashboard');
        Route::get('/students/{training}', [Supervisor\StudentController::class, 'show'])->name('students.show');
        Route::post('/reports/{report}', [Supervisor\StudentController::class, 'review'])->name('reports.review');
        Route::get('/reports/{report}/file', [Supervisor\StudentController::class, 'downloadReport'])->name('reports.file');
        Route::post('/students/{training}/grade', [Supervisor\StudentController::class, 'grade'])->name('students.grade');
    });

    /* ---------- منسق التدريب ---------- */
    Route::prefix('admin')->name('admin.')->middleware(Role::class . ':admin')->group(function () {
        Route::get('/', [Admin\DashboardController::class, 'index'])->name('dashboard');
        Route::get('/companies', [Admin\CompanyController::class, 'index'])->name('companies');
        Route::post('/companies/{company}/{decision}', [Admin\CompanyController::class, 'decide'])->whereIn('decision', ['approve', 'reject'])->name('companies.decide');
        Route::get('/trainings', [Admin\TrainingController::class, 'index'])->name('trainings');
        Route::post('/trainings/{training}/supervisor', [Admin\TrainingController::class, 'assign'])->name('trainings.assign');
        Route::get('/users', [Admin\UserController::class, 'index'])->name('users');
        Route::post('/users', [Admin\UserController::class, 'store'])->name('users.store');
    });
});
