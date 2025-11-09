<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CandidateController;

Route::get('/', [CandidateController::class, 'index']);
Route::get('/vote/{id}', [CandidateController::class, 'vote'])->name('vote');
// Show form to add a candidate
Route::get('/admin/candidates/create', [CandidateController::class, 'create'])->name('candidates.create');

// Store candidate in database
Route::post('/admin/candidates/store', [CandidateController::class, 'store'])->name('candidates.store');
/*
Route::get('/', function () {
    return view('welcome');
});*/
