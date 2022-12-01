<?php

// TODO 02/09/2022 - ECAdev @alecosta: No futuro irá para (uspdev/replicado)
// TODO 19/09/2022 - ECAdev @alecosta: Usar alias para nomes das tabelas

namespace App\Util;
use Uspdev\Replicado\DB;

class ReplicadoTemp
{
    public static function listarAniversariantes(string $tipvinext, int $mes, int $dia = null){
        $codundclgs = getenv('REPLICADO_CODUNDCLGS');

        $query = "SELECT DISTINCT L.codpes, L.codundclg, L.sitatl,
                        (SELECT TOP 1 V.tipvinext FROM LOCALIZAPESSOA V
                            WHERE V.codpes = L.codpes ORDER BY L.dtainivin DESC) tipvinext,
                    L.codema, P.codpes, P.nompesttd, P.dtanas
                    FROM LOCALIZAPESSOA L                    
                    INNER JOIN PESSOA P ON (L.codpes = P.codpes)                    
                    WHERE L.codundclg IN (SELECT * FROM STRING_SPLIT(:codundclgs,',')) -- Separa os códigos de unidade
                        AND L.sitatl IN ('A','P')                         
                        AND MONTH(P.dtanas) = :mes";

        $param = [
            'codundclgs' => $codundclgs,
            'mes' => $mes,
        ];

        // Se o dia for passado irá buscar pelos aniversariantes desse dia
        if($dia != null){
            $query .= " AND DAY(dtanas) = :dia";

            $param['dia'] = $dia;
        }

        if($tipvinext != 'todos'){
            $query .= " AND L.tipvinext LIKE :tipvinext";

            $param['tipvinext'] = $tipvinext;
        }else{
            $vinculos = "'Aluno Convênio Interc Grad','Aluno de Cultura e Extensão','Aluno de Graduação','Aluno de Pós-Graduação','Aluno Escola de Arte Dramática','Docente','Docente Aposentado','Estagiário','Pós-doutorando','Servidor'";
            $vinculos = utf8_decode($vinculos); 

            $query .= " AND L.tipvinext IN ($vinculos)";
        }

        $query .= " ORDER BY P.nompesttd";
        return DB::fetchAll($query, $param);
    }

    public static function contarAniversariantes(string $tipvinext, int $mes, int $dia = null){
        return count(self::listarAniversariantes($tipvinext, $mes, $dia));
    }
}
