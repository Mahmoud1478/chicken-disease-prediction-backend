<?php

declare(strict_types=1);

namespace Lib\Queues\Http\Livewire;

use Exception;
use Illuminate\Contracts\Container\BindingResolutionException;
use Illuminate\Contracts\View\View;
use Lib\Queues\AppQueueConfig;
use Lib\Queues\Contracts\FailedJobRepositoryInterface;
use Lib\Queues\Traits\InteractWithNotifications;
use Livewire\Component;
use stdClass;

class FailedJobShow extends Component
{
    use InteractWithNotifications;

    public ?stdClass $job = null;

    /**
     * @var array<array-key, mixed>|null
     */
    public ?array $payload = null;

    public string $exception = '';

    /**
     * @throws BindingResolutionException
     */
    public function mount(string $id): void
    {
        $this->loadJob($id);
    }

    /**
     * @throws BindingResolutionException
     */
    public function loadJob(string $id): void
    {
        $job = app()->make(FailedJobRepositoryInterface::class)->findById($id, AppQueueConfig::getQueues());

        abort_if($job === null, 404, 'Job not found');

        $this->job = $job;

        // Decode payload
        try {
            $decoded = json_decode((string) $job->payload, true, 512, JSON_THROW_ON_ERROR);
            $this->payload = is_array($decoded) ? $decoded : null;
        } catch (Exception) {
            $this->payload = null;
        }

        // Format exception for better display
        $this->exception = (string) $job->exception;
    }

    public function retryJob(): void
    {
        try {
            if (! $this->job instanceof stdClass) {
                $this->alertError(trans('app-queues::messages.job_not_found'));

                return;
            }

            app()->make(FailedJobRepositoryInterface::class)->retry([$this->job->uuid]);
            $this->redirectWithSuccess(route('app-queues.failed.index'), trans('app-queues::messages.job_retried_successfully'));
        } catch (Exception $exception) {
            report($exception);
            $this->alertError($exception->getMessage());
        }
    }

    public function deleteJob(): void
    {
        try {
            if (! $this->job instanceof stdClass) {
                $this->alertError(trans('app-queues::messages.job_not_found'));

                return;
            }

            app()->make(FailedJobRepositoryInterface::class)->delete($this->job->id, AppQueueConfig::getQueues());
            $this->redirectWithSuccess(route('app-queues.failed.index'), trans('app-queues::messages.deleted_successfully'));
        } catch (Exception $exception) {
            report($exception);
            $this->alertError($exception->getMessage());
        }
    }

    public function render(): View
    {
        return view('app-queues::livewire.failed-job-show')
            ->layout('app-queues::layout');
    }
}
