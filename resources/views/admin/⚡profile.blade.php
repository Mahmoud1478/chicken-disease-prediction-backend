<?php

use Livewire\Attributes\Layout;
use Livewire\Attributes\Validate;
use Livewire\Component;
use Livewire\WithFileUploads;
use App\Traits\Livewire\InteractWithNotifications;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;
use App\Models\Admin;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;

new #[Layout('layouts.admin-auth')]
class extends Component {
    use WithFileUploads, InteractWithNotifications;

    #[Validate(['required', 'string', 'max:255'])]
    public ?string $name = null;
    #[Validate]
    public ?string $email = null;
    #[Validate(['required', 'string', 'max:20'])]
    public ?string $phone = null;
    public ?string $image = null;
    #[Validate(['nullable', 'image', 'max:2048'])]
    public ?TemporaryUploadedFile $new_image = null;

    #[Validate(['required', 'current_password:admin'])]
    public ?string $current_password = null;
    #[Validate]
    public ?string $password = null;
    public ?string $password_confirmation = null;

    /**
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        return [
            'email' => ['required', 'string', 'email', 'max:255', 'unique:admins,email,'.auth('admin')->id()],
            'password' => ['required', 'confirmed', Password::defaults()],
        ];
    }

    public function mount(): void
    {
        /**
         * @var Admin $admin
         */
        $admin = auth('admin')->user();
        $this->name = $admin->name;
        $this->email = $admin->email;
        $this->phone = $admin->phone;
        $this->image = $admin->image_url;
    }

    public function updateProfile(): void
    {
        /**
         * @var Admin $admin
         */
        $admin = auth('admin')->user();

        $this->validateOnly('name');
        $this->validateOnly('email');
        $this->validateOnly('phone');
        $this->validateOnly('new_image');

        if (! is_string($this->name) || ! is_string($this->email) || ! is_string($this->phone)) {
            return;
        }

        $admin->name = $this->name;
        $admin->email = $this->email;
        $admin->phone = $this->phone;

        if ($this->new_image) {
            $admin->deleteImage();
            $path = $this->new_image->store('avatars', 'public');
            if (is_string($path)) {
                $admin->image = $path;
            }
        }

        $admin->save();

        $this->alertSuccess(__('dashboard.profile_updated'));
        $this->image = $admin->image_url;
        $this->new_image = null;
    }

    public function updatePassword(): void
    {
        $this->validateOnly('current_password');
        $this->validateOnly('password');

        if (! is_string($this->password)) {
            return;
        }

        /**
         * @var Admin $admin
         */
        $admin = auth('admin')->user();
        $admin->password = $this->password;
        $admin->save();

        $this->reset(['current_password', 'password', 'password_confirmation']);
        $this->alertSuccess(__('dashboard.password_updated'));
    }
};
?>
<div>
    <x-slot:pageTitle>{{ __('dashboard.profile') }}</x-slot:pageTitle>
    <x-slot:breadcrumb>
        <x-breadcrumb :items="[
            ['label' => __('dashboard.home'), 'href' => route('admin.dashboard')],
            __('dashboard.profile'),
        ]" />
    </x-slot:breadcrumb>

    <div class="card mb-5 mb-xl-10">
        <div class="card-header border-0 cursor-pointer" role="button">
            <div class="card-title m-0">
                <h3 class="fw-bold m-0">@lang('dashboard.profile_details')</h3>
            </div>
        </div>
        <form wire:submit="updateProfile">
            <div class="card-body border-top p-9">
                <div class="row mb-6">
                    <label class="col-lg-4 col-form-label fw-semibold fs-6">@lang('dashboard.avatar')</label>
                    <div class="col-lg-8">
                        <div class="image-input image-input-outline" data-kt-image-input="true" style="background-image: url('{{ asset('assets/media/svg/avatars/blank.svg') }}')">
                            <div class="image-input-wrapper w-125px h-125px" style="background-image: url('{{ $new_image ? $new_image->temporaryUrl() : $image }}')"></div>
                            <label class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow" data-kt-image-input-action="change" data-bs-toggle="tooltip" title="@lang('dashboard.change_avatar')">
                                <i class="ki-duotone ki-pencil fs-7"><span class="path1"></span><span class="path2"></span></i>
                                <input type="file" wire:model="new_image" accept=".png, .jpg, .jpeg" />
                                <input type="hidden" name="avatar_remove" />
                            </label>
                        </div>
                        <div class="form-text">Allowed file types: png, jpg, jpeg.</div>
                        @error('new_image') <div class="text-danger mt-2">{{ $message }}</div> @enderror
                    </div>
                </div>
                <div class="row mb-6">
                    <label class="col-lg-4 col-form-label required fw-semibold fs-6">@lang('dashboard.full_name')</label>
                    <div class="col-lg-8 fv-row">
                        <input type="text" wire:model="name" class="form-control form-control-lg form-control-solid" placeholder="@lang('dashboard.full_name')" />
                        @error('name') <div class="text-danger mt-2">{{ $message }}</div> @enderror
                    </div>
                </div>
                <div class="row mb-6">
                    <label class="col-lg-4 col-form-label required fw-semibold fs-6">@lang('dashboard.email')</label>
                    <div class="col-lg-8 fv-row">
                        <input type="email" wire:model="email" class="form-control form-control-lg form-control-solid" placeholder="@lang('dashboard.email')" />
                        @error('email') <div class="text-danger mt-2">{{ $message }}</div> @enderror
                    </div>
                </div>
                <div class="row mb-6">
                    <label class="col-lg-4 col-form-label required fw-semibold fs-6">@lang('dashboard.phone')</label>
                    <div class="col-lg-8 fv-row">
                        <input type="tel" wire:model="phone" class="form-control form-control-lg form-control-solid" placeholder="@lang('dashboard.phone')" />
                        @error('phone') <div class="text-danger mt-2">{{ $message }}</div> @enderror
                    </div>
                </div>
            </div>
            <div class="card-footer d-flex justify-content-end py-6 px-9">
                <x-livewire-submit-btn />
            </div>
        </form>
    </div>

    <div class="card mb-5 mb-xl-10">
        <div class="card-header border-0 cursor-pointer" role="button">
            <div class="card-title m-0">
                <h3 class="fw-bold m-0">@lang('dashboard.change_password')</h3>
            </div>
        </div>
        <form wire:submit="updatePassword">
            <div class="card-body border-top p-9">
                <div class="row mb-6">
                    <label class="col-lg-4 col-form-label required fw-semibold fs-6">@lang('dashboard.current_password')</label>
                    <div class="col-lg-8 fv-row">
                        <input type="password" wire:model="current_password" class="form-control form-control-lg form-control-solid" placeholder="@lang('dashboard.current_password')" />
                        @error('current_password') <div class="text-danger mt-2">{{ $message }}</div> @enderror
                    </div>
                </div>
                <div class="row mb-6">
                    <label class="col-lg-4 col-form-label required fw-semibold fs-6">@lang('dashboard.new_password')</label>
                    <div class="col-lg-8 fv-row">
                        <input type="password" wire:model="password" class="form-control form-control-lg form-control-solid" placeholder="@lang('dashboard.new_password')" />
                        @error('password') <div class="text-danger mt-2">{{ $message }}</div> @enderror
                    </div>
                </div>
                <div class="row mb-6">
                    <label class="col-lg-4 col-form-label required fw-semibold fs-6">@lang('dashboard.confirm_password')</label>
                    <div class="col-lg-8 fv-row">
                        <input type="password" wire:model="password_confirmation" class="form-control form-control-lg form-control-solid" placeholder="@lang('dashboard.confirm_password')" />
                        @error('password_confirmation') <div class="text-danger mt-2">{{ $message }}</div> @enderror
                    </div>
                </div>
            </div>
            <div class="card-footer d-flex justify-content-end py-6 px-9">
                <x-livewire-submit-btn />
            </div>
        </form>
    </div>
</div>
