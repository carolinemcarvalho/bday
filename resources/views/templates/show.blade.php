@extends('layouts.app')

@section('content')
    @if (session()->has('alterado'))
        <div class="alert alert-success">
            {{ session('alterado') }}
        </div>
    @endif
    <a class="btn btn-primary" href="{{route('templates.index')}}">Voltar</a>
    <div class="container d-flex justify-content-center">
        @include('emails.index')
    </div>
@endsection