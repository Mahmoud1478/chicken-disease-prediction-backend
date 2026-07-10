<?php
use App\Actions\Users\CreateUserAction;
use App\Actions\Users\UpdateUserAction;
use App\Livewire\Forms\Admin\UserForm;
use App\Models\User;
use App\Traits\Livewire\InteractWithNotifications;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

new #[Layout('layouts::admin-auth')]
#[Title('Users')]
class extends Component {
    use InteractWithNotifications;

    public ?User $row = null;

    public UserForm $form;

    public function mount(): void
    {
        if ($this->row) {
            $this->form->fill([
                'id' => $this->row->id,
                'name' => $this->row->name,
                'email' => $this->row->email,
                'phone' => $this->row->phone,
                'status' => $this->row->status,
                'language' => $this->row->language,
                'timezone' => $this->row->timezone,
            ]);
        }
    }

    public function save(): void
    {
        $this->authorize($this->row ? 'update users' : 'create users');
        $this->form->validate();

        try {
            $dto = $this->form->toDto();

            if ($this->row) {
                $result = app(UpdateUserAction::class)->handle($this->row, $dto);
            } else {
                $result = app(CreateUserAction::class)->handle($dto);
            }

            if (!empty($result->errors)) {
                $this->notifyError($result->errors[0]);

                return;
            }
            $this->redirectWithSuccess(route('admin.users.index'), __('messages.saved_successfully'));
        } catch (\Throwable $e) {
            report($e);
            $this->notifyError(__('messages.something_went_wrong'));
        }
    }
};
?>
<div class="card" x-data="form">
    <x-slot:pageTitle>{{ __('dashboard.users') }}</x-slot:pageTitle>
    <x-slot:breadcrumb>
        <x-breadcrumb :items="[
            ['label' => __('dashboard.home'), 'href' => route('admin.dashboard')],
            ['label' => __('dashboard.users'), 'href' => route('admin.users.index')],
            $this->row ? __('dashboard.edit') : __('dashboard.new'),
        ]" />
    </x-slot:breadcrumb>
    <form wire:submit="save">
        <div class="card-header">
            <h3 class="card-title">{{ $this->row ? __('dashboard.edit') : __('dashboard.new') }} @lang('dashboard.users')</h3>
        </div>
        <div class="card-body">

            <div class="row mb-6">
                <label class="col-lg-4 col-form-label required fw-semibold fs-6">
                    @lang('dashboard.name')
                </label>
                <div class="col-lg-8">
                    <input class="form-control form-control-solid" type="text"
                           wire:model="form.name"
                           placeholder="@lang('dashboard.name')"/>
                    @error('form.name')
                    <div class="fv-plugins-message-container">
                        <div class="fv-help-block">
                            <span role="alert">{{ $message }}</span>
                        </div>
                    </div>
                    @enderror
                </div>
            </div>

            <div class="row mb-6">
                <label class="col-lg-4 col-form-label required fw-semibold fs-6">
                    @lang('dashboard.email')
                </label>
                <div class="col-lg-8">
                    <input class="form-control form-control-solid" type="email"
                           wire:model="form.email"
                           placeholder="@lang('dashboard.email')"/>
                    @error('form.email')
                    <div class="fv-plugins-message-container">
                        <div class="fv-help-block">
                            <span role="alert">{{ $message }}</span>
                        </div>
                    </div>
                    @enderror
                </div>
            </div>

            <div class="row mb-6">
                <label class="col-lg-4 col-form-label fw-semibold fs-6">
                    @lang('dashboard.phone')
                </label>
                <div class="col-lg-8">
                    <input class="form-control form-control-solid" type="text"
                           wire:model="form.phone"
                           placeholder="@lang('dashboard.phone')"/>
                    @error('form.phone')
                    <div class="fv-plugins-message-container">
                        <div class="fv-help-block">
                            <span role="alert">{{ $message }}</span>
                        </div>
                    </div>
                    @enderror
                </div>
            </div>

            <div class="row mb-6">
                <label class="col-lg-4 col-form-label {{ $this->row ? '' : 'required' }} fw-semibold fs-6">
                    @lang('dashboard.password')
                </label>
                <div class="col-lg-8">
                    <input class="form-control form-control-solid" type="password"
                           wire:model="form.password"
                           placeholder="{{ $this->row ? __('dashboard.leave_blank_to_keep') : __('dashboard.password') }}"/>
                    @error('form.password')
                    <div class="fv-plugins-message-container">
                        <div class="fv-help-block">
                            <span role="alert">{{ $message }}</span>
                        </div>
                    </div>
                    @enderror
                </div>
            </div>

            <div class="row mb-6">
                <label class="col-lg-4 col-form-label required fw-semibold fs-6">
                    @lang('dashboard.language')
                </label>
                <div class="col-lg-8">
                    <select class="form-select form-select-solid" wire:model="form.language">
                        <option value="en">English</option>
                        <option value="ar">Arabic</option>
                    </select>
                    @error('form.language')
                    <div class="fv-plugins-message-container">
                        <div class="fv-help-block">
                            <span role="alert">{{ $message }}</span>
                        </div>
                    </div>
                    @enderror
                </div>
            </div>

            <div class="row mb-6">
                <label class="col-lg-4 col-form-label required fw-semibold fs-6">
                    @lang('dashboard.timezone')
                </label>
                <div class="col-lg-8">
                    <x-timezone-select wire:model="form.timezone"/>
                    @error('form.timezone')
                    <div class="fv-plugins-message-container">
                        <div class="fv-help-block">
                            <span role="alert">{{ $message }}</span>
                        </div>
                    </div>
                    @enderror
                </div>
            </div>

            <div class="row mb-6">
                <label class="col-lg-4 col-form-label fw-semibold fs-6">
                    @lang('dashboard.status')
                </label>
                <div class="col-lg-8">
                    <div class="form-check form-switch form-check-custom form-check-solid">
                        <input class="form-check-input" type="checkbox" wire:model="form.status"
                               value="{{ \App\Enums\AdminStatusEnum::ACTIVE->value }}"
                               {{ $form->status === \App\Enums\AdminStatusEnum::ACTIVE ? 'checked' : '' }}
                               x-on:change="$wire.set('form.status', $event.target.checked ? '{{ \App\Enums\AdminStatusEnum::ACTIVE->value }}' : '{{ \App\Enums\AdminStatusEnum::INACTIVE->value }}')"/>
                    </div>
                    @error('form.status')
                    <div class="fv-plugins-message-container">
                        <div class="fv-help-block">
                            <span role="alert">{{ $message }}</span>
                        </div>
                    </div>
                    @enderror
                </div>
            </div>

            <div class="card-footer d-flex justify-content-end gap-5">
                <a wire:navigate href="{{ route('admin.users.index') }}"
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
