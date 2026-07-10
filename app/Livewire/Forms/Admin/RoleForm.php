<?php

declare(strict_types=1);

namespace App\Livewire\Forms\Admin;

use App\DTOs\Roles\RoleDTO;
use Livewire\Attributes\Validate;
use Livewire\Form;

final class RoleForm extends Form
{
    public ?int $id = null;

    #[Validate('required|string|min:3|max:255')]
    public ?string $name = null;

    /** @var array<int, int> */
    #[Validate([
        'permissions' => ['required', 'array', 'min:1'],
        'permissions.*' => ['required', 'numeric', 'exists:permissions,id,guard_name,admin'],
    ])]
    public array $permissions = [];

    public function toDto(): RoleDTO
    {
        return RoleDTO::from([
            'name' => $this->name,
            'permissions' => $this->permissions,
            'guard_name' => 'admin',
        ]);
    }
}
