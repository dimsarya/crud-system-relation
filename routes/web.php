<?php

use App\Http\Controllers\SekolahController;
use App\Http\Controllers\TeamMasakController;
use App\Http\Controllers\MenuController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/teammasak', [TeamMasakController::class, 'index'])
    ->name('team.masak');

Route::post('/teammasak/store', [TeamMasakController::class, 'store'])
    ->name('team.masak.store');

Route::put('/teammasak/update/{id}', [TeamMasakController::class, 'update'])
    ->name('team.masak.update');

Route::delete('/teammasak/delete/{id}', [TeamMasakController::class, 'destroy'])
    ->name('team.masak.destroy');

Route::post('/teammasak/delete/selected', [TeamMasakController::class, 'deleteSelected'])
    ->name('team.masak.deleteSelected');


Route::get('/sekolah', [SekolahController::class, 'index'])->name(('sekolah'));
Route::post('/sekolah', [SekolahController::class, 'store'])->name('sekolah.store');
Route::put('/sekolah/{id}', [SekolahController::class, 'update'])->name('sekolah.update');
Route::delete('/sekolah/{id}', [SekolahController::class, 'destroy'])->name('sekolah.destroy');
Route::delete('/sekolah/delete/selected', [SekolahController::class, 'deleteSelected'])->name('sekolah.deleteSelected');

Route::get('/menu', [MenuController::class, 'index'])
    ->name('menu');

Route::post('/menu/store', [MenuController::class, 'store'])
    ->name('menu.store');

Route::put('/menu/update/{id}', [MenuController::class, 'update'])
    ->name('menu.update');

Route::delete('/menu/delete/{id}', [MenuController::class, 'destroy'])
    ->name('menu.destroy');

Route::delete('/menu/delete/selected', [MenuController::class, 'deleteSelected'])
    ->name('menu.deleteSelected');