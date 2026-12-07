<?php

namespace Database\Factories;

use App\Enums\ApprovalStatus;
use App\Models\Company;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Company>
 */
class CompanyFactory extends Factory
{
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'name' => fake()->company(),
            'cnpj' => (string) fake()->unique()->numerify('##.###.###/0001-##'),
            'contact_name' => fake()->name(),
            'phone' => '(34) 99999-0000',
            'city' => 'Uberaba/MG',
            'status' => ApprovalStatus::Pendente,
        ];
    }
}
