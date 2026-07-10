<?php

use App\Models\Setting;
use App\Traits\Livewire\InteractWithNotifications;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;
use Livewire\WithFileUploads;

new #[Layout('layouts.admin-auth')]
#[Title('Settings')]
class extends Component
{
    use InteractWithNotifications, WithFileUploads;

    public string $tab;

    /** @var array<string, string|null> */
    public array $form = [];

    /** @var array<string, TemporaryUploadedFile|null> */
    public array $uploads = []; // Store temporary file uploads

    public function mount(): void
    {
        $this->tab = request()->query('tab', $this->tab);
        $fields = Setting::fieldsForTab($this->tab);

        if ($fields === []) {
            $this->tab = 'general';
            $fields = Setting::fieldsForTab('general');
        }

        $allSettings = Setting::collectWithKeys()->all();

        foreach ($fields as $key => $field) {
            $this->form[$key] = ($allSettings[$key] ?? $field['default'] ?? null) ?: null;
        }
    }

    public function save(): void
    {
        $fields = Setting::fieldsForTab($this->tab);
        if ($fields === []) {
            return;
        }

        $rules = [];

        foreach ($fields as $key => $field) {
            if ($field['type'] === 'file') {
                if (isset($this->uploads[$key])) {
                    $rules["uploads.{$key}"] = $field['rules'] ?? 'nullable|file';
                }
            } else {
                $rules["form.{$key}"] = $field['rules'] ?? 'nullable|string';
            }
        }

        if ($rules !== []) {
            $this->validate($rules);
        }

        foreach ($fields as $key => $field) {
            if ($field['type'] === 'file') {
                if (isset($this->uploads[$key])) {
                    $path = $this->uploads[$key]->store('settings', 'public');
                    Setting::setValue($key, $path);
                } elseif (! array_key_exists($key, $this->form) || $this->form[$key] === null) {
                    Setting::setValue($key, null);
                }
            } else {
                Setting::setValue($key, $this->form[$key] ?? null);
            }
        }

        cache()->forget('settings');

        $this->alertSuccess(__('dashboard.settings_updated'));
    }

    public function removeFile(string $key): void
    {
        $this->uploads[$key] = null;
        $this->form[$key] = null;
    }
};
?>
<div>
    <x-slot:pageTitle>{{ __('dashboard.settings.title') }}</x-slot:pageTitle>
    <x-slot:breadcrumb>
        <x-breadcrumb :items="[
            ['label' => __('dashboard.home'), 'href' => route('admin.dashboard')],
            __('dashboard.settings.title'),
        ]"/>
    </x-slot:breadcrumb>

    <div class="card">
        <form wire:submit="save">
            <div class="card-header">
                <h3 class="card-title">@lang('dashboard.settings.title')</h3>
            </div>
            <div class="card-body">
                @php
                    $fields = Setting::fieldsForTab($tab) ?: Setting::fieldsForTab('general');
                    $inputTypes = ['text', 'email', 'time', 'number', 'tel', 'url', 'date', 'datetime-local', 'password'];
                @endphp

                @foreach($fields as $fieldName => $fieldData)
                    @php
                        $type = $fieldData['type'] ?? 'text';
                        $props = $fieldData['props'] ?? [];
                        $rules = $fieldData['rules'] ?? '';
                        $isRequired = str_contains($rules, 'required');
                    @endphp
                    <div class="row mb-6">
                        <label class="col-lg-4 col-form-label fw-semibold fs-6 {{ $isRequired ? 'required' : '' }}">
                            @lang("dashboard.{$fieldName}")
                        </label>
                        <div class="col-lg-8 fv-row">
                            @if(in_array($type, $inputTypes, true))

                                <input wire:model="form.{{ $fieldName }}"
                                       type="{{ $type }}"
                                       class="form-control form-control-solid"
                                       placeholder="@lang("dashboard.{$fieldName}")"
                                @foreach($props as $key => $val)
                                    {!! $key !!}="{!! $val !!}"
                                @endforeach
                                />
                            @elseif($type === 'component')
                                @php
                                    $componentName = preg_replace('/^x-/', '', $fieldData['name'] ?? '');
                                    $componentAttrs = new \Illuminate\View\ComponentAttributeBag(
                                        array_merge(['wire:model' => "form.{$fieldName}"], $props)
                                    );
                                @endphp
                                <x-dynamic-component :component="$componentName" :attributes="$componentAttrs"/>
                            @elseif($type === 'livewire')
                                @php
                                    $livewireParams = array_merge(['wire:model' => "form.{$fieldName}"], $props);
                                @endphp
                                @livewire($fieldData['name'] ?? '', $livewireParams, "setting-{$tab}-{$fieldName}")
                            @elseif($type === 'file')
                                <div class="image-input image-input-outline" data-kt-image-input="true"
                                     style="background-image: url('{{ asset('assets/media/svg/avatars/blank.svg') }}')">
                                    <div class="image-input-wrapper w-125px h-125px"
                                         style="background-image: url('{{ isset($uploads[$fieldName]) && $uploads[$fieldName] ? $uploads[$fieldName]->temporaryUrl() : (isset($form[$fieldName]) && $form[$fieldName] ? asset('storage/'.$form[$fieldName]) : asset('assets/media/svg/avatars/blank.svg')) }}')">
                                    </div>
                                    <label
                                        class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow"
                                        data-kt-image-input-action="change" data-bs-toggle="tooltip"
                                        title="@lang('dashboard.change')">
                                        <i class="ki-duotone ki-pencil fs-7"><span class="path1"></span><span
                                                class="path2"></span></i>
                                        <input type="file" wire:model="uploads.{{ $fieldName }}"
                                        @foreach($props as $key => $val)
                                            {!! $key !!}="{!! $val !!}"
                                        @endforeach
                                        />
                                        <input type="hidden" name="avatar_remove"/>
                                    </label>
                                    <span
                                        class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow"
                                        data-kt-image-input-action="cancel" data-bs-toggle="tooltip" title="Cancel"
                                        wire:click="$set('uploads.{{ $fieldName }}', null)">
                                        <i class="ki-duotone ki-cross fs-2"><span class="path1"></span><span
                                                class="path2"></span></i>
                                    </span>
                                    <span
                                        class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow"
                                        data-kt-image-input-action="remove" data-bs-toggle="tooltip" title="Remove"
                                        wire:click="removeFile('{{ $fieldName }}')">
                                        <i class="ki-duotone ki-cross fs-2"><span class="path1"></span><span
                                                class="path2"></span></i>
                                    </span>
                                </div>
                                <div class="form-text">Allowed file types: png, jpg, jpeg.</div>
                            @endif

                            @error("form.{$fieldName}")
                            <div class="fv-plugins-message-container">
                                <div class="fv-help-block"><span role="alert" class="text-danger">{{ $message }}</span>
                                </div>
                            </div>
                            @enderror
                            @error("uploads.{$fieldName}")
                            <div class="fv-plugins-message-container">
                                <div class="fv-help-block"><span role="alert" class="text-danger">{{ $message }}</span>
                                </div>
                            </div>
                            @enderror
                        </div>
                    </div>
                @endforeach
            </div>
            <div class="card-footer d-flex justify-content-end gap-5">
                <a wire:navigate href="{{ route('admin.dashboard') }}"
                   class="btn btn-secondary">@lang('dashboard.cancel')</a>
                <x-livewire-submit-btn/>
            </div>
        </form>
    </div>
</div>
