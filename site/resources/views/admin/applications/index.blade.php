@php
    $input = 'mt-1 block w-full rounded-md border-gray-300 text-sm shadow-sm focus:border-petroleo focus:ring-petroleo';
    $query = array_filter([
        'vaga' => $filters['vaga'],
        'empresa' => $filters['empresa'],
        'busca' => $filters['busca'],
        'de' => $filters['de']?->format('Y-m-d'),
        'ate' => $filters['ate']?->format('Y-m-d'),
    ]);
    $total = $counts->sum();
    $hasFilters = $query !== [];
@endphp

<x-admin.page title="Candidaturas">
    <x-admin.card class="p-6">
        <form method="GET" action="{{ route('painel.applications.index') }}" class="grid gap-4 sm:grid-cols-2 lg:grid-cols-6">
            @if ($filters['status'])
                <input type="hidden" name="status" value="{{ $filters['status']->value }}">
            @endif
            <div class="lg:col-span-2">
                <x-label for="f-vaga" value="Vaga" />
                <select id="f-vaga" name="vaga" class="{{ $input }}" onchange="this.form.submit()">
                    <option value="">Todas as vagas</option>
                    @foreach ($vacancies as $vacancy)
                        <option value="{{ $vacancy->id }}" @selected($filters['vaga'] === $vacancy->id)>
                            {{ $vacancy->title }}@if (auth()->user()->canManageContent()) · {{ $vacancy->company?->name ?? 'Consultoria' }}@endif ({{ $vacancy->applications_count }})
                        </option>
                    @endforeach
                </select>
            </div>
            @if (auth()->user()->canManageContent())
                <div>
                    <x-label for="f-empresa" value="Empresa" />
                    <select id="f-empresa" name="empresa" class="{{ $input }}" onchange="this.form.submit()">
                        <option value="">Todas</option>
                        <option value="consultoria" @selected($filters['empresa'] === 'consultoria')>Consultoria</option>
                        @foreach ($companies as $company)
                            <option value="{{ $company->id }}" @selected($filters['empresa'] === (string) $company->id)>{{ $company->name }}</option>
                        @endforeach
                    </select>
                </div>
            @endif
            <div @class(['lg:col-span-2' => ! auth()->user()->canManageContent()])>
                <x-label for="f-busca" value="Candidato" />
                <input id="f-busca" type="search" name="busca" value="{{ $filters['busca'] }}" placeholder="Nome, e-mail ou cidade" class="{{ $input }}">
            </div>
            <div>
                <x-label for="f-de" value="Recebida de" />
                <input id="f-de" type="date" name="de" value="{{ $filters['de']?->format('Y-m-d') }}" class="{{ $input }}">
            </div>
            <div>
                <x-label for="f-ate" value="até" />
                <input id="f-ate" type="date" name="ate" value="{{ $filters['ate']?->format('Y-m-d') }}" class="{{ $input }}">
            </div>
            <div class="flex items-center gap-4 sm:col-span-2 lg:col-span-6">
                <x-button>Filtrar</x-button>
                @if ($hasFilters || $filters['status'])
                    <a href="{{ route('painel.applications.index') }}" class="text-sm text-gray-600 hover:text-gray-900">Limpar filtros</a>
                @endif
            </div>
        </form>
    </x-admin.card>

    <div class="flex flex-wrap gap-2">
        <a href="{{ route('painel.applications.index', $query) }}" @class(['rounded-full px-4 py-1.5 text-sm font-semibold', 'bg-petroleo text-white' => ! $filters['status'], 'bg-white text-gray-600' => $filters['status']])>Todas ({{ $total }})</a>
        @foreach (\App\Enums\ApplicationStatus::cases() as $case)
            <a href="{{ route('painel.applications.index', $query + ['status' => $case->value]) }}" @class(['rounded-full px-4 py-1.5 text-sm font-semibold', 'bg-petroleo text-white' => $filters['status'] === $case, 'bg-white text-gray-600' => $filters['status'] !== $case])>{{ $case->label() }} ({{ $counts[$case->value] ?? 0 }})</a>
        @endforeach
    </div>

    <x-admin.card>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-100 text-sm">
                <thead class="text-left text-xs uppercase tracking-wider text-gray-500">
                    <tr><th class="px-6 py-3">Candidato</th><th class="px-6 py-3">Vaga</th><th class="px-6 py-3">Recebida em</th><th class="px-6 py-3">Situação</th><th class="px-6 py-3"></th></tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse ($applications as $application)
                        <tr @class(['bg-cinza-light/50' => ! $application->viewed_at])>
                            <td class="px-6 py-3">
                                <p @class(['text-gray-800', 'font-bold' => ! $application->viewed_at])>{{ $application->name }}</p>
                                <p class="text-xs text-gray-500">{{ $application->email }} · {{ $application->phone }}@if ($application->city) · {{ $application->city }}@endif</p>
                            </td>
                            <td class="px-6 py-3">
                                <p class="text-gray-800">{{ $application->vacancy->title }}</p>
                                <p class="text-xs text-gray-500">{{ $application->vacancy->company?->name ?? 'Consultoria' }}</p>
                            </td>
                            <td class="whitespace-nowrap px-6 py-3 text-gray-600">{{ $application->created_at->format('d/m/Y H:i') }}</td>
                            <td class="px-6 py-3"><x-admin.status :status="$application->status" /></td>
                            <td class="whitespace-nowrap px-6 py-3 text-right">
                                <a href="{{ route('painel.applications.resume', $application) }}" class="mr-4 text-sm font-semibold text-gray-600 hover:text-petroleo">Currículo</a>
                                <a href="{{ route('painel.applications.show', $application) }}" class="text-sm font-semibold text-petroleo hover:text-marsala">Analisar</a>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="px-6 py-6 text-center text-gray-500">Nenhuma candidatura encontrada.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </x-admin.card>
    {{ $applications->links() }}
</x-admin.page>
