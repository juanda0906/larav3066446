<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\OperacionesController;
use App\Http\Controllers\AdivNumController;
use App\Http\Controllers\FactorController;
use App\Http\Controllers\NotasController;
use App\Http\Controllers\TablasController;
use App\Http\Controllers\NumerosController;

Route::get('suma/{num1}/{num2}', [OperacionesController::class, 'sumar']);

Route::get('frmcuadratica', [OperacionesController::class, 'frmcuadratica']);
Route::post('cuadratica', [OperacionesController::class, 'cuadratica'])->name('cudratica.calcular');

Route::get('/adivinar', [AdivNumController::class, 'index']);
Route::post('/adivinar', [AdivNumController::class, 'verificar'])->name('adivinar.verificar');

Route::get('/factorial', [FactorController::class, 'index']);
Route::post('/factorial', [FactorController::class, 'calculate'])->name('factorial.calculate');



Route::get('/notas', [NotasController::class, 'index']);
Route::post('/notas', [NotasController::class, 'verificar'])->name('notas.verificar');

Route::get('/tabla', [TablaController::class, 'index']);
Route::post('/tabla', [TablaController::class, 'mostrar'])->name('tabla.mostrar');

Route::get('/numeros', [NumerosController::class, 'index']);

use App\Http\Controllers\CategoryController;

Route::get('/categories/create', [CategoryController::class, 'create'])->name('categories.create');
Route::post('/categories/store', [CategoryController::class, 'store'])->name('categories.store');
Route::get('/categories', [CategoryController::class, 'index'])->name('categories.index');



