<?php

namespace App\Policies;

use App\Models\JobApplication;
use App\Models\User;

class JobApplicationPolicy
{
    public function view(User $user, JobApplication $application): bool
    {
        if ($user->canManageContent()) {
            return true;
        }

        return $user->isEmpresa()
            && $user->company?->isApproved()
            && $application->vacancy->company_id !== null
            && $application->vacancy->company_id === $user->company->id;
    }

    public function update(User $user, JobApplication $application): bool
    {
        return $this->view($user, $application);
    }

    public function delete(User $user, JobApplication $application): bool
    {
        return $user->canManageContent();
    }
}
