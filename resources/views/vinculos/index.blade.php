@extends('layouts.app')

@section('title', 'Vinculos Ativos - BDay')

@section('content')

@include('partials.messages')

<form action="">
    <div class="card">
        <div class="card-header">
            <h4>Vínculos Ativos</h4>
        </div>
        <div class="card-body d-flex justify-content-between">
            @foreach ($vinculos as $vinculo)
                <div class="form-check form-check-inline">
                    <input type="checkbox" class="form-check-input" id="{{$vinculo['tipvinext']}}">
                   <label class="form-check-label" for="{{$vinculo['tipvinext']}}">{{$vinculo['tipvinext']}}</label>
                </div>
            @endforeach
        </div> 
    </div>

    <button type="submit" class="btn btn-success mt-3">Salvar</button>
</form>
@endsection