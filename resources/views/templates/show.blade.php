@extends('layouts.app')

@section('title', 'Template - '.$template->para)

@section('content')
    @include('partials.messages')
    <div class="d-flex justify-content-between container-fluid align-items-center">
        <button class="btn btn-primary" onclick="history.back()">Voltar</button>
        @if ($template->ativo)
        <div class="alert-success alert mb-0">Template Ativo</div>
        @else
        <form action="{{route('template.ativar', $template)}}" method="post">
            @csrf
            <button type="submit" class="btn btn-success">Tornar template ativo</button>
        </form>
        @endif
    </div>
    <div class="container d-flex justify-content-center">
        @include('emails.index')
    </div>
@endsection