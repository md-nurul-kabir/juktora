<?php

namespace App\Actions\Team;

use App\Data\TeamMemberData;
use App\Models\TeamMember;
use Illuminate\Http\UploadedFile;

class UpdateTeamMember
{
    public function __construct(private readonly SaveTeamMember $save) {}

    public function handle(TeamMember $member, TeamMemberData $data, ?UploadedFile $photo = null, bool $removePhoto = false): TeamMember
    {
        return $this->save->handle($member, $data, $photo, $removePhoto);
    }
}
