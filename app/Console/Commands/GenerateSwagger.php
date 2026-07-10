<?php

declare(strict_types=1);

namespace App\Console\Commands;

use App\Support\Locales;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use OpenApi\Annotations\OpenApi;
use OpenApi\Annotations\Parameter;
use OpenApi\Annotations\Schema;
use OpenApi\Annotations\SecurityScheme;
use OpenApi\Attributes\Info;
use OpenApi\Attributes\Server;
use OpenApi\Generator;

#[Description('توليد ملف الـ JSON الخاص بـ Swagger')]
#[Signature('swagger:generate {env}')]
class GenerateSwagger extends Command
{
    public function handle(): void
    {
        if (! class_exists(Generator::class)) {
            $this->error('Swagger library is not installed in this environment.');

            return;
        }

        $envUrls = [
            'production' => '',
            'dev' => config()->string('app.url'),
        ];
        $paths = [
            app_path('Http'),
        ];
        $env = mb_strtolower($this->argument('env'));
        $url = $envUrls[$env] ?? '';
        [
            new Parameter([
                'name' => 'x-lang',
                'in' => 'header',
                'description' => implode(', ', Locales::keys()),
                'required' => false,
                'schema' => new Schema(['type' => 'string', 'default' => 'en']),
            ]),
            new Parameter([
                'name' => 'Accept',
                'in' => 'header',
                'description' => 'نوع البيانات المطلوب',
                'required' => true,
                'schema' => new Schema(['type' => 'string', 'default' => 'application/json']),
            ]),
        ];
        $generator = new Generator;
        $openapi = $generator->generate($paths, validate: true);
        if (! $openapi instanceof OpenApi) {
            $this->error('Failed to generate OpenAPI document.');

            return;
        }

        $appName = config()->string('app.name');
        $openapi->info = new Info(
            version: '1.0.0',
            description: 'توثيق واجهة البرمجة الخاصة بالنظام',
            title: 'API Documentation For '.$appName
        );
        $openapi->servers = [
            new Server(
                url: $url,
                //                description: ''
            ),
        ];
        $openapi->components->securitySchemes = [
            new SecurityScheme([
                'securityScheme' => 'AcceptHeader',
                'type' => 'json',
                'in' => 'header',
                'name' => 'Accept',
                'description' => 'يجب أن تكون application/json',
            ]),

            new SecurityScheme([
                'securityScheme' => 'LanguageHeader',
                'type' => 'Language',
                'in' => 'header',
                'name' => 'x-lang',
                'description' => 'available languages'.implode(', ', Locales::keys()),
            ]),

            new SecurityScheme([
                'securityScheme' => 'bearerAuth',
                'type' => 'http',
                'scheme' => 'bearer',
                'bearerFormat' => 'JWT',
            ]),
        ];
        $openapi->security = [
            ['AcceptHeader' => []],
            ['LanguageHeader' => []],
            ['bearerAuth' => []],
        ];
        $placeHolders = [
            'APP_NAME' => $appName,
            'APP_URL' => $url,
            'APP_TITLE' => 'API Documentation For '.$appName,
        ];
        $jsonContent = str_replace(array_keys($placeHolders), array_values($placeHolders), $openapi->toJson());
        file_put_contents(storage_path('docs/swagger.json'), $jsonContent);
        $this->info('Swagger file updated successfully!');

    }
}
