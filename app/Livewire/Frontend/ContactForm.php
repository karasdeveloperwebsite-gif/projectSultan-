<?php

namespace App\Livewire\Frontend;

use App\Models\ContactMessage;
use Livewire\Attributes\Validate;
use Livewire\Component;

class ContactForm extends Component
{
    #[Validate('required|string|min:3|max:100')]
    public string $name = '';

    #[Validate('required|email:filter|max:100')]
    public string $email = '';

    #[Validate('nullable|string|max:25')]
    public string $phone = '';

    #[Validate('nullable|string|max:150')]
    public string $subject = '';

    #[Validate('required|string|min:10|max:2000')]
    public string $message = '';

    // Anti-bot honeypot field
    public string $security_check = '';

    public bool $submitted = false;

    public function submit(): void
    {
        // If honeypot is filled, discard silently
        if (! empty($this->security_check)) {
            $this->reset(['name', 'email', 'phone', 'subject', 'message', 'security_check']);
            $this->submitted = true;
            return;
        }

        $validated = $this->validate();

        ContactMessage::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'] ?: null,
            'subject' => $validated['subject'] ?: null,
            'message' => $validated['message'],
            'preferred_locale' => current_locale(),
            'status' => 'new',
        ]);

        $this->reset(['name', 'email', 'phone', 'subject', 'message', 'security_check']);
        $this->submitted = true;
        session()->flash('contact_success', __('frontend.message_sent_successfully'));
    }

    public function resetForm(): void
    {
        $this->submitted = false;
    }

    public function render()
    {
        return view('livewire.frontend.contact-form');
    }
}
