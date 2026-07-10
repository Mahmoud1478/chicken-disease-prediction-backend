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
class CreateUserAction extends Action
{
    /**
     * @return ActionResult<User>
     *
     * @throws Throwable
     */
    public function handle(UserDTO $dto): ActionResult
    {
        return $this->run(static function () use ($dto): ActionResult {
            $user = User::query()->create($dto->toArray());

            return new ActionResult(null, $user);
        });
    }
}
