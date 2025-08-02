<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ExtinguisherController;
/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', function () {
    return view('welcome');
});


// Esta línea crea automáticamente 7 rutas RESTful para tu CRUD:
// GET    /products          -> index   (mostrar todos)
// GET    /products/create   -> create  (mostrar formulario de creación)
// POST   /products          -> store   (guardar nuevo)
// GET    /products/{product} -> show    (mostrar uno específico)
// GET    /products/{product}/edit -> edit  (mostrar formulario de edición)
// PUT/PATCH /products/{product} -> update  (actualizar uno existente)
// DELETE /products/{product} -> destroy (eliminar uno)
Route::resource('products', ProductController::class);
// Rutas para Extintores
Route::resource('extinguishers', ExtinguisherController::class);

