<?php

declare(strict_types=1);

namespace App\Http\Controllers\Documentation;

use App\Http\Controllers\Controller;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use JsonException;

class SwaggerController extends Controller
{
    /**
     * @throws JsonException
     */
    public function __invoke(): Factory|View
    {
        $filename = storage_path('docs/swagger.json');
        abort_unless(file_exists($filename), 404);

        $contents = file_get_contents($filename);
        abort_if($contents === false, 404);

        $endpoints = json_decode($contents, true, 512, JSON_THROW_ON_ERROR);

        return view('docs.swagger', ['endpoints' => $endpoints]);
    }
}
