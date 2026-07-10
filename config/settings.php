<?php

declare(strict_types=1);

return [
    'general' => [
        'dark_logo' => [
            'type' => 'file',
            'rules' => 'nullable|image|max:2048',
            'props' => [
                'accept' => 'image/*',
            ],
            'default' => 'dark_logo.svg',
        ],
        'light_logo' => [
            'type' => 'file',
            'rules' => 'nullable|image|max:2048',
            'props' => [
                'accept' => 'image/*',
            ],
            'default' => 'light_logo.svg',
        ],
        'favicon' => [
            'type' => 'file',
            'rules' => 'nullable|mimes:ico|max:2048',
            'props' => [
                'accept' => 'image/x-icon',
            ],
            'default' => 'systemfavicon.ico',
        ],
        'timezone' => [
            'type' => 'component',
            'rules' => 'nullable|string|timezone',
            'props' => [
                'wire:model' => 'form.timezone',
            ],
            'name' => 'x-timezone-select',
            'default' => 'UTC',
        ],
        'phone' => [
            'type' => 'text',
            'rules' => 'required|string',
            'default' => '+966500000000',
        ],
        'email' => [
            'type' => 'email',
            'rules' => 'required|email',
            'default' => 'support@marky.com',
        ],
        'address' => [
            'type' => 'text',
            'rules' => 'required|string',
            'default' => 'Riyadh, Saudi Arabia',
        ],
    ],
    //    'business_settings' => [
    //        'commission' => [
    //            'type' => 'number',
    //            'props' => [
    //                'required' => 'true',
    //                'min' => '0',
    //                'max' => '100',
    //                'step' => '0.01',
    //            ],
    //            'rules' => 'required|numeric|min:0|max:100',
    //            'default' => '2.5',
    //        ],
    //    ],
    //    'application_settings' => [
    //        'android_store' => [
    //            'type' => 'url',
    //            'props' => [],
    //            'rules' => 'nullable|url',
    //            'default' => '',
    //        ],
    //        'app_store' => [
    //            'type' => 'url',
    //            'props' => [],
    //            'rules' => 'nullable|url',
    //            'default' => '',
    //        ],
    //    ],

];
