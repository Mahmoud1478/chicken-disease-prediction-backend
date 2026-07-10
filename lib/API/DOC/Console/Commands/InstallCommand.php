<?php

declare(strict_types=1);

namespace Lib\API\DOC\Console\Commands;

use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Lib\API\DOC\Helpers\OS;

#[Description('

    ')]
#[Signature('api-docs:install')]
class InstallCommand extends Command
{
    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        OS::copy(__DIR__.DIRECTORY_SEPARATOR.'../../public', public_path('api-docs'));

        return 0;
    }
}
