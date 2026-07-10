<?php

declare(strict_types=1);

namespace App\Actions\Users;

use App\Contracts\Actions\Action;
use App\Contracts\Actions\ActionResult;
use App\DTOs\Users\UserDTO;
use App\Models\User;
use Throwable;

/**
 * @extends Action<User>
 */
class UpdateUserAction extends Action
{
    /**
     * @return ActionResult<User>
     *
     * @throws Throwable
     */
    public function handle(User $user, UserDTO $dto): ActionResult
    {
        return $this->run(function () use ($user, $dto): ActionResult {
            $userData = $dto->toArray();
            if (empty($userData['password'])) {
                unset($userData['password']);
            }

            $user->update($userData);

            return new ActionResult(null, $user);

        });

    }
}
