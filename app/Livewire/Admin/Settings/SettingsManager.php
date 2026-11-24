<?php

namespace App\Livewire\Admin\Settings;

use App\Models\Setting;
use App\Services\SettingService;
use Illuminate\Validation\ValidationException;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithFileUploads;

#[Layout('layouts.admin')]
#[Title('Site Settings')]
class SettingsManager extends Component
{
    use WithFileUploads;

    public string $site_name_ar = '';
    public string $site_name_en = '';
    public string $site_tagline_ar = '';
    public string $site_tagline_en = '';
    public string $whatsapp_number = '';
    public string $contact_phone = '';
    public string $contact_email = '';
    public string $address_ar = '';
    public string $address_en = '';
    public string $currency_code = 'EGP';
    public string $default_locale = 'ar';
    public string $instagram_url = '';
    public string $facebook_url = '';
    public string $tiktok_url = '';

    // Brand Logo Management
    public $logo_file = null;
    public ?string $current_logo = null;
    public ?string $current_logo_url = null;
    public bool $remove_logo = false;
    public string $logo_source = 'local'; // 'local' or 'external'
    public string $logo_url = '';

    public string $activeTab = 'general';

    public function mount(SettingService $settings): void
    {
        $this->site_name_ar = (string) $settings->get('site_name', '', 'ar');
        $this->site_name_en = (string) $settings->get('site_name', '', 'en');
        $this->site_tagline_ar = (string) $settings->get('site_tagline', '', 'ar');
        $this->site_tagline_en = (string) $settings->get('site_tagline', '', 'en');
        $this->whatsapp_number = (string) $settings->get('whatsapp_number', '');
        $this->contact_phone = (string) $settings->get('contact_phone', '');
        $this->contact_email = (string) $settings->get('contact_email', '');
        $this->address_ar = (string) $settings->get('address', '', 'ar');
        $this->address_en = (string) $settings->get('address', '', 'en');
        $this->currency_code = (string) $settings->get('currency_code', 'EGP');
        $this->default_locale = (string) $settings->get('default_locale', config('app.locale', 'ar'));
        $this->instagram_url = (string) $settings->get('instagram_url', '');
        $this->facebook_url = (string) $settings->get('facebook_url', '');
        $this->tiktok_url = (string) $settings->get('tiktok_url', '');

        // Load current brand logo
        $this->current_logo = (string) $settings->get('site_logo', '');
        $this->current_logo_url = $settings->getLogoUrl();
        if (preg_match('/^(https?:)?\/\//i', $this->current_logo)) {
            $this->logo_source = 'external';
            $this->logo_url = $this->current_logo;
        } else {
            $this->logo_source = 'local';
            $this->logo_url = '';
        }
    }

    public function removeLogo(): void
    {
        $this->remove_logo = true;
        $this->logo_file = null;
    }

    public function cancelRemoveLogo(): void
    {
        $this->remove_logo = false;
    }

    public function clearSelectedLogo(): void
    {
        $this->logo_file = null;
    }

    public function save(SettingService $settings): void
    {
        $this->authorize('update', Setting::class);

        $rules = [
            'site_name_en' => ['required', 'string', 'max:191'],
            'site_name_ar' => ['required', 'string', 'max:191'],
            'whatsapp_number' => ['required', 'string', 'max:30'],
            'contact_email' => ['nullable', 'email'],
            'currency_code' => ['required', 'string', 'max:10'],
            'default_locale' => ['required', 'in:ar,en'],
            'instagram_url' => ['nullable', 'url'],
            'facebook_url' => ['nullable', 'url'],
            'tiktok_url' => ['nullable', 'url'],
        ];

        if ($this->logo_file) {
            $rules['logo_file'] = ['nullable', 'file', 'mimes:png,jpg,jpeg,webp,svg', 'max:2048'];
        }

        if ($this->logo_source === 'external' && !empty($this->logo_url)) {
            $rules['logo_url'] = ['nullable', 'url'];
        }

        $this->validate($rules);

        // Security check for uploaded SVG file
        if ($this->logo_file && strtolower($this->logo_file->getClientOriginalExtension()) === 'svg') {
            $content = file_get_contents($this->logo_file->getRealPath());
            if ($content !== false && (stripos($content, '<script') !== false || stripos($content, 'javascript:') !== false || stripos($content, 'onload=') !== false)) {
                throw ValidationException::withMessages([
                    'logo_file' => __('The uploaded SVG file contains disallowed active script content.'),
                ]);
            }
        }

        // Handle Brand Logo changes
        if ($this->remove_logo) {
            if ($this->current_logo) {
                $settings->deletePhysicalLogo($this->current_logo);
            }
            $settings->set('site_logo', '', 'branding', 'string');
            $this->current_logo = null;
            $this->current_logo_url = null;
            $this->remove_logo = false;
            $this->logo_file = null;
            $this->logo_url = '';
        } elseif ($this->logo_file) {
            $newPath = $this->logo_file->store('logos', 'public');
            if ($this->current_logo && $this->current_logo !== $newPath) {
                $settings->deletePhysicalLogo($this->current_logo);
            }
            $settings->set('site_logo', $newPath, 'branding', 'string');
            $this->current_logo = $newPath;
            $this->current_logo_url = $settings->getLogoUrl();
            $this->logo_file = null;
        } elseif ($this->logo_source === 'external' && !empty($this->logo_url)) {
            $trimmedUrl = trim($this->logo_url);
            if ($this->current_logo && $this->current_logo !== $trimmedUrl) {
                $settings->deletePhysicalLogo($this->current_logo);
            }
            $settings->set('site_logo', $trimmedUrl, 'branding', 'string');
            $this->current_logo = $trimmedUrl;
            $this->current_logo_url = $trimmedUrl;
        }

        $settings->set('site_name', ['ar' => $this->site_name_ar, 'en' => $this->site_name_en], 'general', 'json');
        $settings->set('site_tagline', ['ar' => $this->site_tagline_ar, 'en' => $this->site_tagline_en], 'general', 'json');
        $settings->set('whatsapp_number', $this->whatsapp_number, 'contact', 'string');
        $settings->set('contact_phone', $this->contact_phone, 'contact', 'string');
        $settings->set('contact_email', $this->contact_email, 'contact', 'string');
        $settings->set('address', ['ar' => $this->address_ar, 'en' => $this->address_en], 'contact', 'json');
        $settings->set('currency_code', strtoupper($this->currency_code), 'general', 'string');
        $settings->set('default_locale', strtolower($this->default_locale), 'general', 'string');
        $settings->set('instagram_url', $this->instagram_url, 'social', 'string');
        $settings->set('facebook_url', $this->facebook_url, 'social', 'string');
        $settings->set('tiktok_url', $this->tiktok_url, 'social', 'string');

        session()->flash('success', __('admin.settings_saved'));
    }

    public function render()
    {
        $this->authorize('viewAny', Setting::class);

        return view('livewire.admin.settings.settings-manager');
    }
}
