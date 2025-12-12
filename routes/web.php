<?php

use App\Http\Controllers\RidesController;
use App\Http\Controllers\TestController;
use App\Http\Middleware\Test;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::get('/', function () {
    return Inertia::render('welcome');
})->name('home')->middleware(Test::class);;

Route::get('/rides', [RidesController::class, 'index'])->name('rides');

Route::get('/index', [TestController::class, 'show'])->name('main');

Route::get('/user/create', [TestController::class, 'create'])->name('user_create');

Route::get('/user/delete', [TestController::class, 'delete'])->name('user_delete');

Route::get('/user/first_or_create', [TestController::class, 'firstOrCreate'])->name('user_or_create');

Route::get('/user/update_or_create', [TestController::class, 'updateOrCreate'])->name('update_or_create');

Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
