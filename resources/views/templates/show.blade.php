@extends('layouts.app')

@section('content')
    @include('partials.messages')
    <div class="d-flex justify-content-between container-fluid">
        <a class="btn btn-primary" href="{{route('templates.index')}}">Voltar</a>
        <form action="{{route('template.ativar', $template)}}" method="post">
            @csrf
            <button type="submit" class="btn btn-success">Tornar template ativo</button>
        </form>
    </div>
    <div class="container d-flex justify-content-center">
        @include('emails.index')
    </div>
@endsection