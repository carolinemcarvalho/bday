@extends('layouts.app')

@section('title', 'Editar Template - BDay')

@section('content')

@include('partials.messages')

<div class="container-fluid mt-3">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <a class="btn btn-light border" href="{{route('templates.index')}}">Voltar</a>
        @if ($template->padrao)
            <div class="alert alert-info mb-0 py-2">
                <strong>Modelo Padrão:</strong> Ao salvar, uma nova cópia será criada e este modelo original permanecerá intacto.
            </div>
        @elseif ($template->ativo)
            <div class="alert alert-danger mb-0 py-2">Este template está ativo.</div>
        @else
            <button class="btn btn-danger" data-toggle="modal" data-target="#excluir">Excluir template</button>
        @endif
    </div>

    <div class="row">
        {{-- Coluna da esquerda: Formulário --}}
        <div class="col-lg-7 mb-4">
            <form class="shadow rounded p-4 bg-white" method="POST" action="{{route('templates.update', [$template->id])}}" enctype="multipart/form-data" id="template-form"> 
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
                    <select id="para" name="para" class="form-control" required>
                        <option value="" hidden disabled {{ empty($template->para) ? 'selected' : '' }}>Selecione o vínculo</option>
                        @foreach ($vinculos as $vinculo)
                            <option value="{{$vinculo['tipvinext']}}" {{$template->para == $vinculo['tipvinext'] ? 'selected' : ''}}>{{$vinculo['tipvinext']}}</option>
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
                        <img src="{{asset('storage/imagens/'.$template->fundo)}}" alt="Imagem de fundo" class="img-thumbnail mb-2" id="imagem-atual">
                    </div>
                    <input type="file" accept="image/*" class="form-control-file" id="fundo" name="fundo">
                </div>

                <div class="form-group">
                    <label for="logo">Logo (Opcional)</label>
                    <div class="d-flex justify-content-center">
                        <img src="{{ $template->logo ? asset('storage/imagens/'.$template->logo) : '' }}"
                             alt="Logo atual"
                             class="img-thumbnail mb-2"
                             id="logo-atual"
                             style="{{ $template->logo ? '' : 'display: none;' }} max-height: 90px;">
                    </div>
                    <input type="file" accept="image/*" class="form-control-file" id="logo" name="logo">
                    @if($template->logo)
                        <div class="form-check mt-2">
                            <input class="form-check-input" type="checkbox" value="1" id="remover_logo" name="remover_logo">
                            <label class="form-check-label" for="remover_logo">Remover logo atual</label>
                        </div>
                    @endif
                </div>

                <div class="form-row">
                    <div class="form-group col-md-4">
                        <label for="texto_alinhamento">Alinhamento Horizontal do Texto</label>
                        <select name="texto_alinhamento" id="texto_alinhamento" class="form-control">
                            <option value="left" {{ ($template->texto_alinhamento ?? 'left') == 'left' ? 'selected' : '' }}>Esquerda</option>
                            <option value="center" {{ ($template->texto_alinhamento ?? '') == 'center' ? 'selected' : '' }}>Centralizado</option>
                            <option value="right" {{ ($template->texto_alinhamento ?? '') == 'right' ? 'selected' : '' }}>Direita</option>
                        </select>
                    </div>
                    <div class="form-group col-md-4">
                        <label for="texto_posicao_vertical">Posição Vertical do Texto</label>
                        <select name="texto_posicao_vertical" id="texto_posicao_vertical" class="form-control">
                            <option value="top" {{ ($template->texto_posicao_vertical ?? '') == 'top' ? 'selected' : '' }}>Topo</option>
                            <option value="middle" {{ ($template->texto_posicao_vertical ?? 'middle') == 'middle' ? 'selected' : '' }}>Meio</option>
                            <option value="bottom" {{ ($template->texto_posicao_vertical ?? '') == 'bottom' ? 'selected' : '' }}>Base</option>
                        </select>
                    </div>
                    <div class="form-group col-md-4">
                        <label for="logo_posicao">Posição do Logo</label>
                        <select name="logo_posicao" id="logo_posicao" class="form-control">
                            <option value="top-left" {{ ($template->logo_posicao ?? 'top-left') == 'top-left' ? 'selected' : '' }}>Topo - Esquerda</option>
                            <option value="top-center" {{ ($template->logo_posicao ?? '') == 'top-center' ? 'selected' : '' }}>Topo - Centro</option>
                            <option value="top-right" {{ ($template->logo_posicao ?? '') == 'top-right' ? 'selected' : '' }}>Topo - Direita</option>
                            <option value="bottom-left" {{ ($template->logo_posicao ?? '') == 'bottom-left' ? 'selected' : '' }}>Base - Esquerda</option>
                            <option value="bottom-center" {{ ($template->logo_posicao ?? '') == 'bottom-center' ? 'selected' : '' }}>Base - Centro</option>
                            <option value="bottom-right" {{ ($template->logo_posicao ?? '') == 'bottom-right' ? 'selected' : '' }}>Base - Direita</option>
                        </select>
                    </div>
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
                    <button type="submit" class="btn btn-warning text-white">
                        {{ $template->padrao ? 'Salvar como novo template' : 'Alterar template' }}
                    </button>
                    <button type="button" class="btn btn-primary btn-enviar-teste">Enviar e-mail teste</button>
                </div>
            </form>
        </div>

        {{-- Coluna da direita: Pré-visualização --}}
        <div class="col-lg-5 mb-4">
            @include('templates.preview', ['template' => $template])
        </div>
    </div>
</div>

<!-- Modal Excluir -->
@if (!$template->padrao)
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
                    <button type="submit" class="btn btn-danger" onclick="$('#form-excluir').submit()">Excluir template</button>
                </div>
            </div>
        </div>
    </div>
</div>
@endif

<div class="fixed-top bg-primary" style="height: 4px; display: none; width: 0" id="progress-bar"></div>

<!-- Modal Aviso -->
<div class="modal fade" id="alert-modal" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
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
    // Atualiza a miniatura do fundo quando outro arquivo é selecionado.
    $('#fundo').change(function(e){
        if(FileReader && e.target.files[0]){
            let reader = new FileReader();
            reader.onload = function(event){
                $('#imagem-atual').attr('src', event.target.result);
            }
            reader.readAsDataURL(e.target.files[0]);
        }
    });

    // Atualiza a miniatura do logo quando outro arquivo é selecionado.
    $('#logo').change(function(e){
        if(FileReader && e.target.files[0]){
            let reader = new FileReader();
            reader.onload = function(event){
                $('#logo-atual').attr('src', event.target.result).css('display', 'block');
            }
            reader.readAsDataURL(e.target.files[0]);
        }
    });

    // Envia email teste de forma assíncrona.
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