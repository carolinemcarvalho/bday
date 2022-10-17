<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- Bootstrap CSS only -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-Zenh87qX5JnK2Jl0vWa8Ck2rdkQ2Bzep5IDxbcnCeuOxjzrPF/et3URy9Bv1WTRi" crossorigin="anonymous">
    <style>
      .email-image{
        position: relative;
      }
      .texto-email{
        position: absolute;
        color: {{$template->cor}}; 
        top: 10%;
        margin: 0 5% 0 5%;
        font-size: 14pt;
      }
    </style>
</head>
<body>
    <div class="email-image">
      <img src="{{asset('storage/imagens/'.$template->fundo)}}" alt="Imagem de fundo">
      <div class="texto-email">
        <h3>{{$template->para}}</h3><br>
        {!!nl2br($template->corpo)!!}
      </div>
    </div>
</body>
</html>