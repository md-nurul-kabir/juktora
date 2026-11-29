<?php

namespace App\Actions\Team;

use App\Data\TeamMemberData;
use App\Models\TeamMember;
use Illuminate\Http\UploadedFile;

class CreateTeamMember
{
    public function __construct(private readonly SaveTeamMember $save) {}

    public function handle(TeamMemberData $data, ?UploadedFile $photo = null): TeamMember
    {
        return $this->save->handle(new TeamMember, $data, $photo);
    }
}
