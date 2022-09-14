@extends('layouts.app')

@section('title')
    Aniversariantes do Mês - BDay
@endsection

@section('content')
  @auth
    <script>location = "{{route('index')}}";</script>
  @else 
    <h2>BDay</h2>
    <p>Esta aplicação, intitulada <i>Birthday</i>, é destinada ao envio de felitações de aniversário por meio de e-mails.</p>  
    <h4>Funcionalidades</h4>
    <ul>
      <li>Disparar email paras os aniversariantes do dia.</li>
      <li>Permitir personalizar e-mail por vínculo.</li>
      <li>Listar informações dos aniversariantes com foto.</li>
    </ul>
    Para acessá-la: <a href="/login">realize seu login!</a>
  @endauth
@endsection