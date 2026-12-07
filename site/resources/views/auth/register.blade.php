<x-guest-layout>
    <x-authentication-card>
        <x-slot name="logo">
            <x-authentication-card-logo />
        </x-slot>

        <div class="mb-6">
            <h1 class="text-xl font-bold text-petroleo">Credenciamento de empresa</h1>
            <p class="mt-1 text-sm text-gray-600">Preencha os dados abaixo. Depois da aprovação pela consultoria, sua empresa poderá publicar vagas no site.</p>
        </div>

        <x-validation-errors class="mb-4" />

        <form method="POST" action="{{ route('register') }}">
            @csrf

            <div class="grid gap-4 sm:grid-cols-2">
                <div class="sm:col-span-2">
                    <x-label for="company_name" value="Razão social" />
                    <x-input id="company_name" class="block mt-1 w-full" type="text" name="company_name" :value="old('company_name')" required autofocus />
                </div>
                <div>
                    <x-label for="cnpj" value="CNPJ" />
                    <x-input id="cnpj" class="block mt-1 w-full" type="text" name="cnpj" :value="old('cnpj')" required placeholder="00.000.000/0000-00" />
                </div>
                <div>
                    <x-label for="city" value="Cidade/UF" />
                    <x-input id="city" class="block mt-1 w-full" type="text" name="city" :value="old('city')" required placeholder="Uberaba/MG" />
                </div>
                <div>
                    <x-label for="name" value="Nome do responsável" />
                    <x-input id="name" class="block mt-1 w-full" type="text" name="name" :value="old('name')" required autocomplete="name" />
                </div>
                <div>
                    <x-label for="phone" value="Telefone" />
                    <x-input id="phone" class="block mt-1 w-full" type="text" name="phone" :value="old('phone')" required />
                </div>
                <div class="sm:col-span-2">
                    <x-label for="website" value="Site (opcional)" />
                    <x-input id="website" class="block mt-1 w-full" type="url" name="website" :value="old('website')" placeholder="https://" />
                </div>
                <div class="sm:col-span-2">
                    <x-label for="about" value="Sobre a empresa (opcional)" />
                    <textarea id="about" name="about" rows="3" class="block mt-1 w-full border-gray-300 focus:border-petroleo focus:ring-petroleo rounded-md shadow-sm">{{ old('about') }}</textarea>
                </div>
                <div class="sm:col-span-2">
                    <x-label for="email" value="E-mail de acesso" />
                    <x-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')" required autocomplete="username" />
                </div>
                <div>
                    <x-label for="password" value="Senha" />
                    <x-input id="password" class="block mt-1 w-full" type="password" name="password" required autocomplete="new-password" />
                </div>
                <div>
                    <x-label for="password_confirmation" value="Confirme a senha" />
                    <x-input id="password_confirmation" class="block mt-1 w-full" type="password" name="password_confirmation" required autocomplete="new-password" />
                </div>
            </div>

            <div class="flex items-center justify-end mt-6">
                <a class="underline text-sm text-gray-600 hover:text-gray-900" href="{{ route('login') }}">Já tenho cadastro</a>
                <x-button class="ms-4">Enviar cadastro</x-button>
            </div>
        </form>
    </x-authentication-card>
</x-guest-layout>
