<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\GameController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\AboutController;

Route::get('/', [HomeController::class, 'home'])->name('home');
Route::get('/game', [GameController::class, 'game'])->name('game');
Route::get('/add-game', [GameController::class, 'addGame'])->name('game.add');
Route::get('/category', [CategoryController::class, 'category'])->name('category');
Route::get('/add-category', [CategoryController::class, 'addCategory'])->name('category.add');
Route::get('/about', [AboutController::class, 'about'])->name('about');

Route::post('/add-game-submit', [GameController::class, 'addGameSubmit'])->name('game.add-game-submit');
Route::post('/add-category-submit', [CategoryController::class, 'addcategorySubmit'])->name('category.add-category-submit');