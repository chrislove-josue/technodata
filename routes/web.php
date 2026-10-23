<?php

use App\Http\Controllers\ContactController;
use App\Http\Controllers\JoinController;
use App\Http\Controllers\PageController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PageController::class, 'home'])->name('home');
Route::get('/service', [PageController::class, 'services'])->name('services');
Route::get('/nos-realisations', [PageController::class, 'achievements'])->name('achievements');
Route::get('/equipe', [PageController::class, 'team'])->name('team');

Route::get('/contact', [ContactController::class, 'show'])->name('contact');
Route::post('/contact', [ContactController::class, 'store'])->name('contact.send');

Route::get('/nous-rejoindre', [JoinController::class, 'show'])->name('join');
Route::post('/nous-rejoindre', [JoinController::class, 'store'])->name('join.send');
