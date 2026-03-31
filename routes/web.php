<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AppointmentController;

Route::get('/', function () {
    return redirect()->route('appointments.index');
});

Route::resource('appointments', AppointmentController::class)->only(['index', 'create', 'store']);
Route::post('appointments/{appointment}/cancel', [AppointmentController::class, 'cancel'])->name('appointments.cancel');


