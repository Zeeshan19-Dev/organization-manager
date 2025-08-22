<?php

use App\Http\Controllers\ContactController;
use App\Http\Controllers\ContactMetaController;
use App\Http\Controllers\ContactNoteController;
use App\Http\Controllers\OrganizationController;
use App\Http\Controllers\ProfileController;
use Illuminate\Foundation\Application;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

// Health check route
Route::get('/healthz', function () {
    return response()->json(['ok' => true]);
});

Route::get('/', function () {
    return Inertia::render('Welcome', [
        'canLogin' => Route::has('login'),
        'canRegister' => Route::has('register'),
        'laravelVersion' => Application::VERSION,
        'phpVersion' => PHP_VERSION,
    ]);
});

Route::get('/dashboard', function () {
    // Get current organization for role-based UI
    $currentOrg = app(\App\Services\CurrentOrganization::class)->get();
    
    return Inertia::render('Dashboard', [
        'currentOrganization' => $currentOrg,
    ]);
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Test job route for Horizon
    Route::get('/test-job', function () {
        \App\Jobs\ProcessContact::dispatch('Test Contact', 'test');

        return response()->json(['message' => 'Job dispatched successfully']);
    })->name('test.job');

    // Organizations
    Route::get('/organizations', [OrganizationController::class, 'index'])->name('organizations.index');
    Route::post('/organizations', [OrganizationController::class, 'store'])->name('organizations.store');
    Route::get('/organizations/{organization}/edit', [OrganizationController::class, 'edit'])->name('organizations.edit');
    Route::put('/organizations/{organization}', [OrganizationController::class, 'update'])->name('organizations.update');
    Route::post('/organizations/{organization}/switch', [OrganizationController::class, 'switch'])->name('organizations.switch');
    Route::delete('/organizations/{organization}', [OrganizationController::class, 'destroy'])->name('organizations.destroy');

    // Contacts
    Route::resource('contacts', ContactController::class);
    Route::post('/contacts/{contact}/duplicate', [ContactController::class, 'duplicate'])->name('contacts.duplicate');

    // Notes
    Route::post('/contacts/{contact}/notes', [ContactNoteController::class, 'store'])->name('notes.store');
    Route::put('/notes/{note}', [ContactNoteController::class, 'update'])->name('notes.update');
    Route::delete('/notes/{note}', [ContactNoteController::class, 'destroy'])->name('notes.destroy');

    // Meta
    Route::post('/contacts/{contact}/meta', [ContactMetaController::class, 'store'])->name('meta.store');
    Route::delete('/meta/{meta}', [ContactMetaController::class, 'destroy'])->name('meta.destroy');
});

require __DIR__.'/auth.php';
