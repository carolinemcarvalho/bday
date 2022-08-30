<?php

namespace App\Util;
use Uspdev\Replicado\DB;

class ReplicadoTemp
{
    public static function listarAniversariantes(string $tipvinext, int $mes, int $dia = null){
        $codundclgi = getenv('REPLICADO_CODUNDCLG');

        $query = "SELECT LOCALIZAPESSOA.*, PESSOA.* FROM LOCALIZAPESSOA
                        INNER JOIN PESSOA ON (LOCALIZAPESSOA.codpes = PESSOA.codpes)
                        WHERE  LOCALIZAPESSOA.tipvinext LIKE :tipvinext
                            AND LOCALIZAPESSOA.codundclg = :codundclgi
                            AND LOCALIZAPESSOA.sitatl = 'A'
                            AND MONTH(dtanas) = :mes";

        $param = [
            'codundclgi' => $codundclgi,
            'tipvinext' => $tipvinext,
            'mes' => $mes,
        ];

        // Se o dia for passado irá buscar pelos aniversariantes desse dia 
        if($dia != null){
            $query .= " AND DAY(dtanas) = :dia";

            $param['dia'] = $dia;
        }
        
        
        $query .= " ORDER BY LOCALIZAPESSOA.nompes";
        
        return DB::fetchAll($query, $param);
    }

    public static function contarAniversariantes(string $tipvinext, int $mes, int $dia){
        $codundclgi = getenv('REPLICADO_CODUNDCLG');

        $query = "SELECT LOCALIZAPESSOA.*, PESSOA.* FROM LOCALIZAPESSOA
                    INNER JOIN PESSOA ON (LOCALIZAPESSOA.codpes = PESSOA.codpes)
                    WHERE ( LOCALIZAPESSOA.tipvinext LIKE :tipvinext
                        AND LOCALIZAPESSOA.codundclg = :codundclg
                        AND LOCALIZAPESSOA.sitatl = 'A'
                        AND MONTH(dtanas) = :mes
                        AND DAY(dtanas) = :dia)
                    ORDER BY LOCALIZAPESSOA.nompes";

        $param = [
            'codundclgi' => $codundclgi,
            'tipvinext' => $tipvinext,
            'mes' => $mes,
            'dia' => $dia
        ];

        return count(DB::fetchAll($query, $param));
    }
}