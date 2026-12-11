<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <style>
        .td-image {
            text-align: left; 
            vertical-align: middle; 
            padding: 0 80px !important;
        }
        @media only screen and (min-width: 600px){
            .td-image{height: 700px !important; font-size: 14pt !important;}
        }
    </style>
</head>
<body>
    @php
       $imageUrl = isset($message) ? $message->embed(public_path('storage/imagens/'.$template->fundo)) : asset('storage/imagens/'.$template->fundo) 
    @endphp

    <center>
        <table>
            <tr>
                <td class="td-image" background="{{$imageUrl}}" style="color: {{$template->cor}}; width:600px; max-width:100%; height: 100vw;  padding: 20px; font-size: 3vw; background-color: rgb(0, 90, 155); background-size: 100% 100%; background-image: url('{{$imageUrl}}');">
                    <h4>{{$template->para}}</h4><br>
                    <p style="margin-bottom: 30%">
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
