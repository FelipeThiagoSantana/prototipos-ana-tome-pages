<x-admin.page :title="($item->exists ? 'Editar item' : 'Novo item').' · '.$config['label']">
    <x-admin.card>
        <form method="POST" action="{{ $item->exists ? route('painel.items.update', $item) : route('painel.items.store', $section) }}" class="space-y-5 p-6">
            @csrf
            @if ($item->exists) @method('PUT') @endif

            @if (! empty($config['help']))
                <p class="rounded-md bg-cinza-light p-3 text-sm text-gray-600">{{ $config['help'] }}</p>
            @endif

            @foreach ($config['fields'] as $field => [$label, $type])
                @if ($type === 'icon')
                    <div>
                        <x-label :value="$label" />
                        <div class="mt-2 grid grid-cols-3 gap-2 sm:grid-cols-5 lg:grid-cols-7">
                            @foreach (config('site.icons') as $key => [$iconLabel, $paths])
                                <label class="flex cursor-pointer flex-col items-center gap-1 rounded-md border border-gray-200 p-3 text-xs text-gray-600 has-[:checked]:border-petroleo has-[:checked]:bg-cinza-light">
                                    <input type="radio" name="icon" value="{{ $key }}" class="sr-only" @checked(old('icon', $item->icon) === $key)>
                                    <svg viewBox="0 0 24 24" class="size-6" fill="none" stroke="#2E3A59" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">{!! $paths !!}</svg>
                                    {{ $iconLabel }}
                                </label>
                            @endforeach
                        </div>
                        <x-input-error for="icon" class="mt-1" />
                    </div>
                @else
                    <x-admin.field :name="$field" :label="$label" :type="$type" :value="$item->{$field}" :required="$field === 'title'" />
                @endif
            @endforeach

            <div class="grid gap-5 sm:grid-cols-2">
                <x-admin.field name="sort_order" label="Ordem de exibição" type="number" :value="$item->sort_order" />
                <x-admin.field class="sm:pt-7" name="is_active" label="Visível no site" type="checkbox" :value="$item->is_active" />
            </div>

            <div class="flex items-center justify-end gap-4">
                <a href="{{ route('painel.items.index', $section) }}" class="text-sm text-gray-600 hover:text-gray-900">Cancelar</a>
                <x-button>Salvar</x-button>
            </div>
        </form>
    </x-admin.card>
</x-admin.page>
