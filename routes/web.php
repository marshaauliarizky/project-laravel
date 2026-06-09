<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\taxcontroller;
use App\Http\Middleware\validation;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/manual-seed-tax', [taxcontroller::class, 'insertTaxRates']);

Route::post('/calculate', [taxcontroller::class, 'calculate'])->middleware(validation::class);

Route::post('/calculate', [taxcontroller::class, 'calculateTax']);

Route::get('/calculate', function () {
    return view('calculate');
});

Route::get('/calculate', [TaxController::class, 'showForm']);

Route::get('/dashboard', [taxcontroller::class, 'dashboard']);

Route::get('/history', [taxcontroller::class, 'history']);