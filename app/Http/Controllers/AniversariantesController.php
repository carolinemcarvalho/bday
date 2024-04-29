<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Util\ReplicadoTemp;
use App\Models\Vinculo;
use Illuminate\Support\Facades\Gate;
use Uspdev\Wsfoto;
use Uspdev\Replicado\Pessoa;
use App\Models\User;

class AniversariantesController extends Controller
{
    public function __construct()
    {
       $this->middleware('auth');
    }

    public function index(Request $request){
        // TODO 02/09/2022 - ECAdev @alecosta: Veriificar a possibilidade de corrigir o método (uspdev/replicado Pessoa::tiposVinculos) para tratar mais de um código de unidade
        // FIX  03/05/2023 - ECAdev @kawanks: método (uspdev/replicado Pessoa::tiposVinculos) substituído pelo métdodo (uspdev/replicado Pessoa::listarTiposVinculoExtenso), que trata mais de um código de unidade.

        if(!Gate::allows('poweruser')) return view('user.index');

        $vinculos = Vinculo::all();

        $request->flash();

        $aniversariantes = ReplicadoTemp::listarAniversariantes('todos', date('m'));

        return view('aniversariantes.index', compact('vinculos', 'aniversariantes'));
    }

    public function listarMes(Request $request, string $mes){
        $this->authorize('poweruser');

        $aniversariantes = ReplicadoTemp::listarAniversariantes($request->input('vinculo'), $mes);

        $vinculos = Vinculo::all();

        $request->flash();

        return view('aniversariantes.mes', compact('aniversariantes', 'vinculos', 'mes'));
    }

    public function listarDiaEspecifico(Request $request, $mes, $dia){
        $this->authorize('poweruser');

        $aniversariantes = ReplicadoTemp::listarAniversariantes($request->input('vinculo'), $mes, $dia);

        $vinculos = Vinculo::all();

        $request->flash();

        return view('aniversariantes.dia', compact('aniversariantes', 'vinculos', 'mes', 'dia'));
    }

    public function search(Request $request){
        $this->authorize('poweruser');

        $request->validate([
            'vinculo' => 'required'
        ]);

        if($request->input('dia') != 'todos')
            return redirect()->route('mes.dia_especifico', ['mes' => $request->input('mes'), 'dia' => $request->input('dia'), 'vinculo' => $request->input('vinculo')]);

        return redirect()->route('mes', ['mes' => $request->input('mes'), 'vinculo' => $request->input('vinculo')]);
    }

    public function show($codpes){
        $this->authorize('poweruser');

        if(!is_numeric($codpes)) return abort(404);

        $pessoa = Pessoa::dump($codpes,['nompesttd', 'codpes', 'dtanas']);

        if(!$pessoa) return abort(404);

        $foto = Wsfoto::obter($codpes);

        $vinculo = Pessoa::vinculos($codpes);

        $email = Pessoa::email($codpes);

        return compact('pessoa', 'vinculo', 'email', 'foto');
    }

    public function receberEmail(Request $request){
        $this->authorize('user');

        $user = $request->user();
        $receber_email = empty($request->input('receber-email')) ? 1 : 0;

        $user->receber_emails = $receber_email;
        $user->save();

        if($user->receber_emails)
            session()->flash('success', 'Você receberá e-mails de aniversário!');
        else
            session()->flash('success', 'Você não receberá e-mails de aniversário!');
        return redirect()->route('opcoes-email');
    }

    public function opcoesEmail()
    {
        $this->authorize('user');
        return view('user.opcoes');
    }

    public function naoIncluidos(){
        $this->authorize('gerente');

        $users_nao_incluidos = User::where('receber_emails', 0)->get();
        $nao_incluidos = array();

        foreach ($users_nao_incluidos as $user_nao_incluido) {
            $user = Pessoa::dump($user_nao_incluido->codpes,['nompesttd', 'codpes', 'dtanas']);
            $vinculos_ativos = Pessoa::listarVinculosAtivos($user['codpes']);
            $user['tipvinext'] =  !empty($vinculos_ativos) ? $vinculos_ativos[0]['tipvinext'] : '';
            $user['codema'] = Pessoa::email($user['codpes']);
            array_push($nao_incluidos, $user);
        }

        return view('aniversariantes.nao_incluidos', compact('nao_incluidos'));
    }
}
