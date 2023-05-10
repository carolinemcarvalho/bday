@extends('layouts.app')

@section('content')

@include('partials.messages')

<a href="{{route('opcoes-email')}}" class="btn btn-primary">Opções de envio de e-mails</a>

@endsection