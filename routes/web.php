<?php

use App\Http\Controllers\Admin\AcademicYearController;
use App\Http\Controllers\Admin\RayonController;
use App\Http\Controllers\Admin\SubjectController;
use App\Http\Controllers\AttachmentController;
use App\Http\Controllers\ClassroomController;
use App\Http\Controllers\GuruController;
use App\Http\Controllers\PembimbingController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SiswaController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/', [UserController::class, 'landing'])->name('landing');
Route::get('/login', [UserController::class, 'index'])->name('login');
Route::get('/register', [UserController::class, 'register'])->name('register');
Route::post('/register', [UserController::class, 'store'])->name('register.store');
Route::post('/login', [UserController::class, 'authentication'])->name('login.auth');
Route::post('/logout', [UserController::class, 'logout'])->name('logout');

Route::middleware(['auth'])->group(function () {
    Route::get('/attachments/assignments/{id}', [AttachmentController::class, 'assignment'])->name('attachments.assignment');
    Route::get('/attachments/submissions/{id}', [AttachmentController::class, 'submission'])->name('attachments.submission');

    Route::get('/profil', [ProfileController::class, 'show'])->name('profile.show');
    Route::get('/profil/export-pdf', [ProfileController::class, 'exportPdf'])->name('profile.export-pdf');
    Route::put('/profil', [ProfileController::class, 'update'])->name('profile.update');
    Route::post('/profil/rayon', [ProfileController::class, 'joinRayon'])->name('profile.rayon.join');
    Route::post('/profil/rayon/leave', [ProfileController::class, 'leaveRayon'])->name('profile.rayon.leave');
});

// ADMIN
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [ClassroomController::class, 'index'])->name('dashboard');

    Route::post('/classrooms', [ClassroomController::class, 'store'])->name('classrooms.store');
    Route::put('/classrooms/{id}', [ClassroomController::class, 'update'])->name('classrooms.update');
    Route::get('/classrooms/export/excel', [ClassroomController::class, 'exportExcel'])->name('classrooms.export.excel');
    Route::get('/classrooms/export/pdf', [ClassroomController::class, 'exportPdf'])->name('classrooms.export.pdf');
    Route::get('/classrooms/{id}', [ClassroomController::class, 'show'])->name('classrooms.show');
    Route::patch('/classrooms/{id}/code', [ClassroomController::class, 'regenerateCode'])->name('classrooms.code');
    Route::delete('/classrooms/{id}', [ClassroomController::class, 'destroy'])->name('classrooms.destroy');

    Route::post('/classrooms/{classroomId}/subjects', [SubjectController::class, 'store'])->name('subjects.store');
    Route::patch('/subjects/{id}/code', [SubjectController::class, 'regenerateCode'])->name('subjects.code');
    Route::put('/subjects/{id}', [SubjectController::class, 'update'])->name('subjects.update');
    Route::delete('/subjects/{id}', [SubjectController::class, 'destroy'])->name('subjects.destroy');

    Route::get('/rayons', [RayonController::class, 'index'])->name('rayons.index');
    Route::post('/rayons', [RayonController::class, 'store'])->name('rayons.store');
    Route::put('/rayons/{id}', [RayonController::class, 'update'])->name('rayons.update');
    Route::patch('/rayons/{id}/kode', [RayonController::class, 'regenerateCode'])->name('rayons.code');
    Route::delete('/rayons/{id}', [RayonController::class, 'destroy'])->name('rayons.destroy');

    Route::get('/academic-years', [AcademicYearController::class, 'index'])->name('academic-years.index');
    Route::post('/academic-years', [AcademicYearController::class, 'store'])->name('academic-years.store');
    Route::put('/academic-years/{id}', [AcademicYearController::class, 'update'])->name('academic-years.update');
    Route::delete('/academic-years/{id}', [AcademicYearController::class, 'destroy'])->name('academic-years.destroy');
});

// GURU
Route::middleware(['auth', 'role:guru'])->prefix('guru')->name('guru.')->group(function () {
    Route::get('/dashboard', [GuruController::class, 'dashboard'])->name('dashboard');
    Route::get('/pembimbing/dashboard', [PembimbingController::class, 'dashboard'])->name('pembimbing.dashboard');
    Route::get('/pembimbing/export', [PembimbingController::class, 'export'])->name('pembimbing.export');
    Route::post('/join-subject', [GuruController::class, 'joinSubject'])->name('join');
    Route::get('/subjects/{id}', [GuruController::class, 'showSubject'])->name('subjects.show');
    Route::get('/assignments/{id}', [GuruController::class, 'showAssignment'])->name('assignments.show');
    Route::get('/subjects/{id}/progress', [GuruController::class, 'progress'])->name('subjects.progress');
    Route::get('/subjects/{id}/progress/export', [GuruController::class, 'exportProgress'])->name('subjects.progress.export');
    Route::post('/subjects/{subjectId}/assignments', [GuruController::class, 'storeAssignment'])->name('assignments.store');
    Route::patch('/assignments/{id}', [GuruController::class, 'updateAssignment'])->name('assignments.update');
    Route::patch('/assignments/{id}/deadline', [GuruController::class, 'updateAssignmentDeadline'])->name('assignments.deadline');
    Route::delete('/assignments/{id}', [GuruController::class, 'destroyAssignment'])->name('assignments.destroy');
    Route::patch('/submissions/{submissionId}/grade', [GuruController::class, 'gradeSubmission'])->name('submissions.grade');
});

// SISWA
Route::middleware(['auth', 'role:siswa'])->prefix('siswa')->name('siswa.')->group(function () {
    Route::get('/dashboard', [SiswaController::class, 'dashboard'])->name('dashboard');
    Route::post('/join-class', [SiswaController::class, 'joinClass'])->name('join');
    Route::post('/leave-class', [SiswaController::class, 'leaveClass'])->name('leave');
    Route::get('/subjects/{id}', [SiswaController::class, 'showSubject'])->name('subjects.show');
    Route::get('/assignments/{id}', [SiswaController::class, 'showAssignment'])->name('assignments.show');
    Route::post('/assignments/{assignmentId}/read', [SiswaController::class, 'markMaterialRead'])->name('assignments.read');
    Route::post('/assignments/{assignmentId}/submit', [SiswaController::class, 'submitAssignment'])->name('assignments.submit');
});
