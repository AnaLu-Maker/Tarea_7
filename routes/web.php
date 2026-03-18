<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SubjectController;
use App\Http\Controllers\ActivityController;

Route::get('/', fn() => redirect()->route('subjects.index'));

Route::resource('subjects', SubjectController::class);

Route::get('subjects/{subject}/activities/create', [ActivityController::class, 'create'])
    ->name('activities.create');
Route::post('subjects/{subject}/activities', [ActivityController::class, 'store'])
    ->name('activities.store');
Route::get('subjects/{subject}/activities/{activity}/edit', [ActivityController::class, 'edit'])
    ->name('activities.edit');
Route::put('subjects/{subject}/activities/{activity}', [ActivityController::class, 'update'])
    ->name('activities.update');
Route::delete('subjects/{subject}/activities/{activity}', [ActivityController::class, 'destroy'])
    ->name('activities.destroy');