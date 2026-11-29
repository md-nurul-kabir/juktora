<?php
namespace App\Policies;
use App\Models\User;
class StatPolicy { public function manage(User $user): bool { return $user->can('stats.manage'); } }
