<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TemplateAtivo extends Model
{
    use HasFactory;

    /**
     * Tabela associada com o model.
     * 
     * @var string
     */
    protected $table = 'templates_ativos'; 

    /**
     * Retorna o template que está ativo para este vínculo.  
     */
    public function template(){
        return $this->belongsTo(Template::class);
    }
}
