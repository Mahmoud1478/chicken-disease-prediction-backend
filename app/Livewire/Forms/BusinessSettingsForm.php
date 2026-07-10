<?php

declare(strict_types=1);

namespace App\Livewire\Forms;

use App\Models\Setting;
use Livewire\Attributes\Validate;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;
use Livewire\Form;

class BusinessSettingsForm extends Form
{
    #[Validate('required|string|max:255')]
    public string $business_name = '';

    #[Validate('nullable|image|max:1024')]
    public ?TemporaryUploadedFile $logo = null;

    public ?string $existing_logo = null;

    #[Validate('nullable|image|max:1024')]
    public ?TemporaryUploadedFile $icon = null;

    public ?string $existing_icon = null;

    #[Validate('required|string|max:255')]
    public string $phone = '';

    #[Validate('required|email|max:255')]
    public string $email_address = '';

    #[Validate('nullable|string')]
    public ?string $default_location = '';

    #[Validate('required|timezone')]
    public string $timezone = 'UTC';

    public function setSettings(): void
    {

        foreach ($this->all() as $setting) {
            $this->{$setting} = settings()->get($setting);
        }
    }

    public function update(): void
    {
        $this->validate();

        Setting::setValue('business_name', $this->business_name);

        if ($this->logo instanceof TemporaryUploadedFile) {
            $logoPath = $this->logo->store('settings', 'public');
            Setting::setValue('logo', $logoPath);
        }

        if ($this->icon instanceof TemporaryUploadedFile) {
            $iconPath = $this->icon->store('settings', 'public');
            Setting::setValue('icon', $iconPath);
        }

        Setting::setValue('phone', $this->phone);
        Setting::setValue('email_address', $this->email_address);
        Setting::setValue('default_location', $this->default_location);

        Setting::setValue('timezone', $this->timezone);
    }
}
