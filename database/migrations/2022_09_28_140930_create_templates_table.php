<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Uspdev\Replicado\Pessoa;

class CreateTemplatesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('templates', function (Blueprint $table) {
            $table->id();
            $table->string('de_nome', 100);
            $table->string('de_email', 100);
            $table->string('para', 100);
            $table->string('assunto', 100);
            $table->string('fundo', 100);
            $table->text('corpo');
            $table->string('cor', 10)->default('#FFFFFF');
            $table->tinyInteger('ativo')->default(1);
            $table->timestamps();
        });

        //Insere um template padrão inicial para todos os vínculos.
        $vinculos = Pessoa::listarTiposVinculoExtenso();
        foreach ($vinculos as $vinculo) {
            $filename = $vinculo['tipvinext'].'.jpg';
            copy(public_path('storage/imagens/bkg-anv.jpg'), public_path('storage/imagens/'.$filename));
            DB::table('templates')->insert([
                'de_nome' => config('mail.from.name') ?: env('MAIL_FROM_NAME', 'Diretoria'),
                'de_email' => config('mail.from.address') ?: env('MAIL_FROM_ADDRESS', 'noreply@usp.br'),
                'para' => $vinculo['tipvinext'],
                'assunto' => 'Parabéns para você!',
                'fundo' => $filename,
                'corpo' => 'O seu conhecimento, a sua dedicação e o seu trabalho fazem da nossa instituição uma referência reconhecida nacional e internacionalmente. Na data de seu aniversário queira aceitar o nosso fraterno abraço e o desejo de que você renove suas energias para novas conquistas.
                
                Feliz Aniversário!',
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s')
            ]);
        }
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('templates');
    }
}
