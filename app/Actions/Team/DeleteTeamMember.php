<?php

namespace App\Actions\Team;

use App\Models\TeamMember;
use App\Services\MediaService;

class DeleteTeamMember
{
    public function __construct(private readonly MediaService $media) {}

    public function handle(TeamMember $member): void
    {
        $photo = $member->photo;
        $member->delete();
        $this->media->delete($photo);
    }
}
