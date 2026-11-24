<?php

namespace Tests\Feature;

use App\Livewire\Admin\Profile\ProfileManager;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use Tests\TestCase;

class AdminProfileTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;

    protected function setUp(): void
    {
        parent::setUp();
        $this->admin = User::factory()->admin()->create([
            'name' => 'Original Admin',
            'email' => 'admin@sultanfabrics.com',
            'password' => Hash::make('secret1234'),
        ]);
    }

    public function test_guest_is_redirected_from_profile(): void
    {
        $response = $this->get('/admin/profile');
        $response->assertRedirect('/admin/login');
    }

    public function test_admin_can_view_profile_page(): void
    {
        $response = $this->actingAs($this->admin)->get('/admin/profile');
        $response->assertStatus(200);
        $response->assertSee('Original Admin');
        $response->assertSee('admin@sultanfabrics.com');
    }

    public function test_admin_can_update_name_and_email(): void
    {
        Livewire::actingAs($this->admin)
            ->test(ProfileManager::class)
            ->set('name', 'Updated Admin Name')
            ->set('email', 'newadmin@sultanfabrics.com')
            ->call('updateProfile')
            ->assertHasNoErrors()
            ->assertSee(__('admin.profile_updated'));

        $this->admin->refresh();
        $this->assertEquals('Updated Admin Name', $this->admin->name);
        $this->assertEquals('newadmin@sultanfabrics.com', $this->admin->email);
    }

    public function test_admin_cannot_use_existing_email_of_another_user(): void
    {
        User::factory()->create(['email' => 'other@example.com']);

        Livewire::actingAs($this->admin)
            ->test(ProfileManager::class)
            ->set('email', 'other@example.com')
            ->call('updateProfile')
            ->assertHasErrors(['email']);
    }

    public function test_admin_can_change_password_with_correct_current_password(): void
    {
        Livewire::actingAs($this->admin)
            ->test(ProfileManager::class)
            ->set('current_password', 'secret1234')
            ->set('new_password', 'newsecret1234')
            ->set('new_password_confirmation', 'newsecret1234')
            ->call('updatePassword')
            ->assertHasNoErrors()
            ->assertSee(__('admin.password_updated'));

        $this->admin->refresh();
        $this->assertTrue(Hash::check('newsecret1234', $this->admin->password));
    }

    public function test_admin_cannot_change_password_with_incorrect_current_password(): void
    {
        Livewire::actingAs($this->admin)
            ->test(ProfileManager::class)
            ->set('current_password', 'wrongpassword')
            ->set('new_password', 'newsecret1234')
            ->set('new_password_confirmation', 'newsecret1234')
            ->call('updatePassword')
            ->assertHasErrors(['current_password']);

        $this->admin->refresh();
        $this->assertTrue(Hash::check('secret1234', $this->admin->password));
    }

    public function test_admin_can_upload_and_remove_profile_photo(): void
    {
        Storage::fake('public');
        $file = UploadedFile::fake()->image('avatar.jpg', 200, 200);

        Livewire::actingAs($this->admin)
            ->test(ProfileManager::class)
            ->set('photo', $file)
            ->call('updateProfile')
            ->assertHasNoErrors();

        $this->admin->refresh();
        $this->assertNotNull($this->admin->primaryImage);
        $this->assertEquals('local', $this->admin->primaryImage->source);
        Storage::disk('public')->assertExists($this->admin->primaryImage->path);

        // Remove photo
        Livewire::actingAs($this->admin)
            ->test(ProfileManager::class)
            ->call('removeProfilePhoto')
            ->call('updateProfile')
            ->assertHasNoErrors();

        $this->admin->refresh();
        $this->assertNull($this->admin->primaryImage);
    }
}
