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
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\RegistrationController;
use App\Http\Controllers\WebinarController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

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

Route::get('/webinar/{webinar}', [WebinarController::class, 'show'])->name('webinars.show');
Route::post('/webinar/{webinar}/daftar', [RegistrationController::class, 'store'])->name('webinars.register');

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
