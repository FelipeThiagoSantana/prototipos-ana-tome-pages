<x-admin.page title="Textos do site">
    <div class="flex flex-wrap gap-2">
        @foreach ($groups as $key => $label)
            <a href="{{ route('painel.settings.edit', $key) }}"
               @class(['rounded-full px-4 py-1.5 text-sm font-semibold transition',
                       'bg-petroleo text-white' => $key === $group,
                       'bg-white text-gray-600 hover:bg-cinza-light' => $key !== $group])>{{ $label }}</a>
        @endforeach
    </div>

    <x-admin.card :title="$groups[$group]">
        <form method="POST" action="{{ route('painel.settings.update', $group) }}" enctype="multipart/form-data" class="space-y-5 p-6">
            @csrf
            @method('PUT')

            @foreach ($settings as $setting)
                @if ($setting->type === 'image')
                    <div class="flex flex-wrap items-end gap-6">
                        @if ($setting->value)
                            <img src="{{ media_url($setting->value) }}" alt="" class="h-24 rounded border border-gray-200 bg-gray-50 object-contain p-1">
                        @endif
                        <x-admin.field class="flex-1" name="files[{{ $setting->key }}]" :label="$setting->label" type="file" help="Envie uma nova imagem para substituir a atual (até 4 MB)." />
                    </div>
                @else
                    <x-admin.field name="values[{{ $setting->key }}]" :label="$setting->label" :type="$setting->type" :value="$setting->value" :rows="$setting->type === 'textarea' ? 4 : null" />
                @endif
            @endforeach

            <div class="flex justify-end">
                <x-button>Salvar</x-button>
            </div>
        </form>
    </x-admin.card>
</x-admin.page>
