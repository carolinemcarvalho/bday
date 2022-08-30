<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Util\ReplicadoTemp;
use Uspdev\Replicado\Pessoa;


class AniversariantesController extends Controller
{
    public function listarMesCorrente(Request $request){

        if($request->has('mes') && $request->has('vinculo'))
            return redirect()->route('mes.especifico', ['mes' => $request->input('mes'), 'vinculo' => $request->input('vinculo')]);

        if($request->has('vinculo'))
            $vinculo = $request->input('vinculo');
        else        
            $vinculo = "";

        $aniversariantes = ReplicadoTemp::listarAniversariantes($vinculo, date('m'));


        $vinculos = Pessoa::todosVinculosExtenso();

        sort($vinculos);

        $request->flash();

        return view('mes.index', compact('aniversariantes'), compact('vinculos'));
    }

    public function listarMesEspecifico(Request $request, $mes){
        
        $aniversariantes = ReplicadoTemp::listarAniversariantes($request->input('vinculo'), $mes);

        $vinculos = Pessoa::todosVinculosExtenso();

        sort($vinculos);

        $request->flash();

        return view('mes.mes', compact('aniversariantes', 'vinculos', 'mes'));
    }

    public function listarDiaCorrente(Request $request){

        if($request->has('dia') && $request->has('vinculo'))
            return redirect()->route('dia.especifico', ['dia' => $request->input('dia'), 'vinculo' => $request->input('vinculo')]);
       
        if($request->has('vinculo'))
            $vinculo = $request->input('vinculo');
        else        
            $vinculo = "";

        $aniversariantes = ReplicadoTemp::listarAniversariantes($vinculo, date('m'), date('d'));

        $vinculos = Pessoa::todosVinculosExtenso();

        sort($vinculos);

        $request->flash();

        return view('dia.index', compact('aniversariantes'), compact('vinculos'));
    }

    public function listarDiaEspecifico(Request $request, $dia){
        $aniversariantes = ReplicadoTemp::listarAniversariantes($request->input('vinculo'), date('m'), $dia);

        $vinculos = Pessoa::todosVinculosExtenso();

        sort($vinculos);

        $request->flash();

        return view('dia.dia', compact('aniversariantes', 'vinculos', 'dia'));
    }
}
