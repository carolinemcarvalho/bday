<?php

// TODO 02/09/2022 - ECAdev @alecosta: No futuro irá para (uspdev/replicado)
// TODO 19/09/2022 - ECAdev @alecosta: Usar alias para nomes das tabelas

namespace App\Util;
use Uspdev\Replicado\DB;

class ReplicadoTemp
{
    public static function listarAniversariantes(string $tipvinext, int $mes, int $dia = null){
        $codundclgi = getenv('REPLICADO_CODUNDCLG');

        $query = "SELECT LOCALIZAPESSOA.*, PESSOA.* FROM LOCALIZAPESSOA
                        INNER JOIN PESSOA ON (LOCALIZAPESSOA.codpes = PESSOA.codpes)
                        WHERE LOCALIZAPESSOA.codundclg = :codundclgi
                            AND LOCALIZAPESSOA.sitatl = 'A'
                            AND MONTH(dtanas) = :mes";

        $param = [
            'codundclgi' => $codundclgi,
            'mes' => $mes,
        ];

        // Se o dia for passado irá buscar pelos aniversariantes desse dia
        if($dia != null){
            $query .= " AND DAY(dtanas) = :dia";

            $param['dia'] = $dia;
        }

        if($tipvinext != 'todos'){
            $query .= " AND LOCALIZAPESSOA.tipvinext LIKE :tipvinext";

            $param['tipvinext'] = $tipvinext;
        }

        $query .= " ORDER BY LOCALIZAPESSOA.nompes";

        return DB::fetchAll($query, $param);
    }

    public static function contarAniversariantes(string $tipvinext, int $mes, int $dia = null){
        $codundclgi = getenv('REPLICADO_CODUNDCLG');

        $query = "SELECT LOCALIZAPESSOA.*, PESSOA.* FROM LOCALIZAPESSOA
                        INNER JOIN PESSOA ON (LOCALIZAPESSOA.codpes = PESSOA.codpes)
                        WHERE LOCALIZAPESSOA.codundclg = :codundclgi
                            AND LOCALIZAPESSOA.sitatl = 'A'
                            AND MONTH(dtanas) = :mes";

        $param = [
            'codundclgi' => $codundclgi,
            'mes' => $mes,
        ];

        // Se o dia for passado irá buscar pelos aniversariantes desse dia
        if($dia != null){
            $query .= " AND DAY(dtanas) = :dia";

            $param['dia'] = $dia;
        }

        if($tipvinext != 'todos'){
            $query .= " AND LOCALIZAPESSOA.tipvinext LIKE :tipvinext";

            $param['tipvinext'] = $tipvinext;
        }

        $query .= " ORDER BY LOCALIZAPESSOA.nompes";

        return count(DB::fetchAll($query, $param));
    }
}
