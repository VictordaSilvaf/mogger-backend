<?php

declare(strict_types=1);

namespace App\Http\Profile;

use App\Domain\Profile\Actions\UploadProfileMedia;
use App\Http\Requests\UploadBannerRequest;
use App\Http\Resources\ProfileResource;
use App\Models\User;
use Illuminate\Http\UploadedFile;

final class UploadBanner
{
    public function __invoke(UploadBannerRequest $request, UploadProfileMedia $uploadProfileMedia): ProfileResource
    {
        /** @var User $user */
        $user = $request->user();
        $profile = $user->profile;

        abort_unless($profile !== null, 404);

        /** @var UploadedFile $file */
        $file = $request->file('banner');

        return ProfileResource::make($uploadProfileMedia($profile, $file, 'banner'));
    }
}
