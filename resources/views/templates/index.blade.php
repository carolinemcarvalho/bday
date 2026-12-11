@extends('layouts.app')

@section('title', 'Templates - BDay')

@section('content')
    @include('partials.messages')
    <div class="d-flex">
        <a href="{{route('templates.create')}}" class="btn btn-success">Criar Template</a>
        <form action="{{route('templates.filtrar')}}" class="form-inline mx-3" id="filtro-form">
            <select class="form-control" name="filtro">
                <option value="padrao" {{ old('filtro', 'padrao') == 'padrao' ? 'selected' : '' }}>Template Padrão</option>
                <option value="todos" {{ old('filtro') == 'todos' ? 'selected' : '' }}>Todos os templates</option>
                <option value="ativos" {{ old('filtro') == 'ativos' ? 'selected' : '' }}>Templates ativos</option>
                <optgroup label="Filtrar por vínculo">
                    @foreach ($vinculos as $vinculo)
                        <option value="{{$vinculo['tipvinext']}}" {{ old('filtro') == $vinculo['tipvinext'] ? 'selected' : '' }}>{{$vinculo['tipvinext']}}</option>
                    @endforeach
                </optgroup>
            </select>
        </form>
    </div>

    <h3 class="mt-4 mb-3">Template Padrão</h3>

    @if (count($templates) == 0)
        <div class="alert alert-info mt-2 d-inline-block">Não há templates cadastrados.</div>
    @endif

    <section class="d-flex flex-wrap mx-auto">
        @foreach ($templates as $template)
            <article class="mx-1 mb-2">
                <div class="card {{ $template->padrao ? 'border-info shadow-sm' : '' }}" style="width: 18rem; height: 32rem">
                    <img src="{{asset('storage/imagens/'.$template->fundo)}}" alt="Fundo do email" class="card-img-top" height="300" style="object-fit: cover;">
                    <div class="card-body d-flex flex-column">
                        @if ($template->padrao || $template->ativo)
                            <div class="mb-2">
                                @if ($template->padrao)
                                    <span class="badge badge-info">Modelo Padrão</span>
                                @endif
                                @if ($template->ativo)
                                    <span class="badge badge-success">Ativo</span>
                                @endif
                            </div>
                        @endif

                        <b class="mb-2">Vínculo: {{$template->para}}</b>
                        <p class="card-text texto-card">{{$template->corpo}}</p>

                        <div class="d-flex align-items-center justify-content-end mt-auto">
                            <div class="btn-group mt-3">
                                <a type="button" href="{{route('templates.show', [$template->id])}}" class="btn btn-sm btn-primary">Visualizar</a>
                                <a type="button" href="{{route('templates.edit', [$template->id])}}" class="btn btn-sm btn-warning text-white">
                                    {{ $template->padrao ? 'Personalizar' : 'Editar' }}
                                </a>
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

@section('javascripts_bottom')
    @parent
    <script>
        var form = document.querySelector('#filtro-form');

        form.elements['filtro'].addEventListener('change', () => {
            form.submit();
        });
    </script>
@endsection