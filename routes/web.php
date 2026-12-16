<?php

use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Auth\SocialiteController;
use App\Http\Controllers\CurriculumController;
use App\Http\Controllers\GuideController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\NoteController;
use App\Http\Controllers\PerkController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ScriptGeneratorController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/curriculum', [CurriculumController::class, 'index'])->name('curriculum.index');
Route::get('/courses', [CurriculumController::class, 'index'])->name('courses.index');
Route::get('/scripts/download', [ScriptGeneratorController::class, 'download'])->name('scripts.download');
Route::get('/perks', [PerkController::class, 'index'])->name('perks.index');
Route::get('/guides', [GuideController::class, 'index'])->name('guides.index');
Route::get('/guides/{guide:slug}', [GuideController::class, 'show'])->name('guides.show');
Route::get('/notes', [NoteController::class, 'index'])->name('notes.index');

Route::get('/auth/github/redirect', [SocialiteController::class, 'redirect'])->name('auth.github');
Route::get('/auth/github/callback', [SocialiteController::class, 'callback']);

Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [HomeController::class, 'dashboard'])->name('dashboard');

    Route::post('/tools/{tool}/toggle-status', [CurriculumController::class, 'toggleStatus'])->name('tools.toggle');
    Route::post('/perks/{perk}/toggle-claim', [PerkController::class, 'toggleClaim'])->name('perks.toggle');

    Route::post('/notes', [NoteController::class, 'store'])->name('notes.store');
    Route::post('/notes/{note}/upvote', [NoteController::class, 'upvote'])->name('notes.upvote');
    Route::delete('/notes/{note}', [NoteController::class, 'destroy'])->name('notes.destroy');

    Route::middleware(['role:aslab,admin'])->group(function () {
        Route::patch('/notes/{note}/verify', [NoteController::class, 'verify'])->name('notes.verify');
        Route::patch('/tools/{tool}/version', [CurriculumController::class, 'updateVersion'])->name('tools.updateVersion');
    });

    Route::middleware(['role:admin'])->prefix('admin')->name('admin.')->group(function () {
        Route::get('/', [AdminDashboardController::class, 'index'])->name('dashboard');
        Route::post('/courses', [AdminDashboardController::class, 'storeCourse'])->name('courses.store');
        Route::post('/tools', [AdminDashboardController::class, 'storeTool'])->name('tools.store');
        Route::post('/perks', [AdminDashboardController::class, 'storePerk'])->name('perks.store');
        Route::post('/guides', [AdminDashboardController::class, 'storeGuide'])->name('guides.store');
    });

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';