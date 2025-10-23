<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\EventsController;
use App\Http\Controllers\RegistrationController;
use App\Http\Controllers\WebhookController;

Route::get('/', [EventsController::class,'index'])->name('events.index');

Route::get('/events/create', [EventsController::class,'create'])->name('events.create');
Route::post('/events', [EventsController::class,'store'])->name('events.store');

Route::get('/events/{event}/register', [RegistrationController::class,'show'])->name('events.register.show');
Route::post('/events/{event}/register', [RegistrationController::class,'register'])->name('events.register');
Route::get('/events/{event}/register/confirm/{attendee}', [RegistrationController::class,'confirm'])->name('events.register.confirm');

// Webhook endpoint (Eventbrite will POST here)
Route::post('/webhooks/eventbrite', [WebhookController::class,'handle'])->name('webhooks.eventbrite');

// Demo helper to simulate EB callback/payment success (only for mock)
Route::post('/simulate/eb/success', [WebhookController::class,'simulatePaymentSuccess'])->name('simulate.eb.success');

// Route::get('/', function () {
//     return view('welcome');
// });
