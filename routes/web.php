<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ConsultasController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/servicios', [ConsultasController::class, 'verServicios']);
Route::get('/armycorp', [ConsultasController::class, 'verArmycorps']);
Route::get('/quarter', [ConsultasController::class, 'verQuarter']);
Route::get('/company', [ConsultasController::class, 'verCompany']);
Route::get('/consulta', [ConsultasController::class, 'consultaAnidada']);
Route::get('soldados', [ConsultasController::class, 'verSoldados']);