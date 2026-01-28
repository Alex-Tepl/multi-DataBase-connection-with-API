<?php

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});


Route::get('/laravel_api_bd_categories', [\App\Http\Controllers\CategoryController::class, 'index']);

Route::get('/laravel_api_bd_users', [\App\Http\Controllers\UserController::class, 'index']);

//Route::get('/laravel_api_all', [\App\Http\Controllers\UserAndCategoryController::class, 'index']);

Route::get('/multi-db-data', [\App\Http\Controllers\UserAndCategoryController::class, 'index']);
