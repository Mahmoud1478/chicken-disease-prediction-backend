<?php

use App\Actions\Admins\CreateAdmin;
use App\Actions\Admins\UpdateAdmin;
use Livewire\Component;
use App\Models\Admin;
use App\Livewire\Forms\Admin\AdminForm;
use App\Traits\Livewire\InteractWithNotifications;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Attributes\Computed;
use Spatie\Permission\Models\Role;
use App\Enums\AdminStatusEnum;
use Illuminate\Support\Collection;
use Livewire\WithFileUploads;

new #[Layout('layouts::admin-auth')]
#[Title('Admins')]
class extends Component {
    use InteractWithNotifications, WithFileUploads;

    public ?Admin $row = null;

    public AdminForm $form;

    public function mount(): void
    {
        $this->form->fill([
            'id' => $this->row?->id,
            'name' => $this->row?->name,
            'email' => $this->row?->email,
            'phone' => $this->row?->phone,
            'status' => $this->row?->status?->value,
            'roles' => $this->row?->getRoleNames()->toArray() ?? [],
        ]);
    }

    public function save(): void
    {
        $this->authorize($this->row ? 'update admins' : 'create admins');
        $this->form->validate();
        try {
            $dto = $this->form->toDto();

            $result = $this->row instanceof Admin
                ? resolve(UpdateAdmin::class)->handle($this->row, $dto)
                : resolve(CreateAdmin::class)->handle($dto);

            if ($result->errors)
            {
                $this->alertError(array_values($result->errors)[0]);
                return;
            }

            $this->redirectWithSuccess(route('admin.admins.index'), __('messages.saved_successfully'));
        } catch (Throwable $e) {
            report($e);
            $this->alertError(trans('messages.something_went_wrong'));
        }


    }

    /**
     * @return Collection<array-key, mixed>
     */
    #[Computed]
    public function rolesOptions(): Collection
    {
        return Role::where('guard_name', 'admin')->pluck('name', 'id');
    }

