<?php

use App\Actions\Users\DeleteUserAction;
use App\Enums\AdminStatusEnum;
use App\Livewire\Table\TableComponent;
use App\Models\User;
use Illuminate\Pagination\LengthAwarePaginator;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Renderless;
use Livewire\Attributes\Title;

new #[Layout('layouts::admin-auth')]
#[Title('Users')]
class extends TableComponent {
    /**
     * @return LengthAwarePaginator<int, User>
     */
    #[Computed]
    public function rows(): LengthAwarePaginator
    {
        $this->authorize('view users');

        return User::query()
            ->when($this->search, function ($query, $v): void {
                $query->where(function ($q) use ($v): void {
                    $q->where('name', 'like', "%{$v}%")
                        ->orWhere('email', 'like', "%{$v}%");
                });
            })
            ->when($this->filters['status'] ?? '', fn($q, $v) => $q->where('status', $v))
            ->paginate($this->perPage);
    }

    public function destroy(User $row, DeleteUserAction $action): void
    {
        $this->authorize('delete users');

        try {
            $result = $action->handle($row);
            if ($result->errors) {
                $this->notifyError($result->errors[0]);
                return;
            }
            $this->notifySuccess(__('messages.deleted_successfully'));
        } catch (Throwable $e) {
            report($e);
            $this->notifyError(trans('messages.something_went_wrong'));
        }
    }

    /**
     * @param  array<int, int>  $ids
     */
    public function deleteSelected(array $ids): void
    {
        $this->authorize('delete users');

        User::whereIn('id', $ids)
            ->get()
            ->each(fn (User $row) => resolve(DeleteUserAction::class)->handle($row));

        $this->resetPage();
        $this->notifySuccess(__('messages.deleted_successfully'));
    }

    #[Renderless]
    public function updateStatus(User $row, string $status): void
    {
        $this->authorize('update users');

        $row->update(['status' => $status]);
        $this->notifySuccess(__('messages.updated_successfully'));
    }
};
?>

