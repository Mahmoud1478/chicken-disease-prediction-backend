<?php

declare(strict_types=1);

namespace Lib\Queues\Http\Livewire;

use Exception;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\DB;
use Lib\Queues\Traits\InteractWithNotifications;
use Livewire\Component;
use stdClass;

class RunningJobShow extends Component
{
    use InteractWithNotifications;

    public string $jobId = '';

    public ?stdClass $job = null;

    /**
     * @var array<array-key, mixed>|null
     */
    public ?array $payload = null;

    public function mount(string $id): void
    {
        $this->jobId = $id;
        $this->loadJob();
    }

    public function loadJob(): void
    {
        $this->job = DB::table('jobs')
            ->where('id', $this->jobId)
            ->whereNotNull('reserved_at')
            ->first();

        if (! $this->job) {
            session()->flash('error', 'Running job not found or no longer processing.');
            $this->redirect(route('app-queues.running.index'), navigate: true);

            return;
        }

        // Decode payload
        try {
            $decoded = json_decode((string) $this->job->payload, true, 512, JSON_THROW_ON_ERROR);
            $this->payload = is_array($decoded) ? $decoded : null;
        } catch (Exception) {
            $this->payload = null;
        }
    }

    public function cancelJob(): void
    {
        try {
            if (! $this->job instanceof stdClass) {
                session()->flash('error', 'Job not found.');

                return;
            }

            DB::table('jobs')->where('id', $this->jobId)->delete();

            session()->flash('success', 'Job cancelled successfully.');
            $this->redirect(route('app-queues.running.index'), navigate: true);
        } catch (Exception $exception) {
            session()->flash('error', 'Failed to cancel job: '.$exception->getMessage());
        }
    }

    public function releaseJob(): void
    {
        try {
            if (! $this->job instanceof stdClass) {
                session()->flash('error', 'Job not found.');

                return;
            }

            // Release the job by clearing reserved_at
            DB::table('jobs')
                ->where('id', $this->jobId)
                ->update([
                    'reserved_at' => null,
                    'attempts' => DB::raw('attempts + 1'),
                ]);

            session()->flash('success', 'Job released back to queue successfully.');
            $this->redirect(route('app-queues.running.index'), navigate: true);
        } catch (Exception $exception) {
            session()->flash('error', 'Failed to release job: '.$exception->getMessage());
        }
    }

    public function render(): View
    {
        return view('app-queues::livewire.running-job-show')
            ->layout('app-queues::layout');
    }
}
