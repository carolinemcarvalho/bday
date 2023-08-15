<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <style>
        @media only screen and (min-width: 600px){
            .td-image{height: 700px !important; font-size: 14pt !important;}
        }
    </style>
</head>
<body>

    <center>
        <table>
            <tr>
                <td class="td-image" background="{{isset($message) ? $message->embed(public_path('storage/imagens/'.$template->fundo)) : asset('storage/imagens/'.$template->fundo)}}" style="color: {{$template->cor}}; width:600px; max-width:100%; background-size: 100% 100%; padding: 20px; font-size: 3vw">
                    <h4>{{$template->para}}</h4><br>
                    <p>
                        {!!nl2br($template->corpo)!!}
                    </p>
                </td>
            </tr>
        </table>
        <br><br><br>
	<small>
 		Caso deseje não receber mais este tipo de e-mail <a href="{{route('opcoes-email')}}">clique aqui</a>,<br />
		Logue com Senha Única USP e clique no botão "Recebimento de e-mail".
 	</small>
    </center>
</body>
</html>
