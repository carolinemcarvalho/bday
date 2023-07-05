
@extends('layouts.app')

@section('content')

@include('partials.messages')

<div>
    <form method="POST" action="{{route('receber-email')}}">
        @csrf
        <div class="form-group">
            <div class="card">
                <div class="card-header">Recebimento de E-mail</div>
                <div class="card-body">
                    <h5>Não deseja mais receber e-mails?</h5>
                    <div class="form-check">
                        <input type="checkbox" class="form-check-input" name="receber-email" id="check-email" {{!Auth::user()->receber_emails ? "checked" : ""}}>
                        <label class="form-check-label" for="check-email">Não receber e-mails de aniversário.</label>
                    </div>
                    <button class="btn btn-primary mt-3" type="submit" type="submit">Confirmar</button>
                </div>
            </div>
        </div>
    </form>
</div>
<div>
    <a href="{{route('index')}}">Página Inicial</a>
</div>
@endsection