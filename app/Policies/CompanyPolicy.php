<?php

namespace App\Policies;

use App\Models\Company;
use App\Models\User;

class CompanyPolicy
{
    public function view(User $user, Company $company): bool
    {
        return $user->hasVerifiedEmail() && ! $user->trashed() && $user->can('View:CompanyView');
    }

    public function create(User $user): bool
    {
        return $user->hasVerifiedEmail() && ! $user->trashed() && $user->can('View:CompanyView') && $user->can('Create:CompanyView');
    }

    public function update(User $user, Company $company): bool
    {
        return $this->view($user, $company) && ! $company->trashed() && $user->can('Update:CompanyView');
    }
}
