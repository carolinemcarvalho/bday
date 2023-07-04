@extends('layouts.app')

@section('title', 'Editar Template - BDay')

@section('content')

@include('partials.messages')

<div class="d-flex justify-content-between container-fluid align-items-center">
    <a class="btn btn-light border" href="{{route('templates.index')}}">Voltar</a>
    @if ($template->ativo)
        <div class="alert alert-danger">Este template está ativo.</div>
    @else
        <button class="btn btn-danger" data-toggle="modal" data-target="#excluir">Excluir template</button>
    @endif
</div>

<!-- Modal -->
<div class="modal fade" id="excluir" tabindex="-1" role="dialog" aria-labelledby="excluirLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="excluirLabel">Tem certeza que deseja excluir este template?</h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body d-flex justify-content-end">
            <div>
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button>
                <form action="{{route('templates.destroy', [$template->id])}}" method="POST" style="display: none" id="form-excluir">
                    @csrf
                    @method('DELETE')
                </form>
                <button type="submit" class="btn btn-danger" onclick="$('#form-excluir').submit()">Excluir template</a>

            </div>
        </div>
      </div>
    </div>
  </div>

<form class="shadow rounded p-4 container" method="POST" action="{{route('templates.update', [$template->id])}}" enctype="multipart/form-data" id="template-form"> 
    @csrf
    @method('PUT')
    <div class="form-group">
        <label for="de_nome">Nome do Remetente</label>
        <input type="text" class="form-control" id="de_nome" name="de_nome" value="{{$template->de_nome}}" required>
    </div>
    <div class="form-group">
        <label for="de_email">E-mail do Remetente</label>
        <input type="email" class="form-control" id="de_email" name="de_email" value="{{$template->de_email}}" required>
    </div>
    <div class="form-group">
        <label for="para">Vínculo Destinatário</label>
        <select id="para" name="para" placeholder="slkdj" class="form-control" value="{{$template->para}}" required>
            <option selected hidden disable>Selecione o vínculo</option>
            @foreach ($vinculos as $vinculo)
                <option value="{{$vinculo['tipvinext']}}" {{$template->para == $vinculo['tipvinext'] ? 'selected' : ""}}>{{$vinculo['tipvinext']}}</option>
            @endforeach
        </select>
    </div>
    <div class="form-group">
        <label for="assunto">Assunto do E-mail</label>
        <input type="text" class="form-control" id="assunto" name="assunto" value="{{$template->assunto}}" required>
    </div>
    <div class="form-group">
        <label for="fundo">Imagem de Fundo</label>
        <div class="d-flex justify-content-center">
            <img  src="{{asset('storage/imagens/'.$template->fundo)}}" alt="Imagem de fundo" class="img-thumbnail mb-2" id="imagem-atual">
        </div>
        <input type="file" accept="image/*" class="form-control-file" id="fundo" name="fundo">
    </div>
    <div class="form-group">
        <label for="corpo">Corpo do E-mail</label>
        <textarea class="form-control" name="corpo" id="corpo" rows="5" required>{{$template->corpo}}</textarea>
    </div>
    <div class="form-group">
        <label for="cor">Cor da Fonte (Hexadecimal)</label>
        <input type="text" name="cor" id="cor" class="form-control" placeholder="#FFFFFF" value="{{$template->cor}}">
    </div>      
    <div class="d-flex justify-content-between">
        <button type="submit" class="btn btn-warning text-white">Alterar template</button>
        <button type="button" class="btn btn-primary btn-enviar-teste">Enviar e-mail teste</button>
    </div>

</form>
      <div class="fixed-top bg-primary" style="height: 4px; display: none; width: 0" id="progress-bar"></div>

      <!-- Modal -->
    <div class="modal fade" id="alert-modal" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true" >
        <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
            <h5 class="modal-title">Aviso</h5>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
            </div>
            <div class="modal-body">
                E-mail enviado para {{Auth::user()->email}}.
            </div>
        </div>
        </div>
    </div>
@endsection

@section('javascripts_bottom')
    @parent
    <script>
    // Muda a imagem mostrada quando outra é selecionada.
    $('#fundo').change(function(e){
        if(FileReader){
            let selectedFile = e.target.files[0];
            let reader = new FileReader();

            reader.onload = function(event){
                $('#imagem-atual').attr('src', event.target.result);
       
            }
            reader.readAsDataURL(selectedFile);
        }
    });

    //Envia email teste de forma assíncrona.
    $('.btn-enviar-teste').click(() => {
        let form = document.querySelector("#template-form");

        if(form.reportValidity()){
            let formData = new FormData(form);

            $.ajax({
                url: "/email/" + "{{$template->id}}",
                data: formData,
                type: "POST",
                contentType: false,
                processData: false,
                beforeSend: () => {
                    $('#progress-bar').css('display', 'block');
                    $('#progress-bar').animate({width: "60%"}, 1500);
                }
            })
            .done((response) => {
                $('#progress-bar').animate({width:'100%'}, () => {
                    $('#progress-bar').css('display', 'none'); 
                    $('#progress-bar').css('width', '0'); 
                    $("#alert-modal").modal('toggle');
                })
            })
            .fail((response) => {
                alert('Não foi possível enviar o email.');
                $('#progress-bar').css('display', 'none'); 
                $('#progress-bar').css('width', '0'); 
            });
        }
    });
    </script>
@endsection