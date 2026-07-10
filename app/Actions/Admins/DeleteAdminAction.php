<?php

declare(strict_types=1);

namespace App\Actions\Admins;

use App\Contracts\Actions\Action;
use App\Contracts\Actions\ActionResult;
use App\Models\Admin;
use Throwable;

/**
 * @extends Action<null>
 */
class DeleteAdminAction extends Action
{
    /**
     * @return ActionResult<null>
     *
     * @throws Throwable
     */
    public function handle(Admin $row): ActionResult
    {
        return $this->run(function () use ($row): ActionResult {
            $row->delete();

            return new ActionResult;
        });
    }
}
