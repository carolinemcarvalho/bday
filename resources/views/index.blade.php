@extends('layouts.app')

@section('title')
    Aniversariantes do Mês - BDay
@endsection

@section('content')

<form action="/mes" method="get" class="form-inline">
        
        @include('partials.select-vinculo', ['mes' => date('m'), 'dia' => null])

        <select class="form-control ml-2" name="mes">
            <option value="01" {{date('m') == 1 ? 'selected' : ''}}>Janeiro</option>
            <option value="02" {{date('m') == 2 ? 'selected' : ''}}>Fevereiro</option>
            <option value="03" {{date('m') == 3 ? 'selected' : ''}}>Março</option>
            <option value="04" {{date('m') == 4 ? 'selected' : ''}}>Abril</option>
            <option value="05" {{date('m') == 5 ? 'selected' : ''}}>Maio</option>
            <option value="06" {{date('m') == 6 ? 'selected' : ''}}>Junho</option>
            <option value="07" {{date('m') == 7 ? 'selected' : ''}}>Julho</option>
            <option value="08" {{date('m') == 8 ? 'selected' : ''}}>Agosto</option>
            <option value="09" {{date('m') == 9 ? 'selected' : ''}}>Setembro</option>
            <option value="10" {{date('m') == 10 ? 'selected' : ''}}>Outubro</option>
            <option value="11" {{date('m') == 11 ? 'selected' : ''}}>Novembro</option>
            <option value="12" {{date('m') == 12 ? 'selected' : ''}}>Dezembro</option>
        </select>

        <select class="form-control ml-2" name="dia">
            <option value="" selected disabled hidden>Todos os dias</option>
            @for ($i = 1; $i <= 31; $i++)
            <option value="{{$i}}">Dia {{$i}}</option>
            @endfor
        </select>

        <button  type="submit" class="btn btn-primary ml-2"> Fazer Consulta</button>
        
</form>
<br>

@include('partials.aniversariantes-list', ['aniversariantes' => []])

@endsection