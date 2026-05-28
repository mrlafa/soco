<?php

namespace App\Policies;

use App\Models\SocialPost;
use App\Models\User;

class SocialPostPolicy
{
    public function view(User $user, SocialPost $socialPost): bool
    {
        return $socialPost->brand?->user_id === $user->id;
    }

    public function update(User $user, SocialPost $socialPost): bool
    {
        return $this->view($user, $socialPost);
    }

    public function delete(User $user, SocialPost $socialPost): bool
    {
        return $this->view($user, $socialPost);
    }
}
