<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\operacionesController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/


Route::get('operacionesSumar/{num1}/{num2}',[OperacionesController::class,'sumar']);
Route::get('operacionesRestar/{num1}/{num2}',[OperacionesController::class,'restar']);
Route::get('operacionesMultiplicar/{num1}/{num2}',[OperacionesController::class,'Multiplicar']);
Route::get('operacionesDividir/{num1}/{num2}',[OperacionesController::class,'dividir']);


Route::get('AreaCuadrado/{area}/{base}',[OperacionesController::class,'AreaCuadrado']);
Route::get('AreaRectangulo/{area}/{base}',[OperacionesController::class,'AreaRectangulo']);
Route::get('AreaParalelogramo/{area}/{base}',[OperacionesController::class,'AreaParalelogramo']);
