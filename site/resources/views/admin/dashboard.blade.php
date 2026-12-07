<x-admin.page title="Painel">
    <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
        @foreach ($stats as $label => $value)
            <x-admin.card class="p-6">
                <p class="text-3xl font-extrabold text-petroleo">{{ $value }}</p>
                <p class="text-sm text-gray-500">{{ $label }}</p>
            </x-admin.card>
        @endforeach
    </div>

    @can('admin')
        <div class="grid gap-6 lg:grid-cols-2">
            <x-admin.card title="Empresas aguardando aprovação">
                <ul class="divide-y divide-gray-100">
                    @forelse ($pendingCompanies as $company)
                        <li class="flex items-center justify-between px-6 py-3">
                            <div>
                                <p class="font-semibold text-gray-800">{{ $company->name }}</p>
                                <p class="text-xs text-gray-500">{{ $company->cnpj }} · {{ $company->city }}</p>
                            </div>
                            <a href="{{ route('painel.companies.show', $company) }}" class="text-sm font-semibold text-marsala">Analisar</a>
                        </li>
                    @empty
                        <li class="px-6 py-4 text-sm text-gray-500">Nenhuma empresa pendente.</li>
                    @endforelse
                </ul>
            </x-admin.card>

            <x-admin.card title="Vagas aguardando aprovação">
                <ul class="divide-y divide-gray-100">
                    @forelse ($pendingVacancies as $vacancy)
                        <li class="flex items-center justify-between gap-4 px-6 py-3">
                            <div>
                                <p class="font-semibold text-gray-800">{{ $vacancy->title }}</p>
                                <p class="text-xs text-gray-500">{{ $vacancy->company?->name ?? 'Consultoria' }} · {{ $vacancy->location }}</p>
                            </div>
                            @include('admin.vacancies.review', ['vacancy' => $vacancy])
                        </li>
                    @empty
                        <li class="px-6 py-4 text-sm text-gray-500">Nenhuma vaga pendente.</li>
                    @endforelse
                </ul>
            </x-admin.card>
        </div>
    @endcan

    <x-admin.card title="Últimas mensagens do site">
        <ul class="divide-y divide-gray-100">
            @forelse ($messages as $message)
                <li class="flex items-center justify-between px-6 py-3">
                    <div>
                        <p @class(['text-gray-800', 'font-semibold' => ! $message->read_at])>{{ $message->name }} <span class="font-normal text-gray-500">· {{ $message->subject }}</span></p>
                        <p class="text-xs text-gray-500">{{ $message->created_at->format('d/m/Y H:i') }}</p>
                    </div>
                    <a href="{{ route('painel.messages.show', $message) }}" class="text-sm font-semibold text-marsala">Ler</a>
                </li>
            @empty
                <li class="px-6 py-4 text-sm text-gray-500">Nenhuma mensagem recebida.</li>
            @endforelse
        </ul>
    </x-admin.card>
</x-admin.page>
