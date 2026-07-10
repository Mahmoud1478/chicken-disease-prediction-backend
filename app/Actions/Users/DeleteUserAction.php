<?php

declare(strict_types=1);

namespace App\Actions\Users;

use App\Contracts\Actions\Action;
use App\Contracts\Actions\ActionResult;
use App\Models\User;
use Throwable;

/**
 * @extends Action<null>
 */
class DeleteUserAction extends Action
{
    /**
     * @return ActionResult<null>
     *
     * @throws Throwable
     */
    public function handle(User $user): ActionResult
    {
        return $this->run(static function () use ($user): ActionResult {
            $user->delete();

            return new ActionResult;
        });
    }
}
