<?php

// routes/web.php

use App\Http\Controllers\SuratJalanController;
use App\Http\Controllers\SuratKembaliController;
use App\Http\Controllers\InvoiceController;
use App\Http\Controllers\BeritaAcaraController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\AuthController;

// ─── Guest Only ───────────────────────────────────────────────────────────────
Route::middleware('guest.crm')->group(function () {
    Route::get('/login', [AuthController::class , 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class , 'login']);
});
// ─── Auth Required ────────────────────────────────────────────────────────────
Route::middleware('auth.crm')->group(function () {

    // Dashboard
    Route::get('/', [DashboardController::class , 'index'])->name('home');
    Route::get('/dashboard', [DashboardController::class , 'index'])->name('dashboard');

    // User Management (Admin only)
    Route::middleware('admin')->group(function () {
        Route::get('users', [UserController::class , 'index'])->name('users.index');
        Route::get('users/create', [UserController::class , 'create'])->name('users.create');
        Route::post('users', [UserController::class , 'store'])->name('users.store');
        Route::get('users/{id}/edit', [UserController::class , 'edit'])->name('users.edit');
        Route::put('users/{id}', [UserController::class , 'update'])->name('users.update');
        Route::delete('users/{id}', [UserController::class , 'destroy'])->name('users.destroy');
    });

    // Surat Jalan
    Route::get('surat-jalan/cetak', [SuratJalanController::class , 'cetak'])->name('surat-jalan.cetak');
    Route::get('surat-jalan/data', [SuratJalanController::class , 'getData'])->name('surat-jalan.data');
    Route::get('surat-jalan/{id}/pdf', [SuratJalanController::class , 'downloadPdf'])->name('surat-jalan.pdf');
    Route::resource('surat-jalan', SuratJalanController::class);

    // Surat Kembali
    Route::get('surat-kembali/cetak', [SuratKembaliController::class , 'cetak'])->name('surat-kembali.cetak');
    Route::get('surat-kembali/data', [SuratKembaliController::class , 'getData'])->name('surat-kembali.data');
    Route::get('surat-kembali/{id}/pdf', [SuratKembaliController::class , 'downloadPdf'])->name('surat-kembali.pdf');
    Route::resource('surat-kembali', SuratKembaliController::class);

    // Invoice
    Route::get('invoice/data', [InvoiceController::class , 'getData'])->name('invoice.data');
    Route::get('invoice/{id}/pdf', [InvoiceController::class , 'downloadPdf'])->name('invoice.pdf');
    Route::patch('invoice/{id}/status', [InvoiceController::class , 'updateStatus'])->name('invoice.status');
    Route::resource('invoice', InvoiceController::class);

    // Berita Acara
    Route::get('berita-acara/data', [BeritaAcaraController::class , 'getData'])->name('berita-acara.data');
    Route::get('berita-acara/{id}/pdf', [BeritaAcaraController::class , 'downloadPdf'])->name('berita-acara.pdf');
    Route::resource('berita-acara', BeritaAcaraController::class);

    // Project
    Route::get('project/data', [ProjectController::class , 'getData'])->name('project.data');
    Route::resource('project', ProjectController::class);

    // Customer
    Route::get('customer', [CustomerController::class , 'index'])->name('customer.index');
    Route::get('customer/{id}', [CustomerController::class , 'show'])->name('customer.show');
    Route::post('customer/{id}/pic', [CustomerController::class , 'storePic'])->name('customer.storePic');
    Route::delete('customer/{custId}/pic/{picId}', [CustomerController::class , 'destroyPic'])->name('customer.destroyPic');

    // Settings
    Route::get('/settings', fn() => view('settings'))->name('settings');

});

Route::post('/logout', [AuthController::class , 'logout'])->name('logout');
