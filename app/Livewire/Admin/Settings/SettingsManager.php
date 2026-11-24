<?php

namespace App\Livewire\Admin\Settings;

use App\Models\Setting;
use App\Services\SettingService;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.admin')]
#[Title('Site Settings')]
class SettingsManager extends Component
{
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
    }

    public function save(SettingService $settings): void
    {
        $this->authorize('update', Setting::class);

        $this->validate([
            'site_name_en' => ['required', 'string', 'max:191'],
            'site_name_ar' => ['required', 'string', 'max:191'],
            'whatsapp_number' => ['required', 'string', 'max:30'],
            'contact_email' => ['nullable', 'email'],
            'currency_code' => ['required', 'string', 'max:10'],
            'default_locale' => ['required', 'in:ar,en'],
            'instagram_url' => ['nullable', 'url'],
            'facebook_url' => ['nullable', 'url'],
            'tiktok_url' => ['nullable', 'url'],
        ]);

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
