<?php

declare(strict_types=1);

namespace Lib\Queues\Providers;

use Closure;
use Illuminate\Filesystem\Filesystem;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;
use Lib\Queues\AppQueueConfig;
use Lib\Queues\Contracts\FailedJobRepositoryInterface;
use Lib\Queues\Contracts\JobRepositoryInterface;
use Lib\Queues\Drivers\Database\Repositories\FailedJobRepository;
use Lib\Queues\Drivers\Database\Repositories\JobRepository;
use Livewire\Component;
use Livewire\Livewire;
use Symfony\Component\Finder\SplFileInfo;

class AppQueueServiceProvider extends ServiceProvider
{
    private string $livewireNamespace = 'app-queues';

    private string $livewireDir = 'Livewire';

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        $basePath = __DIR__.DIRECTORY_SEPARATOR.'..'.DIRECTORY_SEPARATOR;
        $this->loadCommands($basePath.'Console'.DIRECTORY_SEPARATOR.'Commands');
        // Bind repositories
        $this->app->singleton(
            JobRepositoryInterface::class,
            JobRepository::class
        );

        $this->app->singleton(
            FailedJobRepositoryInterface::class,
            FailedJobRepository::class
        );

        $this->loadViewsFrom(
            $basePath.'resources'.DIRECTORY_SEPARATOR.'views',
            'app-queues'
        );
        $this->registerLivewireComponents($basePath.'Http'.DIRECTORY_SEPARATOR);

        Gate::define(AppQueueConfig::getPermissionManageQueues(), static function ($user) {
            $callback = AppQueueConfig::getPermissionManageQueuesCallback();
            if ($callback instanceof Closure) {
                return $callback($user);
            }

            return true;
        });

        $this->loadRoutesFrom($basePath.'routes'.DIRECTORY_SEPARATOR.'web.php');
        $this->loadTranslationsFrom($basePath.'lang', 'app-queues');
    }

    protected function loadCommands(string $basePath): void
    {
        $commands = collect((new Filesystem)->allFiles($basePath))
            ->map(fn (SplFileInfo $file): string => $this->getClassFromFilename($file, 'Console\\Commands'))
            ->all();

        $this->commands($commands);
    }

    protected function getClassFromFilename(SplFileInfo $file, string $folder): string
    {
        return 'Lib\\Queues\\'.$folder.'\\'.$file->getFilenameWithoutExtension();
    }

    protected function registerLivewireComponents(string $basePath): void
    {
        $directory = $basePath.$this->livewireDir;
        if (! File::isDirectory($directory)) {
            return;
        }

        foreach (File::allFiles($directory) as $file) {
            $class = $this->getClassFromFilename($file, 'Http\\'.$this->livewireDir);

            if (is_subclass_of($class, Component::class)) {
                $alias = $this->livewireNamespace.'::'.mb_strtolower((string) preg_replace('/(?<!^)[A-Z]/', '-$0', (string) $file->getFilenameWithoutExtension()));
                Livewire::component($alias, $class);
            }
        }
    }
}
