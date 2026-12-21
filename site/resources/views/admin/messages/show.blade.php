<x-admin.page title="Mensagem">
    <x-admin.card class="p-6">
        <dl class="grid gap-4 text-sm sm:grid-cols-2">
            <div><dt class="font-semibold text-petroleo">Nome</dt><dd>{{ $message->name }}</dd></div>
            <div><dt class="font-semibold text-petroleo">Empresa</dt><dd>{{ $message->company ?: '—' }}</dd></div>
            <div><dt class="font-semibold text-petroleo">E-mail</dt><dd><a class="text-marsala" href="mailto:{{ $message->email }}">{{ $message->email }}</a></dd></div>
            <div><dt class="font-semibold text-petroleo">Telefone</dt><dd>{{ $message->phone ?: '—' }}</dd></div>
            <div><dt class="font-semibold text-petroleo">Assunto</dt><dd>{{ $message->subject ?: '—' }}</dd></div>
            <div><dt class="font-semibold text-petroleo">Recebida em</dt><dd>{{ $message->created_at->format('d/m/Y H:i') }}</dd></div>
            <div class="sm:col-span-2"><dt class="font-semibold text-petroleo">Mensagem</dt><dd class="mt-1 whitespace-pre-line rounded-md bg-cinza-light p-4">{{ $message->message }}</dd></div>
        </dl>
        <div class="mt-6 flex items-center justify-between">
            <a href="{{ route('painel.messages.index') }}" class="text-sm text-gray-600 hover:text-gray-900">← Voltar</a>
            <x-admin.delete-button :action="route('painel.messages.destroy', $message)" />
        </div>
    </x-admin.card>
</x-admin.page>
