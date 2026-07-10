<?php

declare(strict_types=1);

namespace App\Traits\Livewire;

trait InteractWithNotifications
{
    public function redirectWithSuccess(string $route, string $message, int $after = 1500): void
    {
        $this->alertSuccess($message);
        $this->dispatch('redirect', ...[
            'route' => $route,
            'after' => $after,
        ]);
    }

    public function notifySuccess(string $message, string $title = '', int $duration = 5000): void
    {
        $this->notify('success', $message, $title, $duration);
    }

    public function notify(string $type, string $message, string $title = '', int $duration = 5000): void
    {
        $this->dispatch('toast', ...[
            'icon' => $type,
            'title' => $title,
            'body' => $message,
            'duration' => $duration,
        ]);
    }

    public function notifyError(string $message, string $title = '', int $duration = 5000): void
    {
        $this->notify('error', $message, $title, $duration);
    }

    public function notifyWarring(string $message, string $title = '', int $duration = 5000): void
    {
        $this->notify('warring', $message, $title, $duration);
    }

    protected function alertSuccess(string $message): void
    {
        $this->alert('success', $message);
    }

    protected function alert(string $type, string $message): void
    {
        $this->dispatch('alert', ...['type' => $type, 'message' => $message]);
    }

    protected function alertError(string $message): void
    {
        $this->alert('error', $message);
    }
}
