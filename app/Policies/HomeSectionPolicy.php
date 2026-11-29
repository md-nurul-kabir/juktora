<?php
namespace App\Policies;
use App\Models\User;
class HomeSectionPolicy { public function manage(User $user): bool { return $user->can('homepage.manage'); } }
