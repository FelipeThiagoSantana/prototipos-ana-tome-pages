<x-admin.page title="Blocos do site">
    <x-slot name="actions">
        <x-admin.button-link href="{{ route('painel.items.create', $section) }}">Novo item</x-admin.button-link>
    </x-slot>

    <div class="grid gap-6 lg:grid-cols-[240px_1fr]">
        <nav class="space-y-1">
            @foreach ($sections as $key => $sec)
                <a href="{{ route('painel.items.index', $key) }}"
                   @class(['block rounded-md px-3 py-2 text-sm font-semibold',
                           'bg-petroleo text-white' => $key === $section,
                           'text-gray-600 hover:bg-white' => $key !== $section])>{{ $sec['label'] }}</a>
            @endforeach
        </nav>

        <x-admin.card :title="$config['label']">
            @if (! empty($config['help']))
                <p class="px-6 pt-4 text-sm text-gray-500">{{ $config['help'] }}</p>
            @endif
            <table class="min-w-full divide-y divide-gray-100 text-sm">
                <thead class="text-left text-xs uppercase tracking-wider text-gray-500">
                    <tr>
                        <th class="px-6 py-3">Ordem</th>
                        <th class="px-6 py-3">Conteúdo</th>
                        <th class="px-6 py-3">Situação</th>
                        <th class="px-6 py-3"></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse ($items as $item)
                        <tr>
                            <td class="px-6 py-3 text-gray-500">{{ $item->sort_order }}</td>
                            <td class="px-6 py-3">
                                <div class="flex items-center gap-3">
                                    @if (($config['fields']['icon'][1] ?? null) === 'icon')
                                        <span class="grid size-9 place-items-center rounded-md bg-cinza-light"><svg viewBox="0 0 24 24" class="size-5" fill="none" stroke="#2E3A59" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">{!! site_icon($item->icon) !!}</svg></span>
                                    @elseif ($item->icon)
                                        <span class="grid size-9 place-items-center rounded-md bg-cinza-light font-bold text-petroleo">{{ $item->icon }}</span>
                                    @endif
                                    <div>
                                        <p class="font-semibold text-gray-800">{{ $item->title }}</p>
                                        <p class="text-gray-500">{{ \Illuminate\Support\Str::limit($item->subtitle ?? $item->body ?? $item->url, 90) }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-3">
                                @if ($item->is_active)
                                    <span class="rounded-full bg-emerald-100 px-2.5 py-0.5 text-xs font-semibold text-emerald-800">Visível</span>
                                @else
                                    <span class="rounded-full bg-gray-100 px-2.5 py-0.5 text-xs font-semibold text-gray-600">Oculto</span>
                                @endif
                            </td>
                            <td class="whitespace-nowrap px-6 py-3 text-right">
                                <a href="{{ route('painel.items.edit', $item) }}" class="mr-4 text-sm font-semibold text-petroleo hover:text-marsala">Editar</a>
                                <x-admin.delete-button :action="route('painel.items.destroy', $item)" />
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="px-6 py-6 text-center text-gray-500">Nenhum item nesta seção.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </x-admin.card>
    </div>
</x-admin.page>
