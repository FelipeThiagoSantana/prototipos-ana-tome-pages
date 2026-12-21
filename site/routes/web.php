<?php

use App\Http\Controllers\Admin\ApplicationController;
use App\Http\Controllers\Admin\ArticleController;
use App\Http\Controllers\Admin\CompanyController;
use App\Http\Controllers\Admin\ContentItemController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\MessageController;
use App\Http\Controllers\Admin\MyCompanyController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\VacancyController;
use App\Http\Controllers\Site\ApplicationController as SiteApplicationController;
use App\Http\Controllers\Site\SiteController;
use Illuminate\Support\Facades\Route;

/*
| Site público
*/
Route::get('/', [SiteController::class, 'home'])->name('home');
Route::get('/artigos', [SiteController::class, 'articles'])->name('site.articles');
Route::get('/artigos/{article:slug}', [SiteController::class, 'article'])->name('site.article');
Route::get('/vagas/{vacancy}', [SiteController::class, 'vacancy'])->name('site.vacancy');
Route::post('/vagas/{vacancy}/candidatura', [SiteApplicationController::class, 'store'])->middleware('throttle:5,1')->name('site.vacancy.apply');
Route::post('/contato', [SiteController::class, 'contact'])->middleware('throttle:5,1')->name('site.contact');

/*
| Painel (Jetstream)
*/
Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',
])->prefix('painel')->group(function () {
    Route::get('/', DashboardController::class)->name('dashboard');

    // Conteúdo do site: Administrador e Usuário
    Route::middleware('can:manage-content')->name('painel.')->group(function () {
        Route::get('textos/{group?}', [SettingController::class, 'edit'])->name('settings.edit');
        Route::put('textos/{group}', [SettingController::class, 'update'])->name('settings.update');

        Route::get('blocos/{section}', [ContentItemController::class, 'index'])->name('items.index');
        Route::get('blocos/{section}/novo', [ContentItemController::class, 'create'])->name('items.create');
        Route::post('blocos/{section}', [ContentItemController::class, 'store'])->name('items.store');
        Route::get('blocos/item/{item}/editar', [ContentItemController::class, 'edit'])->name('items.edit');
        Route::put('blocos/item/{item}', [ContentItemController::class, 'update'])->name('items.update');
        Route::delete('blocos/item/{item}', [ContentItemController::class, 'destroy'])->name('items.destroy');

        Route::resource('artigos', ArticleController::class)->except('show')
            ->parameters(['artigos' => 'article'])->names('articles');

        Route::resource('mensagens', MessageController::class)->only(['index', 'show', 'destroy'])
            ->parameters(['mensagens' => 'message'])->names('messages');
    });

    // Vagas: Administrador, Usuário e Empresa aprovada (cada empresa vê só as suas)
    Route::middleware('can:access-vacancies')->name('painel.')->group(function () {
        Route::resource('vagas', VacancyController::class)->except('show')
            ->parameters(['vagas' => 'vacancy'])->names('vacancies');

        Route::get('candidaturas', [ApplicationController::class, 'index'])->name('applications.index');
        Route::get('candidaturas/{application}', [ApplicationController::class, 'show'])->name('applications.show');
        Route::get('candidaturas/{application}/curriculo', [ApplicationController::class, 'resume'])->name('applications.resume');
        Route::patch('candidaturas/{application}', [ApplicationController::class, 'update'])->name('applications.update');
        Route::delete('candidaturas/{application}', [ApplicationController::class, 'destroy'])->name('applications.destroy');
    });

    // Área da empresa
    Route::get('minha-empresa', [MyCompanyController::class, 'edit'])->name('painel.my-company.edit');
    Route::put('minha-empresa', [MyCompanyController::class, 'update'])->name('painel.my-company.update');

    // Somente Administrador
    Route::middleware('can:admin')->name('painel.')->group(function () {
        Route::resource('usuarios', UserController::class)->except('show')
            ->parameters(['usuarios' => 'user'])->names('users');
        Route::patch('usuarios/{user}/bloqueio', [UserController::class, 'toggleBlock'])->name('users.block');

        Route::get('empresas', [CompanyController::class, 'index'])->name('companies.index');
        Route::get('empresas/{company}', [CompanyController::class, 'show'])->name('companies.show');
        Route::patch('empresas/{company}/status', [CompanyController::class, 'review'])->name('companies.review');
        Route::delete('empresas/{company}', [CompanyController::class, 'destroy'])->name('companies.destroy');

        Route::patch('vagas/{vacancy}/status', [VacancyController::class, 'review'])->name('vacancies.review');
    });
});
