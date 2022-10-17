@extends('layouts.app')

@section('content')
    <a class="btn btn-primary" href="{{url()->previous()}}">Voltar</a>
    <div class="container d-flex justify-content-center">
        @include('emails.index')
    </div>
@endsection