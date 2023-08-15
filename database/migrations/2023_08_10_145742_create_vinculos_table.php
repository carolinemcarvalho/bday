<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Uspdev\Replicado\Pessoa;
use App\Models\Vinculo;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('vinculos', function (Blueprint $table) {
            $table->id();
            $table->string('tipvinext', 100);
            $table->tinyInteger('ativo')->default(1);
            $table->timestamps();
        });

        $vinculosReplicado = Pessoa::listarTiposVinculoExtenso();

        foreach ($vinculosReplicado as $vinculoReplicado) {
            $vinculo = new Vinculo();
            $vinculo->tipvinext = $vinculoReplicado['tipvinext'];
            $vinculo->save();
        }
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('vinculos');
    }
};
