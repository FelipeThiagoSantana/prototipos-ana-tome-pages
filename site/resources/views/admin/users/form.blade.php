<x-admin.page :title="$user->exists ? 'Editar usuário' : 'Novo usuário'">
    <x-admin.card>
        <form method="POST" action="{{ $user->exists ? route('painel.users.update', $user) : route('painel.users.store') }}" class="space-y-5 p-6">
            @csrf
            @if ($user->exists) @method('PUT') @endif

            <div class="grid gap-5 sm:grid-cols-2">
                <x-admin.field name="name" label="Nome" :value="$user->name" required />
                <x-admin.field name="email" label="E-mail" type="email" :value="$user->email" required />
            </div>

            @if ($user->isEmpresa())
                <input type="hidden" name="role" value="empresa">
                <p class="text-sm text-gray-600">Papel: <b>Empresa</b> ({{ $user->company?->name }}). A aprovação da empresa é feita em <a class="text-marsala" href="{{ $user->company ? route('painel.companies.show', $user->company) : route('painel.companies.index') }}">Empresas</a>.</p>
            @else
                <x-admin.field name="role" label="Papel" type="select" :value="$user->role?->value"
                    :options="['admin' => 'Administrador · acesso total, usuários e aprovações', 'usuario' => 'Usuário · cria, edita e exclui o conteúdo do site']" />
            @endif

            <div class="grid gap-5 sm:grid-cols-2">
                <x-admin.field name="password" :label="$user->exists ? 'Nova senha (deixe vazio para manter)' : 'Senha'" type="password" :required="! $user->exists" />
                <x-admin.field name="password_confirmation" label="Confirme a senha" type="password" :required="! $user->exists" />
            </div>

            <div class="flex items-center justify-end gap-4">
                <a href="{{ route('painel.users.index') }}" class="text-sm text-gray-600 hover:text-gray-900">Cancelar</a>
                <x-button>Salvar</x-button>
            </div>
        </form>
    </x-admin.card>
</x-admin.page>
