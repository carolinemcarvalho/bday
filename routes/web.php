<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AniversariantesController;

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
    return view('index');
});

Route::get('/mes', [AniversariantesController::class, 'listarMesCorrente']);

Route::get('/mes/{mes}', [AniversariantesController::class, 'listarMesEspecifico'])->name('mes.especifico');

Route::get('/dia', [AniversariantesController::class, 'listarDiaCorrente']);

Route::get('/dia/{dia}', [AniversariantesController::class, 'listarDiaEspecifico'])->name('dia.especifico');