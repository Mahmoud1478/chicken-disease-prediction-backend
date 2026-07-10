<?php

declare(strict_types=1);

namespace Lib\Queues\Http\Livewire;

use Exception;
use Illuminate\Contracts\View\View;
use Lib\Queues\AppQueueConfig;
use Lib\Queues\Contracts\JobRepositoryInterface;
use Lib\Queues\Traits\InteractWithNotifications;
use Livewire\Component;
use stdClass;

class PendingJobShow extends Component
{
    use InteractWithNotifications;

    public string $jobId = '';

    public ?stdClass $job = null;

    /**
     * @var array<array-key, mixed>|null
     */
    public ?array $payload = null;

    public bool $isProcessing = false;

    public function mount(string $id): void
    {
        $this->jobId = $id;
        $job = resolve(JobRepositoryInterface::class)->findById($id, AppQueueConfig::getQueues());

        abort_if($job === null, 404);

        $this->job = $job;
        $this->loadJob($job);
    }

    public function loadJob(stdClass $job): void
    {
        // Check if job is processing
        $this->isProcessing = ! is_null($job->reserved_at);

        // Decode payload
        try {
            $decoded = json_decode((string) $job->payload, true, 512, JSON_THROW_ON_ERROR);
            $this->payload = is_array($decoded) ? $decoded : null;
        } catch (Exception) {
            $this->payload = null;
        }
    }

    public function cancelJob(): void
    {
        try {
            resolve(JobRepositoryInterface::class)->delete($this->jobId, AppQueueConfig::getQueues());
            $this->redirectWithSuccess(route('app-queues.pending.index'), trans('app-queues::queue.canceled_successfully'));

        } catch (Exception $exception) {
            report($exception);
            $this->alertError($exception->getMessage());
        }
    }

    public function render(): View
    {
        return view('app-queues::livewire.pending-job-show')
            ->layout('app-queues::layout');
    }
}
