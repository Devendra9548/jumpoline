<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\frontController;

Route::get('/safty', [frontController::class, 'websecure']);
Route::get('/destroy', [frontController::class, 'destroy']);

Route::middleware(['safty'])->group(function () {
Route::get('/', [frontController::class, 'home'])->name('home');
Route::get('activities', [frontController::class, 'activities'])->name('activities');
Route::get('parties', [frontController::class, 'parties'])->name('parties');
Route::get('book-ticket', [frontController::class, 'ticketbooking'])->name('ticketbooking');
Route::get('blogs', [frontController::class, 'blogs'])->name('blogs');
Route::get('blogs/{slug}', [frontController::class, 'singleblogs']);
Route::get('contact-us', [frontController::class, 'contactUs'])->name('contactus');
Route::post('booking-success', [frontController::class, 'bookingSuccess']);
Route::post('partybook-success', [frontController::class, 'PartyFormBooking']);
Route::post('needhelp-success', [frontController::class, 'needHelpSuccess']);
});