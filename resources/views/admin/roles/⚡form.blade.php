<?php

use App\Actions\Roles\CreateRoleAction;
use App\Actions\Roles\UpdateRoleAction;
use App\Livewire\Forms\Admin\RoleForm;
use App\Models\Role;
use App\Traits\Livewire\InteractWithNotifications;
use Illuminate\Support\Collection;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Spatie\Permission\Models\Permission;

new #[Layout('layouts::admin-auth')] #[Title('Roles')] class extends Component
{
    use InteractWithNotifications;

    public ?Role $row = null;

    public RoleForm $form;

    /**
     * @return Collection<array-key, \Illuminate\Database\Eloquent\Collection<int, Permission>>
     */
    #[Computed]
    public function permissions(): Collection
    {
        return Permission::where('guard_name', 'admin')
            ->get()
            ->groupBy(function ($permission) {
                $permissionName = explode(' ', (string) $permission->name);
                if (count($permissionName) > 1) {
                    return $permissionName[1];
                }

                return 'general';
            });
    }

    public function mount(): void
    {
        $this->form->fill([
            'id' => $this->row?->id,
            'name' => $this->row?->name,
            'permissions' => $this->row?->permissions->pluck('id')->toArray() ?? [],
        ]);
    }

    public function save(): void
    {
        $this->authorize($this->row ? 'update roles' : 'create roles');
        $this->form->validate();

        try {
            $result = $this->row ?
                app()->make(UpdateRoleAction::class)->handle($this->row, $this->form->toDto()) :
                app()->make(CreateRoleAction::class)->handle($this->form->toDto());
            if ($result->errors) {
                $this->alertError($result->errors[0]);
                return;
            }
            $this->redirectWithSuccess(route('admin.roles.index'), __('messages.saved_successfully'));
        } catch (Throwable $e) {
            report($e);
            $this->alertError(trans('messages.something_went_wrong'));
        }
    }
};
?>

