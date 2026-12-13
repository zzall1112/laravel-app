<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ProfileAvatarTest extends TestCase
{
    use DatabaseTransactions;

    public function test_user_can_upload_and_view_a_profile_photo(): void
    {
        config(['filesystems.disks.public.url' => 'https://storage.example.test/storage']);
        Storage::fake('public');
        $user = User::factory()->create();

        $this->actingAs($user)
            ->put(route('profile.avatar.update'), [
                'avatar' => UploadedFile::fake()->image('profile.png'),
            ])
            ->assertRedirect(route('profile.show'))
            ->assertSessionHas('status', 'Foto profil berhasil diperbarui.');

        $user->refresh();

        $this->assertNotNull($user->avatar_path);
        Storage::disk('public')->assertExists($user->avatar_path);

        $this->get(route('profile.show'))
            ->assertOk()
            ->assertSee(asset('storage/' . $user->avatar_path))
            ->assertDontSee('https://storage.example.test/storage');

        $this->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee(asset('storage/' . $user->avatar_path));

        $this->get(route('achievements.index'))
            ->assertOk()
            ->assertSee(asset('storage/' . $user->avatar_path));
    }
}
