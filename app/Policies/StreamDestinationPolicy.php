<?php

namespace App\Policies;

use App\Models\StreamDestination;
use App\Models\User;

class StreamDestinationPolicy
{
    public function view(User $user, StreamDestination $streamDestination): bool
    {
        return $streamDestination->brand?->user_id === $user->id;
    }

    public function update(User $user, StreamDestination $streamDestination): bool
    {
        return $this->view($user, $streamDestination);
    }

    public function delete(User $user, StreamDestination $streamDestination): bool
    {
        return $this->view($user, $streamDestination);
    }
}
