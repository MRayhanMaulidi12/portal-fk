<?php

use App\Http\Controllers\Admin\AnnouncementController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\FacilityController;
use App\Http\Controllers\Admin\FacultyProfileController;
use App\Http\Controllers\Admin\NewsController;
use App\Http\Controllers\Admin\StudyProgramController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\WebinarController as AdminWebinarController;
use App\Http\Controllers\Admin\WebinarRegistrantController;
use App\Http\Controllers\AnnouncementController as PublicAnnouncementController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\FacilityController as PublicFacilityController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\NewsController as PublicNewsController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\RegistrationController;
use App\Http\Controllers\StudyProgramController as PublicStudyProgramController;
use App\Http\Controllers\WebinarController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/visi-misi', [PageController::class, 'visionMission'])->name('visi-misi');

Route::get('/program-studi', [PublicStudyProgramController::class, 'index'])->name('study-programs.index');
Route::get('/program-studi/{studyProgram}', [PublicStudyProgramController::class, 'show'])->name('study-programs.show');

Route::get('/fasilitas', [PublicFacilityController::class, 'index'])->name('facilities.index');

Route::get('/berita', [PublicNewsController::class, 'index'])->name('news.index');
Route::get('/berita/{news}', [PublicNewsController::class, 'show'])->name('news.show');

Route::get('/pengumuman', [PublicAnnouncementController::class, 'index'])->name('announcements.index');
Route::get('/pengumuman/{announcement}', [PublicAnnouncementController::class, 'show'])->name('announcements.show');

Route::get('/webinar', [WebinarController::class, 'index'])->name('webinars.index');
Route::get('/webinar/{webinar}', [WebinarController::class, 'show'])->name('webinars.show');
Route::post('/webinar/{webinar}/daftar', [RegistrationController::class, 'store'])->name('webinars.register');

Route::get('/dashboard', function () {
    return redirect()->route('admin.dashboard');
})->middleware('auth')->name('dashboard');

Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'create'])->name('login');
    Route::post('/login', [LoginController::class, 'store'])->name('login.store');
});

Route::post('/logout', [LoginController::class, 'destroy'])
    ->middleware('auth')
    ->name('logout');

Route::middleware(['auth', 'role:admin,editor'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

        Route::resource('news', NewsController::class)->except(['show']);
        Route::resource('announcements', AnnouncementController::class)->except(['show']);

        Route::middleware('role:admin')->group(function () {
            Route::resource('study-programs', StudyProgramController::class)->except(['show']);
            Route::resource('facilities', FacilityController::class)->except(['show']);
            Route::resource('webinars', AdminWebinarController::class)->except(['show']);

            Route::get('webinars/{webinar}/pendaftar', [WebinarRegistrantController::class, 'index'])
                ->name('webinars.registrants.index');
            Route::delete('webinars/{webinar}/pendaftar/{registration}', [WebinarRegistrantController::class, 'destroy'])
                ->name('webinars.registrants.destroy');

            Route::get('profil-fakultas', [FacultyProfileController::class, 'edit'])
                ->name('profile.edit');
            Route::put('profil-fakultas', [FacultyProfileController::class, 'update'])
                ->name('profile.update');

            Route::resource('users', UserController::class)->except(['show']);
        });
    });
