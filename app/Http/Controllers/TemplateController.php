<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreTemplateRequest;
use App\Http\Requests\UpdateTemplateRequest;
use App\Models\Template;
use App\Models\Vinculo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class TemplateController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        $this->authorize('gerente');

        if (Template::padrao()->doesntExist()) {
            Artisan::call('db:seed', ['--class' => 'TemplatePadraoSeeder', '--force' => true]);
        }

        $vinculos = Vinculo::all();

        // Exibe SOMENTE o template padrão na tela inicial /templates
        $templates = Template::padrao()->paginate(12);

        return view('templates.index', compact('templates', 'vinculos'));
    }

    public function create()
    {
        $this->authorize('gerente');

        $vinculos = Vinculo::all();

        return view('templates.create', compact('vinculos'));
    }

    public function store(StoreTemplateRequest $request)
    {
        $this->authorize('gerente');

        $template = new Template();
        $template->de_nome = $request->input('de_nome');
        $template->de_email = $request->input('de_email');
        $template->para = $request->input('para');
        $template->assunto = $request->input('assunto');
        $template->corpo = $request->input('corpo');
        $template->cor = $request->input('cor') != null ? $request->input('cor') : '#FFFFFF';
        $template->ativo = 0;
        $template->padrao = false;

        $image = $request->file('fundo');
        $filename = date('d-m-Y-H:i:s') . '.' . $image->getClientOriginalExtension();
        $image->storeAs('public/imagens/', $filename);
        $template->fundo = $filename;

        $template->texto_alinhamento = $request->input('texto_alinhamento', 'left');
        $template->texto_posicao_vertical = $request->input('texto_posicao_vertical', 'middle');
        $template->logo_posicao = $request->input('logo_posicao', 'top-left');

        if ($request->hasFile('logo')) {
            $logo = $request->file('logo');
            $logoFilename = 'logo-' . date('d-m-Y-H:i:s') . '.' . $logo->getClientOriginalExtension();
            $logo->storeAs('public/imagens/', $logoFilename);
            $template->logo = $logoFilename;
        }

        $template->save();
        session()->flash('success', 'Template criado com sucesso!');
        return redirect()->route('templates.show', [$template->id]);
    }

    public function show(Template $template)
    {
        $this->authorize('gerente');

        return view('templates.show', compact('template'));
    }

    public function edit(Template $template)
    {
        $this->authorize('gerente');

        $vinculos = Vinculo::all();

        return view('templates.edit', compact('template', 'vinculos'));
    }

    public function update(UpdateTemplateRequest $request, Template $template)
    {
        $this->authorize('gerente');

        $isPadrao = (bool) $template->padrao;

        // Se for o template padrão, clona para preservar o original intacto
        $alvo = $isPadrao ? $template->replicate() : $template;

        if ($isPadrao) {
            $alvo->padrao = false;
            $alvo->ativo = 0;
        }

        $alvo->de_nome = $request->input('de_nome');
        $alvo->de_email = $request->input('de_email');
        $alvo->para = $request->input('para');
        $alvo->assunto = $request->input('assunto');
        $alvo->corpo = $request->input('corpo');
        $alvo->cor = $request->input('cor') != null ? $request->input('cor') : '#FFFFFF';
        $alvo->texto_alinhamento = $request->input('texto_alinhamento', 'left');
        $alvo->texto_posicao_vertical = $request->input('texto_posicao_vertical', 'middle');
        $alvo->logo_posicao = $request->input('logo_posicao', 'top-left');

        // Fundo: só apaga o arquivo antigo se NÃO estiver clonando o template padrão
        if ($request->file('fundo') != null) {
            $image = $request->file('fundo');
            $filename = date('d-m-Y-H:i:s') . '.' . $image->getClientOriginalExtension();
            if (!$isPadrao && $template->fundo) {
                Storage::delete('public/imagens/' . $template->fundo);
            }
            $image->storeAs('public/imagens/', $filename);
            $alvo->fundo = $filename;
        }

        // Logo: protege o arquivo do template padrão contra remoção/sobrescrita
        if ($request->boolean('remover_logo') && $alvo->logo) {
            if (!$isPadrao) {
                Storage::delete('public/imagens/' . $template->logo);
            }
            $alvo->logo = null;
        }

        if ($request->hasFile('logo')) {
            $logo = $request->file('logo');
            $logoFilename = 'logo-' . date('d-m-Y-H:i:s') . '.' . $logo->getClientOriginalExtension();
            if (!$isPadrao && $template->logo) {
                Storage::delete('public/imagens/' . $template->logo);
            }
            $logo->storeAs('public/imagens/', $logoFilename);
            $alvo->logo = $logoFilename;
        }

        $alvo->save();

        if ($isPadrao) {
            session()->flash('success', 'Novo template criado a partir do modelo padrão! O original permaneceu intacto.');
        } else {
            session()->flash('success', 'Template alterado com sucesso!');
        }

        return redirect()->route('templates.show', [$alvo->id]);
    }

    public function destroy(Template $template)
    {
        $this->authorize('gerente');

        if ($template->padrao) {
            session()->flash('danger', 'Não é possível excluir o template padrão do sistema.');
            return redirect()->route('templates.edit', [$template->id]);
        }

        if ($template->ativo) {
            session()->flash('danger', 'Não é possível excluir templates ativos.');
            return redirect()->route('templates.edit', [$template->id]);
        }

        // Não apaga arquivos de imagem caso sejam compartilhados com o template padrão
        $usadoPorOutro = Template::where('id', '!=', $template->id)
            ->where(function ($q) use ($template) {
                $q->where('fundo', $template->fundo)
                  ->orWhere('logo', $template->logo);
            })->exists();

        if (!$usadoPorOutro) {
            if ($template->logo) {
                Storage::delete('public/imagens/' . $template->logo);
            }
            if ($template->fundo) {
                Storage::delete('public/imagens/' . $template->fundo);
            }
        }

        $template->delete();
        session()->flash('success', 'Template deletado com sucesso!');
        return redirect()->route('templates.index');
    }

    public function ativarTemplate(Template $template)
    {
        $this->authorize('gerente');

        $templateAtivoRow = DB::table('templates_ativos')->where('tipvinext', $template->para)->first();

        if ($templateAtivoRow) {
            if ($templateAtivoRow->template_id) {
                $templateAtivo = Template::find($templateAtivoRow->template_id);
                if ($templateAtivo) {
                    $templateAtivo->ativo = 0;
                    $templateAtivo->save();
                }
            }

            DB::update(
                'UPDATE templates_ativos SET template_id = ?, updated_at = ? WHERE tipvinext = ?',
                [$template->id, date('Y-m-d H:i:s'), $template->para]
            );
        }

        $template->ativo = 1;
        $template->save();

        session()->flash('success', 'Template ativado para o vínculo: ' . $template->para . '.');
        return redirect()->route('templates.show', [$template->id]);
    }

    public function filtrarTemplates(Request $request)
    {
        $this->authorize('gerente');

        $vinculos = Vinculo::all();

        $request->flash();

        $request->validate([
            'filtro' => 'required',
        ]);

        switch ($request['filtro']) {
            case 'padrao':
                return redirect()->route('templates.index');
            case 'todos':
                $templates = Template::orderByDesc('padrao')
                    ->orderByDesc('ativo')
                    ->paginate(12);
                return view('templates.filter', compact('templates', 'vinculos'));
            case 'ativos':
                $templates = Template::where('ativo', 1)->paginate(12);
                return view('templates.filter', compact('templates', 'vinculos'));
            default:
                $templates = Template::where('para', $request['filtro'])->paginate(12);
                return view('templates.filter', compact('templates', 'vinculos'));
        }
    }
}