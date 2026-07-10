<?php

declare(strict_types=1);

return [
    'new_unit_created' => static fn (array $prams): array => [
        'title' => 'وحدة جديدة تم إنشاؤها',
        'content' => $prams['causer'].' قام بإنشاء الوحدة رقم '.$prams['id'],
        'action' => route('dashboard.units.show', $prams['id']),
    ],
    'unit_updated' => static fn (array $prams): array => [
        'title' => 'تم تحديث الوحدة',
        'content' => $prams['causer'].' قام بتحديث الوحدة رقم #:id.',
        'action' => route('dashboard.units.show', $prams['id']),
    ],
    'new_note' => static fn (array $prams): array => [
        'title' => 'تم تقديم ملاحظة جديدة',
        'content' => $prams['causer'].' قام بتقديم ملاحظة جديدة للوحدة رقم #:id.',
        'action' => route('dashboard.units.show', $prams['id']),
    ],

];
