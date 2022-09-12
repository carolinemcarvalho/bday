@inject('replicado', 'App\Util\ReplicadoTemp')

<select class="form-control" name="vinculo" required>
    <option value="" selected hidden disabled>Vínculo</option>
    <option value="todos" {{ (old('vinculo') == 'todos') ? "selected" : ""}}>Todos ({{$replicado->contarAniversariantes('todos', $mes, $dia)}})</option>
    @foreach ($vinculos as $vinculo)
        <option value="{{$vinculo['tipvinext']}}" {{ old('vinculo') == $vinculo['tipvinext'] ? "selected" : ""}}>{{$vinculo['tipvinext']}} ({{$replicado->contarAniversariantes($vinculo['tipvinext'], $mes, $dia)}})</option>
    @endforeach       
</select>