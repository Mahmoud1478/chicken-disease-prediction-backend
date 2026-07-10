<?php

declare(strict_types=1);

return [
    'new_unit_created' => static fn (array $prams): array => [
        'title' => 'New Unit Created',
        'body' => $prams['causer'].' created unit #.'.$prams['id'],
        'action' => [
            'url' => route('dashboard.units.show', $prams['id']),
            'permission' => 'units_show',
        ],
    ],
    'unit_updated' => static fn (array $prams): array => [
        'title' => 'Unit Updated',
        'body' => $prams['causer'].' updated unit #.'.$prams['id'],
        'action' => [
            'url' => route('dashboard.units.show', $prams['id']),
            'permission' => 'units_show',
        ],
    ],
    'new_note' => static fn (array $prams): array => [
        'title' => 'New Note Submitted',
        'body' => $prams['causer'].' submitted new note for unit #.'.$prams['id'],
        'action' => [
            'url' => route('dashboard.units.show', $prams['id']),
            'permission' => 'units_show',
        ],
    ],
    'subscription_almost_finish' => static fn (array $prams): array => [
        'title' => 'Subscription Expiry Warning',
        'body' => 'Your subscription is about to expire soon. Please take necessary action to renew it.',
        'action' => [
            'url' => route('dashboard.subscriptions.index'),
            'permission' => 'subscriptions_view',
        ],
    ],
    'new_view_request' => static fn (array $prams): array => [
        'title' => 'New View Request',
        'body' => $prams['group'] ?
          $prams['causer'].' requested to view group of '.str($prams['model'])->plural().' with abilities: '.$prams['abilities'] :
          $prams['causer'].' requested to view '.$prams['model'].' #'.$prams['model_id'].' with abilities: '.$prams['abilities'],
        'action' => [
            'url' => 'javascript:void(0);',
            'permission' => 'view_requests_show',
        ],
    ],
    'view_request_approved' => static fn (array $prams): array => [
        'title' => 'approved View Request',
        'body' => 'Your view request number #'.$prams['id'].' has been approved.',
        'action' => [
            'url' => route('dashboard.view-requests.my'),
            'permission' => 'view_requests_show',
        ],
    ],
    'view_request_rejected' => static fn (array $prams): array => [
        'title' => 'rejected View Request',
        'body' => 'Your view request number #'.$prams['id'].' has been rejected.',
        'action' => [
            'url' => route('dashboard.view-requests.my'),
            'permission' => 'view_requests_show',
        ],
    ],
];
