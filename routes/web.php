<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\MemberController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\UserController;

Route::get('/', function () {
    return redirect()->route('products.index');
});

Route::resource('products', ProductController::class);
Route::get('apiproducts', [ProductController::class, 'apiData'])->name('products.api');

Route::resource('members', MemberController::class);
Route::get('apimembers', [MemberController::class, 'apiData'])->name('members.api');

Route::resource('categories', CategoryController::class);
Route::get('apicategories', [CategoryController::class, 'apiData'])->name('categories.api');

Route::resource('users', UserController::class);
Route::get('apiusers', [UserController::class, 'apiData'])->name('users.api');
