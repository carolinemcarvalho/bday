<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreTemplateRequest;
use App\Http\Requests\UpdateTemplateRequest;
use App\Models\Template;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Uspdev\Replicado\Pessoa;

class TemplateController extends Controller
{
    public function __construct()
    {
       $this->middleware('auth');
    }
    
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $this->authorize('gerente');
        
        $vinculos = Pessoa::tiposVinculos(config('bday.codigoUnidade'));
        
        $templates = Template::paginate(12);

        return view('templates.index', compact('templates', 'vinculos'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $vinculos = Pessoa::tiposVinculos(config('bday.codigoUnidade'));

        return view('templates.create', compact('vinculos'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \App\Http\Requests\StoreTemplateRequest  $request
     * @return \Illuminate\Http\Response
     */
    public function store(StoreTemplateRequest $request)
    {   
       $this->authorize('gerente');
       
        $template = new Template();
        $template->de_nome = $request->input('de_nome');
        $template->de_email = $request->input('de_email');
        $template->para = $request->input('para');
        $template->assunto = $request->input('assunto');
        $template->corpo = $request->input('corpo');
        $cor = $request->input('cor') != null ? $request->input('cor') : '#FFFFFF';
        $template->cor = $cor;
        $template->ativo = 0;
        $image = $request->file('fundo');
        $filename = date('d-m-Y-H:i:s').".".$image->getClientOriginalExtension();
        $image->storeAs('public/imagens/', $filename); 
        $template->fundo = $filename;
        $template->save();
        session()->flash('success', 'Template criado com sucesso!');
        return redirect()->route('templates.show', [$template->id]);
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Template  $template
     * @return \Illuminate\Http\Response
     */
    public function show(Template $template)
    {   
        $this->authorize('gerente');

        return view('templates.show', compact('template'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Template  $template
     * @return \Illuminate\Http\Response
     */
    public function edit(Template $template)
    {   
        $this->authorize('gerente');

        $vinculos = Pessoa::tiposVinculos(config('bday.codigoUnidade'));

        return view('templates.edit', compact('template', 'vinculos'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \App\Http\Requests\UpdateTemplateRequest  $request
     * @param  \App\Models\Template  $template
     * @return \Illuminate\Http\Response
     */
    public function update(UpdateTemplateRequest $request, Template $template)
    {
        $this->authorize('gerente');
        
        $template->de_nome = $request->input('de_nome');
        $template->de_email = $request->input('de_email');
        $template->para = $request->input('para');
        $template->assunto = $request->input('assunto');
        $template->corpo = $request->input('corpo');
        $cor = $request->input('cor') != null ? $request->input('cor') : '#FFFFFF';
        $template->cor = $cor;
        
        if($request->file('fundo') != null){
            $image = $request->file('fundo');
            $filename = date('d-m-Y-H:i:s').".".$image->getClientOriginalExtension();
            Storage::delete('public/imagens/'.$template->fundo);
            $image->storeAs('public/imagens/', $filename);
            $template->fundo = $filename;
        }

        $template->save();
        session()->flash('success', 'Template alterado com sucesso!');
        return redirect()->route('templates.show', [$template->id]);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Template  $template
     * @return \Illuminate\Http\Response
     */
    public function destroy(Template $template)
    {
        $this->authorize('gerente');

        if($template->ativo) {
            session()->flash('danger', 'Não é possível excluir templates ativos.');
            return redirect()->route('templates.edit', [$template->id]);
        }

        $template->delete();
        Storage::delete('public/imagens/'.$template->fundo);
        session()->flash('success', 'Template deletado com sucesso!');
        return redirect()->route('templates.index');
    }

    public function ativarTemplate(Template $template){

        $this->authorize('gerente');

        $templateAtivoRow = DB::table('templates_ativos')->where('tipvinext', $template->para)->first();
        $templateAtivo = Template::find($templateAtivoRow->template_id);
        $templateAtivo->ativo = 0;
        $templateAtivo->save();

        DB::update(
            'UPDATE templates_ativos SET template_id = ?, updated_at = ? WHERE tipvinext = ?', 
            [$template->id, date('Y-m-d H:i:s'), $template->para]
        );
        $template->ativo = 1;
        $template->save();

        session()->flash('success', 'Template ativado para o vínculo: '.$template->para.'.');
        return redirect()->route('templates.show', [$template->id]);
    }

    public function filtrarTemplates(Request $request){
        $this->authorize('gerente');

        $vinculos = Pessoa::tiposVinculos(config('bday.codigoUnidade'));

        $request->flash();

        $request->validate([
            'filtro' => 'required'
        ]);

        switch ($request['filtro']) {
            case 'todos':
                return redirect()->route('templates.index');
            case 'ativos':
                $templates = Template::where('ativo', 1)
                            ->paginate(12);
                return view('templates.filter', compact('templates', 'vinculos'));
            default:
                $templates = Template::where('para', $request['filtro'])
                ->paginate(12);
                return view('templates.filter', compact('templates', 'vinculos'));
        }
    }
}
