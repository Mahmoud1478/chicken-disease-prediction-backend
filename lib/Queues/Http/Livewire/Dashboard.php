<?php

declare(strict_types=1);

namespace Lib\Queues\Http\Livewire;

use Exception;
use Illuminate\Contracts\Container\BindingResolutionException;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Artisan;
use Lib\Queues\AppQueueConfig;
use Lib\Queues\Contracts\FailedJobRepositoryInterface;
use Lib\Queues\Contracts\JobRepositoryInterface;
use Lib\Queues\Traits\InteractWithNotifications;
use Livewire\Attributes\Computed;
use Livewire\Component;
use stdClass;

class Dashboard extends Component
{
    use InteractWithNotifications;

    /**
     * @throws BindingResolutionException
     */
    #[Computed]
    public function pendingJobs(): int
    {
        return app()->make(JobRepositoryInterface::class)->count(AppQueueConfig::getQueues(), [
            ['reserved_at', null],
        ]);
    }

    /**
     * @throws BindingResolutionException
     */
    #[Computed]
    public function processingJobs(): int
    {
        return app()->make(JobRepositoryInterface::class)->count(AppQueueConfig::getQueues(), [
            ['reserved_at', '!=', null],
        ]);
    }

    /**
     * @throws BindingResolutionException
     */
    #[Computed]
    public function failedJobs(): int
    {
        return app()->make(FailedJobRepositoryInterface::class)->count(AppQueueConfig::getQueues());
    }

    /**
     * @return Collection<int, stdClass>
     *
     * @throws BindingResolutionException
     */
    #[Computed]
    public function recentJobs(): Collection
    {
        return app()->make(JobRepositoryInterface::class)->get(10, AppQueueConfig::getQueues(), orderBy: [
            ['created_at', 'desc'],
        ]);
    }

    public function destroy(string $jobId): void
    {
        try {
            resolve(JobRepositoryInterface::class)->delete($jobId, AppQueueConfig::getQueues());
            $this->alertSuccess(trans('app-queues::messages.deleted_successfully'));
        } catch (Exception $exception) {
            report($exception);
            $this->alertError($exception->getMessage());
        }
    }

    public function clearFailedJobs(): void
    {
        try {
            resolve(FailedJobRepositoryInterface::class)->truncate();
            $this->alertSuccess(trans('app-queues::messages.failed_jobs_cleared'));
        } catch (Exception $exception) {
            report($exception);
            $this->alertError($exception->getMessage());
        }
    }

    public function retryFailedJobs(): void
    {
        try {
            resolve(FailedJobRepositoryInterface::class)->retry(
                ['all']
            );
            $this->alertSuccess(trans('app-queues::messages.failed_jobs_retried'));
        } catch (Exception $exception) {
            report($exception);
            $this->alertError($exception->getMessage());
        }
    }

    public function restartQueue(): void
    {
        try {
            $restartExitCode = Artisan::call('queue:restart');
            if ($restartExitCode !== 0) {
                $this->alertError(trans('app-queues::messages.error_restarting_queue_command'));

                return;
            }

            $clearExitCode = Artisan::call('optimize:clear');
            if ($clearExitCode !== 0) {
                $this->alertError(trans('app-queues::messages.error_clearing_cache_command'));

                return;
            }

            $this->alertSuccess(trans('app-queues::messages.restarting_queue_command_success'));
        } catch (Exception $exception) {
            report($exception);
            $this->alertError($exception->getMessage());
        }
    }

    public function render(): View
    {
        return view('app-queues::livewire.dashboard')
            ->layout('app-queues::layout');
    }
}
