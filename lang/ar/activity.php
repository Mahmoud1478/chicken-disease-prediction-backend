<?php

declare(strict_types=1);

return [
    'created' => ':name أنشأ :className جديداً (<a class="text-sm font-medium kt-link" href=":link">#:id</a>)',
    'updated' => ':name حدّث :className (<a class="text-sm font-medium kt-link" href=":link">#:id</a>)',
    'deleted' => ':name حذف :className (<a class="text-sm font-medium kt-link" href=":link">#:id</a>)',
    'restored' => ':name استعاد :className (<a class="text-sm font-medium kt-link" href=":link">#:id</a>)',
    'forceDeleted' => ':name حذف :className نهائياً',
    'updatedStatus' => ':name حدّث حالة :className إلى :status',
    'updatedPosition' => ':name حدّث ترتيب :className إلى :position',
    'parent' => [
        'created' => ':name أنشأ :className جديداً تابعاً لـ :parent (<a class="text-sm font-medium kt-link" href=":link">#:id</a>)',
        'updated' => ':name حدّث :className تابعاً لـ :parent (<a class="text-sm font-medium kt-link" href=":link">#:id</a>)',
        'deleted' => ':name حذف :className تابعاً لـ :parent (<a class="text-sm font-medium kt-link" href=":link">#:id</a>)',
        'restored' => ':name استعاد :className تابعاً لـ :parent (<a class="text-sm font-medium kt-link" href=":link">#:id</a>)',
    ],
];
