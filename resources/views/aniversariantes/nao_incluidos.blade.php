@extends('layouts.app')

@section('title', 'Não Incluídos - BDay')

@section('content')
    @include('partials.aniversariantes-list', ['aniversariantes' => $nao_incluidos])

    <div class="mt-4">
        <a href="{{route('index')}}">Página Inicial</a>
    </div>
@endsection