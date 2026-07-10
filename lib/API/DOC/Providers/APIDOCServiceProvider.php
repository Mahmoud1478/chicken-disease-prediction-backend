<?php

declare(strict_types=1);

namespace Lib\API\DOC\Providers;

use Illuminate\Filesystem\Filesystem;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\ServiceProvider;
use Symfony\Component\Finder\SplFileInfo;

class APIDOCServiceProvider extends ServiceProvider
{
    /**
     * Bootstrap any application services.
     */
    public function register(): void
    {
        $basePath = dirname(__DIR__);

        $this->registerModulesLivewireComponents($basePath);
    }

    public function boot(): void
    {
        $basePath = __DIR__.DIRECTORY_SEPARATOR.'..'.DIRECTORY_SEPARATOR;

        $this->loadCommands($basePath.'Console'.DIRECTORY_SEPARATOR.'Commands');

        $this->loadViewsFrom(
            $basePath.'resources'.DIRECTORY_SEPARATOR.'views',
            'api-docs'
        );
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
        return 'Lib\\API\\DOC\\'.$folder.'\\'.$file->getFilenameWithoutExtension();
    }

    /**
     * Register modules Livewire components.
     */
    private function registerModulesLivewireComponents(string $base): void
    {
        $modules = [
            'api-docs' => $base.DIRECTORY_SEPARATOR.'resources'.DIRECTORY_SEPARATOR.'views',
        ];

        $namespace = Config::array('livewire.component_namespaces', []);
        config([
            'livewire.component_namespaces' => [
                ...$namespace,
                ...$modules,
            ],
        ]);

    }
}