    /**
     * @return array<int, AdminStatusEnum>
     */
    #[Computed]
    public function statusOptions(): array
    {
        return AdminStatusEnum::cases();
    }
};
?>
<div class="card" x-data="form">
    <x-slot:pageTitle>{{ __('dashboard.admins') }}</x-slot:pageTitle>
    <x-slot:breadcrumb>
        <x-breadcrumb :items="[
            ['label' => __('dashboard.home'), 'href' => route('admin.dashboard')],
            ['label' => __('dashboard.admins'), 'href' => route('admin.admins.index')],
            $this->row ? __('dashboard.edit') : __('dashboard.new'),
        ]"/>
    </x-slot:breadcrumb>
    <form wire:submit="save">
        <div class="card-header">
            <h3 class="card-title">{{ $this->row ? __('dashboard.edit') : __('dashboard.new') }} @lang('dashboard.admins')</h3>
        </div>
        <div class="card-body">
            <!-- Name -->
            <div class="row mb-6">
                <label class="col-lg-4 col-form-label required fw-semibold fs-6">
                    @lang('dashboard.name')
                </label>
                <div class="col-lg-8">
                    <input class="form-control form-control-solid" placeholder="@lang('dashboard.name')" type="text"
                           wire:model="form.name"/>
                    @error('form.name')
                    <div class="fv-plugins-message-container">
                        <div class="fv-help-block">
                            <span role="alert">{{ $message }}</span>
                        </div>
                    </div>
                    @enderror
                </div>
            </div>
            <!-- Email -->
            <div class="row mb-6">
                <label class="col-lg-4 col-form-label required fw-semibold fs-6">
                    @lang('dashboard.email')
                </label>
                <div class="col-lg-8">
                    <input class="form-control form-control-solid" placeholder="@lang('dashboard.email')" type="email"
                           wire:model="form.email"/>
                    @error('form.email')
                    <div class="fv-plugins-message-container">
                        <div class="fv-help-block">
                            <span role="alert">{{ $message }}</span>
                        </div>
                    </div>
                    @enderror
                </div>
            </div>
            <!-- Phone -->
            <div class="row mb-6">
                <label class="col-lg-4 col-form-label required fw-semibold fs-6">
                    @lang('dashboard.phone')
                </label>
                <div class="col-lg-8">
                    <input class="form-control form-control-solid" placeholder="@lang('dashboard.phone')" type="text"
                           wire:model="form.phone"/>
                    @error('form.phone')
                    <div class="fv-plugins-message-container">
                        <div class="fv-help-block">
                            <span role="alert">{{ $message }}</span>
                        </div>
                    </div>
                    @enderror
                </div>
            </div>
            <!-- Password -->
            <div class="row mb-6">
                <label
                    class="col-lg-4 col-form-label @if (!$this->row) required @endif fw-semibold fs-6">
                    @lang('dashboard.password')
                </label>
                <div class="col-lg-8">
                    <input class="form-control form-control-solid" placeholder="@lang('dashboard.password')"
                           type="password"
                           wire:model="form.password"/>
                    @error('form.password')
                    <div class="fv-plugins-message-container">
                        <div class="fv-help-block">
                            <span role="alert">{{ $message }}</span>
                        </div>
                    </div>
                    @enderror
                </div>
            </div>
            <!-- Image -->
            <div class="row mb-6">
                <label class="col-lg-4 col-form-label fw-semibold fs-6">@lang('dashboard.image')</label>
                <div class="col-lg-8">
                    @if ($form->image && !is_string($form->image))
                        <img src="{{ $form->image->temporaryUrl() }}" class="w-100px h-100px rounded-3 mb-2">
                    @elseif($this->row && $this->row->image)
                        <img src="{{ $this->row->image_url }}" class="w-100px h-100px rounded-3 mb-2">
                    @endif
                    <input type="file" class="form-control form-control-solid" wire:model="form.image">
                    @error('form.image')
                    <div class="fv-plugins-message-container">
                        <div class="fv-help-block">
                            <span role="alert">{{ $message }}</span>
                        </div>
                    </div>
                    @enderror
                </div>
            </div>
            <!-- Status -->
            <div class="row mb-6">
                <label class="col-lg-4 col-form-label required fw-semibold fs-6">@lang('dashboard.status')</label>
                <div class="col-lg-8">
                    <select class="form-select form-select-solid" wire:model="form.status">
                        <option value="">@lang('dashboard.select_status')</option>
                        @foreach ($this->statusOptions as $status)
                            <option value="{{ $status->value }}">{{ $status->name }}</option>
                        @endforeach
                    </select>
                    @error('form.status')
                    <div class="fv-plugins-message-container">
                        <div class="fv-help-block">
                            <span role="alert">{{ $message }}</span>
                        </div>
                    </div>
                    @enderror
                </div>
            </div>
            <!-- Roles -->
            <div class="row mb-6">
                <label class="col-lg-4 col-form-label required fw-semibold fs-6">@lang('dashboard.roles')</label>
                <div class="col-lg-8">
                    <select class="form-select form-select-solid" wire:model="form.roles.0">
                        <option value="">@lang('dashboard.select')</option>
                        @foreach ($this->rolesOptions as $id => $name)
                            <option
                                @selected(($this->form->roles[0] ?? null) == $name) value="{{ $name }}">{{ $name }}</option>
                        @endforeach
                    </select>
                    @error('form.roles.0')
                    <div class="fv-plugins-message-container">
                        <div class="fv-help-block">
                            <span role="alert">{{ $message }}</span>
                        </div>
                    </div>
                    @enderror
                </div>
            </div>
            <div class="card-footer d-flex justify-content-end gap-5">
                <a wire:navigate href="{{ route('admin.admins.index') }}"
                   class="btn btn-secondary">@lang('dashboard.cancel')</a>
                <x-livewire-submit-btn/>
            </div>
        </div>
    </form>
</div>
@script
<script>
    Alpine.data('form', () => ({
        init() {
        }
    }));
</script>
@endscript
