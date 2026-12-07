<x-admin.page :title="$article->exists ? 'Editar artigo' : 'Novo artigo'">
    <x-admin.card>
        <form method="POST" action="{{ $article->exists ? route('painel.articles.update', $article) : route('painel.articles.store') }}" enctype="multipart/form-data" class="space-y-5 p-6">
            @csrf
            @if ($article->exists) @method('PUT') @endif

            <x-admin.field name="title" label="Título" :value="$article->title" required />
            <div class="grid gap-5 sm:grid-cols-2">
                <x-admin.field name="category" label="Categoria" :value="$article->category" help="Ex.: Lideranças, Recrutamento, Engajamento." />
                <x-admin.field name="sort_order" label="Ordem de exibição" type="number" :value="$article->sort_order" help="Menor número aparece primeiro. O primeiro artigo ganha destaque na home." />
            </div>
            <x-admin.field name="excerpt" label="Resumo" type="textarea" rows="2" :value="$article->excerpt" />
            <x-admin.field name="body" label="Texto completo" type="textarea" rows="12" :value="$article->body" help="Separe os parágrafos com uma linha em branco." />

            <div class="rounded-md border border-gray-200 p-4">
                <p class="text-sm font-semibold text-petroleo">Imagem de capa</p>
                <div class="mt-3 flex flex-wrap items-start gap-6">
                    @if ($article->image)
                        <div>
                            <img src="{{ media_url($article->image) }}" alt="" class="h-24 w-40 rounded object-cover">
                            <x-admin.field class="mt-2" name="remove_image" label="Remover imagem" type="checkbox" />
                        </div>
                    @endif
                    <div class="flex-1 space-y-4">
                        <x-admin.field name="image_file" label="Enviar arquivo" type="file" />
                        <x-admin.field name="image_url" label="ou informe o endereço (URL) de uma imagem" type="url" />
                    </div>
                </div>
            </div>

            <x-admin.field name="is_published" label="Publicado no site" type="checkbox" :value="$article->is_published" />

            <div class="flex items-center justify-end gap-4">
                <a href="{{ route('painel.articles.index') }}" class="text-sm text-gray-600 hover:text-gray-900">Cancelar</a>
                <x-button>Salvar</x-button>
            </div>
        </form>
    </x-admin.card>
</x-admin.page>
