<h3>Aniversariantes do Mês</h3>

<table class="table table-striped table-hover table-bordered datatable responsive">
    <thead>
        <tr>
            <th>Nome</th>
            <th>N° USP</th>
            <th>Vínculo</th>
            <th>Email</th>
            <th>Aniversário</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($aniversariantes as $aniversariante)
            <tr class="pessoa-row" data-codpes="{{$aniversariante['codpes']}}">
                <td><a href="" data-toggle="modal" data-target="#cardModal">{{$aniversariante['nompesttd']}}</a></td>
                <td>{{$aniversariante['codpes']}}</td>
                <td>{{$aniversariante['tipvinext']}}</td>
                <td>{{$aniversariante['codema']}}</td>
                <td>{{date_create_from_format("Y-m-d h:i:s", $aniversariante['dtanas'])->format("d/m")}}</td>
            </tr>
        @endforeach
    </tbody>
</table>

<div class="modal fade" id="cardModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
      <div class="modal-content card ">
        <div class="modal-header card-header">
          <h4 class="modal-title" id="nome"></h4>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <div class="container">
            <div class="modal-body card-body row">
                    <div class="col d-flex justify-content-center align-items-center">
                        <img id="foto" class="img-thumbnail" style="height: 18em">
                    </div>
                    <div class="col d-flex align-items-center">
                        <div>
                            <b>Vínculos:</b> <p id="vinculo"></p>
                            <b>N° USP:</b> <p id="codpes"></p>
                            <b>E-mail:</b> <p id="email"></p>
                            <b>Data de Nascimento:</b> <p id="dtanas"></p>
                        </div>
                    </div>
            </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-primary" data-dismiss="modal">Fechar</button>
        </div>
      </div>
    </div>
  </div>

  @section('javascripts_bottom')
      @parent        
      <script>
        let PessoaCard = {
                foto: document.querySelector('#foto'),
                nome: document.querySelector('#nome'),
                vinculo: document.querySelector('#vinculo'),
                codpes: document.querySelector('#codpes'),
                email: document.querySelector('#email'),
                dtanas: document.querySelector('#dtanas'),
            },
         pessoas = document.querySelectorAll('.pessoa-row'),
         nascimento, vinculoText;

         pessoas.forEach(pessoa => {

            pessoa.addEventListener('click', (e) => {
                $.get('/' + pessoa.dataset.codpes, function(response){
                    PessoaCard.foto.src = "data:image/png;base64, " + response['foto'];
                    PessoaCard.nome.innerHTML = response['pessoa']['nompesttd'];
                    
                    // Lista os vinculos da pessoa
                    vinculoText = "";
                    response['vinculo'].forEach(vin => {
                            vinculoText += "&bull; " + vin + "<br>";
                        });
                    PessoaCard.vinculo.innerHTML = vinculoText;

                    console.log(response['vinculo']);
                    PessoaCard.codpes.innerHTML = response['pessoa']['codpes'];
                    PessoaCard.email.innerHTML = response['email'];
                    nascimento = new Date(response['pessoa']['dtanas']);
                    PessoaCard.dtanas.innerHTML = nascimento.toLocaleDateString('pt-BR'); 
                });
            });
        });
        
      </script>
  @endsection