<div class="card card-flush card-modern h-md-100" x-data="table_state">
    <x-slot:pageTitle>{{ __('dashboard.users') }}</x-slot:pageTitle>
    <x-slot:breadcrumb>
        <x-breadcrumb :items="[
            ['label' => __('dashboard.home'), 'href' => route('admin.dashboard')],
            __('dashboard.users'),
        ]" />
    </x-slot:breadcrumb>
    <x-slot:topButtons>
        @can('create users')
            <a class="btn btn-primary" href="{{ route('admin.users.create') }}" wire:navigate>@lang('dashboard.new')</a>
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
                    @foreach ($this->perPageOptions as $j)
                        <option value="{{ $j }}" wire:key="per_page_{{ $j }}">{{ $j }}
                        </option>
                    @endforeach
                </select>
                <span>@lang('table.entries')</span>
            </div>
        </div>
        <div class="row g-3 my-5">
            <div class="col-md-3">
                <select class="form-select form-select-solid" wire:model="filters.status">
                    <option value="">@lang('dashboard.all') @lang('dashboard.status')</option>
                    @foreach (AdminStatusEnum::cases() as $status)
                        <option value="{{ $status->value }}">{{ $status->name }}</option>
                    @endforeach
                </select>
            </div>
        </div>
        <div>
            <div class="d-flex justify-content-end flex-shrink-0">
                <button wire:click="$refresh" wire:island="table" class="btn btn-primary">
                    <span wire:loading.remove>@lang('table.search')</span>
                    <span wire:loading>@lang('table.loading')</span>
                </button>
            </div>
        </div>
        <div class="d-flex justify-content-between align-items-center flex-row-reverse mt-5">
            <button @click="deleteSelected" type="button" :disabled="selected.length === 0"
                    class="btn btn-danger btn-sm">
                <i class="fa fa-trash m-0 p-0"></i>
            </button>
        </div>
    </div>
    <div class="card-body pt-6">
        <div class="table-responsive">
            <table class="table table-modern align-middle fs-6">
                <thead>
                <tr>
                    <th class="pe-2">
                        <div class="form-check form-check-sm form-check-custom form-check-solid">
                            <input :checked="allSelected" class="form-check-input" type="checkbox"
                                   @change="$event.target.checked ? selectAll() : deSelectAll()"/>
                        </div>
                    </th>
                    <th class="pe-2">@lang('dashboard.name')</th>
                    <th class="pe-2">@lang('dashboard.email')</th>
                    <th class="pe-2">@lang('dashboard.phone')</th>
                    <th class="pe-2">@lang('dashboard.status')</th>
                    <th class="pe-2">@lang('dashboard.created_at')</th>
                    <th class="text-end min-w-70px">@lang('dashboard.actions')</th>
                </tr>
                </thead>

                @island(name: 'table', lazy: true)
                @placeholder
                <tbody>
                @for ($i=0; $i < 5; $i++)
                    <tr wire:key="placeholder_{{ $i }}" class="placeholder-glow">
                        @for ($j=0; $j < 7; $j++)
                            <td class="text-center"
                                wire:key="placeholder_{{ $i }}_{{ $j }}">
                                <span class="placeholder w-100 h-20px rounded-1 d-inline-block"></span>
                            </td>
                        @endfor
                    </tr>
                @endfor
                </tbody>
                @endplaceholder
                <tbody>
                @foreach ($this->rows as $row)
                    <tr wire:key="users_{{ $row->id }}" data-id="{{ $row->id }}">
                        <td data-label="">
                            <div class="form-check form-check-sm form-check-custom form-check-solid">
                                <input :checked="isSelected({{ $row->id }})" class="form-check-input"
                                       type="checkbox" value="{{ $row->id }}"
                                       @change="isSelected({{ $row->id }}) ? removeFromSelected({{ $row->id }}) : addToSelected({{ $row->id }})"/>
                            </div>
                        </td>
                        <td data-label="@lang('dashboard.name')" class="fw-semibold text-gray-800">{{ $row->name }}</td>
                        <td data-label="@lang('dashboard.email')">{{ $row->email }}</td>
                        <td data-label="@lang('dashboard.phone')">{{ $row->phone ?? '-' }}</td>
                        <td data-label="@lang('dashboard.status')">
                            <select class="form-select form-select-solid form-select-sm status-select"
                                    wire:change="updateStatus({{ $row->id }}, $event.target.value)"
                                    wire:island="table">
                                @foreach (App\Enums\AdminStatusEnum::cases() as $status)
                                    <option value="{{ $status->value }}" @selected($row->status === $status)>
                                        {{ $status->label() }}
                                    </option>
                                @endforeach
                            </select>
                        </td>
                        <td data-label="@lang('dashboard.created_at')">@date($row->created_at)</td>
                        <td data-label="@lang('dashboard.actions')" class="text-end">
                            @canany(['update users', 'delete users'])
                                <x-dropdown>
                                    <x-slot name="trigger">
                                        <button class="btn btn-sm btn-light btn-active-light-primary">
                                            @lang('dashboard.actions')
                                        </button>
                                    </x-slot>
                                    <x-slot name="content">
                                        @can('update users')
                                            <x-dropdown-link href="{{ route('admin.users.edit', $row) }}"
                                                             wire:navigate>
                                                @lang('dashboard.edit')
                                            </x-dropdown-link>
                                        @endcan
                                        @can('delete users')
                                            <x-dropdown-link
                                                wire:navigate
                                                wire:island="table"
                                                wire:confirm-click="{{ __('dashboard.are_you_sure') }} | destroy('{{ $row->id }}')">
                                                @lang('dashboard.delete')
                                            </x-dropdown-link>
                                        @endcan
                                    </x-slot>
                                </x-dropdown>
                            @endcanany
                        </td>
                    </tr>
                @endforeach
                </tbody>
                @endisland
            </table>
        </div>
    </div>
    <div class="card-footer">
        @island(name: 'table', lazy: true)
        {{ $this->rows->links('livewire.pagination.bootstrap') }}
        @endisland
    </div>
</div>
@script
<script>
    Alpine.data('table_state', () => ({
        selected: [],
        listeners: [],
        allSelected: false,
        paginators: $wire.entangle('paginators'),
        init() {
            this.$watch('selected', (value) => {
                if (value.length == 0) {
                    this.allSelected = false;
                    return;
                }
                const r = Array.from(this.$root.querySelectorAll('tbody tr')).map((x) => parseInt(x
                    .dataset.id))

                this.allSelected = r.every((id) => value.find(v => v == id))
            });
            this.$watch('paginators', (value) => {
                this.deSelectAll();
            });
        },
        removeFromSelected(id) {
            this.selected = this.selected.filter((item) => item !== id);
        },
        addToSelected(id) {
            if (this.isSelected(id)) {
                return;
            }
            this.selected.push(id);
        },
        isSelected(id) {
            return this.selected.find((x) => x == id);
        },
        selectAll() {
            const rows = Array.from(this.$root.querySelectorAll('tbody tr'));
            this.selected = [...rows.map((row) => parseInt(row.dataset.id))];
        },
        deSelectAll() {
            this.selected = [];
        },
        deleteSelected() {
            this.$store.notifications.confirmAction(() => {
                const args = Array.from(this.selected)
                Livewire.fireAction(this.$wire.__instance, 'deleteSelected', [args], {
                    island: {
                        name: 'table',
                        mode: 'morph'
                    },
                })
            })
        },
        destroy() {
            this.listeners.forEach((listener) => listener());
        },
    }));
</script>
@endscript
