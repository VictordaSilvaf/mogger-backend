<?php

declare(strict_types=1);

namespace App\Domain\Profile\Actions;

use App\Domain\Profile\Events\ProfileUpdated;
use App\Models\Profile;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

final class UploadProfileMedia
{
    public function __invoke(Profile $profile, UploadedFile $file, string $kind): Profile
    {
        $disk = config('filesystems.media');
        $disk = is_string($disk) && $disk !== '' ? $disk : 'public';
        $directory = $kind === 'banner' ? 'banners' : 'avatars';
        $column = $kind === 'banner' ? 'banner_path' : 'avatar_path';
        $oldPath = $kind === 'banner' ? $profile->banner_path : $profile->avatar_path;

        $path = $file->storeAs(
            $directory,
            $profile->user_id.'.'.$file->extension(),
            [
                'disk' => $disk,
                'visibility' => 'public',
            ],
        );

        $profile->update([
            $column => $path,
        ]);

        if (is_string($oldPath) && $oldPath !== $path) {
            Storage::disk($disk)->delete($oldPath);
        }

        ProfileUpdated::dispatch($profile);

        return $profile->refresh();
    }
}
