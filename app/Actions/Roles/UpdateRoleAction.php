<?php

declare(strict_types=1);

namespace App\Actions\Roles;

use App\Contracts\Actions\Action;
use App\Contracts\Actions\ActionResult;
use App\DTOs\Roles\RoleDTO;
use Spatie\Permission\Models\Role;
use Throwable;

/**
 * @extends Action<Role>
 */
class UpdateRoleAction extends Action
{
    /**
     * @return ActionResult<Role>
     *
     * @throws Throwable
     */
    public function handle(Role $role, RoleDTO $dto): ActionResult
    {
        return $this->run(static function () use ($role, $dto): ActionResult {
            $role->update(['name' => $dto->name]);

            if ($dto->permissions !== null) {
                $role->syncPermissions($dto->permissions);
            }

            return new ActionResult(data: $role);
        });
    }
}
