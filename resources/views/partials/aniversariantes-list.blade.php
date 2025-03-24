@hasSection ('title')
    <h3>@yield('title')</h3>
@endif

<table class="table table-bordered table-striped table-hover datatable-simples dt-buttons dt-fixed-header responsive">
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
        @php
            use Intervention\Zodiac\Laravel\ZodiacFacade;
        @endphp
        @foreach ($aniversariantes as $aniversariante)
            @php
                $zodiac = ZodiacFacade::make($aniversariante['dtanas']);
                $zodiac_icon = $zodiac->html();
                $zodiac_name = $zodiac->localized('pt-BR');
            @endphp
            <tr class="pessoa-row" data-codpes="{{$aniversariante['codpes']}}">
                <td><a href="" data-toggle="modal" data-target="#cardModal">{{$aniversariante['nompesttd']}}</a></td>
                <td>{{$aniversariante['codpes']}}</td>
                <td>{{$aniversariante['tipvinext']}}</td>
                <td>{{$aniversariante['codema']}}</td>
                <td><span title="Signo de {{$zodiac_name}}">{!! $zodiac_icon !!}</span> {{date_create_from_format("Y-m-d h:i:s", $aniversariante['dtanas'])->format("d/m")}}</td>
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
                    <div class="col-md-auto d-flex justify-content-center align-items-center">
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

  @section('styles')
    @parent
    <style>
        .border-info {
            border: none !important; 
        }
    </style>
  @endsection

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

                    PessoaCard.codpes.innerHTML = response['pessoa']['codpes'];
                    PessoaCard.email.innerHTML = response['email'];
                    nascimento = new Date(response['pessoa']['dtanas']);
                    PessoaCard.dtanas.innerHTML = nascimento.toLocaleDateString('pt-BR');
                });
            });
        });

        jQuery(function() {

            var datatableSimples = $('.datatable-simples')

            // verifica se tem fixed header
            let dtFixedHeader = (datatableSimples.hasClass('dt-fixed-header')) ? true : false

            // verifica se tem paginação
            let dtPaging = -1
            let dtPageLength = -1
            if (datatableSimples.hasClass('dt-paging-10')) {
                dtPaging = true
                dtPageLength = 10
            }
            if (datatableSimples.hasClass('dt-paging-50')) {
                dtPaging = true
                dtPageLength = 50
            }
            // ajusta o dom para mostrar menu de paginação se necessário
            let dtDom = (dtPaging == -1) ?
            '<"row"<"col-md-12 form-inline"<"mr-2"f>B<"ml-3 border rounded border-info"i>>>t' :
            '<"row"<"col-md-12 form-inline"<"mr-2"f>B<"ml-2 btn-sm"p><"ml-3 border rounded border-info"i>>>t'

            // verifica se tem botões
            let dtButtons = []
            if (datatableSimples.hasClass('dt-buttons')) {

                let pdfButton = ''
                if (datatableSimples.hasClass('dt-buttons-pdf')) {
                    pdfButton = {
                    extend: 'pdfHtml5',
                    className: 'btn btn-sm btn-outline-primary'
                    }
                }

                if (datatableSimples.hasClass('dt-buttons-pdf-landscape')) {
                    pdfButton = {
                    extend: 'pdfHtml5',
                    className: 'btn btn-sm btn-outline-primary',
                    text: 'PDF-L',
                    orientation: 'landscape'
                    }
                }

                excelButton = [{
                    extend: 'excelHtml5',
                    className: 'btn btn-sm btn-outline-primary'
                }, {
                    extend: 'csvHtml5',
                    className: 'btn btn-sm btn-outline-primary'
                }]

                excelButton.push(pdfButton)

                dtButtons = {
                    buttons: excelButton,
                    dom: {
                    button: {
                        className: 'btn'
                    }
                    }
                }
            }

            // vamos inicializar o datatable
            datatableSimples.DataTable({
            dom: dtDom,
            order: [],
            paging: false,
            lengthChange: false,
            searching: true,
            ordering: true,
            info: true,
            fixedHeader: dtFixedHeader,
            autoWidth: false,
            lengthMenu: [
                [10, 25, 50, 100, -1],
                ['10 linhas', '25 linhas', '50 linhas', '100 linhas', 'Mostar todos']
            ],
            paging: dtPaging,
            pageLength: dtPageLength,
            stateSave: false,
            language: {
                search: '',
                searchPlaceholder: 'Pesquisar ..'
            },
            buttons: dtButtons,
            })
        })

      </script>
  @endsection
