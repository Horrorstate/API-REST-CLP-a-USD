<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\ConversionController;

Route::get('/exchange-rate', [ConversionController::class, 'exchangeRate']);
Route::post('/convert', [ConversionController::class, 'convertir']);

