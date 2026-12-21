<x-admin.page :title="$company->name">
    <div class="grid gap-6 lg:grid-cols-[1fr_360px]">
        <x-admin.card class="p-6">
            <dl class="grid gap-4 text-sm sm:grid-cols-2">
                <div><dt class="font-semibold text-petroleo">CNPJ</dt><dd>{{ $company->cnpj }}</dd></div>
                <div><dt class="font-semibold text-petroleo">Cidade</dt><dd>{{ $company->city }}</dd></div>
                <div><dt class="font-semibold text-petroleo">Responsável</dt><dd>{{ $company->contact_name }}</dd></div>
                <div><dt class="font-semibold text-petroleo">Telefone</dt><dd>{{ $company->phone }}</dd></div>
                <div><dt class="font-semibold text-petroleo">E-mail de acesso</dt><dd>{{ $company->user?->email }}</dd></div>
                <div><dt class="font-semibold text-petroleo">Site</dt><dd>@if ($company->website)<a href="{{ $company->website }}" target="_blank" rel="noopener" class="text-marsala">{{ $company->website }}</a>@else — @endif</dd></div>
                <div class="sm:col-span-2"><dt class="font-semibold text-petroleo">Sobre</dt><dd class="whitespace-pre-line">{{ $company->about ?: '—' }}</dd></div>
                <div><dt class="font-semibold text-petroleo">Cadastrada em</dt><dd>{{ $company->created_at->format('d/m/Y H:i') }}</dd></div>
                @if ($company->reviewed_at)
                    <div><dt class="font-semibold text-petroleo">Última análise</dt><dd>{{ $company->reviewed_at->format('d/m/Y H:i') }} por {{ $company->reviewer?->name ?? '—' }}</dd></div>
                @endif
            </dl>

            <h3 class="mt-8 font-semibold text-petroleo">Vagas da empresa</h3>
            <ul class="mt-2 divide-y divide-gray-100 text-sm">
                @forelse ($company->vacancies as $vacancy)
                    <li class="flex items-center justify-between py-2"><span>{{ $vacancy->title }}</span><x-admin.status :status="$vacancy->status" /></li>
                @empty
                    <li class="py-2 text-gray-500">Nenhuma vaga cadastrada.</li>
                @endforelse
            </ul>
        </x-admin.card>

        <div class="space-y-6">
            <x-admin.card class="p-6">
                <div class="flex items-center justify-between">
                    <p class="font-semibold text-petroleo">Situação</p>
                    <x-admin.status :status="$company->status" />
                </div>
                <form method="POST" action="{{ route('painel.companies.review', $company) }}" class="mt-4 space-y-4">
                    @csrf @method('PATCH')
                    <x-admin.field name="review_note" label="Observação (opcional, visível para a empresa)" :value="$company->review_note" />
                    <div class="flex gap-2">
                        <button name="status" value="aprovada" class="flex-1 rounded-md bg-emerald-600 px-4 py-2 text-sm font-semibold text-white hover:bg-emerald-500">Aprovar</button>
                        <button name="status" value="rejeitada" class="flex-1 rounded-md bg-gray-200 px-4 py-2 text-sm font-semibold text-gray-700 hover:bg-gray-300">Rejeitar</button>
                    </div>
                </form>
            </x-admin.card>

            <x-admin.card class="p-6">
                <p class="text-sm text-gray-600">Excluir remove a empresa, o usuário de acesso e todas as vagas dela.</p>
                <div class="mt-3"><x-admin.delete-button :action="route('painel.companies.destroy', $company)" label="Excluir empresa" confirm="Excluir a empresa, o acesso e as vagas?" /></div>
            </x-admin.card>
        </div>
    </div>
</x-admin.page>
