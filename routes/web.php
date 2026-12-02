<?php

use App\Livewire\Auth\Login;
use App\Livewire\Auth\Register;
use App\Livewire\ProfileEdit;
use App\Livewire\StudentActivities;
use App\Livewire\StudentCalendar;
use App\Livewire\StudentCareers;
use App\Livewire\StudentDashboard;
use App\Livewire\StudentPeriods;
use App\Livewire\StudentSchedules;
use App\Livewire\StudentSubjects;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::view('/', 'welcome')->name('home');

Route::middleware('guest')->group(function () {
    Route::get('/register', Register::class)->name('register');
    Route::get('/login', Login::class)->name('login');
});

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', StudentDashboard::class)->name('dashboard');
    Route::get('/careers', StudentCareers::class)->name('careers');
    Route::get('/periods', StudentPeriods::class)->name('periods');
    Route::get('/subjects', StudentSubjects::class)->name('subjects');
    Route::get('/activities', StudentActivities::class)->name('activities');
    Route::get('/schedules', StudentSchedules::class)->name('schedules');
    Route::get('/calendar', StudentCalendar::class)->name('calendar');
    Route::get('/profile', ProfileEdit::class)->name('profile');
});

Route::post('/logout', function () {
    Auth::logout();

    request()->session()->invalidate();
    request()->session()->regenerateToken();

    return redirect()->route('login');
})->middleware('auth')->name('logout');
