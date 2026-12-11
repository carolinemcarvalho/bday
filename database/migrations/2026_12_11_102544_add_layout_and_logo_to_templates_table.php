<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('templates', function (Blueprint $table) {
            $table->string('logo')->nullable()->after('fundo');
            $table->string('logo_posicao')->default('top-left')->after('logo');
            $table->string('texto_alinhamento')->default('left')->after('cor');
            $table->string('texto_posicao_vertical')->default('middle')->after('texto_alinhamento');
        });
    }

    public function down()
    {
        Schema::table('templates', function (Blueprint $table) {
            $table->dropColumn([
                'logo',
                'logo_posicao',
                'texto_alinhamento',
                'texto_posicao_vertical',
            ]);
        });
    }
};