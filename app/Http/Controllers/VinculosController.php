<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Uspdev\Replicado\Pessoa;

class VinculosController extends Controller
{
    public function index(){
        $this->authorize('gerente');

        $vinculos = Pessoa::listarTiposVinculoExtenso();

        return view('vinculos.index', compact('vinculos'));       
    }
}
