<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
      
    .email-body{
      display: flex;
      justify-content: center;
    }

    .email-image img{
        width: 100%;
      }

      .email-image{
        position: relative;
        width: fit-content;
      }

      .texto-email{
        position: absolute;
        top: 10%;
        margin: 0 5% 0 5%;
        font-size: 14pt;
        max-width: 100%;
        color: {{$template->cor}}; 
      }
      @media  only screen and (max-width: 600px) {
      .email-body {
        width: 100% !important;
      }

      .texto-email{font-size: 1.5vh;}
    } 
    </style>
</head>
<body>
  <section class="email-body">
    <div class="email-image">
      @if (isset($message))
        <img src="{{$message->embed(asset('storage/imagens/'.$template->fundo))}}" alt="Imagem de fundo">          
      @else
        <img src="{{asset('storage/imagens/'.$template->fundo)}}" alt="Imagem de fundo">          
      @endif
      <div class="texto-email">
        <h3>{{$template->para}}</h3><br>
        {!!nl2br($template->corpo)!!}
      </div>
    </div>
  </section>
</body>
</html>