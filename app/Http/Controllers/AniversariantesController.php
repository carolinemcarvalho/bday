<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Util\ReplicadoTemp;

class AniversariantesController extends Controller
{
    public function listarMesCorrente(Request $request){

        if($request->has('mes') && $request->has('vinculo'))
            return redirect()->route('mes.especifico', ['mes' => $request->input('mes'), 'vinculo' => $request->input('vinculo')]);

        if($request->has('vinculo'))
            $vinculo = $request->input('vinculo');
        else        
            $vinculo = "";

        $aniversariantes = ReplicadoTemp::listarAniversariantes(27, $vinculo, date('m'));

        return view('mes.index', compact('aniversariantes'));
    }

    public function listarMesEspecifico(Request $request, $mes){
        
        $aniversariantes = ReplicadoTemp::listarAniversariantes(27, $request->input('vinculo'), $mes);

        return view('mes.mes', compact('aniversariantes'));
    }

    public function listarDiaCorrente(Request $request){

        if($request->has('dia') && $request->has('vinculo'))
            return redirect()->route('dia.especifico', ['dia' => $request->input('dia'), 'vinculo' => $request->input('vinculo')]);
       
        if($request->has('vinculo'))
            $vinculo = $request->input('vinculo');
        else        
            $vinculo = "";

        $aniversariantes = ReplicadoTemp::listarAniversariantes(27, $vinculo, date('m'), date('d'));

        return view('dia.index', compact('aniversariantes'));
    }

    public function listarDiaEspecifico(Request $request, $dia){
        $aniversariantes = ReplicadoTemp::listarAniversariantes(27, $request->input('vinculo'), date('m'), $dia);

        return view('dia.dia', compact('aniversariantes'));
    }
}
