<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AniversariantesController;
use App\Http\Controllers\EmailController;
use App\Http\Controllers\IndexController;
use App\Http\Controllers\TemplateController;
use App\Http\Controllers\VinculosController;
use App\Models\Template;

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

Route::get('/', [IndexController::class, 'index']);

Route::prefix('bday')->group(function(){
    
    Route::controller(AniversariantesController::class)->group(function () {
        Route::get('/', 'index')->name('index');

        Route::get('/mes/{mes}', 'listarMes')->name('mes');

        Route::get('/mes/{mes}/dia/{dia}', 'listarDiaEspecifico')->name('mes.dia_especifico');

        Route::get('/search', 'search')->name('search');

        Route::post('/receber-email', 'receberEmail')->name('receber-email');

        Route::get('/opcoes-email', 'opcoesEmail')->name('opcoes-email');
        
        Route::get('/nao-incluidos', 'naoIncluidos')->name('nao-incluidos');
    });

    Route::controller(VinculosController::class)->group(function(){
        Route::get('/vinculos-ativos', 'index')->name('vinculos.index');

        Route::post('/salvar-vinculos', 'salvarVinculos')->name('vinculos.salvar');

        Route::get('/vinculos-prioridade', 'prioridadeVinculos')->name('vinculos.prioridade');
    });
});

Route::match(['post', 'put'],'/email/{template?}', [EmailController::class, 'enviarEmailTeste'])->name('email.send-test');

Route::get('/templates/filtrar', [TemplateController::class, 'filtrarTemplates'])->name('templates.filtrar');

Route::post('/templates/{template}/ativar', [TemplateController::class, 'ativarTemplate'])->name('template.ativar');

Route::resource('/templates', TemplateController::class);

Route::get('/{codpes}', [AniversariantesController::class, 'show']);