<div class="" x-data="form">
    <x-slot:pageTitle>{{ __('dashboard.roles') }}</x-slot:pageTitle>
    <x-slot:breadcrumb>
        <x-breadcrumb :items="[
            ['label' => __('dashboard.home'), 'href' => route('admin.dashboard')],
            ['label' => __('dashboard.roles'), 'href' => route('admin.roles.index')],
            $this->row ? __('dashboard.edit') : __('dashboard.new'),
        ]" />
    </x-slot:breadcrumb>
    <form wire:submit="save">
        <div class="mb-5">
            <input type="text" class="form-control" id="name" wire:model="form.name"
                placeholder="@lang('dashboard.name')">
            @error('form.name')
                <span class="text-danger">{{ $message }}</span>
            @enderror
        </div>
        <div class="mb-3">
            @island(defer: true)
                @placeholder
                    @foreach (range(1, 3) as $i)
                        <div class="card card-flush mb-5">
                            <div class="card-header align-items-center">
                                <h3 class="card-title palcholder-glow">
                                    @lang('dashboard.permission_for') &nbsp;
                                    <span class="text-primary" style="width: 100px;">
                                        <span class="placeholder w-100 h-20px rounded-1 d-inline-block"></span>
                                    </span>
                                </h3>
                                <div class="palcholder-glow" style="width: 100px;">
                                    <span class="placeholder w-100 h-20px rounded-1 d-inline-block"></span>
                                </div>
                            </div>
                            <div class="card-body">
                                <div class="row g-5">
                                    @foreach (range(1, 2) as $permission)
                                        <div class="col-lg-6">
                                            <div
                                                class="border rounded p-4 d-flex align-items-center justify-content-between gap-5">
                                                <div class="d-flex align-items-center">
                                                    <div class="symbol symbol-45px me-4">
                                                        <div class="symbol-label bg-light-primary">
                                                            <i class="ki-duotone ki-lock-3 fs-2 text-primary">
                                                                <span class="path1"></span>
                                                                <span class="path2"></span>
                                                                <span class="path3"></span>
                                                            </i>
                                                        </div>
                                                    </div>
                                                    <div class="d-flex flex-column">
                                                        <span class="fw-bold fs-6 text-gray-800 placeholder-glow w-100">
                                                            <span
                                                                class="placeholder w-100 h-20px rounded-1 d-inline-block"></span>
                                                        </span>
                                                        <span class="text-muted fs-7 placeholder-glow w-100">
                                                            <span
                                                                class="placeholder w-100 h-20px rounded-1 d-inline-block"></span>
                                                        </span>
                                                    </div>
                                                </div>
                                                <div
                                                    class="form-check form-switch form-check-custom form-check-solid placeholder-glow w-100">
                                                    <span class="placeholder w-100 h-20px rounded-1 d-inline-block"></span>
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    @endforeach
                @endplaceholder

                @foreach ($this->permissions as $group => $permissions)

                    <div class="mb-5">
                        <div class="card card-flush">
                            <div class="card-header align-items-center">
                                <h3 class="card-title">
                                    @lang('dashboard.permission_for') &nbsp;
                                    <span class="text-primary">
                                        @if($group === 'settings')
                                            @lang("dashboard.$group.title")
                                        @else
                                            @lang("dashboard.$group")
                                        @endif
                                    </span>
                                </h3>
                                <div>
                                    <div class="form-check form-switch form-check-custom form-check-solid">
                                        <input :checked="hasAll(@json($permissions->pluck('id')))" class="form-check-input"
                                            type="checkbox" @change="toggleAll(@json($permissions->pluck('id')))" />
                                    </div>
                                </div>
                            </div>
                            <div class="card-body">
                                <div class="row g-5">
                                    @foreach ($permissions as $permission)
                                        <div class="col-lg-6">
                                            <div
                                                class="border rounded p-4 d-flex align-items-center justify-content-between">
                                                <div class="d-flex align-items-center">
                                                    <div class="symbol symbol-45px me-4">
                                                        <div class="symbol-label bg-light-primary">
                                                            <i class="ki-duotone ki-lock-3 fs-2 text-primary">
                                                                <span class="path1"></span>
                                                                <span class="path2"></span>
                                                                <span class="path3"></span>
                                                            </i>
                                                        </div>
                                                    </div>
                                                    <div class="d-flex flex-column">
                                                        <span class="fw-bold fs-6 text-gray-800">
                                                            @lang("permissions.$permission->name")
                                                        </span>
                                                        <span class="text-muted fs-7">
                                                            <!-- Add permission description if available -->
                                                        </span>
                                                    </div>
                                                </div>
                                                <div class="form-check form-switch form-check-custom form-check-solid">
                                                    <input :checked="hasPermission({{ $permission->id }})"
                                                        class="form-check-input" type="checkbox"
                                                        @change="togglePermission({{ $permission->id }})" />
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            @endisland
        </div>
        <div class="card">
            <div class="card-footer d-flex justify-content-end gap-5">
                <a wire:navigate href="{{ route('admin.roles.index') }}" class="btn btn-secondary">@lang('dashboard.cancel')</a>
                <x-livewire-submit-btn/>
            </div>
        </div>
    </form>
</div>
@script
    <script>
        Alpine.data('form', () => ({
            permissions: $wire.entangle('form.permissions'),
            init() {},
            togglePermission(permission) {
                if (this.hasPermission(permission)) {
                    this.permissions = this.permissions.filter(p => p !== permission);
                } else {
                    this.permissions.push(permission);
                }
            },
            hasPermission(permission) {
                return this.permissions.includes(permission);
            },
            hasAll(permissions) {
                return permissions.every(permission => this.permissions.includes(permission));
            },
            toggleAll(permissions) {
                if (this.hasAll(permissions)) {
                    this.permissions = this.permissions.filter(p => !permissions.includes(p));
                } else {
                    this.permissions = [...this.permissions, ...permissions];
                }
            },
            save() {
                $wire.save();
            }
        }));
    </script>
@endscript
