<?php

use Illuminate\Support\Facades\Route;

Route::view('/', 'home')->name('home');
Route::view('/about', 'about')->name('about');
Route::view('/academics', 'academics')->name('academics');
Route::view('/infrastructure', 'infrastructure')->name('infrastructure');
Route::view('/admission', 'admission')->name('admission');
Route::view('/careers', 'careers')->name('careers');
Route::view('/contact-us', 'contact')->name('contact');
Route::get('/events', fn () => view('events', ['sections' => config('gallery')]))->name('events');
Route::get('/gallery', fn () => view('gallery', ['sections' => config('live-gallery')]))->name('gallery');
Route::view('/achievements', 'achievements')->name('achievements');
