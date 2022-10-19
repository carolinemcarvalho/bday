@extends('layouts.app')

@section('content')
    @include('partials.messages')
    <a class="btn btn-primary" href="{{route('templates.index')}}">Voltar</a>
    <div class="container d-flex justify-content-center">
        @include('emails.index')
    </div>
@endsection