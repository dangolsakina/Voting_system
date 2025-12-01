<?php

use App\Http\Controllers\RegisterAdminController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CandidateController;
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\VoterdashboardController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\VotingRoundController;
use App\Http\Controllers\AdminController;
Route::get('/votetable', [CandidateController::class, 'index'])->name('candidates.index');
Route::get('/vote/{id}', [CandidateController::class, 'vote'])->name('vote');
// Show form to add a candidate
Route::get('/admin/candidates/create', [CandidateController::class, 'create'])->name('candidates.create');
Route::post('/admin/candidates/store', [CandidateController::class, 'store'])->name('candidates.store');
Route::get('/', function () {
    return view('welcome');
});
Route::get('/admin/voter/reject/{id}',[AdminController::class,'reject'])->name('admin.reject');
Route::get('/admin/voter/approve/{id}',[AdminController::class,'approve'])->name('admin.approve');
Route::get('/admin/voter/pending',[AdminController::class,'pending'])->name('admin.pending');



Route::get('/login',[LoginController::class,'showLoginForm'])->name('login');
Route::post('/login',[LoginController::class,'login'])->name('voter.login');
Route::get('/register', [RegisterController::class, 'showRegisterForm'])->name('register');
Route::post('/register',[RegisterController::class, 'register'])->name('voter.register');

Route::get('/admin/register',[RegisterAdminController::class, 'showAdminRegister'])->name('adminregister');
Route::post('/admin/register',[RegisterAdminController::class, 'adminregister'])->name('admin.register');

//show the candidates
Route::get('/voterdashboard',[VoterdashboardController::class, 'showdashboard'])->name('voter.dashboard');

Route::get('/admindashboard',[AdminController::class,'admindashboard'])->name('admins.dashboard');

//for submiting vote
Route::post('/voterdashboard/vote/{candidateId}', [VoterdashboardController::class, 'store'])->name('vote.cast');
Route::get('/voter/history', [VoterdashboardController::class, 'voteHistory'])->name('voter.history')->middleware('auth');
Route::post('/logout', function () {
    Auth::logout();
    request()->session()->invalidate();
    request()->session()->regenerateToken();
    return redirect('/'); // redirect to your welcome page or login page
})->name('logout');
Route::get('/round/create', [VotingRoundController::class, 'showCreateForm'])->name('round.create');
Route::post('/round/create', [VotingRoundController::class, 'createRound'])->name('round.store');
Route::post('/round/{id}/close', [VotingRoundController::class, 'closeRound'])->name('round.close');
Route::get('/rounds', [VotingRoundController::class, 'index'])->name('rounds.index');

//admin edit
Route::get('/admin/candidates', [CandidateController::class, 'manageCandidates'])
    ->name('candidates.manage');

Route::get('/candidates/{id}/edit', [CandidateController::class, 'edit'])
    ->name('candidates.edit');

Route::put('/candidates/{id}', [CandidateController::class, 'update'])
    ->name('candidates.update');

Route::delete('/candidates/{id}', [CandidateController::class, 'destroy'])
    ->name('candidates.destroy');
