<?php

use App\Http\Controllers\EventController;
use Illuminate\Support\Facades\Route;


Route::get('/events',[EventController::class,'index'])->name('events.index');
Route::get('/events/create',[EventController::class, ''])->name('events.create');
Route::get('/events/{event}',[EventController::class,'show'])->name('events.show');
Route::post('/events',[EventController::class,''])->name('events.store');