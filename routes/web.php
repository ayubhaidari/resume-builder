<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserDashboardController;
use App\Http\Controllers\ResumeController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AdminUserController;
use App\Http\Controllers\AdminResumeController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return view('welcome');
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

/*
|--------------------------------------------------------------------------
| User Routes - MUST COME BEFORE PUBLIC {resume} ROUTE
|--------------------------------------------------------------------------
*/
Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [UserDashboardController::class, 'index'])->name('dashboard');
    
    // Resume routes for authenticated users
    Route::prefix('resumes')->name('resumes.')->group(function () {
        // Specific routes FIRST (before parameters)
        Route::get('/create', [ResumeController::class, 'create'])->name('create');
        Route::post('/', [ResumeController::class, 'store'])->name('store');
        Route::post('/preview', [ResumeController::class, 'preview'])->name('preview');
        
        // Parameterized routes LAST
        Route::get('/{resume}/edit', [ResumeController::class, 'edit'])->name('edit');
        Route::put('/{resume}', [ResumeController::class, 'update'])->name('update');
        Route::delete('/{resume}', [ResumeController::class, 'destroy'])->name('destroy');
        Route::get('/{resume}/export-pdf', [ResumeController::class, 'exportPdf'])->name('export-pdf');
        Route::post('/{resume}/switch-template', [ResumeController::class, 'switchTemplate'])->name('switch-template');
    });
});

/*
|--------------------------------------------------------------------------
| Public Route - MUST COME AFTER SPECIFIC ROUTES
|--------------------------------------------------------------------------
*/
Route::get('/resumes/{resume}', [ResumeController::class, 'show'])
    ->name('resumes.show');

/*
|--------------------------------------------------------------------------
| Admin Routes
|--------------------------------------------------------------------------
*/
Route::prefix('admin')->middleware(['auth', 'role:admin'])->name('admin.')->group(function () {
    Route::get('dashboard', [AdminController::class, 'index'])->name('dashboard');
    
    // User management
    Route::resource('users', AdminUserController::class);
    Route::post('users/{user}/reset-password', [AdminUserController::class, 'resetPassword'])
        ->name('users.reset-password');
    Route::post('users/{user}/impersonate', [AdminUserController::class, 'impersonate'])
        ->name('users.impersonate');
    Route::post('stop-impersonating', [AdminUserController::class, 'stopImpersonating'])
        ->name('users.stop-impersonating');
    
    // Resume management
    Route::get('resumes', [AdminResumeController::class, 'index'])->name('resumes.index');
    Route::get('resumes/{resume}', [AdminResumeController::class, 'show'])->name('resumes.show');
    Route::delete('resumes/{resume}', [AdminResumeController::class, 'destroy'])->name('resumes.destroy');
    Route::patch('resumes/{resume}/toggle-visibility', [AdminResumeController::class, 'toggleVisibility'])
        ->name('resumes.toggle-visibility');
    Route::get('resumes/{resume}/export', [AdminResumeController::class, 'export'])
        ->name('resumes.export');
});

require __DIR__.'/auth.php';