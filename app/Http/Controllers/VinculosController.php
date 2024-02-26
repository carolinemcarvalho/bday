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

    public function salvarVinculos(Request $request){
        $this->authorize('gerente');

        $vinculos = Vinculo::all();

        foreach ($vinculos as $vinculo) {
            $tipvinext = str_replace(" ", "", $vinculo['tipvinext']);
            $vinculo->ativo = empty($request->input($tipvinext)) ? 0 : 1;
            $vinculo->save();
        }

        session()->flash('success', 'Vínculos que receberão e-mails salvos!');
        return redirect()->route('vinculos.index');
    }

    public function prioridadeVinculos(){
        $this->authorize('gerente');

        return view('vinculos.prioridade');
    }
}
