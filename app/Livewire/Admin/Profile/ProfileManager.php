<?php

namespace App\Livewire\Admin\Profile;

use App\Models\User;
use App\Services\MediaService;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithFileUploads;

#[Layout('layouts.admin')]
#[Title('Administrator Profile')]
class ProfileManager extends Component
{
    use WithFileUploads;

    // Profile Details
    public string $name = '';
    public string $email = '';
    public $photo = null;
    public bool $remove_photo = false;

    // Password fields
    public string $current_password = '';
    public string $new_password = '';
    public string $new_password_confirmation = '';

    public function mount(): void
    {
        $user = Auth::user();
        $this->name = $user->name ?? '';
        $this->email = $user->email ?? '';
    }

    public function updateProfile(): void
    {
        /** @var User $user */
        $user = Auth::user();

        $this->validate([
            'name' => ['required', 'string', 'max:191'],
            'email' => ['required', 'string', 'email', 'max:191', Rule::unique('users', 'email')->ignore($user->id)],
            'photo' => ['nullable', 'image', 'max:4096'],
        ], [], [
            'name' => __('admin.admin_name'),
            'email' => __('admin.email_address'),
            'photo' => __('admin.profile_photo'),
        ]);

        $user->update([
            'name' => $this->name,
            'email' => $this->email,
        ]);

        $mediaService = app(MediaService::class);

        if ($this->remove_photo) {
            $mediaService->deletePrimaryMedia($user);
            $this->remove_photo = false;
        }

        if ($this->photo) {
            $mediaService->replacePrimaryLocal(
                $user,
                $this->photo,
                altAr: $user->name,
                altEn: $user->name,
                directory: 'avatars'
            );
            $this->photo = null;
        }

        session()->flash('profile_success', __('admin.profile_updated'));
    }

    public function removeProfilePhoto(): void
    {
        $this->remove_photo = true;
        $this->photo = null;
    }

    public function cancelRemovePhoto(): void
    {
        $this->remove_photo = false;
    }

    public function updatePassword(): void
    {
        /** @var User $user */
        $user = Auth::user();

        $this->validate([
            'current_password' => ['required', 'string'],
            'new_password' => ['required', 'string', 'min:8', 'confirmed'],
        ], [], [
            'current_password' => __('admin.current_password'),
            'new_password' => __('admin.new_password'),
            'new_password_confirmation' => __('admin.confirm_new_password'),
        ]);

        if (!Hash::check($this->current_password, $user->password)) {
            $this->addError('current_password', __('admin.current_password_incorrect'));
            return;
        }

        $user->update([
            'password' => Hash::make($this->new_password),
        ]);

        $this->reset(['current_password', 'new_password', 'new_password_confirmation']);
        session()->flash('password_success', __('admin.password_updated'));
    }

    public function render()
    {
        return view('livewire.admin.profile.profile-manager', [
            'user' => Auth::user(),
            'heading' => __('admin.profile'),
        ]);
    }
}
