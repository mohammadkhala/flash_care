<?php

use App\Http\Controllers\Admin\AppointmentController;
use App\Http\Controllers\Admin\AppSettingController;
use App\Http\Controllers\Admin\AssessmentController;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\MapController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\PageController;
use App\Http\Controllers\Admin\PatientController;
use App\Http\Controllers\Admin\ReelController;
use App\Http\Controllers\Admin\SpecializationController;
use App\Http\Controllers\Admin\TherapistController;
use App\Http\Controllers\PublicPageController;
use Illuminate\Support\Facades\Route;

// ─── Landing Page (public) ───────────────────────────────────────────────────
Route::view('/', 'landing')->name('landing');

// ─── Public pages required by Google Play / App Store ────────────────────────
Route::get('privacy', [PublicPageController::class, 'page'])->defaults('slug', 'privacy')->name('privacy');
Route::get('terms',   [PublicPageController::class, 'page'])->defaults('slug', 'terms')->name('terms');
Route::get ('delete-account', [PublicPageController::class, 'deleteAccountForm'])->name('delete-account');
Route::post('delete-account', [PublicPageController::class, 'deleteAccount'])
    ->middleware('throttle:5,1')->name('delete-account.submit');

// ─── Admin Panel ─────────────────────────────────────────────────────────────
Route::prefix('admin')->group(function () {

    // Auth (not protected)
    Route::get ('login',  [AuthController::class, 'showLogin'])->name('login');
    Route::post('login',  [AuthController::class, 'login']);
    Route::post('logout', [AuthController::class, 'logout'])->name('logout');

    // Protected routes
    Route::middleware(['auth', 'admin'])->name('admin.')->group(function () {

        Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

        // ── Therapists ─────────────────────────────────────────────────────
        Route::get   ('therapists',                             [TherapistController::class, 'index'])         ->name('therapists.index');
        Route::get   ('therapists/{therapist}',                 [TherapistController::class, 'show'])          ->name('therapists.show');
        Route::get   ('therapists/{therapist}/edit',            [TherapistController::class, 'edit'])          ->name('therapists.edit');
        Route::put   ('therapists/{therapist}',                 [TherapistController::class, 'update'])        ->name('therapists.update');
        Route::post  ('therapists/{therapist}/approve',         [TherapistController::class, 'approve'])       ->name('therapists.approve');
        Route::post  ('therapists/{therapist}/reject',          [TherapistController::class, 'reject'])        ->name('therapists.reject');
        Route::post  ('therapists/{therapist}/notify',          [TherapistController::class, 'notify'])        ->name('therapists.notify');
        Route::post  ('therapists/{therapist}/toggle-featured', [TherapistController::class, 'toggleFeatured'])->name('therapists.featured');
        Route::post  ('therapists/{therapist}/toggle-active',   [TherapistController::class, 'toggleActive'])  ->name('therapists.active');
        Route::delete('therapists/{therapist}',                 [TherapistController::class, 'destroy'])       ->name('therapists.destroy');
        Route::get   ('therapists/{therapist}/documents/{document}', [TherapistController::class, 'document'])  ->name('therapists.document');

        // ── Patients ───────────────────────────────────────────────────────
        Route::get   ('patients',                      [PatientController::class, 'index'])       ->name('patients.index');
        Route::get   ('patients/{user}',               [PatientController::class, 'show'])        ->name('patients.show');
        Route::get   ('patients/{user}/edit',          [PatientController::class, 'edit'])        ->name('patients.edit');
        Route::put   ('patients/{user}',               [PatientController::class, 'update'])      ->name('patients.update');
        Route::post  ('patients/{user}/notify',        [PatientController::class, 'notify'])      ->name('patients.notify');
        Route::post  ('patients/{user}/toggle-active', [PatientController::class, 'toggleActive'])->name('patients.active');
        Route::delete('patients/{user}',               [PatientController::class, 'destroy'])     ->name('patients.destroy');

        // ── Appointments ───────────────────────────────────────────────────
        Route::get   ('appointments',                       [AppointmentController::class, 'index'])       ->name('appointments.index');
        Route::get   ('appointments/{appointment}',         [AppointmentController::class, 'show'])        ->name('appointments.show');
        Route::post  ('appointments/{appointment}/status',  [AppointmentController::class, 'updateStatus'])->name('appointments.status');
        Route::delete('appointments/{appointment}',         [AppointmentController::class, 'destroy'])     ->name('appointments.destroy');

        // ── Reels ──────────────────────────────────────────────────────────
        Route::get   ('reels',                [ReelController::class, 'index'])  ->name('reels.index');
        Route::post  ('reels/{reel}/approve', [ReelController::class, 'approve'])->name('reels.approve');
        Route::post  ('reels/{reel}/reject',  [ReelController::class, 'reject']) ->name('reels.reject');
        Route::delete('reels/{reel}',         [ReelController::class, 'destroy'])->name('reels.destroy');

        // ── Specializations ────────────────────────────────────────────────
        Route::get ('specializations',                         [SpecializationController::class, 'index'])       ->name('specializations.index');
        Route::post('specializations',                         [SpecializationController::class, 'store'])       ->name('specializations.store');
        Route::put ('specializations/{specialization}',        [SpecializationController::class, 'update'])      ->name('specializations.update');
        Route::post('specializations/{specialization}/toggle', [SpecializationController::class, 'toggleActive'])->name('specializations.toggle');

        // ── App Settings ───────────────────────────────────────────────────
        Route::get ('settings',      [AppSettingController::class, 'index'])   ->name('settings.index');
        Route::put ('settings',      [AppSettingController::class, 'update'])  ->name('settings.update');
        Route::post('settings/push', [AppSettingController::class, 'sendPush'])->name('settings.push');

        // ── Pages ──────────────────────────────────────────────────────────
        Route::get('pages',             [PageController::class, 'index']) ->name('pages.index');
        Route::get('pages/{slug}/edit', [PageController::class, 'edit'])  ->name('pages.edit');
        Route::put('pages/{slug}',      [PageController::class, 'update'])->name('pages.update');

        // ── Map ────────────────────────────────────────────────────────────
        Route::get('map', [MapController::class, 'index'])->name('map.index');

        // ── Assessment templates (patient reports) ─────────────────────────
        Route::prefix('assessments')->name('assessments.')->controller(AssessmentController::class)->group(function () {
            Route::get   ('/',                         'index')          ->name('index');
            Route::post  ('sections',                  'storeSection')   ->name('sections.store');
            Route::get   ('sections/{section}',        'editSection')    ->name('sections.edit');
            Route::put   ('sections/{section}',        'updateSection')  ->name('sections.update');
            Route::delete('sections/{section}',        'destroySection') ->name('sections.destroy');
            Route::post  ('sections/{section}/items',  'storeItem')      ->name('items.store');
            Route::put   ('items/{item}',              'updateItem')     ->name('items.update');
            Route::delete('items/{item}',              'destroyItem')    ->name('items.destroy');
            Route::post  ('templates',                 'storeTemplate')  ->name('templates.store');
            Route::get   ('templates/{template}',      'editTemplate')   ->name('templates.edit');
            Route::put   ('templates/{template}',      'updateTemplate') ->name('templates.update');
            Route::delete('templates/{template}',      'destroyTemplate')->name('templates.destroy');
        });
    });
});
