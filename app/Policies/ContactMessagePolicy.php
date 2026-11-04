<?php

namespace App\Policies;

use App\Models\ContactMessage;
use App\Models\User;

class ContactMessagePolicy
{
    private function active(User $user): bool
    {
        return $user->isActive() && $user->hasVerifiedEmail();
    }

    public function viewAny(User $user): bool
    {
        return $this->active($user) && $user->can('ViewAny:ContactMessage');
    }

    public function view(User $user, ContactMessage $message): bool
    {
        return $this->viewAny($user) && $user->can('View:ContactMessage');
    }

    public function update(User $user, ContactMessage $message): bool
    {
        return $this->view($user, $message) && $user->can('Update:ContactMessage');
    }

    public function create(User $user): bool
    {
        return false;
    }

    public function delete(User $user, ContactMessage $message): bool
    {
        return false;
    }
}
