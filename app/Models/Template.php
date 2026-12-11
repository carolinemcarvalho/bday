<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Template extends Model
{
    use HasFactory;

    protected $fillable = [
        'de_nome',
        'de_email',
        'para',
        'assunto',
        'fundo',
        'logo',
        'logo_posicao',
        'texto_alinhamento',
        'texto_posicao_vertical',
        'corpo',
        'cor',
        'ativo',
        'padrao',
    ];

    protected $casts = [
        'ativo' => 'boolean',
        'padrao' => 'boolean',
    ];

    protected $attributes = [
        'logo_posicao' => 'top-left',
        'texto_alinhamento' => 'left',
        'texto_posicao_vertical' => 'middle',
        'cor' => '#FFFFFF',
        'ativo' => false,
        'padrao' => false,
    ];

    public function scopePadrao($query)
    {
        return $query->where('padrao', true);
    }
}