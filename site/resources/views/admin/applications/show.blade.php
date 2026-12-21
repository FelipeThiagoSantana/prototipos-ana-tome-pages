@php
    $isPdf = str_ends_with(strtolower($application->resume_path), '.pdf');
@endphp

<x-admin.page title="Candidatura · {{ $application->name }}">
    <x-slot name="actions">
        @if ($isPdf)
            <x-admin.button-link href="{{ route('painel.applications.resume', [$application, 'ver' => 1]) }}" target="_blank" variant="secondary">Abrir currículo</x-admin.button-link>
        @endif
        <x-admin.button-link href="{{ route('painel.applications.resume', $application) }}">Baixar currículo</x-admin.button-link>
    </x-slot>

    <div class="grid gap-6 lg:grid-cols-3">
        <div class="space-y-6 lg:col-span-2">
            <x-admin.card class="p-6">
                <dl class="grid gap-4 text-sm sm:grid-cols-2">
                    <div><dt class="font-semibold text-petroleo">Vaga</dt><dd>{{ $application->vacancy->title }}</dd></div>
                    <div><dt class="font-semibold text-petroleo">Empresa</dt><dd>{{ $application->vacancy->company?->name ?? 'Consultoria' }}</dd></div>
                    <div><dt class="font-semibold text-petroleo">Nome</dt><dd>{{ $application->name }}</dd></div>
                    <div><dt class="font-semibold text-petroleo">E-mail</dt><dd><a class="text-marsala" href="mailto:{{ $application->email }}">{{ $application->email }}</a></dd></div>
                    <div><dt class="font-semibold text-petroleo">Telefone</dt><dd>{{ $application->phone }}</dd></div>
                    <div><dt class="font-semibold text-petroleo">Cidade</dt><dd>{{ $application->city ?: '—' }}</dd></div>
                    <div><dt class="font-semibold text-petroleo">LinkedIn</dt><dd>@if ($application->linkedin_url)<a class="break-all text-marsala" href="{{ $application->linkedin_url }}" target="_blank" rel="noopener noreferrer">{{ $application->linkedin_url }}</a>@else — @endif</dd></div>
                    <div><dt class="font-semibold text-petroleo">Recebida em</dt><dd>{{ $application->created_at->format('d/m/Y H:i') }}</dd></div>
                    <div class="sm:col-span-2"><dt class="font-semibold text-petroleo">Currículo</dt><dd><a class="text-marsala" href="{{ route('painel.applications.resume', $application) }}">{{ $application->resume_name }}</a></dd></div>
                    <div class="sm:col-span-2"><dt class="font-semibold text-petroleo">Apresentação</dt><dd class="mt-1 whitespace-pre-line rounded-md bg-cinza-light p-4">{{ $application->message ?: 'O candidato não escreveu uma apresentação.' }}</dd></div>
                </dl>
            </x-admin.card>

            @if ($isPdf)
                <x-admin.card title="Currículo">
                    <iframe src="{{ route('painel.applications.resume', [$application, 'ver' => 1]) }}" class="h-[75vh] w-full" title="Currículo de {{ $application->name }}"></iframe>
                </x-admin.card>
            @endif
        </div>

        <div class="space-y-6">
            <x-admin.card title="Análise" class="p-0">
                <form method="POST" action="{{ route('painel.applications.update', $application) }}" class="space-y-4 p-6">
                    @csrf
                    @method('PATCH')
                    <x-admin.field name="status" label="Situação" type="select" :options="\App\Enums\ApplicationStatus::options()" :value="$application->status->value" />
                    <x-admin.field name="notes" label="Anotações internas" type="textarea" rows="6" :value="$application->notes" help="Visível só no painel. O candidato não recebe estas anotações." />
                    <x-button>Salvar</x-button>
                    @if ($application->editor)
                        <p class="text-xs text-gray-500">Última alteração por {{ $application->editor->name }} em {{ $application->updated_at->format('d/m/Y H:i') }}.</p>
                    @endif
                </form>
            </x-admin.card>

            @if ($others->isNotEmpty())
                <x-admin.card title="Outras candidaturas deste e-mail">
                    <ul class="divide-y divide-gray-100">
                        @foreach ($others as $other)
                            <li class="flex items-center justify-between gap-4 px-6 py-3 text-sm">
                                <a href="{{ route('painel.applications.show', $other) }}" class="font-semibold text-petroleo hover:text-marsala">{{ $other->vacancy->title }}</a>
                                <x-admin.status :status="$other->status" />
                            </li>
                        @endforeach
                    </ul>
                </x-admin.card>
            @endif

            <div class="flex items-center justify-between">
                <a href="{{ route('painel.applications.index', ['vaga' => $application->vacancy_id]) }}" class="text-sm text-gray-600 hover:text-gray-900">← Candidaturas desta vaga</a>
                @can('delete', $application)
                    <x-admin.delete-button :action="route('painel.applications.destroy', $application)" confirm="Excluir esta candidatura e o currículo?" />
                @endcan
            </div>
        </div>
    </div>
</x-admin.page>
