<div class="card">
    <div class="card-header"><h4>Ordem de Prioridade de Vínculos</h4></div>
    <div class="card-body">
        <p class="card-text">Para os aniversariantes que possuírem mais de um vínculo ativo na unidade, qual deve ser a ordem de prioridade de vínculo ao escolher o template a ser utilizado para envio de e-mail?</p>
            <ol wire:sortable="reordenarPrioridade" class="list-group">
                @php
                    $ordem= 1;
                @endphp
                @foreach ($vinculos as $vinculo)
                    <li wire:sortable.item="{{$vinculo['id']}}" wire:key="{{ $vinculo['id'] }}" class="list-group-item">
                        <h5>{{$ordem++}}°. {{ $vinculo['tipvinext'] }}</h5>
                    </li>
                @endforeach
            </ol>
    </div>
</div>