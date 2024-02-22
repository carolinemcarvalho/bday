@extends('layouts.app')

@section('content')
    @livewireStyles
    @livewire('lista-de-prioridade')
@endsection

@section('javascripts_bottom')
    @livewireScripts
    <script src="https://cdn.jsdelivr.net/gh/livewire/sortable@v1.x.x/dist/livewire-sortable.js"></script>
@endsection