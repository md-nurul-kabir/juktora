<?php

namespace App\Actions\Team;

use App\Data\TeamMemberData;
use App\Models\TeamMember;
use App\Services\MediaService;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Throwable;

/** Shared persistence for team members including the optional photo. */
class SaveTeamMember
{
    public function __construct(private readonly MediaService $media) {}

    public function handle(TeamMember $member, TeamMemberData $data, ?UploadedFile $photo = null, bool $removePhoto = false): TeamMember
    {
        $old = $member->photo;
        $new = $photo ? $this->media->store($photo, 'team') : null;

        try {
            DB::transaction(function () use ($member, $data, $new, $removePhoto) {
                $member->fill($data->toArray());
                if ($new) {
                    $member->photo = $new;
                } elseif ($removePhoto) {
                    $member->photo = null;
                }
                if (! $member->exists && empty($data->toArray()['sort_order'])) {
                    $member->sort_order = TeamMember::nextSortOrder();
                }
                $member->save();
            });
        } catch (Throwable $e) {
            $this->media->delete($new);

            throw $e;
        }

        if ($old && ($new || $removePhoto)) {
            $this->media->delete($old);
        }

        return $member;
    }
}
