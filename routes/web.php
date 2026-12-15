<?php

use App\Http\Controllers\ContactController;
use Illuminate\Support\Facades\Route;

Route::view('/', 'home')->name('home');
Route::view('/our-mission', 'mission')->name('mission');
Route::view('/our-impact', 'impact')->name('impact');
Route::view('/what-we-do', 'programs')->name('programs');
Route::view('/village-library-activities', 'library-activities')->name('library-activities');
Route::view('/about-us', 'about')->name('about');
Route::view('/our-founders', 'founders')->name('founders');
Route::view('/get-involved', 'involved')->name('involved');
Route::view('/questions', 'questions')->name('questions');

Route::middleware('web')->group(function (): void {
    Route::view('/contact', 'contact')->name('contact');
    Route::post('/contact', [ContactController::class, 'store'])
        ->middleware('throttle:5,1')
        ->name('contact.send');
});
