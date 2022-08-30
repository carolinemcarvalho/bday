@extends('layouts.app')

@section('title')
    Aniversariantes do Dia - BDay
@endsection

@section('content')
<form action="/dia" method="get" class="form-inline">
    
    @include('partials.select-vinculo')
       <select class="form-control ml-2" name="dia">
        <option value="" selected disabled hidden>Dia</option>
        @for ($i = 1; $i <= 31; $i++)
        <option value="{{$i}}" {{$dia == $i ? 'selected' : ''}}>{{$i}}</option>
        @endfor
    </select>
    <button type="submit" class="btn btn-primary ml-2"> Fazer Consulta</button>
</form><br>

@include('partials.aniversariantes-list')

@endsection