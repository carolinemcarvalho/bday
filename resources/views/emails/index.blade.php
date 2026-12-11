<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <style>
        .td-image {
            padding: 30px 75px !important;
        }
        @media only screen and (min-width: 600px){
            .td-image {
                height: 700px !important;
                font-size: 14pt !important;
            }
        }
    </style>
</head>
<body>
    @php
        $imageUrl = isset($message)
            ? $message->embed(public_path('storage/imagens/'.$template->fundo))
            : asset('storage/imagens/'.$template->fundo);

        $logoUrl = !empty($template->logo)
            ? (isset($message) ? $message->embed(public_path('storage/imagens/'.$template->logo)) : asset('storage/imagens/'.$template->logo))
            : null;

        [$logoV, $logoH] = array_pad(explode('-', $template->logo_posicao ?? 'top-left'), 2, 'left');
    @endphp

    <center>
        <table width="600" style="max-width: 100%; border-collapse: collapse;">
            <tr>
                <td class="td-image"
                    align="{{ $template->texto_alinhamento ?? 'left' }}"
                    valign="{{ $template->texto_posicao_vertical ?? 'middle' }}"
                    background="{{ $imageUrl }}"
                    style="color: {{ $template->cor }}; width: 600px; max-width: 100%; height: 700px; padding: 30px 75px; font-size: 14pt; text-align: {{ $template->texto_alinhamento ?? 'left' }}; vertical-align: {{ $template->texto_posicao_vertical ?? 'middle' }}; background-color: rgb(0, 90, 155); background-size: cover; background-position: center; background-repeat: no-repeat; background-image: url('{{$imageUrl}}');">

                    @if($logoUrl && $logoV === 'top')
                        <div style="text-align: {{ $logoH }}; margin-bottom: 20px;">
                            <img src="{{ $logoUrl }}" alt="Logo" style="max-height: 70px; max-width: 180px;">
                        </div>
                    @endif

                    <h4>{{$template->para}}</h4>
                    <p>{!! nl2br($template->corpo) !!}</p>

                    @if($logoUrl && $logoV === 'bottom')
                        <div style="text-align: {{ $logoH }}; margin-top: 20px;">
                            <img src="{{ $logoUrl }}" alt="Logo" style="max-height: 70px; max-width: 180px;">
                        </div>
                    @endif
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