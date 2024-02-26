<?php

namespace App\Livewire;

use App\Models\Vinculo;
use Livewire\Component;

class ListaDePrioridade extends Component
{
    public function reordenarPrioridade($lista_de_prioridade){
        foreach ($lista_de_prioridade as $item) {
            $vinculo = Vinculo::find($item['value']);
            $vinculo->prioridade = $item['order'];
            $vinculo->save();
        }
    }

    public function render()
    {
        $vinculos = Vinculo::all();

        return view('livewire.lista-de-prioridade', [
            'vinculos' => $vinculos->sortBy('prioridade')
        ]);
    }
}
