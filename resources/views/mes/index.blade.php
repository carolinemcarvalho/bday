@extends('layouts.app')

@section('title')
    Aniversariantes do Mês - BDay
@endsection

@section('content')

<form action="/mes" method="get" class="form-inline">
        
        @include('partials.select-vinculo')

        <select class="form-control ml-2" name="mes">
            <option value="" selected disabled hidden>Mês</option>
            <option value="01" >Janeiro</option>
            <option value="02">Fevereiro</option>
            <option value="03">Março</option>
            <option value="04">Abril</option>
            <option value="05">Maio</option>
            <option value="06">Junho</option>
            <option value="07">Julho</option>
            <option value="08">Agosto</option>
            <option value="09">Setembro</option>
            <option value="10">Outubro</option>
            <option value="11">Novembro</option>
            <option value="12">Dezembro</option>
        </select>
        <button type="submit" class="btn btn-primary ml-2"> Fazer Consulta</button>
</form><br>

@include('partials.aniversariantes-list')

@endsection