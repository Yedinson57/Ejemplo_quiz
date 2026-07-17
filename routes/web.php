<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ClienteController;
use App\Http\Controllers\ConcesionarioController;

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



Route::get('cliente/create',[ClienteController::class,'create'])->name('cliente.create');
Route::post('cliente/admin',[ClienteController::class,'admin'])->name('cliente.admin');

Route::get('concesionario/create',[ConcesionarioController::class,'create'])->name('concesionario.create');
Route::post('concesionario/admin',[ConcesionarioController::class,'admin'])->name('concesionario.admin');

Route::get('asesores/create',[AsesoresController::class,'create'])->name('asesores.create');
Route::post('asesores/admin',[AsesoresController::class,'admin'])->name('asesores.admin');