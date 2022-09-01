<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Util\ReplicadoTemp;
use Uspdev\Replicado\Pessoa;


class AniversariantesController extends Controller
{
    public function index(Request $request){

        $vinculos = Pessoa::tiposVinculos(getenv('REPLICADO_CODUNDCLG'));

        $request->flash();

        return view('index', compact('vinculos',));        
    }

    public function listarMes(Request $request, string $mes){
        
        $aniversariantes = ReplicadoTemp::listarAniversariantes($request->input('vinculo'), $mes);
        
        $vinculos = Pessoa::tiposVinculos(getenv('REPLICADO_CODUNDCLG'));

        $request->flash();

        return view('aniversariantes.mes', compact('aniversariantes', 'vinculos', 'mes'));
    }

    public function listarDiaCorrente(Request $request){

        if($request->has('dia') && $request->has('vinculo'))
            return redirect()->route('dia.especifico', ['dia' => $request->input('dia'), 'vinculo' => $request->input('vinculo')]);
       
        if($request->has('vinculo'))
            $vinculo = $request->input('vinculo');
        else        
            $vinculo = "";

        $aniversariantes = ReplicadoTemp::listarAniversariantes($vinculo, date('m'), date('d'));

        $vinculos = Pessoa::tiposVinculos(getenv('REPLICADO_CODUNDCLG'));

        $request->flash();

        return view('dia.index', compact('aniversariantes', 'vinculos'));
    }

    public function listarDiaEspecifico(Request $request, $mes, $dia){
        $aniversariantes = ReplicadoTemp::listarAniversariantes($request->input('vinculo'), $mes, $dia);

        $vinculos = Pessoa::tiposVinculos(getenv('REPLICADO_CODUNDCLG'));

        $request->flash();

        return view('aniversariantes.dia', compact('aniversariantes', 'vinculos', 'mes', 'dia'));
    }
}
