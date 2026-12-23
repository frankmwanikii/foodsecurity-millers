<?php

use App\Http\Controllers\EnquiryController;
use App\Http\Controllers\PageController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PageController::class, 'home'])->name('home');
Route::get('/about-us', [PageController::class, 'about'])->name('about');
Route::get('/maize-flour', [PageController::class, 'maize'])->name('maize');
Route::get('/manna-mifugo', [PageController::class, 'feeds'])->name('feeds');
Route::redirect('/manna-mifugo-feed-suppliers-nanyuki', '/manna-mifugo', 301);
Route::get('/partnership', [PageController::class, 'partnership'])->name('partnership');
Route::get('/media-centre', [PageController::class, 'media'])->name('media');
Route::get('/contact-us', [PageController::class, 'contact'])->name('contact');
Route::get('/outlets', [PageController::class, 'outlets'])->name('outlets');
Route::get('/vacancies', [PageController::class, 'vacancies'])->name('vacancies');
Route::get('/privacy-policy', [PageController::class, 'privacy'])->name('privacy');
Route::get('/terms-and-conditions', [PageController::class, 'terms'])->name('terms');

Route::post('/contact-us', [EnquiryController::class, 'contact'])->name('contact.store');
Route::post('/partnership', [EnquiryController::class, 'partnership'])->name('partnership.store');
Route::post('/newsletter', [EnquiryController::class, 'newsletter'])->name('newsletter.store');
