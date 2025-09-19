<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\MitraController;
use App\Http\Controllers\PelamarController;
use App\Http\Controllers\RecommendationController;
use App\Http\Controllers\PublicController;
use App\Http\Controllers\JobController;
use App\Http\Controllers\ApplicationController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Public Routes (prevent mitra access)
Route::middleware(['prevent.mitra'])->group(function () {
    Route::get('/', [PublicController::class, 'home'])->name('home');
    Route::get('/welcome', function () {
        return redirect()->route('home');
    })->name('welcome');

    // Public Search Routes
    Route::get('/jobs/search', [PublicController::class, 'searchJobs'])->name('public.jobs.search');

    Route::get('/companies', [PublicController::class, 'searchCompanies'])->name('public.companies.search');
    Route::get('/mitra/{id}/profile', [PublicController::class, 'showMitraProfile'])->name('public.mitra.profile');

    Route::get('/search', [PublicController::class, 'homeSearch'])->name('public.home.search');
});

// Authentication Routes
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login']);
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

// Choose Role Page
Route::get('/choose-role', function () {
    return view('auth.choose-role');
})->name('choose-role');

// Separate Login Routes
Route::get('/login/pelamar', [LoginController::class, 'showPelamarLoginForm'])->name('login.pelamar');
Route::post('/login/pelamar', [LoginController::class, 'loginPelamar']);
Route::get('/login/mitra', [LoginController::class, 'showMitraLoginForm'])->name('login.mitra');
Route::post('/login/mitra', [LoginController::class, 'loginMitra']);
Route::get('/login/admin', [LoginController::class, 'showAdminLoginForm'])->name('login.admin');
Route::post('/login/admin', [LoginController::class, 'loginAdmin']);

// Separate Register Routes
Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('register');
Route::post('/register', [RegisterController::class, 'register']);
Route::get('/register/pelamar', [RegisterController::class, 'showPelamarRegistrationForm'])->name('register.pelamar');
Route::post('/register/pelamar', [RegisterController::class, 'registerPelamar']);
Route::get('/register/mitra', [RegisterController::class, 'showMitraRegistrationForm'])->name('register.mitra');
Route::post('/register/mitra', [RegisterController::class, 'registerMitra']);

