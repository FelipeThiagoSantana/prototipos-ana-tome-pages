<?php

namespace App\Actions\Fortify;

use App\Enums\ApprovalStatus;
use App\Enums\Role;
use App\Models\Company;
use App\Models\User;
use App\Rules\Cnpj;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Laravel\Fortify\Contracts\CreatesNewUsers;
use Laravel\Jetstream\Jetstream;

/**
 * O cadastro público é o credenciamento de empresas: cria um usuário com papel
 * "empresa" e a empresa com status "pendente", aguardando aprovação do Administrador.
 * Administradores e Usuários são criados apenas no painel.
 */
class CreateNewUser implements CreatesNewUsers
{
    use PasswordValidationRules;

    /**
     * @param  array<string, string>  $input
     */
    public function create(array $input): User
    {
        if (isset($input['cnpj'])) {
            $input['cnpj'] = Cnpj::isValid($input['cnpj']) ? Cnpj::format($input['cnpj']) : $input['cnpj'];
        }

        Validator::make($input, [
            'company_name' => ['required', 'string', 'max:255'],
            'cnpj' => ['required', 'string', new Cnpj, 'unique:companies,cnpj'],
            'name' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'string', 'max:30'],
            'city' => ['required', 'string', 'max:120'],
            'website' => ['nullable', 'url', 'max:255'],
            'about' => ['nullable', 'string', 'max:2000'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password' => $this->passwordRules(),
            'terms' => Jetstream::hasTermsAndPrivacyPolicyFeature() ? ['accepted', 'required'] : '',
        ], [], [
            'company_name' => 'razão social',
            'name' => 'nome do responsável',
            'phone' => 'telefone',
            'city' => 'cidade',
            'about' => 'sobre a empresa',
        ])->validate();

        return DB::transaction(function () use ($input) {
            $user = User::create([
                'name' => $input['name'],
                'email' => $input['email'],
                'password' => Hash::make($input['password']),
                'role' => Role::Empresa,
            ]);

            Company::create([
                'user_id' => $user->id,
                'name' => $input['company_name'],
                'cnpj' => $input['cnpj'],
                'contact_name' => $input['name'],
                'phone' => $input['phone'],
                'city' => $input['city'],
                'website' => $input['website'] ?? null,
                'about' => $input['about'] ?? null,
                'status' => ApprovalStatus::Pendente,
            ]);

            return $user;
        });
    }
}
