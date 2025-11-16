<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CandidateController;
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\VoterdashboardController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\VotingRoundController;
Route::get('/votetable', [CandidateController::class, 'index']);
Route::get('/vote/{id}', [CandidateController::class, 'vote'])->name('vote');
// Show form to add a candidate
Route::get('/admin/candidates/create', [CandidateController::class, 'create'])->name('candidates.create');
Route::post('/admin/candidates/store', [CandidateController::class, 'store'])->name('candidates.store');
Route::get('/', function () {
    return view('welcome');
});

Route::get('/login',[LoginController::class,'showLoginForm'])->name('login');
Route::post('/login',[LoginController::class,'login'])->name('voter.login');


Route::get('/register', [RegisterController::class, 'showRegisterForm'])->name('register');
Route::post('/register',[RegisterController::class, 'register'])->name('voter.register');

//show the candidates
Route::get('/voterdashboard',[VoterdashboardController::class, 'showdashboard'])->name('voter.dashboard');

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
