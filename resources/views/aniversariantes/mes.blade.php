@extends('layouts.app')

@section('title')
    {{ config('app.name') }} | Aniversariantes do Mês
@endsection

@section('content')
<form action="{{route('search')}}" method="get" class="form-inline">
        
    @include('partials.select-vinculo', ['dia' => null])

    <select class="form-control ml-2" name="mes">
        <option value="13">Todos os meses</option>
        <option value="01" {{$mes == 1 ? 'selected' : ''}}>Janeiro</option>
        <option value="02" {{$mes == 2 ? 'selected' : ''}}>Fevereiro</option>
        <option value="03" {{$mes == 3 ? 'selected' : ''}}>Março</option>
        <option value="04" {{$mes == 4 ? 'selected' : ''}}>Abril</option>
        <option value="05" {{$mes == 5 ? 'selected' : ''}}>Maio</option>
        <option value="06" {{$mes == 6 ? 'selected' : ''}}>Junho</option>
        <option value="07" {{$mes == 7 ? 'selected' : ''}}>Julho</option>
        <option value="08" {{$mes == 8 ? 'selected' : ''}}>Agosto</option>
        <option value="09" {{$mes == 9 ? 'selected' : ''}}>Setembro</option>
        <option value="10" {{$mes == 10 ? 'selected' : ''}}>Outubro</option>
        <option value="11" {{$mes == 11 ? 'selected' : ''}}>Novembro</option>
        <option value="12" {{$mes == 12 ? 'selected' : ''}}>Dezembro</option>
    </select>

    <select class="form-control ml-2" name="dia">
        <option value="todos" selected>Todos os dias</option>
        @for ($i = 1; $i <= 31; $i++)
        <option value="{{$i}}">Dia {{$i}}</option>
        @endfor
    </select>

    <button  type="submit" class="btn btn-primary ml-2"><i class="fas fa-birthday-cake"></i> Fazer Consulta</button>
    
</form>
<br>

@include('partials.aniversariantes-list')
@endsection
