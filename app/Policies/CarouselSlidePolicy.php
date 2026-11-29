<?php
namespace App\Policies;
use App\Models\User;
class CarouselSlidePolicy { public function manage(User $user): bool { return $user->can('carousel.manage'); } }
