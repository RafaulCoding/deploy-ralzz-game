<?php

use App\Http\Controllers\HomeController;
use App\Http\Controllers\GameController;
use App\Http\Controllers\OrderController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/games', [GameController::class, 'index'])->name('games.index');
Route::get('/games/{slug}', [GameController::class, 'show'])->name('games.show');
Route::get('/order/{slug}', [OrderController::class, 'create'])->name('order.create');
Route::post('/order/{slug}', [OrderController::class, 'store'])->name('order.store');
Route::get('/order/success/{order}', [OrderController::class, 'success'])->name('order.success');
Route::get('/cara-order', [HomeController::class, 'howTo'])->name('how-to');
Route::get('/faq', [HomeController::class, 'faq'])->name('faq');