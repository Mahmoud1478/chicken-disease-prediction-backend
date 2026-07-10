<?php

declare(strict_types=1);

return [

    'supported_locales' => ['en', 'ar'],

    'hide_default_locale' => false,

    'redirect_enabled' => true,

    'persist_locale' => [
        'session' => true,
        'cookie' => true,
    ],

    'detectors' => [],

];
