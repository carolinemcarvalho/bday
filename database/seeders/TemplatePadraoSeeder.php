<?php

namespace Database\Seeders;

use App\Models\Template;
use Illuminate\Database\Seeder;

class TemplatePadraoSeeder extends Seeder
{
    public function run(): void
    {
        Template::updateOrCreate(
            ['padrao' => true],
            [
                'de_nome' => 'Comunicação Institucional',
                'de_email' => 'noreply@usp.br',
                'para' => 'Todos',
                'assunto' => 'Feliz Aniversário!',
                'fundo' => 'fundo-padrao.jpg', // certifique-se de que existe em storage/app/public/imagens/
                'logo' => null,
                'logo_posicao' => 'top-left',
                'texto_alinhamento' => 'left',
                'texto_posicao_vertical' => 'middle',
                'corpo' => "Parabéns pelo seu dia!\nDesejamos muita saúde, paz e realizações.",
                'cor' => '#FFFFFF',
                'ativo' => false,
                'padrao' => true,
            ]
        );
    }
}