<?php

use Illuminate\Support\Facades\Route;
use Livewire\Volt\Volt;
use App\Http\Controllers\Staff\EventController;
use App\Http\Controllers\Staff\DashboardController;
use App\Http\Controllers\Staff\AlumniController;
use App\Http\Controllers\Staff\SummaryController;

Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::get('dashboard', function () {
    $user = auth()->user();

    if ($user->userrole === 'alumni') {
        return redirect()->route('alumni.dashboard');
    } elseif ($user->userrole === 'staff') {
        return redirect()->route('staff.dashboard');
    }

    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware(['auth'])->group(function () {
    Route::redirect('settings', 'settings/profile');

    Volt::route('settings/profile', 'settings.profile')->name('settings.profile');
    Volt::route('settings/password', 'settings.password')->name('settings.password');
    Volt::route('settings/appearance', 'settings.appearance')->name('settings.appearance');
});

Route::middleware(['auth', 'staff'])->group(function () {
    Route::get('staff/events', [EventController::class, 'index'])->name('staff.events');
    Route::post('staff/events', [EventController::class, 'store'])->name('staff.event.store');
    Route::get('staff/events/{event}/edit', [EventController::class, 'edit'])->name('staff.events.edit');
    Route::put('staff/events/{event}', [EventController::class, 'update'])->name('staff.events.update');
    Route::delete('staff/events/{event}', [EventController::class, 'destroy'])->name('staff.events.destroy');
    Route::get('staff/dashboard', [DashboardController::class, 'index'])->name('staff.dashboard');

    Route::get('staff/manage-alumni', [AlumniController::class, 'manage'])->name('staff.manage-alumni');
    Route::get('staff/alumni/export-pdf', [AlumniController::class, 'exportPDF'])->name('staff.alumni.export.pdf');
    Route::post('staff/events/send-email', [EventController::class, 'sendEmail']);

    Route::get('staff/alumni-summary', [SummaryController::class, 'index'])->name('staff.alumni-summary');
    Route::get('staff/alumni/chart-data', [SummaryController::class, 'chartData'])->name('staff.alumni.chart.data');
});

// Add alumni routes
Route::middleware(['auth', 'alumni'])->group(function () {
    Route::get('alumni/dashboard', [App\Http\Controllers\Alumni\DashboardController::class, 'index'])->name('alumni.dashboard');
    Route::get('alumni/events', [App\Http\Controllers\Alumni\EventController::class, 'index'])->name('alumni.events');
    Route::post('alumni/events', [App\Http\Controllers\Alumni\EventController::class, 'store'])->name('alumni.event.store');
    Route::get('alumni/details', [App\Http\Controllers\Alumni\DetailsController::class, 'index'])->name('alumni.details');

    Route::get('alumni/events/{event}/edit', [App\Http\Controllers\Alumni\EventController::class, 'edit'])->name('alumni.events.edit');
    Route::put('alumni/events/{event}', [App\Http\Controllers\Alumni\EventController::class, 'update'])->name('alumni.events.update');
    Route::delete('alumni/events/{event}', [App\Http\Controllers\Alumni\EventController::class, 'destroy'])->name('alumni.events.destroy');

    Route::put('/alumni/{id}', [App\Http\Controllers\Alumni\DetailsController::class, 'update'])->name('alumni.update');
    Route::post('/alumni', [App\Http\Controllers\Alumni\DetailsController::class, 'store'])->name('alumni.store');
});

require __DIR__ . '/auth.php';
