<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TeamController;
use App\Http\Controllers\ApplicationController;
use App\Http\Controllers\mediacontroller;

Route::get('/apply', [ApplicationController::class, 'create'])
    ->name('apply.create');

Route::post('/apply', [ApplicationController::class, 'store'])
    ->name('apply.store');

Route::get('/gallery', [mediacontroller::class, 'media'])
    ->name('gallery.media');    

Route::get('/', function () {
    return view('welcome');})->name('welcome');


Route::get('/team', [TeamController::class, 'members'])
    ->name('Team');

Route::get('/team/{id}', [TeamController::class, 'show'])->name('teams.show');    
