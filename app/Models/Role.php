<?php

declare(strict_types=1);

namespace App\Models;

use App\Contracts\Selects\ISelectable;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Spatie\Permission\PermissionRegistrar;

class Role extends \Spatie\Permission\Models\Role implements ISelectable
{
    /** @use HasFactory<Factory<self>> */
    use HasFactory;

    /**
     * @return array{id: int, label: string}
     */
    public function toSelect(): array
    {
        return [
            'id' => (int) $this->id,
            'label' => $this->name,
        ];
    }

    protected static function booted(): void
    {
        parent::booted();
        self::saved(function ($model): void {
            app()->make(PermissionRegistrar::class)->forgetCachedPermissions();
        });
    }

    protected function casts(): array
    {
        return [
            'id' => 'integer',
            'name' => 'string',
            'guard_name' => 'string',
            'group' => 'string',
        ];
    }
}
