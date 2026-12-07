<?php

namespace Database\Seeders;

use App\Enums\ApprovalStatus;
use App\Enums\Role;
use App\Models\Company;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

/**
 * Um usuário de cada papel. Senha padrão: "password" (troque após o primeiro acesso).
 */
class UserSeeder extends Seeder
{
    public function run(): void
    {
        $password = Hash::make('password');

        $admin = User::updateOrCreate(
            ['email' => 'admin@anatomerh.com.br'],
            ['name' => 'Administrador', 'password' => $password, 'role' => Role::Admin, 'email_verified_at' => now()],
        );

        User::updateOrCreate(
            ['email' => 'usuario@anatomerh.com.br'],
            ['name' => 'Usuário Editor', 'password' => $password, 'role' => Role::Usuario, 'email_verified_at' => now()],
        );

        $empresa = User::updateOrCreate(
            ['email' => 'empresa@exemplo.com.br'],
            ['name' => 'Empresa Exemplo', 'password' => $password, 'role' => Role::Empresa, 'email_verified_at' => now()],
        );

        Company::updateOrCreate(
            ['user_id' => $empresa->id],
            [
                'name' => 'Empresa Exemplo Ltda.',
                'cnpj' => '11.222.333/0001-81',
                'contact_name' => 'Maria Exemplo',
                'phone' => '(34) 3333-0000',
                'city' => 'Uberaba/MG',
                'about' => 'Empresa de demonstração criada pelo seeder.',
                'status' => ApprovalStatus::Aprovada,
                'reviewed_at' => now(),
                'reviewed_by' => $admin->id,
            ],
        );
    }
}
