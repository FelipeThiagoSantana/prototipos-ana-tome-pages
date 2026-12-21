@php
    $user = auth()->user();
    $links = array_filter([
        ['Painel', route('dashboard'), 'dashboard', true],
        ['Textos do site', route('painel.settings.edit'), 'painel.settings.*', $user->can('manage-content')],
        ['Blocos', route('painel.items.index', array_key_first(config('site.sections'))), 'painel.items.*', $user->can('manage-content')],
        ['Artigos', route('painel.articles.index'), 'painel.articles.*', $user->can('manage-content')],
        ['Vagas', route('painel.vacancies.index'), 'painel.vacancies.*', $user->can('access-vacancies')],
        ['Candidaturas', route('painel.applications.index'), 'painel.applications.*', $user->can('access-vacancies')],
        ['Mensagens', route('painel.messages.index'), 'painel.messages.*', $user->can('manage-content')],
        ['Empresas', route('painel.companies.index'), 'painel.companies.*', $user->can('admin')],
        ['Usuários', route('painel.users.index'), 'painel.users.*', $user->can('admin')],
        ['Minha empresa', route('painel.my-company.edit'), 'painel.my-company.*', $user->isEmpresa() && $user->company],
    ], fn ($l) => $l[3]);
@endphp
@foreach ($links as [$label, $href, $pattern])
    @if ($responsive ?? false)
        <x-responsive-nav-link href="{{ $href }}" :active="request()->routeIs($pattern)">{{ $label }}</x-responsive-nav-link>
    @else
        <x-nav-link href="{{ $href }}" :active="request()->routeIs($pattern)">{{ $label }}</x-nav-link>
    @endif
@endforeach
