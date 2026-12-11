<?php

namespace App\Http\Controllers;

use App\Mail\SendMailAniversariantes;
use App\Models\Template;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;

class EmailController extends Controller
{
    
    public function enviarEmailTeste(Request $request, ?int $idTemplate = null){
        
        $this->authorize('gerente');

        $request->validate([
            'de_nome' => 'required',
            'de_email' => 'required|email',
            'para' => 'required',
            'assunto' => 'required',
            'corpo' => 'required',
            'logo' => 'nullable|image',
        ]);
        
        if($idTemplate == null){
            $request->validate(['fundo' => 'required|image']);
    }
        $templateAntigo = $idTemplate ? Template::find($idTemplate) : null;

        $template = new Template();

        $template->de_nome = $request->input('de_nome');
        $template->de_email = $request->input('de_email');
        $template->para = $request->user()->name;//$request->input('para');
        $template->assunto = $request->input('assunto');
        $template->corpo = $request->input('corpo');
        $cor = $request->input('cor') != null ? $request->input('cor') : '#FFFFFF';
        $template->cor = $cor;   
        $template->texto_alinhamento = $request->input('texto_alinhamento', 'left');
        $template->texto_posicao_vertical = $request->input('texto_posicao_vertical', 'middle');
        $template->logo_posicao = $request->input('logo_posicao', 'top-left');

        $tempFiles = [];

        if ($request->file('fundo') == null) {
            $template->fundo = $templateAntigo->fundo;
        } else {
            $image = $request->file('fundo');
            $filename = 'tmp-fundo-' . uniqid() . '.' . $image->getClientOriginalExtension();
            $image->storeAs('public/imagens/', $filename);
            $template->fundo = $filename;
            $tempFiles[] = 'public/imagens/' . $filename;
        }

        if ($request->hasFile('logo')) {
            $logo = $request->file('logo');
            $logoFilename = 'tmp-logo-' . uniqid() . '.' . $logo->getClientOriginalExtension();
            $logo->storeAs('public/imagens/', $logoFilename);
            $template->logo = $logoFilename;
            $tempFiles[] = 'public/imagens/' . $logoFilename;
        } elseif ($templateAntigo && !$request->boolean('remover_logo')) {
            $template->logo = $templateAntigo->logo;
        }

        Mail::to($request->user()->email)->send(new SendMailAniversariantes($template));

        foreach ($tempFiles as $file) {
            Storage::delete($file);
        }
    }
}
