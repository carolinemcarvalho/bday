<select class="form-control" name="vinculo">
    <option value="" selected hidden disabled>Vínculo</option>
    @foreach ($vinculos as $vinculo)
        <option value="{{$vinculo['tipvinext']}}" {{ (old('vinculo') == $vinculo['tipvinext']) ? "selected" : ""}}>{{$vinculo['tipvinext']}}</option>
    @endforeach       
</select>