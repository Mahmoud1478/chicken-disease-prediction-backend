<?php

use App\Actions\Roles\DeleteRoleAction;
use App\Livewire\Table\TableComponent;
use App\Models\Role;
use Illuminate\Contracts\Database\Eloquent\Builder;
use Illuminate\Pagination\LengthAwarePaginator;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Spatie\Permission\Models\Permission;

new #[Layout('layouts::admin-auth')]
#[Title('Roles')]
class extends TableComponent
{
    /**
     * @return LengthAwarePaginator<int, Role>
     */
    #[Computed]
    public function rows(): LengthAwarePaginator
    {
        $this->authorize('view roles');

        return Role::query()
            ->withCount(['users', 'permissions'])
            ->where(function (Builder $q): void {
                $q->where('name', '!=', 'super-admin')
                    ->where('guard_name', 'admin');
            })
            ->when($this->search, fn ($q, $v) => $q->where('name', 'like', "%{$v}%"))
            ->paginate($this->perPage);
    }

    #[Computed]
    public function totalPermissions(): int
    {
        return Permission::where('guard_name', 'admin')->count();
    }

    public function destroy(Role $role, DeleteRoleAction $action): void
    {
        $this->authorize('delete roles');

        try {
            $result = $action->handle($role);
            if ($result->errors) {
                $this->alertError($result->errors[0]);
                return;
            }
            $this->alertSuccess(__('messages.deleted_successfully'));
        } catch (Throwable $e) {
            report($e);
            $this->alertError(trans('messages.something_went_wrong'));
        }
    }
};
?>
<div class="card card-flush card-modern h-md-100" x-data="table">
    <x-slot:pageTitle>{{ __('dashboard.roles') }}</x-slot:pageTitle>
    <x-slot:breadcrumb>
        <x-breadcrumb :items="[
            ['label' => __('dashboard.home'), 'href' => route('admin.dashboard')],
            __('dashboard.roles'),
        ]" />
    </x-slot:breadcrumb>
    <x-slot:topButtons>
        @can('create roles')
            <a class="btn btn-primary" href="{{ route('admin.roles.create') }}" wire:navigate>@lang('dashboard.new')</a>
        @endcan
    </x-slot:topButtons>
    <div class="card-header table-toolbar flex-column pt-7">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
            <div class="d-flex align-items-center position-relative my-1">
                <span class="svg-icon svg-icon-1 position-absolute ms-6">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none"
                         xmlns="http://www.w3.org/2000/svg">
                        <rect opacity="0.5" x="17.0365" y="15.1223" width="8.15546" height="2" rx="1"
                              transform="rotate(45 17.0365 15.1223)" fill="currentColor"/>
                        <path
                            d="M11 19C6.55556 19 3 15.4444 3 11C3 6.55556 6.55556 3 11 3C15.4444 3 19 6.55556 19 11C19 15.4444 15.4444 19 11 19ZM11 5C7.53333 5 5 7.53333 5 11C5 14.4667 7.53333 17 11 17C14.4667 17 17 14.4667 17 11C17 7.53333 14.4667 5 11 5Z"
                            fill="currentColor"/>
                    </svg>
                </span>
                <input type="text" class="form-control form-control-solid w-250px ps-15"
                       placeholder="@lang('table.search')..." wire:model="search"/>
            </div>
            <div class="d-flex align-items-center gap-2">
                <span>@lang('table.show')</span>
                <select class="form-select form-select-solid" name="per_page" wire:model.live="perPage"
                        wire:island="table">
                    @foreach ([10, 25, 50, 100] as $j)
                        <option value="{{ $j }}" wire:key="per_page_{{ $j }}">{{ $j }}
                        </option>
                    @endforeach
                </select>
                <span>@lang('table.entries')</span>
            </div>
        </div>
        <div class="row g-3 my-5">
        </div>
        <div>
            <div class="d-flex justify-content-end flex-shrink-0">
                <button wire:click="$refresh" wire:island="table" class="btn btn-primary">
                    <span wire:loading.remove>@lang('table.search')</span>
                    <span wire:loading>@lang('table.loading')</span>
                </button>
            </div>
        </div>
    </div>
    <div class="card-body pt-6">
        @island(name: 'table', lazy: true)
        @placeholder
        <div class="row g-5 g-xl-8">
            @for ($i = 0; $i < 3; $i++)
                <div class="col-md-6 col-xl-4">
                    <div class="card card-modern h-100">
                        <div class="card-body d-flex flex-column p-6 placeholder-glow">
                            <div class="d-flex align-items-center mb-5">
                                <div class="symbol symbol-50px me-4">
                                    <div class="symbol-label bg-light-primary">
                                        <span class="placeholder w-25px h-25px rounded-1 d-inline-block"></span>
                                    </div>
                                </div>
                                <div class="d-flex flex-column" style="width: 160px;">
                                    <span class="placeholder w-75 h-25px rounded-1 d-inline-block mb-2"></span>
                                    <span class="placeholder w-50 h-15px rounded-1 d-inline-block"></span>
                                </div>
                            </div>
                            <div class="d-flex gap-3 mb-5">
                                <span class="placeholder flex-grow-1 h-60px rounded d-inline-block"></span>
                                <span class="placeholder flex-grow-1 h-60px rounded d-inline-block"></span>
                            </div>
                            <div class="mt-auto">
                                <span class="placeholder w-100 h-8px rounded d-inline-block"></span>
                            </div>
                        </div>
                    </div>
                </div>
            @endfor
        </div>
        @endplaceholder
        <div class="row g-5 g-xl-8">
            @foreach ($this->rows as $role)
                <div class="col-md-6 col-xl-4">
                    <div class="card card-modern h-100">
                        <div class="card-body d-flex flex-column p-6">
                            <div class="d-flex align-items-start justify-content-between mb-5">
                                <div class="d-flex align-items-center">
                                    <div class="symbol symbol-50px me-4">
                                        <div class="symbol-label bg-light-primary">
                                            <i class="ki-duotone ki-shield-tick fs-1 text-primary">
                                                <span class="path1"></span>
                                                <span class="path2"></span>
                                            </i>
                                        </div>
                                    </div>
                                    <div class="d-flex flex-column">
                                        <a class="text-gray-900 text-hover-primary fw-bold fs-4"
                                           href="{{ route('admin.roles.edit', $role) }}" wire:navigate>
                                            {{ $role->name }}
                                        </a>
                                        <span class="badge badge-light-primary fw-semibold align-self-start mt-1">
                                            {{ $role->permissions_count }} @lang('dashboard.permissions')
                                        </span>
                                    </div>
                                </div>
                                @canany(['update roles', 'delete roles'])
                                    <div class="ms-2">
                                        <x-dropdown>
                                            <x-slot name="trigger">
                                                <button class="btn btn-sm btn-icon btn-light btn-active-light-primary">
                                                    <i class="ki-duotone ki-dots-horizontal fs-5">
                                                        <span class="path1"></span>
                                                        <span class="path2"></span>
                                                        <span class="path3"></span>
                                                    </i>
                                                </button>
                                            </x-slot>
                                            <x-slot name="content">
                                                @can('update roles')
                                                    <x-dropdown-link href="{{ route('admin.roles.edit', $role) }}" wire:navigate>
                                                        @lang('dashboard.edit')
                                                    </x-dropdown-link>
                                                @endcan
                                                @can('delete roles')
                                                    <x-dropdown-link
                                                        href="javascript:void(0);"
                                                        wire:island="table"
                                                        wire:confirm-click="{{ __('dashboard.are_you_sure') }} | destroy('{{ $role->id }}')">
                                                        @lang('dashboard.delete')
                                                    </x-dropdown-link>
                                                @endcan
                                            </x-slot>
                                        </x-dropdown>
                                    </div>
                                @endcanany
                            </div>

                            <div class="d-flex flex-wrap gap-3 mb-5">
                                <div class="border border-dashed border-gray-300 rounded flex-grow-1 py-3 px-4 text-center">
                                    <div class="fs-3 fw-bold text-gray-900">{{ $role->users_count ?? 0 }}</div>
                                    <div class="fs-8 text-muted text-uppercase fw-semibold">@lang('dashboard.admins')</div>
                                </div>
                                <div class="border border-dashed border-gray-300 rounded flex-grow-1 py-3 px-4 text-center">
                                    <div class="fs-3 fw-bold text-gray-900">{{ $role->permissions_count }}</div>
                                    <div class="fs-8 text-muted text-uppercase fw-semibold">@lang('dashboard.permissions')</div>
                                </div>
                            </div>

                            @php
                                $total = $this->totalPermissions;
                                $coverage = $total > 0 ? (int) round(($role->permissions_count / $total) * 100) : 0;
                                $barColor = match (true) {
                                    $coverage >= 80 => 'success',
                                    $coverage >= 40 => 'primary',
                                    default => 'warning',
                                };
                            @endphp
                            <div class="mt-auto">
                                <div class="d-flex align-items-center justify-content-between mb-2">
                                    <span class="fs-8 text-muted text-uppercase fw-semibold">@lang('dashboard.permissions')</span>
                                    <span class="fs-7 fw-bold text-gray-800">
                                        {{ $role->permissions_count }} / {{ $total }}
                                    </span>
                                </div>
                                <div class="progress h-8px bg-light" role="progressbar" aria-valuenow="{{ $coverage }}"
                                     aria-valuemin="0" aria-valuemax="100">
                                    <div class="progress-bar bg-{{ $barColor }} rounded" style="width: {{ $coverage }}%"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
        @endisland
    </div>
    <div class="card-footer">
        @island(name: 'table', lazy: true)
        {{ $this->rows->links() }}
        @endisland
    </div>
</div>

@script
<script>
    Alpine.data('table', () => ({
        init() {
        },
    }));
</script>
@endscript
