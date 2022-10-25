@extends('layouts.app')

@section('title', 'Editar Template - BDay')

@section('content')

<div class="d-flex justify-content-between container-fluid">
    <a class="btn btn-light border" href="{{route('templates.index')}}">Voltar</a>
    <button class="btn btn-danger" data-toggle="modal" data-target="#excluir">Excluir template</button>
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

<form class="mx-auto w-25 shadow rounded p-4" method="POST" action="{{route('templates.update', [$template->id])}}" enctype="multipart/form-data"> 
    @csrf
    @method('PUT')
    <div class="form-group">
        <label for="de_nome">Nome do Remetente</label>
        <input type="text" class="form-control" id="de_nome" name="de_nome" value="{{$template->de_nome}}">
    </div>
    <div class="form-group">
        <label for="de_email">E-mail do Remetente</label>
        <input type="email" class="form-control" id="de_email" name="de_email" value="{{$template->de_email}}">
    </div>
    <div class="form-group">
        <label for="para">Vínculo Destinatário</label>
        <select id="para" name="para" placeholder="slkdj" class="form-control" value="{{$template->para}}">
            <option selected hidden disable>Selecione o vínculo</option>
            @foreach ($vinculos as $vinculo)
                <option value="{{$vinculo['tipvinext']}}" {{$template->para == $vinculo['tipvinext'] ? 'selected' : ""}}>{{$vinculo['tipvinext']}}</option>
            @endforeach
        </select>
    </div>
    <div class="form-group">
        <label for="assunto">Assunto do E-mail</label>
        <input type="text" class="form-control" id="assunto" name="assunto" value="{{$template->assunto}}">
    </div>
    <div class="form-group">
        <label for="fundo">Imagem de Fundo</label>
        <img  src="{{asset('storage/imagens/'.$template->fundo)}}" alt="Imagem de fundo" class="img-thumbnail mb-2" id="imagem-atual">
        <input type="file" accept="image/*" class="form-control-file" id="fundo" name="fundo" value="{{$template->fundo}}">
    </div>
    <div class="form-group">
        <label for="corpo">Corpo do E-mail</label>
        <textarea class="form-control" name="corpo" id="corpo" rows="5">{{$template->corpo}}</textarea>
    </div>
    <div class="form-group">
        <label for="cor">Cor da Fonte (Hexadecimal)</label>
        <input type="text" name="cor" id="cor" class="form-control" placeholder="#FFFFFF" value="{{$template->cor}}">
    </div>      
    <div class="d-flex justify-content-between">
        <button type="submit" class="btn btn-warning text-white">Alterar template</button>
        <button class="btn btn-primary">Enviar e-mail teste</button>
    </div>

</form>
      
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
    </script>
@endsection