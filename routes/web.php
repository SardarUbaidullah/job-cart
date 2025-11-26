<?php
use App\Http\Controllers\JobCartController;
use App\Http\Controllers\ServiceController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('job-carts.index');
});
Route::resource('job-carts', JobCartController::class);
Route::resource('services', ServiceController::class);
Route::post('/job-carts/add-service', [JobCartController::class, 'addService'])->name('job-carts.add-service');
