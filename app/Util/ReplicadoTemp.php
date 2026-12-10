<?php

// TODO 02/09/2022 - ECAdev @alecosta: No futuro irá para (uspdev/replicado)
// TODO 19/09/2022 - ECAdev @alecosta: Usar alias para nomes das tabelas

namespace App\Util;

use App\Models\Vinculo;
use Uspdev\Replicado\DB;
use Uspdev\Replicado\Pessoa;

class ReplicadoTemp
{
    public static function listarAniversariantes(string $tipvinext, int $mes, ?int $dia = null){
        $codundclg = getenv('REPLICADO_CODUNDCLG');

        $query = "SELECT DISTINCT L.codpes,
                        (SELECT TOP 1 V.tipvinext FROM LOCALIZAPESSOA V
                            WHERE V.codpes = L.codpes ORDER BY V.dtainivin) tipvinext,
                    L.codema, P.codpes, P.nompesttd, P.dtanas, MONTH(P.dtanas) mes, DAY(P.dtanas) dia
                    FROM LOCALIZAPESSOA L
                    INNER JOIN PESSOA P ON (L.codpes = P.codpes)
                    WHERE L.codundclg IN (:codundclg)
                        AND L.sitatl IN ('A','P')";
        if ($mes < 13) {
            $query .= " AND MONTH(P.dtanas) = :mes";
            $param = [
                'codundclg' => $codundclg,
                'mes' => $mes,
            ];
        } else {
            $param = [
                'codundclg' => $codundclg,
            ];
        }                

        // Se o dia for passado irá buscar pelos aniversariantes desse dia
        if($dia != null){
            $query .= " AND DAY(dtanas) = :dia";

            $param['dia'] = $dia;
        }

        if($tipvinext != 'todos'){
            $vinculosValidos = array_column(Pessoa::listarTiposVinculoExtenso(), 'tipvinext');
            if (in_array($tipvinext, $vinculosValidos, true)) {
                $query .= " AND L.tipvinext = '" . str_replace("'", "''", $tipvinext) . "'";
            } else {
                return [];
            }
        }else{

            $vinculosArray = Pessoa::listarTiposVinculoExtenso();
            $vinculos = "";

            foreach ($vinculosArray as $vinculo) {
                $vinculos .= ",'" . $vinculo['tipvinext'] . "'";
            }

            $vinculos = ltrim($vinculos, ","); //Tira a vírgula do começo da string

            $query .= " AND L.tipvinext IN ($vinculos)";
        }

        $query .= " ORDER BY mes, dia, P.nompesttd";
        return DB::fetchAll($query, $param);
    }

    public static function contarAniversariantes(string $tipvinext, int $mes, ?int $dia = null){
        return count(self::listarAniversariantes($tipvinext, $mes, $dia));
    }

    public static function obterPrioridadeVinculos(int $codpes){
        $prioridades = Vinculo::all()->sortBy('prioridade');

        $query = "SELECT tipvinext FROM LOCALIZAPESSOA 
            WHERE codpes = :codpes";

        $param = [
            'codpes' => $codpes
        ];

        $result = DB::fetchAll($query, $param) ;

        $vinculos = array_map(fn($value) => $value['tipvinext'], $result);

        foreach ($prioridades as $prioridade) {
           if(in_array($prioridade->tipvinext, $vinculos)) return $prioridade->tipvinext;
        }

        return null;
    }
}
