@extends('layouts.app')

@section('title')
    Aniversariantes do Dia - BDay
@endsection

@section('content')
<form action="/dia" method="get" class="form-inline">
    <select class="form-control" name="vinculo">
        <option value="" selected disabled hidden>Vínculo</option>
        <option value="ALUNOGR">Aluno da Graduação</option>
        <option value="ALUNOPOS">Aluno da Pós</option>
        <option value="ESTAGIARIORH">Estagiário</option>
        <option value="SERVIDOR">Servidor</option>            
    </select>
   <select class="form-control ml-2" name="dia">
        <option value="" selected disabled hidden>Dia</option>
        @for ($i = 1; $i <= 31; $i++)
        <option value="{{$i}}">{{$i}}</option>
        @endfor
    </select>
    <button type="submit" class="btn btn-primary ml-2"> Fazer Consulta</button>
</form><br>

<table class="table table-stripped table-hover table-bordered datatable responsive">
    <thead>
        <tr>
            <th>Nome</th>
            <th>N° USP</th>
            <th>Vínculo</th>
            <th>Email</th>
            <th>Data de Nascimento</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($aniversariantes as $aniversariante)
        <tr>
            <td>{{$aniversariante['nompesttd']}}</td>
            <td>{{$aniversariante['codpes']}}</td>
            <td>{{$aniversariante['tipvinext']}}</td>
            <td>{{$aniversariante['codema']}}</td>
            <td>{{date_create_from_format("Y-m-d h:i:s", $aniversariante['dtanas'])->format("d/m/Y")}}</td>
        </tr>
        @endforeach
    </tbody>
</table>
@endsection