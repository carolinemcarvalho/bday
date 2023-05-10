
@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-center">
    <form method="POST" action="{{route('receber-email')}}">
        @csrf
        <div class="form-group">
            <h5>Deseja receber e-mails de felicitação no seu aniversário?</h5>
        </div>
        <div class="form-group">
            <div class="form-check form-check-inline">
                <input class="form-check-input" type="radio" name="receber-email" id="inlineRadio1" value="0" checked>
                <label class="form-check-label" for="inlineRadio1">Não quero receber e-mails.</label>
            </div>
            <div class="form-check form-check-inline">
                <input class="form-check-input" type="radio" name="receber-email" id="inlineRadio2" value="1">
                <label class="form-check-label" for="inlineRadio2">Quero receber e-mails.</label>
            </div>
        </div>
        <div class="form-group justify-content-end">
            <button class="btn btn-primary" type="submit" type="submit">Confirmar</button>
        </div>
    </form>
</div>
@endsection