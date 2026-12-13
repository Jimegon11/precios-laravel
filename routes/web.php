<?php

use App\Http\Controllers\PriceController;
use Illuminate\Support\Facades\Route;

Route::view('/', 'prices')->name('prices');
Route::post('/', [PriceController::class, 'calculate'])->name('prices.calculate');
