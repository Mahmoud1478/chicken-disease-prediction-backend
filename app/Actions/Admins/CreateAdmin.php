<?php

declare(strict_types=1);

namespace App\Actions\Admins;

use App\Contracts\Actions\Action;
use App\Contracts\Actions\ActionResult;
use App\DTOs\Admins\AdminDto;
use App\Models\Admin;
use Throwable;

/**
 * @extends Action<Admin>
 */
class CreateAdmin extends Action
{
    /**
     * @return ActionResult<Admin>
     *
     * @throws Throwable
     */
    public function handle(AdminDto $data): ActionResult
    {
        return $this->run(function () use ($data): ActionResult {
            $row = Admin::query()->create($data->except('roles')->toArray());

            if ($data->roles !== null) {
                $row->assignRole($data->roles);
            }

            return new ActionResult(data: $row);
        });
    }
}
