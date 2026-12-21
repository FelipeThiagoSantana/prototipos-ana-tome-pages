<?php

namespace App\Providers;

use App\Models\User;
use App\View\Composers\SiteComposer;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        /*
        | Permissões por papel
        | - admin: tudo, inclusive usuários e aprovações de empresas e vagas
        | - usuario: CRUD do conteúdo do site (textos, blocos, artigos, vagas da consultoria, mensagens)
        | - empresa: apenas as próprias vagas, depois que a empresa for aprovada
        */
        Gate::define('admin', fn (User $user) => $user->isAdmin());
        Gate::define('manage-content', fn (User $user) => $user->canManageContent());
        Gate::define('access-vacancies', fn (User $user) => $user->canManageContent()
            || ($user->isEmpresa() && $user->company?->isApproved()));

        Route::resourceVerbs(['create' => 'novo', 'edit' => 'editar']);

        View::composer('site.*', SiteComposer::class);
    }
}
