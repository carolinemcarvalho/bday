<?php

namespace App\Console\Commands;

use App\Models\TemplateAtivo;
use App\Models\User;
use App\Util\ReplicadoTemp;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Mail;
use App\Mail\SendMailAniversariantes;
use App\Models\Vinculo;
use Exception;

class SendEmails extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'send:emails';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Envia e-mail de felicitação para todos os aniversariantes do dia.';

    /**
     * Create a new command instance.
     *
     * @return void
     */
    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $aniversariantes = ReplicadoTemp::listarAniversariantes('todos', date('m'), date('d'));
	    
	// Comentei um teste forçado, por ex.: dia 19 de outubro 
	// $aniversariantes = ReplicadoTemp::listarAniversariantes('todos', 10, 19);

        foreach ($aniversariantes as $aniversariante) {
            $user = User::firstWhere('codpes', $aniversariante['codpes']);

            if(!is_null($user) && !$user->receber_emails) continue;

            $vinculoAniversariante = ReplicadoTemp::obterPrioridadeVinculos($aniversariante['codpes']);

            $templateAtivo = TemplateAtivo::firstWhere('tipvinext', $vinculoAniversariante);

            $vinculo = Vinculo::firstWhere('tipvinext', $vinculoAniversariante);

            if($templateAtivo && $vinculo['ativo']){
                $templateAtivo->template['para'] = $aniversariante['nompesttd'];
                try {
                    Mail::to($aniversariante['codema'])->send(new SendMailAniversariantes($templateAtivo->template));
                } catch (\Throwable $th) {
                    print_r("Não foi possível enviar o e-mail para {$aniversariante['nompesttd']}. Erro: {$th->getMessage()}\n");
                }
            }
        }

        return 0;
    }
}
