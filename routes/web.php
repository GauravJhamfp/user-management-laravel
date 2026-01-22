<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Middleware\AdminMiddleware;
use App\Http\Middleware\ManagerMiddleware;
use App\Http\Controllers\ManagerController;
use App\Http\Middleware\UserMiddleware;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.submit');

Route::get("/logout", [AuthController::class, 'logout'])->name('logout');
Route::get('/', [AuthController::class, 'index'])->name('home');

Route::middleware([AdminMiddleware::class])->group(function () {

     Route::get('/admin/dashboard', [AdminController::class, 'dashboard'])
        ->name('admin.dashboard');

    Route::get('/managers', [AdminController::class, 'showManagers'])
        ->name('managers.list');

    Route::get('/managers/create', [AdminController::class, 'createManagerForm'])
        ->name('managers.create.form');

    Route::post('/managers/create', [AdminController::class, 'createManager'])
        ->name('managers.create');

    Route::get('/managers/{id}/edit', [AdminController::class, 'editManagerForm'])
        ->name('managers.edit.form');

    Route::post('/managers/{id}/edit', [AdminController::class, 'editManager'])
        ->name('managers.edit');

    Route::post('/managers/{id}/delete', [AdminController::class, 'deleteManager'])
        ->name('managers.delete');
});


Route::middleware([ManagerMiddleware::class])->group(function () {

    Route::get('/users', [ManagerController::class, 'showUsers'])
        ->name('users.list');

    Route::get('/users/create', [ManagerController::class, 'createUsersForm'])
        ->name('users.create.form');

    Route::post('/users/create', [ManagerController::class, 'createUsers'])
        ->name('users.create');

    Route::get('/users/{id}/edit', [ManagerController::class, 'editUsersForm'])
        ->name('users.edit.form');

    Route::post('/users/{id}/edit', [ManagerController::class, 'editUsers'])
        ->name('users.edit');

    Route::post('/users/{id}/delete', [ManagerController::class, 'deleteUsers'])
        ->name('users.delete');
});


Route::middleware([UserMiddleware::class])->group(function () {

    Route::get('/users-list', [UserController::class, 'index'])
        ->name('users.list');

});