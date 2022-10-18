@extends('layouts.app')

@section('title')
    Templates - BDay
@endsection

@section('content')
    @if (session()->has('sucesso'))
    <div class="alert alert-success">
        {{ session('sucesso') }}
    </div>
    @endif
    <div>
        <a href="{{route('templates.create')}}" class="btn btn-success">Criar Template</a>
        
    </div>
    <h3 class="mt-4">Templates</h3>
    @if (count($templates) == 0)
        <div class="alert alert-info mt-2 d-inline-block">Não há templates cadastrados.</div>
    @endif
    <div class="container">
    <div class="row row-cols-4 g-4 p-4">
        @foreach ($templates as $template)
            <div class="card col-md-3 mx-md-3 mb-3 p-0">
                <div class="card-img-top">
                <img src="{{asset('storage/imagens/'.$template->fundo)}}" width="100%" height="250">
            </div>
                <div class="card-body">
                    <div>
                    <h5 class="card-text">{{$template->assunto}}</h5>
                    <p class="card-text texto-card">{{$template->corpo}}</p>
                    </div>
                    <div class="d-flex align-items-center justify-content-end">
                    <div class="btn-group mt-3">
                      <a type="button" href="{{route('templates.show', [$template->id])}}" class="btn btn-sm btn-primary">Visualizar</a>
                      <a type="button" href="{{route('templates.edit', [$template->id])}}" class="btn btn-sm btn-warning text-white">Editar</a>
                    </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</div>
@endsection

@section('styles')
    <style>
        .texto-card{
            display: block; 
            display: -webkit-box;
            max-width: 250px;
            font-size: 20dp;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
            text-overflow: ellipsis;
        }
    </style>
@endsection