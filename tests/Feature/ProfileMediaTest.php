<?php

declare(strict_types=1);

use App\Domain\Profile\Events\ProfileUpdated;
use App\Models\Profile;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Storage;

it('uploads an avatar and returns a public url', function (): void {
    Storage::fake('public');
    $user = User::factory()->create();
    Profile::factory()->for($user)->create();
    Event::fake([ProfileUpdated::class]);

    $response = $this->actingAs($user)
        ->post('/api/v1/me/avatar', [
            'avatar' => UploadedFile::fake()->image('avatar.jpg', 200, 200),
        ], ['Accept' => 'application/json']);

    $response->assertSuccessful();
    expect($response->json('data.avatar_url'))->toBeString()->toContain('/storage/avatars/');

    Storage::disk('public')->assertExists('avatars/'.$user->id.'.jpg');
    Event::assertDispatched(ProfileUpdated::class);
});

it('replaces a previous avatar file', function (): void {
    Storage::fake('public');
    $user = User::factory()->create();
    $profile = Profile::factory()->for($user)->create(['avatar_path' => 'avatars/old.png']);
    Storage::disk('public')->put('avatars/old.png', 'old');

    $this->actingAs($user)
        ->post('/api/v1/me/avatar', [
            'avatar' => UploadedFile::fake()->image('avatar.jpg'),
        ], ['Accept' => 'application/json'])
        ->assertSuccessful();

    Storage::disk('public')->assertMissing('avatars/old.png');
    Storage::disk('public')->assertExists('avatars/'.$user->id.'.jpg');
    expect($profile->refresh()->avatar_path)->toBe('avatars/'.$user->id.'.jpg');
});

it('uploads a banner and returns a public url', function (): void {
    Storage::fake('public');
    $user = User::factory()->create();
    Profile::factory()->for($user)->create();

    $response = $this->actingAs($user)
        ->post('/api/v1/me/banner', [
            'banner' => UploadedFile::fake()->image('banner.png', 800, 200),
        ], ['Accept' => 'application/json']);

    $response->assertSuccessful();
    expect($response->json('data.banner_url'))->toBeString()->toContain('/storage/banners/');

    Storage::disk('public')->assertExists('banners/'.$user->id.'.png');
});

it('does not delete the avatar when re-uploading the same extension', function (): void {
    Storage::fake('public');
    $user = User::factory()->create();
    Profile::factory()->for($user)->create(['avatar_path' => 'avatars/'.$user->id.'.jpg']);
    Storage::disk('public')->put('avatars/'.$user->id.'.jpg', 'old');

    $this->actingAs($user)
        ->post('/api/v1/me/avatar', [
            'avatar' => UploadedFile::fake()->image('avatar.jpg'),
        ], ['Accept' => 'application/json'])
        ->assertSuccessful();

    Storage::disk('public')->assertExists('avatars/'.$user->id.'.jpg');
});

it('replaces a previous banner file', function (): void {
    Storage::fake('public');
    $user = User::factory()->create();
    Profile::factory()->for($user)->create(['banner_path' => 'banners/old.jpg']);
    Storage::disk('public')->put('banners/old.jpg', 'old');

    $this->actingAs($user)
        ->post('/api/v1/me/banner', [
            'banner' => UploadedFile::fake()->image('banner.png'),
        ], ['Accept' => 'application/json'])
        ->assertSuccessful();

    Storage::disk('public')->assertMissing('banners/old.jpg');
    Storage::disk('public')->assertExists('banners/'.$user->id.'.png');
});

it('rejects invalid avatar files', function (): void {
    $user = User::factory()->create();
    Profile::factory()->for($user)->create();

    $this->actingAs($user)
        ->post('/api/v1/me/avatar', [
            'avatar' => UploadedFile::fake()->create('notes.txt', 20, 'text/plain'),
        ], ['Accept' => 'application/json'])
        ->assertUnprocessable()
        ->assertJsonValidationErrors(['avatar']);
});

it('rejects avatars larger than 5mb', function (): void {
    $user = User::factory()->create();
    Profile::factory()->for($user)->create();

    $this->actingAs($user)
        ->post('/api/v1/me/avatar', [
            'avatar' => UploadedFile::fake()->image('huge.jpg')->size(5121),
        ], ['Accept' => 'application/json'])
        ->assertUnprocessable()
        ->assertJsonValidationErrors(['avatar']);
});

it('rejects banners larger than 8mb', function (): void {
    $user = User::factory()->create();
    Profile::factory()->for($user)->create();

    $this->actingAs($user)
        ->post('/api/v1/me/banner', [
            'banner' => UploadedFile::fake()->image('huge.jpg')->size(8193),
        ], ['Accept' => 'application/json'])
        ->assertUnprocessable()
        ->assertJsonValidationErrors(['banner']);
});

it('returns not found when uploading media without a profile', function (): void {
    Storage::fake('public');

    $this->actingAs(User::factory()->create())
        ->post('/api/v1/me/avatar', [
            'avatar' => UploadedFile::fake()->image('avatar.jpg'),
        ], ['Accept' => 'application/json'])
        ->assertNotFound();

    $this->actingAs(User::factory()->create())
        ->post('/api/v1/me/banner', [
            'banner' => UploadedFile::fake()->image('banner.jpg'),
        ], ['Accept' => 'application/json'])
        ->assertNotFound();
});

it('requires authentication for media uploads', function (): void {
    $this->post('/api/v1/me/avatar', [
        'avatar' => UploadedFile::fake()->image('avatar.jpg'),
    ], ['Accept' => 'application/json'])->assertUnauthorized();

    $this->post('/api/v1/me/banner', [
        'banner' => UploadedFile::fake()->image('banner.jpg'),
    ], ['Accept' => 'application/json'])->assertUnauthorized();
});
