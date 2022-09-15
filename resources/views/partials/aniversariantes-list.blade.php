<h3>Aniversariantes do Mês</h3>

<table class="table table-striped table-hover table-bordered datatable responsive">
    <thead>
        <tr>
            <th>Nome</th>
            <th>N° USP</th>
            <th>Vínculo</th>
            <th>Email</th>
            <th>Data de Nascimento</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($aniversariantes as $aniversariante)
            <tr class="pessoa-row" data-codpes="{{$aniversariante['codpes']}}">
                <td><a href="/{{$aniversariante['codpes']}}">{{$aniversariante['nompesttd']}}</a></td>
                <td>{{$aniversariante['codpes']}}</td>
                <td>{{$aniversariante['tipvinext']}}</td>
                <td>{{$aniversariante['codema']}}</td>
                <td>{{date_create_from_format("Y-m-d h:i:s", $aniversariante['dtanas'])->format("d/m")}}</td>
            </tr>
        @endforeach
    </tbody>
</table>
