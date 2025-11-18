<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductAdminController;

Route::get('admin/products', [ProductAdminController::class, 'index']);
Route::post('admin/products', [ProductAdminController::class, 'store']);
