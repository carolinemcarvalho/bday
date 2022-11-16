@extends('layouts.app')

@section('title')
    Templates - BDay
@endsection

@section('content')
    @include('partials.messages')
    <div>
        <a href="{{route('templates.create')}}" class="btn btn-success">Criar Template</a>
        
    </div>
    <h3 class="mt-4 mb-3">Templates</h3>
    @if (count($templates) == 0)
        <div class="alert alert-info mt-2 d-inline-block">Não há templates cadastrados.</div>
    @endif
    <section class="d-flex flex-wrap mx-auto" style="width: 200vh">
        @foreach ($templates as $template)
            <article class="mx-1 mb-2">
                <div class="card" style="width: 18rem; height: 32rem">
                    <img src="{{asset('storage/imagens/'.$template->fundo)}}" alt="Fundo do email" class="card-img-top" height=300>
                    <div class="card-body d-flex flex-column">
                        <b class="mb-2">Vínculo: {{$template->para}}</b>
                        <p class="card-text texto-card">{{$template->corpo}}</p>

                        <div class="d-flex align-items-center justify-content-end mt-auto">
                            <div class="btn-group mt-3">
                                <a type="button" href="{{route('templates.show', [$template->id])}}" class="btn btn-sm btn-primary">Visualizar</a>
                                <a type="button" href="{{route('templates.edit', [$template->id])}}" class="btn btn-sm btn-warning text-white">Editar</a>
                            </div>
                        </div>
                    </div>
                </div>
            </article>
        @endforeach
    </section>
    <nav class="d-flex justify-content-center">
        {!!$templates->links()!!}
    </nav>

    
@endsection


@section('styles')
    <style>
        /* Mostrar 3 linhas do corpo do texto nos cards */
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