<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::view('/rooms', 'rooms.index')->name('rooms.index');

    Route::view('/bookings', 'bookings.index')->name('bookings.index');
    Route::view('/bookings/create', 'bookings.create')->name('bookings.create');

    Route::post('/bookings', function () {
        return redirect()->route('bookings.index')->with('success', 'Booking created successfully!');
    })->name('bookings.store');

    Route::view('/customers', 'customers.index')->name('customers.index');

    Route::view('/payments', 'payments.index')->name('payments.index');
});

require __DIR__.'/auth.php';