// Authenticated Routes
Route::middleware(['auth'])->group(function () {
    // Profile Routes
    Route::get('/profile', function () {
        return view('profile.general');
    })->name('profile.general');
    
    Route::get('/profile/password', function () {
        return view('auth.change-password');
    })->name('profile.password');
    
    // Profile Routes for specific roles
    Route::get('/profile/pelamar', function () {
        return view('profile.pelamar');
    })->name('profile.pelamar');
    
    Route::get('/profile/mitra', function () {
        return view('profile.mitra');
    })->name('profile.mitra');
    
    // Admin Routes
    Route::prefix('admin')->middleware(['role:admin'])->name('admin.')->group(function () {
        Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
        Route::get('/users', [AdminController::class, 'users'])->name('users');
        Route::get('/users/{user}', [AdminController::class, 'showUser'])->name('users.show');
        Route::delete('/users/{user}', [AdminController::class, 'deleteUser'])->name('users.delete');
        Route::get('/statistics', [AdminController::class, 'statistics'])->name('statistics');
    });
    
    // Mitra Routes
    Route::prefix('mitra')->middleware(['role:mitra'])->name('mitra.')->group(function () {
        Route::get('/dashboard', [MitraController::class, 'dashboard'])->name('dashboard');
        
        // Jobs
        Route::get('/jobs', [MitraController::class, 'jobs'])->name('jobs.index');
        Route::get('/jobs/create', [MitraController::class, 'createJob'])->name('jobs.create');
        Route::post('/jobs', [MitraController::class, 'storeJob'])->name('jobs.store');
        Route::get('/jobs/{job}/edit', [MitraController::class, 'editJob'])->name('jobs.edit');
        Route::put('/jobs/{job}', [MitraController::class, 'updateJob'])->name('jobs.update');
        Route::delete('/jobs/{job}', [MitraController::class, 'deleteJob'])->name('jobs.delete');
        
        // Applications
        Route::get('/applications', [MitraController::class, 'applications'])->name('applications.index');
        Route::get('/applications/{application}', [MitraController::class, 'showApplication'])->name('applications.show');
        Route::put('/applications/{application}/status', [MitraController::class, 'updateApplicationStatus'])->name('applications.update-status');
        Route::get('/applications/{application}/resume', [MitraController::class, 'downloadResume'])->name('applications.download-resume');
        Route::get('/applications/{application}/resume/view', [MitraController::class, 'viewResume'])->name('applications.view-resume');
        Route::post('/applications/{application}/interview', [MitraController::class, 'scheduleInterview'])->name('applications.schedule-interview');
        Route::post('/applications/{application}/complete-interview', [MitraController::class, 'completeInterview'])->name('applications.complete-interview');
        
        // Profile
        Route::get('/profile', [MitraController::class, 'profile'])->name('profile');
        Route::put('/profile', [MitraController::class, 'updateProfile'])->name('profile.update');
    });
    
    // Pelamar Routes
    Route::middleware(['auth', 'role:pelamar'])->prefix('pelamar')->name('pelamar.')->group(function () {
        Route::get('/dashboard', [PelamarController::class, 'dashboard'])->name('dashboard');
        Route::get('/profile', [PelamarController::class, 'profile'])->name('profile');
        Route::put('/profile', [PelamarController::class, 'updateProfile'])->name('profile.update');
        Route::get('/applications', [PelamarController::class, 'applications'])->name('applications.index');
        Route::get('/applications/{application}', [PelamarController::class, 'showApplication'])->name('applications.show');
        Route::get('/recommendations', [PelamarController::class, 'recommendations'])->name('recommendations.index');
        Route::post('/refresh-recommendations', [PelamarController::class, 'refreshRecommendations'])->name('refresh-recommendations');
        Route::post('/force-regenerate', [PelamarController::class, 'forceRegenerate'])->name('force-regenerate');
        Route::get('/saved-jobs', [PelamarController::class, 'savedJobs'])->name('saved-jobs.index');
        Route::post('/saved-jobs/{job}', [PelamarController::class, 'saveJob'])->name('save-job');
        Route::delete('/saved-jobs/{job}', [PelamarController::class, 'unsaveJob'])->name('unsave-job');
    });
});

// Public Job Routes (prevent mitra access)
Route::middleware(['prevent.mitra'])->group(function () {
    Route::get('/jobs/{job}/apply', [JobController::class, 'showApplyForm'])->name('jobs.apply');
    Route::get('/jobs/{job}', [JobController::class, 'show'])->name('jobs.show');
});

// General Job Routes (for authenticated users)
Route::middleware(['auth'])->group(function () {
    Route::get('/jobs', [JobController::class, 'index'])->name('jobs.index');
    Route::get('/jobs/create', [JobController::class, 'create'])->name('jobs.create');
    Route::post('/jobs', [JobController::class, 'store'])->name('jobs.store');
    Route::get('/jobs/{job}/edit', [JobController::class, 'edit'])->name('jobs.edit');
    Route::put('/jobs/{job}', [JobController::class, 'update'])->name('jobs.update');
    Route::delete('/jobs/{job}', [JobController::class, 'destroy'])->name('jobs.destroy');
    Route::post('/jobs/{job}/apply', [JobController::class, 'apply'])->name('jobs.submit-application');
    Route::get('/jobs/recommendations', [JobController::class, 'recommendations'])->name('jobs.recommendations');
});

// Removed test routes for apply

// Application Routes (for authenticated users)
Route::middleware(['auth'])->group(function () {
    Route::get('/applications', [ApplicationController::class, 'index'])->name('applications.index');
    Route::get('/applications/my', [ApplicationController::class, 'myApplications'])->name('applications.my');
    Route::get('/applications/{application}', [ApplicationController::class, 'show'])->name('applications.show');
    Route::put('/applications/{application}/status', [ApplicationController::class, 'updateStatus'])->name('applications.update-status');
    Route::get('/applications/{application}/resume', [ApplicationController::class, 'downloadResume'])->name('applications.download-resume');
    Route::get('/applications/statistics', [ApplicationController::class, 'statistics'])->name('applications.statistics');
});

// Public Job Routes (for non-authenticated users)
Route::get('/jobs/public', [JobController::class, 'publicIndex'])->name('jobs.public');


// Error pages
Route::fallback(function () {
    return response()->view('errors.404', [], 404);
});




