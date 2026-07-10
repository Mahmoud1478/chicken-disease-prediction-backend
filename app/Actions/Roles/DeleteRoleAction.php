<?php

declare(strict_types=1);

namespace App\Actions\Roles;

use App\Contracts\Actions\Action;
use App\Contracts\Actions\ActionResult;
use Spatie\Permission\Models\Role;
use Throwable;

/**
 * @extends Action<null>
 */
class DeleteRoleAction extends Action
{
    /**
     * @return ActionResult<null>
     *
     * @throws Throwable
     */
    public function handle(Role $role): ActionResult
    {
        return $this->run(static function () use ($role): ActionResult {
            if ($role->users()->exists()) {
                return new ActionResult(errors: [
                    trans('messages.role_cant_be_deleted'),
                ]);
            }

            $role->delete();

            return new ActionResult;
        });
    }
}
