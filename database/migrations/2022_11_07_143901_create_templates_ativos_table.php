<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class CreateTemplatesAtivosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('templates_ativos', function (Blueprint $table) {
            $table->id();
            $table->string('tipvinext', 100);
            $table->foreignId('template_id')->constrained();
            $table->timestamps();
        });

        // Popula o banco com os vínculos da unidade.
        $templates = DB::select('select id, para from templates');
        foreach ($templates as $template) {
            DB::table('templates_ativos')->insert([
                'tipvinext' => $template->para,
                'template_id' => $template->id,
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
        Schema::dropIfExists('templates_ativos');
    }
}
