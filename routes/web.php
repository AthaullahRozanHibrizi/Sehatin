<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

// Controller tambahan
use App\Http\Controllers\DoctorController;
use App\Http\Controllers\AppointmentController;
use App\Http\Controllers\PaymentController;

// =========================
//  HALAMAN UTAMA
// =========================
Route::get('/', function () {
    return view('welcome');
});

// Callback Midtrans (HARUS di luar auth)
Route::post('/midtrans/callback', [PaymentController::class, 'callback']);


// =========================
//  DASHBOARD
// =========================
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');


// =========================
//     PROFILE
// =========================
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});


// =========================
//       ADMIN AREA
// =========================
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {

    Route::get('/', function () {
        return view('admin.dashboard');
    })->name('dashboard');

    Route::resource('doctors', DoctorController::class);

    Route::get('/appointments', [AppointmentController::class, 'adminIndex'])->name('appointments.index');
    Route::post('/appointments/{appointment}/status', [AppointmentController::class, 'adminUpdateStatus'])
        ->name('appointments.updateStatus');
});


// =========================
//       USER AREA
// =========================
Route::middleware(['auth'])->group(function () {

    // List semua dokter
    Route::get('/browse-doctors', [AppointmentController::class, 'indexDoctors'])->name('doctors.list');

    // Booking
    Route::get('/book/{doctor}', [AppointmentController::class, 'create'])->name('appointments.create');
    Route::post('/book/{doctor}', [AppointmentController::class, 'store'])->name('appointments.store');

    // Pembayaran
    Route::get('/appointments/{appointment}/pay', [AppointmentController::class, 'pay'])->name('appointments.pay');
    Route::post('/appointments/{appointment}/pay/success', [AppointmentController::class, 'simulateSuccess'])
        ->name('appointments.pay.success');

    // History
    Route::get('/my-appointments', [AppointmentController::class, 'myAppointments'])->name('appointments.my');

    // About & Contact
    Route::view('/about', 'about')->name('about');
    Route::view('/contact', 'contact')->name('contact');
});


require __DIR__.'/auth.php';
