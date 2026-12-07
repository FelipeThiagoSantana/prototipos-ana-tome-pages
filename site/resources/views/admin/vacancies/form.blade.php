<x-admin.page :title="$vacancy->exists ? 'Editar vaga' : 'Nova vaga'">
    <x-admin.card>
        <form method="POST" action="{{ $vacancy->exists ? route('painel.vacancies.update', $vacancy) : route('painel.vacancies.store') }}" class="space-y-5 p-6">
            @csrf
            @if ($vacancy->exists) @method('PUT') @endif

            <x-admin.field name="title" label="Cargo" :value="$vacancy->title" required />
            <div class="grid gap-5 sm:grid-cols-2">
                <x-admin.field name="category" label="Área (filtro do site)" type="datalist" :options="\App\Models\Vacancy::CATEGORIES" :value="$vacancy->category" required />
                <x-admin.field name="location" label="Cidade/UF" :value="$vacancy->location" required />
                <x-admin.field name="modality" label="Modalidade" type="datalist" :options="\App\Models\Vacancy::MODALITIES" :value="$vacancy->modality" required />
                <x-admin.field name="contract_type" label="Contratação" type="datalist" :options="\App\Models\Vacancy::CONTRACTS" :value="$vacancy->contract_type" required />
            </div>
            <x-admin.field name="description" label="Descrição da vaga" type="textarea" rows="8" :value="$vacancy->description" help="Atividades, requisitos e benefícios. Separe os parágrafos com uma linha em branco." />
            <div class="grid gap-5 sm:grid-cols-2">
                <x-admin.field name="apply_url" label="Link para candidatura (opcional)" :value="$vacancy->apply_url" help="Se vazio, o botão abre um e-mail para a consultoria." />
                <x-admin.field name="sort_order" label="Ordem de exibição" type="number" :value="$vacancy->sort_order" />
            </div>
            <x-admin.field name="is_new" label='Mostrar etiqueta "Nova"' type="checkbox" :value="$vacancy->is_new" />

            <div class="flex items-center justify-end gap-4">
                <a href="{{ route('painel.vacancies.index') }}" class="text-sm text-gray-600 hover:text-gray-900">Cancelar</a>
                <x-button>{{ auth()->user()->isEmpresa() ? 'Enviar para aprovação' : 'Salvar' }}</x-button>
            </div>
        </form>
    </x-admin.card>
</x-admin.page>
