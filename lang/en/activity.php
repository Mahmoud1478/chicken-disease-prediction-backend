<?php

declare(strict_types=1);

return [
    'created' => ':name created a new :className(<a class="text-sm font-medium kt-link" href=":link">#:id</a>)',
    'updated' => ':name updated a :className(<a class="text-sm font-medium kt-link" href=":link">#:id</a>)',
    'deleted' => ':name deleted a :className(<a class="text-sm font-medium kt-link" href=":link">#:id</a>)',
    'restored' => ':name restored a :className(<a class="text-sm font-medium kt-link" href=":link">#:id</a>)',
    'forceDeleted' => ':name permanently deleted a :className',
    'updatedStatus' => ':name updated the status of :className to :status',
    'updatedPosition' => ':name updated the position of :className to :position',
    'parent' => [
        'created' => ':name created a new :className for :parent(<a class="text-sm font-medium kt-link" href=":link">#:id</a>)',
        'updated' => ':name updated a :className for :parent(<a class="text-sm font-medium kt-link" href=":link">#:id</a>)',
        'deleted' => ':name deleted a :className for :parent(<a class="text-sm font-medium kt-link" href=":link">#:id</a>)',
        'restored' => ':name restored a :className for :parent(<a class="text-sm font-medium kt-link" href=":link">#:id</a>)',
    ],
];
