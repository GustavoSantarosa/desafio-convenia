<?php

declare(strict_types = 1);

namespace App\Policies;

use App\Models\Collaborator;
use App\Models\User;

class CollaboratorPolicy
{
    public function update(User $user, Collaborator $collaborator): bool
    {
        return $collaborator->owner_id === $user->id;
    }

    public function delete(User $user, Collaborator $collaborator): bool
    {
        return $collaborator->owner_id === $user->id;
    }
}
