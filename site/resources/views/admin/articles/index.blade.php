<x-admin.page title="Artigos">
    <x-slot name="actions">
        <x-admin.button-link href="{{ route('painel.articles.create') }}">Novo artigo</x-admin.button-link>
    </x-slot>

    <x-admin.card>
        <table class="min-w-full divide-y divide-gray-100 text-sm">
            <thead class="text-left text-xs uppercase tracking-wider text-gray-500">
                <tr><th class="px-6 py-3">Artigo</th><th class="px-6 py-3">Categoria</th><th class="px-6 py-3">Situação</th><th class="px-6 py-3"></th></tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse ($articles as $article)
                    <tr>
                        <td class="px-6 py-3">
                            <div class="flex items-center gap-3">
                                @if ($article->image)
                                    <img src="{{ media_url($article->image) }}" alt="" class="h-10 w-16 rounded object-cover">
                                @endif
                                <div>
                                    <p class="font-semibold text-gray-800">{{ $article->title }}</p>
                                    <p class="text-xs text-gray-500">{{ $article->published_at?->format('d/m/Y') }}</p>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-3 text-gray-600">{{ $article->category }}</td>
                        <td class="px-6 py-3">
                            @if ($article->is_published)
                                <span class="rounded-full bg-emerald-100 px-2.5 py-0.5 text-xs font-semibold text-emerald-800">Publicado</span>
                            @else
                                <span class="rounded-full bg-gray-100 px-2.5 py-0.5 text-xs font-semibold text-gray-600">Rascunho</span>
                            @endif
                        </td>
                        <td class="whitespace-nowrap px-6 py-3 text-right">
                            @if ($article->is_published)
                                <a href="{{ route('site.article', $article) }}" target="_blank" class="mr-4 text-sm text-gray-500 hover:text-gray-800">Ver</a>
                            @endif
                            <a href="{{ route('painel.articles.edit', $article) }}" class="mr-4 text-sm font-semibold text-petroleo hover:text-marsala">Editar</a>
                            <x-admin.delete-button :action="route('painel.articles.destroy', $article)" />
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="px-6 py-6 text-center text-gray-500">Nenhum artigo cadastrado.</td></tr>
                @endforelse
            </tbody>
        </table>
    </x-admin.card>
    {{ $articles->links() }}
</x-admin.page>
