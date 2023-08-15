@extends('layouts.app')

@section('title', 'Vinculos Ativos - BDay')

@section('content')

@include('partials.messages')

<form method="POST" action="{{route('vinculos.salvar')}}">
    @csrf
    <div class="card">
        <div class="card-header">
            <h4>Vínculos Ativos</h4>
        </div>
	<div class="card-body d-grid justify-content-between">
	    <p>Marque somente os vinculos que devem receber e-mails:</p>	
            @foreach ($vinculos as $vinculo)
                <div class="form-check form-check">
                   <input type="checkbox" class="form-check-input" name="{{str_replace(" ", "", $vinculo['tipvinext'])}}" id="{{$vinculo['tipvinext']}}" {{$vinculo->ativo ? 'checked' : ""}}>
                   <label class="form-check-label" for="{{$vinculo['tipvinext']}}">{{$vinculo['tipvinext']}}</label>
                </div>
            @endforeach
        </div> 
    </div>

    <button type="submit" class="btn btn-success mt-3">Salvar</button>
</form>
@endsection
