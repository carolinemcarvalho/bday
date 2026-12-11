@extends('layouts.app')

@section('title')
    Criar Template - BDay
@endsection

@section('content')

    @include('partials.messages')

    <div class="container-fluid mt-3">
        <div class="mb-3">
            <a class="btn btn-light border" href="{{route('templates.index')}}">Voltar</a>
        </div>

        <div class="row">
            {{-- Coluna da esquerda: Formulário --}}
            <div class="col-lg-7 mb-4">
                <form class="shadow rounded p-4 bg-white" method="POST" action="{{route('templates.store')}}" enctype="multipart/form-data" id="template-form"> 
                    @csrf
                    <div class="form-group">
                        <label for="de_nome">Nome do Remetente</label>
                        <input type="text" class="form-control" id="de_nome" name="de_nome" required>
                    </div>
                    <div class="form-group">
                        <label for="de_email">E-mail do Remetente</label>
                        <input type="email" class="form-control" id="de_email" name="de_email" required>
                    </div>
                    <div class="form-group">
                        <label for="para">Vínculo Destinatário</label>
                        <select id="para" name="para" class="form-control" required>
                            <option value="" selected hidden disable>Selecione o vínculo</option>
                            @foreach ($vinculos as $vinculo)
                                <option value="{{$vinculo['tipvinext']}}">{{$vinculo['tipvinext']}}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="assunto">Assunto do E-mail</label>
                        <input type="text" class="form-control" id="assunto" name="assunto" required>
                    </div>
                    <div class="form-group">
                        <label for="fundo">Imagem de Fundo</label>
                        <img alt="Imagem de fundo" class="img-thumbnail mb-2" id="imagem-atual" style="display: none">
                        <input type="file" accept="image/*" class="form-control-file" id="fundo" name="fundo" required>
                    </div>

                    <div class="form-group">
                        <label for="logo">Logo (Opcional)</label>
                        <img alt="Prévia do logo" class="img-thumbnail mb-2" id="logo-atual" style="display: none; max-height: 90px;">
                        <input type="file" accept="image/*" class="form-control-file" id="logo" name="logo">
                    </div>

                    <div class="form-row">
                        <div class="form-group col-md-4">
                            <label for="texto_alinhamento">Alinhamento Horizontal do Texto</label>
                            <select name="texto_alinhamento" id="texto_alinhamento" class="form-control">
                                <option value="left" selected>Esquerda</option>
                                <option value="center">Centralizado</option>
                                <option value="right">Direita</option>
                            </select>
                        </div>
                        <div class="form-group col-md-4">
                            <label for="texto_posicao_vertical">Posição Vertical do Texto</label>
                            <select name="texto_posicao_vertical" id="texto_posicao_vertical" class="form-control">
                                <option value="top">Topo</option>
                                <option value="middle" selected>Meio</option>
                                <option value="bottom">Base</option>
                            </select>
                        </div>
                        <div class="form-group col-md-4">
                            <label for="logo_posicao">Posição do Logo</label>
                            <select name="logo_posicao" id="logo_posicao" class="form-control">
                                <option value="top-left" selected>Topo - Esquerda</option>
                                <option value="top-center">Topo - Centro</option>
                                <option value="top-right">Topo - Direita</option>
                                <option value="bottom-left">Base - Esquerda</option>
                                <option value="bottom-center">Base - Centro</option>
                                <option value="bottom-right">Base - Direita</option>
                            </select>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="corpo">Corpo do E-mail</label>
                        <textarea class="form-control" name="corpo" id="corpo" rows="5" required></textarea>
                    </div>
                    <div class="form-group">
                        <label for="cor">Cor da Fonte (Hexadecimal)</label>
                        <input type="text" name="cor" id="cor" class="form-control" placeholder="#FFFFFF">
                    </div>      
                    <div class="d-flex justify-content-between">
                        <button type="submit" class="btn btn-success">Criar template</button>
                        <button type="button" class="btn btn-primary btn-enviar-teste">Enviar e-mail teste</button>
                    </div>
                </form>
            </div>

            {{-- Coluna da direita: Pré-visualização --}}
            <div class="col-lg-5 mb-4">
                @include('templates.preview')
            </div>
        </div>
    </div>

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
    // Mostra a imagem quando é selecionada.
    $('#fundo').change(function(e){
        if(FileReader){
            let selectedFile = e.target.files[0];
            let reader = new FileReader();

            reader.onload = function(event){
                $('#imagem-atual').attr('src', event.target.result);
                $('#imagem-atual').css('display', 'block');
            }
            reader.readAsDataURL(selectedFile);
        }
    });

    // Mostra o logo quando é selecionado.
    $('#logo').change(function(e){
        if(FileReader && e.target.files[0]){
            let selectedFile = e.target.files[0];
            let reader = new FileReader();

            reader.onload = function(event){
                $('#logo-atual').attr('src', event.target.result);
                $('#logo-atual').css('display', 'block');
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
                url: "/email",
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
            .fail((response) => {alert(Object.values(response.responseJSON.errors)[0]);});
        }
    });
    </script>
@endsection