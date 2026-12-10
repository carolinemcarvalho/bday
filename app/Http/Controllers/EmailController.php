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
            'corpo' => 'required'
        ]);
        
        if($idTemplate == null)
            $request->validate(['fundo' => 'required|image']);

        $template = new Template();

        $template->de_nome = $request->input('de_nome');
        $template->de_email = $request->input('de_email');
        $template->para = $request->user()->name;//$request->input('para');
        $template->assunto = $request->input('assunto');
        $template->corpo = $request->input('corpo');
        $cor = $request->input('cor') != null ? $request->input('cor') : '#FFFFFF';
        $template->cor = $cor;   

        if($request->file('fundo') == null){
            $templateAntigo = Template::find($idTemplate);        

            $template->fundo = $templateAntigo->fundo;    

            Mail::to($request->user()->email)->send(new SendMailAniversariantes($template));
        }else{
            $image = $request->file('fundo');
            $filename = date('d-m-Y-H:i').".".$image->getClientOriginalExtension();
            $image->storeAs('public/imagens/', $filename); 
            $template->fundo = $filename;                       

            Mail::to($request->user()->email)->send(new SendMailAniversariantes($template));

            Storage::delete('public/imagens/'.$template->fundo);
        }
    }
}
