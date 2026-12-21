<x-admin.page title="Minha empresa">
    <x-admin.card>
        <form method="POST" action="{{ route('painel.my-company.update') }}" class="space-y-5 p-6">
            @csrf @method('PUT')
            <div class="flex items-center justify-between">
                <p class="text-sm text-gray-600">CNPJ: <b>{{ $company->cnpj }}</b></p>
                <x-admin.status :status="$company->status" />
            </div>
            <x-admin.field name="name" label="Razão social" :value="$company->name" required />
            <div class="grid gap-5 sm:grid-cols-2">
                <x-admin.field name="contact_name" label="Responsável" :value="$company->contact_name" required />
                <x-admin.field name="phone" label="Telefone" :value="$company->phone" required />
                <x-admin.field name="city" label="Cidade/UF" :value="$company->city" required />
                <x-admin.field name="website" label="Site" type="url" :value="$company->website" />
            </div>
            <x-admin.field name="about" label="Sobre a empresa" type="textarea" :value="$company->about" />
            <div class="flex justify-end"><x-button>Salvar</x-button></div>
        </form>
    </x-admin.card>
</x-admin.page>
