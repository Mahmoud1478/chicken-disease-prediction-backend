<?php

declare(strict_types=1);

namespace App\Livewire\Components\AppSelects;

use App\Contracts\Selects\ISelectable;
use App\Contracts\Selects\SelectResponse;
use App\Livewire\Components\Selects\MultiSelect;
use App\Models\Admin;
use Illuminate\Database\Eloquent\Builder;
use Spatie\Permission\Models\Role;

class AdminMultiSelect extends MultiSelect
{
    public string $role = '';

    /**
     * @return SelectResponse<Admin>
     */
    public function rows(string $term = '', int $page = 1): SelectResponse
    {
        $query = Admin::query()
            ->when($this->role, function ($query): void {
                $query->whereHas('roles', $this->filterByRoleName(...));
            })
            ->when($term, function ($query, $v): void {
                $query->where(function ($q) use ($v): void {
                    $q->where('name', 'like', '%'.$v.'%')
                        ->orWhere('email', 'like', '%'.$v.'%');
                });
            })
            ->paginate(perPage: $this->perPage, page: $page);

        return new SelectResponse($query)->setRenderFn(fn (ISelectable $selectable): string => $this->renderRow($selectable));

    }

    public function renderRow(ISelectable $selectable): string
    {
        $data = $selectable->toSelect();
        if ($data === []) {
            return '';
        }

        $imageUrl = is_string($data['image'] ?? null) ? $data['image'] : '';
        $name = is_string($data['label'] ?? null) ? $data['label'] : '';
        $phone = is_string($data['phone'] ?? null) ? $data['phone'] : '';

        return <<<HTML
      <div class="d-flex align-items-center w-100">
        <div class="symbol symbol-35px symbol-circle me-2">
          <img src="{$imageUrl}" alt="{$name}" />
        </div>
        <div class="d-flex flex-column">
          <a href="javascript:void(0)" class="text-dark fs-6 fw-bold">{$name}</a>
          <span class="text-muted">{$phone}</span>
        </div>
      </div>
    HTML;
    }

    /**
     * @param  Builder<Role>  $query
     */
    private function filterByRoleName(Builder $query): void
    {
        $query->where('name', $this->role);
    }
}
