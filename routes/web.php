<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CurrencyConversionController;

Route::get('/', function () {
    return view('welcome');
});