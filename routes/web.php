<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ClienteController;
use App\Http\Controllers\ConcesionarioController;
use App\Http\Controllers\AsesorController;
use App\Http\Controllers\AutomovilController;
use App\Http\Controllers\CompraController;

use App\Http\Controllers\ConsultaController;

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

Route::get('/', function () { return view('home'); })->name('home');

Route::get('consulta1/list',[ConsultaController::class,'consulta1']);
Route::get('consulta2/list',[ConsultaController::class,'consulta2']);
Route::get('consulta3/list',[ConsultaController::class,'consulta3']);

Route::get('cliente/create',[ClienteController::class,'create'])->name('cliente.create');
Route::post('cliente/admin',[ClienteController::class,'admin'])->name('cliente.admin');
Route::get('cliente/list',[ClienteController::class,'index'])->name('cliente.index');
Route::get('cliente/{id}',[ClienteController::class,'show'])->name('cliente.show');
Route::get('cliente/{clientes}/editar',[ClienteController::class,'edit'])->name('cliente.edit');
Route::put('cliente/{clientes}',[ClienteController::class,'update'])->name('cliente.update');
Route::delete('cliente/{clientes}',[ClienteController::class,'destroy'])->name('cliente.destroy');

Route::get('concesionario/create',[ConcesionarioController::class,'create'])->name('concesionario.create');
Route::post('concesionario/admin',[ConcesionarioController::class,'admin'])->name('concesionario.admin');
Route::get('concesionario/list',[ConcesionarioController::class,'index'])->name('concesionario.index');
Route::get('concesionario/{id}',[ConcesionarioController::class,'show'])->name('concesionario.show');
Route::get('concesionario/{concesionarios}/editar',[ConcesionarioController::class,'edit'])->name('concesionario.edit');
Route::put('concesionario/{concesionarios}',[ConcesionarioController::class,'update'])->name('concesionario.update');
Route::delete('concesionario/{concesionarios}',[ConcesionarioController::class,'destroy'])->name('concesionario.destroy');

Route::get('asesor/create',[AsesorController::class,'create'])->name('asesor.create');
Route::post('asesor/admin',[AsesorController::class,'admin'])->name('asesor.admin');
Route::get('asesor/list',[AsesorController::class,'index'])->name('asesor.index');
Route::get('asesor/{id}',[AsesorController::class,'show'])->name('asesor.show');
Route::get('asesor/{asesors}/editar',[AsesorController::class,'edit'])->name('asesor.edit');
Route::put('asesor/{asesors}',[AsesorController::class,'update'])->name('asesor.update');
Route::delete('asesor/{asesors}',[AsesorController::class,'destroy'])->name('asesor.destroy');

Route::get('automovil/create',[AutomovilController::class,'create'])->name('automovil.create');
Route::post('automovil/admin',[AutomovilController::class,'admin'])->name('automovil.admin');
Route::get('automovil/list',[AutomovilController::class,'index'])->name('automovil.index');
Route::get('automovil/{id}',[AutomovilController::class,'show'])->name('automovil.show');
Route::get('automovil/{automovils}/editar',[AutomovilController::class,'edit'])->name('automovil.edit');
Route::put('automovil/{automovils}',[AutomovilController::class,'update'])->name('automovil.update');
Route::delete('automovil/{automovils}',[AutomovilController::class,'destroy'])->name('automovil.destroy');

Route::get('compra/create',[CompraController::class,'create'])->name('compra.create');
Route::post('compra/admin',[CompraController::class,'admin'])->name('compra.admin');
Route::get('compra/list',[CompraController::class,'index'])->name('compra.index');
Route::get('compra/{id}',[CompraController::class,'show'])->name('compra.show');
Route::get('compra/{compras}/editar',[CompraController::class,'edit'])->name('compra.edit');
Route::put('compra/{compras}',[CompraController::class,'update'])->name('compra.update');
Route::delete('compra/{compras}',[CompraController::class,'destroy'])->name('compra.destroy');