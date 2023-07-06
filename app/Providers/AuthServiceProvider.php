<?php

namespace App\Providers;

use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Gate;
use App\Models\User;

class AuthServiceProvider extends ServiceProvider
{
    /**
     * The policy mappings for the application.
     *
     * @var array<class-string, class-string>
     */
    protected $policies = [
        // 'App\Models\Model' => 'App\Policies\ModelPolicy',
    ];

    /**
     * Register any authentication / authorization services.
     *
     * @return void
     */
    public function boot()
    {
        $this->registerPolicies();


        /**
         * Verifica se o usuário está na lista de powerusers definida na variável POWERUSERS no .env.
         *
         * @param App\Models\User $user
         * @return int
         */
        Gate::define('poweruser', function(User $user) : int {
            if(Gate::allows('admin') || Gate::allows('gerente')) return 1;

            return str_contains(config('bday.powerUsers'), $user->codpes);
        });
    }
}
