<x-admin.page title="Área da empresa">
    @if (! $company)
        <x-admin.card class="p-6 text-gray-600">Seu usuário não está vinculado a uma empresa. Fale com a consultoria.</x-admin.card>
    @else
        <x-admin.card class="p-6">
            <div class="flex flex-wrap items-start justify-between gap-4">
                <div>
                    <p class="text-lg font-bold text-petroleo">{{ $company->name }}</p>
                    <p class="text-sm text-gray-500">{{ $company->cnpj }} · {{ $company->city }}</p>
                </div>
                <x-admin.status :status="$company->status" />
            </div>

            @if ($company->status === \App\Enums\ApprovalStatus::Pendente)
                <p class="mt-4 rounded-md bg-amber-50 p-4 text-sm text-amber-800">Seu cadastro está em análise pela consultoria. Assim que for aprovado, você poderá publicar vagas.</p>
            @elseif ($company->status === \App\Enums\ApprovalStatus::Rejeitada)
                <p class="mt-4 rounded-md bg-red-50 p-4 text-sm text-red-800">Seu cadastro não foi aprovado.@if ($company->review_note) Motivo: {{ $company->review_note }}@endif Fale com a consultoria para mais informações.</p>
            @else
                <p class="mt-4 rounded-md bg-emerald-50 p-4 text-sm text-emerald-800">Empresa aprovada. Cada vaga publicada passa pela aprovação do Administrador antes de aparecer no site.</p>
            @endif
        </x-admin.card>

        @if ($company->isApproved())
            <x-admin.card title="Minhas vagas">
                <div class="flex justify-end px-6 pt-4">
                    <x-admin.button-link href="{{ route('painel.vacancies.create') }}">Nova vaga</x-admin.button-link>
                </div>
                <ul class="divide-y divide-gray-100">
                    @forelse ($vacancies as $vacancy)
                        <li class="flex items-center justify-between px-6 py-3">
                            <div>
                                <p class="font-semibold text-gray-800">{{ $vacancy->title }}</p>
                                <p class="text-xs text-gray-500">{{ $vacancy->location }} · {{ $vacancy->modality }} · {{ $vacancy->contract_type }}</p>
                            </div>
                            <div class="flex items-center gap-4">
                                <a href="{{ route('painel.applications.index', ['vaga' => $vacancy->id]) }}" class="text-sm font-semibold text-petroleo hover:text-marsala">{{ $vacancy->applications_count }} {{ $vacancy->applications_count === 1 ? 'candidatura' : 'candidaturas' }}</a>
                                <x-admin.status :status="$vacancy->status" />
                            </div>
                        </li>
                    @empty
                        <li class="px-6 py-4 text-sm text-gray-500">Nenhuma vaga cadastrada.</li>
                    @endforelse
                </ul>
            </x-admin.card>
        @endif
    @endif
</x-admin.page>
