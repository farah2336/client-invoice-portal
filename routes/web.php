<?php
use App\Http\Controllers\ClientController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\InvoiceController;
use Illuminate\Support\Facades\Route;

// Route::get('/', function () {   
//     return view('welcome');
// });
// Route::get('/test-layout', function () {
//     return view('layouts.app');
// });
// Route::get('/', function () {
//     return view('layouts.app');
// })->name('dashboard');

// Route::get('/clients', fn () => 'Clients Index')->name('clients.index');
// Route::get('/clients/create', fn () => 'Clients Create')->name('clients.create');
// Route::get('/invoices', fn () => 'Invoices Index')->name('invoices.index');
// Route::get('/invoices/create', fn () => 'Invoices Create')->name('invoices.create');
Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
Route::get('/dashboard', [DashboardController::class, 'index']);

Route::resource('clients', ClientController::class);
Route::resource('invoices', InvoiceController::class);
Route::get('/invoices/{invoice}/pdf', [InvoiceController::class, 'downloadPdf'])->name('invoices.pdf');

// Route::middleware(['auth'])->group(function () {
//     // ... existing dashboard route
//     Route::resource('clients', ClientController::class)->except(['show']);
// });