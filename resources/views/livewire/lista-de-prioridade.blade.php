<div class="d-flex justify-content-center">
    <ol wire:sortable="reordenarPrioridade" class="list-group list-group-numbered">
        @foreach ($vinculos as $vinculo)
            <li wire:sortable.item="{{$vinculo['id']}}" wire:key="{{ $vinculo['id'] }}" class="list-group-item">
                <h4>{{ $vinculo['tipvinext'] }}</h4>
            </li>
        @endforeach
    </ol>
</div>
