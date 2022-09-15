<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AniversariantesController;
use Illuminate\Http\Request;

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

Route::get('/', [AniversariantesController::class, 'index'])->name('index');

Route::get('/mes', function(Request $request){
    $request->validate([
        'vinculo' => 'required'
    ]);

    if($request->input('dia') != 'todos')
        return redirect()->route('mes.dia_especifico', ['mes' => $request->input('mes'), 'dia' => $request->input('dia'), 'vinculo' => $request->input('vinculo')]);
    
    return redirect()->route('mes', ['mes' => $request->input('mes'), 'vinculo' => $request->input('vinculo')]);
});

Route::get('/mes/{mes}', [AniversariantesController::class, 'listarMes'])->name('mes');

Route::get('/mes/{mes}/dia/{dia}', [AniversariantesController::class, 'listarDiaEspecifico'])->name('mes.dia_especifico');

Route::get('/{codpes}', [AniversariantesController::class, 'show']);