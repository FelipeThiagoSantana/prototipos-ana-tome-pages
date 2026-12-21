<?php

namespace Database\Factories;

use App\Enums\ApplicationStatus;
use App\Models\JobApplication;
use App\Models\Vacancy;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<JobApplication>
 */
class JobApplicationFactory extends Factory
{
    public function definition(): array
    {
        return [
            'vacancy_id' => Vacancy::factory(),
            'name' => fake()->name(),
            'email' => fake()->unique()->safeEmail(),
            'phone' => '(34) 99999-0000',
            'city' => 'Uberaba/MG',
            'resume_path' => 'curriculos/teste/curriculo.pdf',
            'resume_name' => 'curriculo.pdf',
            'status' => ApplicationStatus::Nova,
        ];
    }
}
