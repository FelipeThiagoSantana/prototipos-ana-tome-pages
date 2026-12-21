<x-admin.page title="Vagas">
    <x-slot name="actions">
        <x-admin.button-link href="{{ route('painel.vacancies.create') }}">Nova vaga</x-admin.button-link>
    </x-slot>

    <div class="flex flex-wrap gap-2">
        <a href="{{ route('painel.vacancies.index') }}" @class(['rounded-full px-4 py-1.5 text-sm font-semibold', 'bg-petroleo text-white' => ! $status, 'bg-white text-gray-600' => $status])>Todas</a>
        @foreach (\App\Enums\ApprovalStatus::cases() as $case)
            <a href="{{ route('painel.vacancies.index', ['status' => $case->value]) }}" @class(['rounded-full px-4 py-1.5 text-sm font-semibold', 'bg-petroleo text-white' => $status === $case, 'bg-white text-gray-600' => $status !== $case])>{{ $case->label() }}s</a>
        @endforeach
    </div>

    @if (auth()->user()->isEmpresa())
        <p class="rounded-md bg-amber-50 p-4 text-sm text-amber-800">Novas vagas e alterações passam pela aprovação do Administrador antes de aparecer no site.</p>
    @endif

    <x-admin.card>
        <table class="min-w-full divide-y divide-gray-100 text-sm">
            <thead class="text-left text-xs uppercase tracking-wider text-gray-500">
                <tr><th class="px-6 py-3">Vaga</th><th class="px-6 py-3">Empresa</th><th class="px-6 py-3">Candidaturas</th><th class="px-6 py-3">Situação</th><th class="px-6 py-3"></th></tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse ($vacancies as $vacancy)
                    <tr>
                        <td class="px-6 py-3">
                            <p class="font-semibold text-gray-800">{{ $vacancy->title }} @if ($vacancy->is_new)<span class="ml-1 rounded bg-marsala-light px-1.5 text-xs font-bold text-marsala">Nova</span>@endif</p>
                            <p class="text-xs text-gray-500">{{ $vacancy->category }} · {{ $vacancy->location }} · {{ $vacancy->modality }} · {{ $vacancy->contract_type }}</p>
                        </td>
                        <td class="px-6 py-3 text-gray-600">{{ $vacancy->company?->name ?? 'Consultoria' }}</td>
                        <td class="px-6 py-3">
                            <a href="{{ route('painel.applications.index', ['vaga' => $vacancy->id]) }}" class="font-semibold text-petroleo hover:text-marsala">{{ $vacancy->applications_count }}</a>
                        </td>
                        <td class="px-6 py-3">
                            <x-admin.status :status="$vacancy->status" />
                            @if ($vacancy->review_note)<p class="mt-1 text-xs text-gray-500">{{ $vacancy->review_note }}</p>@endif
                        </td>
                        <td class="whitespace-nowrap px-6 py-3">
                            <div class="flex items-center justify-end gap-4">
                                @include('admin.vacancies.review')
                                @can('update', $vacancy)
                                    <a href="{{ route('painel.vacancies.edit', $vacancy) }}" class="text-sm font-semibold text-petroleo hover:text-marsala">Editar</a>
                                    <x-admin.delete-button :action="route('painel.vacancies.destroy', $vacancy)" />
                                @endcan
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="px-6 py-6 text-center text-gray-500">Nenhuma vaga encontrada.</td></tr>
                @endforelse
            </tbody>
        </table>
    </x-admin.card>
    {{ $vacancies->links() }}
</x-admin.page>
