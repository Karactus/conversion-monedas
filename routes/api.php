
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ExchangeController;

// Consultar tasa de cambio
Route::get('/exchange-rate', [ExchangeController::class, 'exchangeRate']);

// Convertir CLP a USD
Route::post('/convert', [ExchangeController::class, 'convert']);
