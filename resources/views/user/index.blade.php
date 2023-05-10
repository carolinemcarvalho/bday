@extends('layouts.app')

@section('content')

@include('partials.messages')

<p>
    Caso deseje modificar sua opção de recebimento de e-mail, <a href="{{route('opcoes-email')}}">clique aqui.</a>
</p>

@endsection