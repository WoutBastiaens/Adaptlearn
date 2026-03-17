<?php

use App\Http\Controllers\StudySessionController;
use App\Models\StudySession;
use Illuminate\Support\Facades\Route;

Route::view('/', 'welcome')->name('home');

Route::get('/dashboard', function () {
    $studySessions = StudySession::query()
        ->latest()
        ->take(5)
        ->get();

    $totalSessions = StudySession::query()->count();
    $generatedSessions = StudySession::query()->where('status', 'generated')->count();
    $completedSessions = StudySession::query()->where('status', 'completed')->count();

    return view('dashboard', [
        'studySessions' => $studySessions,
        'totalSessions' => $totalSessions,
        'generatedSessions' => $generatedSessions,
        'completedSessions' => $completedSessions,
    ]);
})->name('dashboard');

Route::get('/study-sessions/create', [StudySessionController::class, 'create'])->name('study-sessions.create');
Route::post('/study-sessions', [StudySessionController::class, 'store'])->name('study-sessions.store');
Route::get('/study-sessions/{studySession}', [StudySessionController::class, 'show'])->name('study-sessions.show');
Route::post('/study-sessions/{studySession}/submit', [StudySessionController::class, 'submit'])->name('study-sessions.submit');
