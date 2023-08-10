<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Vinculo;

class VinculosController extends Controller
{
    public function index(){
        $this->authorize('gerente');

        $vinculos = Vinculo::all();

        return view('vinculos.index', compact('vinculos'));       
    }
}
