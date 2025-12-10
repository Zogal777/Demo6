<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\UserController;
use Illuminate\Foundation\Application;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;
use App\Http\Controllers\ClientController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\InvoiceController;

Route::get('/', function () {
    return Inertia::render('Welcome', [
        'canLogin' => Route::has('login'),
        'canRegister' => Route::has('register'),
        'laravelVersion' => Application::VERSION,
        'phpVersion' => PHP_VERSION,
    ]);
});

Route::get('/dashboard', function () {
    return Inertia::render('Dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/users', [UserController::class, 'index'])->name('users');
    Route::get('/users/{id}/edit', [UserController::class, 'edit'])->name('users.edit');
    Route::patch('/users/{id}', [UserController::class, 'update'])->name('users.update');
    Route::patch('/users/{id}/password', [UserController::class, 'updatePassword'])->name('users.updatePassword');
    Route::delete('/users/{id}', [UserController::class, 'destroy'])->name('users.destroy');
});

Route::middleware(['auth', 'verified'])->group(function () {

    Route::get('/clients', [ClientController::class, 'index'])->name('clients');
    Route::get('/clients/create', [ClientController::class, 'create'])->name('clients.create');
    Route::post('/clients', [ClientController::class, 'store'])->name('clients.store');

    Route::get('/clients/{client}/edit', [ClientController::class, 'edit'])->name('clients.edit');
    Route::patch('/clients/{client}', [ClientController::class, 'update'])->name('clients.update');
    Route::delete('/clients/{client}', [ClientController::class, 'destroy'])->name('clients.destroy');

});


Route::patch('/profile/clients', [ProfileController::class, 'updateClients'])
    ->middleware(['auth'])
    ->name('profile.updateClients');


Route::get('/clients/search', [InvoiceController::class, 'search'])
    ->middleware(['auth', 'verified']);

Route::middleware(['auth', 'verified'])->group(function () {

    Route::get('/services/invoices', [InvoiceController::class, 'index'])
        ->name('services.invoices');

    Route::get('/services/create-invoice', [InvoiceController::class, 'create'])
        ->name('services.create-invoice');

    Route::post('/services/invoices', [InvoiceController::class, 'store'])
        ->name('invoices.store');

    Route::delete('/services/invoices/{invoice}', [InvoiceController::class, 'destroy'])
        ->name('invoices.destroy');
});
Route::get('/clients/search', [InvoiceController::class, 'search'])
    ->middleware(['auth', 'verified'])
    ->name('clients.search');

Route::get('/services/invoices/{invoice}/pdf', [InvoiceController::class, 'pdf'])
    ->name('invoices.pdf');

Route::get('/services/invoices/{invoice}/edit', [InvoiceController::class, 'edit'])
    ->name('invoices.edit');

Route::patch('/services/invoices/{invoice}', [InvoiceController::class, 'update'])
    ->name('invoices.update');









require __DIR__.'/auth.php';

