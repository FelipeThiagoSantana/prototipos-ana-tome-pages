<x-admin.page title="Mensagens do formulário de contato">
    <x-admin.card>
        <table class="min-w-full divide-y divide-gray-100 text-sm">
            <thead class="text-left text-xs uppercase tracking-wider text-gray-500">
                <tr><th class="px-6 py-3">Remetente</th><th class="px-6 py-3">Assunto</th><th class="px-6 py-3">Recebida em</th><th class="px-6 py-3"></th></tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse ($messages as $message)
                    <tr @class(['bg-cinza-light/50' => ! $message->read_at])>
                        <td class="px-6 py-3">
                            <p @class(['text-gray-800', 'font-bold' => ! $message->read_at])>{{ $message->name }}</p>
                            <p class="text-xs text-gray-500">{{ $message->email }}</p>
                        </td>
                        <td class="px-6 py-3 text-gray-600">{{ $message->subject }}</td>
                        <td class="px-6 py-3 text-gray-600">{{ $message->created_at->format('d/m/Y H:i') }}</td>
                        <td class="whitespace-nowrap px-6 py-3 text-right">
                            <a href="{{ route('painel.messages.show', $message) }}" class="mr-4 text-sm font-semibold text-petroleo hover:text-marsala">Ler</a>
                            <x-admin.delete-button :action="route('painel.messages.destroy', $message)" />
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="px-6 py-6 text-center text-gray-500">Nenhuma mensagem recebida.</td></tr>
                @endforelse
            </tbody>
        </table>
    </x-admin.card>
    {{ $messages->links() }}
</x-admin.page>
