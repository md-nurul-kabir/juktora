<?php
namespace App\Policies;
use App\Models\User;
class BannerPolicy { public function manage(User $user): bool { return $user->can('banners.manage'); } }
