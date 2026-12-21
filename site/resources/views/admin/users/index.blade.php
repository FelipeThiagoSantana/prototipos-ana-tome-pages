<x-admin.page title="Usuários">
    <x-slot name="actions">
        <x-admin.button-link href="{{ route('painel.users.create') }}">Novo usuário</x-admin.button-link>
    </x-slot>

    <form method="GET" class="flex flex-wrap items-center gap-2">
        <a href="{{ route('painel.users.index') }}" @class(['rounded-full px-4 py-1.5 text-sm font-semibold', 'bg-petroleo text-white' => ! $role, 'bg-white text-gray-600' => $role])>Todos</a>
        @foreach (\App\Enums\Role::cases() as $case)
            <a href="{{ route('painel.users.index', ['papel' => $case->value]) }}" @class(['rounded-full px-4 py-1.5 text-sm font-semibold', 'bg-petroleo text-white' => $role === $case, 'bg-white text-gray-600' => $role !== $case])>{{ $case->label() }}</a>
        @endforeach
        <input type="search" name="q" value="{{ request('q') }}" placeholder="Buscar por nome ou e-mail" class="ml-auto rounded-md border-gray-300 text-sm shadow-sm focus:border-petroleo focus:ring-petroleo">
    </form>

    <x-admin.card>
        <table class="min-w-full divide-y divide-gray-100 text-sm">
            <thead class="text-left text-xs uppercase tracking-wider text-gray-500">
                <tr><th class="px-6 py-3">Nome</th><th class="px-6 py-3">Papel</th><th class="px-6 py-3">Situação</th><th class="px-6 py-3"></th></tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @foreach ($users as $user)
                    <tr>
                        <td class="px-6 py-3">
                            <p class="font-semibold text-gray-800">{{ $user->name }}</p>
                            <p class="text-xs text-gray-500">{{ $user->email }}@if ($user->company) · {{ $user->company->name }}@endif</p>
                        </td>
                        <td class="px-6 py-3 text-gray-600">{{ $user->role->label() }}</td>
                        <td class="px-6 py-3">
                            @if ($user->isBlocked())
                                <span class="rounded-full bg-red-100 px-2.5 py-0.5 text-xs font-semibold text-red-800">Bloqueado</span>
                            @else
                                <span class="rounded-full bg-emerald-100 px-2.5 py-0.5 text-xs font-semibold text-emerald-800">Ativo</span>
                            @endif
                        </td>
                        <td class="whitespace-nowrap px-6 py-3">
                            <div class="flex items-center justify-end gap-4">
                                <a href="{{ route('painel.users.edit', $user) }}" class="text-sm font-semibold text-petroleo hover:text-marsala">Editar</a>
                                @unless ($user->is(auth()->user()))
                                    <form method="POST" action="{{ route('painel.users.block', $user) }}">
                                        @csrf @method('PATCH')
                                        <button class="text-sm font-semibold text-amber-700 hover:text-amber-900">{{ $user->isBlocked() ? 'Desbloquear' : 'Bloquear' }}</button>
                                    </form>
                                    <x-admin.delete-button :action="route('painel.users.destroy', $user)" confirm="Excluir este usuário? Esta ação não pode ser desfeita." />
                                @endunless
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </x-admin.card>
    {{ $users->links() }}
</x-admin.page>
