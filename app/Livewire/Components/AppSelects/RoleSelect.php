<?php

declare(strict_types=1);

namespace App\Livewire\Components\AppSelects;

use App\Contracts\Selects\SelectResponse;
use App\Livewire\Components\Selects\SingleSelect;
use App\Models\Role;

class RoleSelect extends SingleSelect
{
    /**
     * {@inheritDoc}
     */
    public function rows(string $term = '', int $page = 1): array
    {
        $query = Role::query()
            ->when($term, function ($query, $v): void {
                $query->where(function ($q) use ($v): void {
                    $q->where('name', 'like', '%'.$v.'%');
                });
            })
            ->paginate(perPage: $this->perPage, page: $page);

        return new SelectResponse($query)->toArray();

    }
}
