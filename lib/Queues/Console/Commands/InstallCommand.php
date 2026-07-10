<?php

declare(strict_types=1);

namespace Lib\Queues\Console\Commands;

use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Lib\Queues\Helpers\OS;

#[Description('

    ')]
#[Signature('app-queues:install')]
class InstallCommand extends Command
{
    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        OS::copy(__DIR__.DIRECTORY_SEPARATOR.'../../public', public_path('app-queues'));

        return 0;
    }
}
