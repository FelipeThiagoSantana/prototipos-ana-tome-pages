<x-admin.page title="Empresas">
    <div class="flex flex-wrap gap-2">
        <a href="{{ route('painel.companies.index') }}" @class(['rounded-full px-4 py-1.5 text-sm font-semibold', 'bg-petroleo text-white' => ! $status, 'bg-white text-gray-600' => $status])>Todas</a>
        @foreach (\App\Enums\ApprovalStatus::cases() as $case)
            <a href="{{ route('painel.companies.index', ['status' => $case->value]) }}" @class(['rounded-full px-4 py-1.5 text-sm font-semibold', 'bg-petroleo text-white' => $status === $case, 'bg-white text-gray-600' => $status !== $case])>{{ $case->label() }}s</a>
        @endforeach
    </div>

    <x-admin.card>
        <table class="min-w-full divide-y divide-gray-100 text-sm">
            <thead class="text-left text-xs uppercase tracking-wider text-gray-500">
                <tr><th class="px-6 py-3">Empresa</th><th class="px-6 py-3">Responsável</th><th class="px-6 py-3">Vagas</th><th class="px-6 py-3">Situação</th><th class="px-6 py-3"></th></tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse ($companies as $company)
                    <tr>
                        <td class="px-6 py-3">
                            <p class="font-semibold text-gray-800">{{ $company->name }}</p>
                            <p class="text-xs text-gray-500">{{ $company->cnpj }} · {{ $company->city }}</p>
                        </td>
                        <td class="px-6 py-3 text-gray-600">{{ $company->contact_name }}<br><span class="text-xs">{{ $company->user?->email }}</span></td>
                        <td class="px-6 py-3 text-gray-600">{{ $company->vacancies_count }}</td>
                        <td class="px-6 py-3"><x-admin.status :status="$company->status" /></td>
                        <td class="px-6 py-3 text-right"><a href="{{ route('painel.companies.show', $company) }}" class="text-sm font-semibold text-petroleo hover:text-marsala">Analisar</a></td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="px-6 py-6 text-center text-gray-500">Nenhuma empresa encontrada.</td></tr>
                @endforelse
            </tbody>
        </table>
    </x-admin.card>
    {{ $companies->links() }}
</x-admin.page>
