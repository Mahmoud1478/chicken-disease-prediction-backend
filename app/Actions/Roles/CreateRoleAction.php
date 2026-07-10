<?php

declare(strict_types=1);

namespace App\Actions\Roles;

use App\Contracts\Actions\Action;
use App\Contracts\Actions\ActionResult;
use App\DTOs\Roles\RoleDTO;
use RuntimeException;
use Spatie\Permission\Models\Role;
use Throwable;

/**
 * @extends Action<Role>
 */
class CreateRoleAction extends Action
{
    /**
     * @return ActionResult<Role>
     *
     * @throws Throwable
     */
    public function handle(RoleDTO $dto): ActionResult
    {
        return $this->run(static function () use ($dto): ActionResult {
            $role = Role::create(['name' => $dto->name, 'guard_name' => 'admin']);

            throw_unless($role instanceof Role, RuntimeException::class, 'Expected '.Role::class.' instance.');

            if ($dto->permissions !== null && $dto->permissions !== []) {
                $role->syncPermissions($dto->permissions);
            }

            return new ActionResult(data: $role);
        });
    }
}
