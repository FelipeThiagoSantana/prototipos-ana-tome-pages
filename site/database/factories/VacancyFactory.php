<?php

namespace Database\Factories;

use App\Enums\ApprovalStatus;
use App\Models\Vacancy;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Vacancy>
 */
class VacancyFactory extends Factory
{
    public function definition(): array
    {
        return [
            'title' => fake()->jobTitle(),
            'category' => 'Administrativo',
            'location' => 'Uberaba/MG',
            'modality' => 'Presencial',
            'contract_type' => 'CLT',
            'status' => ApprovalStatus::Aprovada,
        ];
    }
}
