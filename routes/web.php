<?php

use App\Http\Controllers\DepartmentController;
use App\Http\Controllers\ProfessorController;
use App\Models\Professor;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('professors.index');
});

Route::get('/professors', [ProfessorController::class, 'index'])->name('professors.index');
Route::post('/professors', [ProfessorController::class, 'store'])->name('professors.store');
Route::put('/professors/{professor}', [ProfessorController::class, 'update'])->name('professors.update');
Route::patch('/professors/{professor}/url', [ProfessorController::class, 'updateUrl'])->name('professors.update-url');
Route::patch('/professors/{professor}/department', [ProfessorController::class, 'updateDepartment'])->name('professors.update-department');
Route::delete('/professors/{professor}', [ProfessorController::class, 'destroy'])->name('professors.destroy');

Route::post('/departments', [DepartmentController::class, 'store'])->name('departments.store');
Route::put('/departments/{department}', [DepartmentController::class, 'update'])->name('departments.update');
Route::delete('/departments/{department}', [DepartmentController::class, 'destroy'])->name('departments.destroy');

Route::get('/print', [ProfessorController::class, 'printPreview'])->name('professors.print');
Route::post('/print/logos', [ProfessorController::class, 'uploadBadgeLogos'])->name('professors.print.logos.upload');
Route::delete('/print/logos', [ProfessorController::class, 'clearBadgeLogos'])->name('professors.print.logos.clear');

Route::get('/faculty/{professor}', function (Professor $professor) {
    return response($professor->full_title, 200, ['Content-Type' => 'text/plain; charset=utf-8']);
})->name('professors.show-placeholder');
