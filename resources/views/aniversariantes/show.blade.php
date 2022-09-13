@extends('layouts.app')

@section('content') 
    <div class="show-pessoa">
        <img src="data:image/png;base64, {{ $foto }}">
        <div>
            <h4>{{$pessoa['nompesttd']}}</h4>
            <p>Vínculos: {{$vinculo[0]}}</p>
            <p>N° USP: {{$pessoa['codpes']}}</p>
            <p>E-mail: {{$email}}</p>
            <p>Data de Nascimento: {{date_create_from_format("Y-m-d h:i:s", $pessoa['dtanas'])->format("d/m/Y")}}</p>
        </div>
    </div>
    <a href="javascript:history.back(-1)">&lt;&lt; voltar</a>

@endsection

@section('styles')
    <style>
        /*card de informações institucionais*/
        .show-pessoa{
            display: flex;
            align-items: center;
            box-shadow: 1px 1px 1px 1px gray;
            padding: 5px;
            line-height: 1.6;
            margin-bottom: 35px;
        }
        .show-pessoa div{
            margin-left: 25px;  
        } 
        .show-pessoa h4{
            margin-bottom: 18px;
        }
        .show-pessoa img{
            height: 14.5em;
        }
    </style>
@endsection