@extends('layouts.app')

@section('title', 'Template - '.$template->para)

@section('content')
    @include('partials.messages')
    <div class="d-flex justify-content-between container-fluid align-items-center">
        <a class="btn btn-primary" href="{{route('templates.index')}}">Voltar</a>
        @if ($template->ativo)
        <div class="alert-success alert">Template Ativo</div>
        @else
        <form action="{{route('template.ativar', $template)}}" method="post">
            @csrf
            <button type="submit" class="btn btn-success">Tornar template ativo</button>
        </form>
        @endif
    </div>
    <div id="template-email" class="container border">
        @include('emails.index')
    </div>
@endsection

@section('styles')
   @parent
   <style>
        #template-email .td-image{
            width: 800px !important;
            height: 950px !important;
        }
    </style> 
@endsection