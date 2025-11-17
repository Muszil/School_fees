<?php

use Illuminate\Support\Facades\Route;
//เรียกใช้ Cloudinary
use App\Http\Controllers\CloudinaryTestController;

Route::get('/', function () {
    return view('welcome');
});
//เรียกใช้ Cloudinary
Route::get('/cloudinary-test', [CloudinaryTestController::class, 'uploadTest']);