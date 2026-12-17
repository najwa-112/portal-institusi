<?php

namespace App\Policies;

use App\Models\SiteLink;
use App\Models\User;

class SiteLinkPolicy
{
    public function viewAny(User $user): bool { return $user->isAdmin(); }
    public function view(User $user, SiteLink $siteLink): bool { return $user->isAdmin(); }
    public function create(User $user): bool { return $user->isAdmin(); }
    public function update(User $user, SiteLink $siteLink): bool { return $user->isAdmin(); }
    public function delete(User $user, SiteLink $siteLink): bool { return $user->isAdmin(); }
}
