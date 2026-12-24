<?php

use App\Enums\UserRole;
use App\Http\Controllers\Admin;
use App\Http\Controllers\CertificateFileController;
use App\Http\Controllers\DemoExperienceController;
use App\Http\Controllers\DocumentFileController;
use App\Http\Controllers\Student;
use App\Http\Middleware\EnsureUserHasRole;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Academy areas
|--------------------------------------------------------------------------
|
| Admin panel and student portal. Access is restricted by the role of the
| signed-in user. Users, courses, documents, enrollments and certificates are stored in the
| database; the rest of the screens still show demo data.
|
*/

Route::post('demo/{experience}', DemoExperienceController::class)->middleware('throttle:30,1')->name('demo.enter');

Route::get('documents/{document}/file', DocumentFileController::class)->middleware(['auth', 'verified'])->name('documents.file');
Route::get('certificates/{certificate}/file', CertificateFileController::class)->middleware(['auth', 'verified', 'throttle:60,1'])->name('certificates.file');

Route::middleware(['auth', 'verified', EnsureUserHasRole::using(UserRole::SuperAdmin, UserRole::Admin)])->prefix('admin')->name('admin.')->group(function () {
    Route::get('dashboard', Admin\DashboardController::class)->name('dashboard');
    Route::get('users', [Admin\UserController::class, 'index'])->name('users.index');
    Route::post('users', [Admin\UserController::class, 'store'])->name('users.store');
    Route::put('users/{user}', [Admin\UserController::class, 'update'])->name('users.update');
    Route::post('users/{user}/access-link', Admin\UserAccessLinkController::class)->name('users.access-link');
    Route::get('roles', [Admin\RoleController::class, 'index'])->name('roles.index');
    Route::get('courses', [Admin\CourseController::class, 'index'])->name('courses.index');
    Route::get('courses/{course}', [Admin\CourseController::class, 'show'])->name('courses.show');
    Route::post('courses', [Admin\CourseController::class, 'store'])->name('courses.store');
    Route::put('courses/{course}', [Admin\CourseController::class, 'update'])->name('courses.update');
    Route::post('courses/{course}/students', [Admin\EnrollmentController::class, 'store'])->name('courses.students.store');
    Route::delete('courses/{course}/students/{student}', [Admin\EnrollmentController::class, 'destroy'])->withoutScopedBindings()->name('courses.students.destroy');
    Route::get('documents', [Admin\DocumentController::class, 'index'])->name('documents.index');
    Route::post('documents', [Admin\DocumentController::class, 'store'])->name('documents.store');
    Route::patch('documents/{document}', [Admin\DocumentController::class, 'update'])->name('documents.update');
    Route::delete('documents/{document}', [Admin\DocumentController::class, 'destroy'])->name('documents.destroy');
    Route::get('certificates', [Admin\CertificateController::class, 'index'])->name('certificates.index');
    Route::get('certificates/preview', [Admin\CertificateController::class, 'preview'])->name('certificates.preview');
    Route::post('certificates', [Admin\CertificateController::class, 'store'])->name('certificates.store');
    Route::patch('certificates/{certificate}/revoke', [Admin\CertificateController::class, 'revoke'])->name('certificates.revoke');
    Route::get('calculator', Admin\CalculatorController::class)->name('calculator');
    Route::get('materials', [Admin\MaterialController::class, 'index'])->name('materials.index');
    Route::post('materials', [Admin\MaterialController::class, 'store'])->name('materials.store');
    Route::put('materials/{material}', [Admin\MaterialController::class, 'update'])->name('materials.update');
    Route::delete('materials/{material}', [Admin\MaterialController::class, 'destroy'])->name('materials.destroy');
    Route::get('providers', [Admin\ProviderController::class, 'index'])->name('providers.index');
    Route::get('providers/{provider}', [Admin\ProviderController::class, 'show'])->name('providers.show');
    Route::post('providers', [Admin\ProviderController::class, 'store'])->name('providers.store');
    Route::put('providers/{provider}', [Admin\ProviderController::class, 'update'])->name('providers.update');
    Route::delete('providers/{provider}', [Admin\ProviderController::class, 'destroy'])->name('providers.destroy');
    Route::get('settings', Admin\SettingsController::class)->name('settings');
    Route::post('settings/login', [Admin\LoginAppearanceController::class, 'update'])
        ->middleware(EnsureUserHasRole::using(UserRole::SuperAdmin))
        ->name('settings.login.update');
    Route::put('settings/calculator', [Admin\CalculatorSettingsController::class, 'update'])
        ->middleware(EnsureUserHasRole::using(UserRole::SuperAdmin))
        ->name('settings.calculator.update');
    Route::get('profile', Admin\ProfileController::class)->name('profile');
});

Route::middleware(['auth', 'verified', EnsureUserHasRole::using(UserRole::Student)])->prefix('student')->name('student.')->group(function () {
    Route::get('dashboard', Student\DashboardController::class)->name('dashboard');
    Route::get('courses', [Student\CourseController::class, 'index'])->name('courses.index');
    Route::get('courses/{course}', [Student\CourseController::class, 'show'])->name('courses.show');
    Route::get('documentation', Student\DocumentationController::class)->name('documentation');
    Route::get('certificates', Student\CertificateController::class)->name('certificates');
    Route::get('calculator', Student\CalculatorController::class)->name('calculator');
    Route::get('temperatures', Student\TemperatureController::class)->name('temperatures');
    Route::get('materials', Student\MaterialController::class)->name('materials');
    Route::get('providers', Student\ProviderController::class)->name('providers');
    Route::get('profile', [Student\ProfileController::class, 'show'])->name('profile');
    Route::patch('profile', [Student\ProfileController::class, 'update'])->name('profile.update');
    Route::get('terms', [Student\TermsController::class, 'show'])->name('terms.show');
    Route::post('terms', [Student\TermsController::class, 'store'])->name('terms.store');
    Route::patch('terms', [Student\TermsController::class, 'update'])->name('terms.update');
});
