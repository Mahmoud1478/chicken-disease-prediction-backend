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
class UpdateAdmin extends Action
{
    /**
     * @return ActionResult<Admin>
     *
     * @throws Throwable
     */
    public function handle(Admin $row, AdminDto $data): ActionResult
    {
        return $this->run(function () use ($row, $data): ActionResult {
            $adminData = $data->except('roles')->toArray();
            if (empty($adminData['password'])) {
                unset($adminData['password']);
            }

            $row->update($adminData);
            if ($data->roles !== null) {
                $row->syncRoles($data->roles);
            }

            return new ActionResult(data: $row);
        });
    }
}
