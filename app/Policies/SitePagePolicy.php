<?php
namespace App\Policies;
use App\Models\User;
class SitePagePolicy { public function manage(User $user): bool { return $user->can('pages.manage'); } }
