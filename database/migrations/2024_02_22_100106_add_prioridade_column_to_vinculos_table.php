<?php

use App\Models\Vinculo;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('vinculos', function (Blueprint $table) {
            $table->integer('prioridade');
        });
        
        $ordem_de_prioridade = ['Docente Aposentado','Docente','Servidor','Estagiário','Pós-doutorando','Aluno Escola de Arte Dramática','Aluno Convênio Interc Grad','Aluno de Cultura e Extensão', 'Aluno de Pós-Graduação', 'Aluno de Graduação'];

        foreach ($ordem_de_prioridade as $prioridade => $vinculo_nome) {
            $vinculo = Vinculo::firstWhere('tipvinext', $vinculo_nome);
            $vinculo->prioridade = ++$prioridade;
            $vinculo->save();
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('vinculos', function (Blueprint $table) {
            $table->dropColumn('prioridade');
        });
    }
};
