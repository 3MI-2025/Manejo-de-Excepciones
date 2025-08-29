<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PersonaController;

Route::get('/personas', [PersonaController::class, 'Listar']);
Route::post('/personas', [PersonaController::class, 'Crear']);