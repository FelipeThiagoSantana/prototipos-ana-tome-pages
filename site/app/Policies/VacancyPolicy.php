<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Vacancy;

class VacancyPolicy
{
    public function update(User $user, Vacancy $vacancy): bool
    {
        if ($user->canManageContent()) {
            return true;
        }

        return $user->isEmpresa()
            && $user->company?->isApproved()
            && $vacancy->company_id !== null
            && $vacancy->company_id === $user->company->id;
    }

    public function delete(User $user, Vacancy $vacancy): bool
    {
        return $this->update($user, $vacancy);
    }

    public function review(User $user): bool
    {
        return $user->isAdmin();
    }
}
