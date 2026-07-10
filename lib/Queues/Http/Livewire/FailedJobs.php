<?php

declare(strict_types=1);

namespace Lib\Queues\Http\Livewire;

use Exception;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Date;
use Illuminate\Support\Facades\DB;
use Lib\Queues\AppQueueConfig;
use Lib\Queues\Contracts\FailedJobRepositoryInterface;
use Lib\Queues\Traits\InteractWithNotifications;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;
use stdClass;

class FailedJobs extends Component
{
    use InteractWithNotifications;
    use WithPagination;

    #[Url(
        as: 'q',
        except: ''
    )]
    public string $search = '';

    #[Url(
        except: ''
    )]
    public string $queue = '';

    #[Url(
        except: ''
    )]
    public string $date_range = '';

    /**
     * @var array<int, string>
     */
    public array $selected = [];

    #[Url(
        except: ''
    )]
    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function updatingQueue(): void
    {
        $this->resetPage();
    }

    public function updatingDateRange(): void
    {
        $this->resetPage();
    }

    /**
     * @return LengthAwarePaginator<int, stdClass>
     */
    #[Computed]
    public function failedJobs(): LengthAwarePaginator
    {
        $wheres = [];
        if ($this->search !== '' && $this->search !== '0') {
            $wheres[] = ['connection', 'like', '%'.$this->search.'%'];
        }

        if ($this->queue !== '' && $this->queue !== '0') {
            $wheres[] = ['queue', $this->queue];
        }

        if ($this->date_range !== '' && $this->date_range !== '0') {
            switch ($this->date_range) {
                case 'today':
                    $wheres[] = ['failed_at', '>=', Date::today()->startOfDay()];
                    $wheres[] = ['failed_at', '<=', Date::today()->endOfDay()];
                    break;
                case 'week':
                    $wheres[] = ['failed_at', '>=', Date::today()->startOfWeek()];
                    $wheres[] = ['failed_at', '<=', Date::today()->endOfWeek()];
                    break;
                case 'month':
                    $wheres[] = ['failed_at', '>=', Date::today()->startOfMonth()];
                    $wheres[] = ['failed_at', '<=', Date::today()->endOfMonth()];
                    break;
                default:
                    break;
            }
        }

        return resolve(FailedJobRepositoryInterface::class)->paginate(
            perPage: 16,
            wheres: $wheres,
            queueName: AppQueueConfig::getQueues(),
            orderBy: [
                ['failed_at', 'desc'],
            ],
        );

    }

    #[Computed]
    public function failedTotal(): int
    {
        return resolve(FailedJobRepositoryInterface::class)->count(AppQueueConfig::getQueues());
    }

    #[Computed]
    public function failedToday(): int
    {
        return resolve(FailedJobRepositoryInterface::class)->count(AppQueueConfig::getQueues(), [
            ['failed_at', '>=', Date::today()->startOfDay()],
            ['failed_at', '<=', Date::today()->endOfDay()],
        ]);
    }

    #[Computed]
    public function failedThisWeek(): int
    {
        return resolve(FailedJobRepositoryInterface::class)->count(AppQueueConfig::getQueues(), [
            ['failed_at', '>=', Date::today()->startOfWeek()],
            ['failed_at', '<=', Date::today()->endOfWeek()],
        ]);
    }

    public function retryJob(string $jobId): void
    {
        try {
            $failedJob = DB::table('failed_jobs')->where('id', $jobId)->first();

            if (! $failedJob) {
                $this->alertError(trans('app-queues::messages.job_not_found'));

                return;
            }

            $repo = app()->make(FailedJobRepositoryInterface::class);
            $repo->retry(
                [$failedJob->uuid]
            );
            $this->selected = array_diff($this->selected, [$jobId]);

            $this->alertSuccess(trans('app-queues::messages.job_retryed'));
        } catch (Exception $exception) {
            report($exception);
            $this->alertError($exception->getMessage());
        }
    }

    public function deleteJob(string $jobId): void
    {
        try {
            app()->make(FailedJobRepositoryInterface::class)->delete($jobId);
            $this->selected = array_diff($this->selected, [$jobId]);
            $this->alertSuccess(trans('app-queues::messages.deleted_successfully'));
        } catch (Exception $exception) {
            report($exception);
            $this->alertError($exception->getMessage());
        }
    }

    /**
     * @param  array<int, string>  $selectedIds
     */
    public function retrySelected(array $selectedIds): void
    {
        try {
            if ($selectedIds === []) {
                $this->alertError(trans('app-queues::queue.select_at_least_one'));

                return;
            }

            $uuids = [];
            foreach (
                app()
                    ->make(FailedJobRepositoryInterface::class)
                    ->get(
                        queueName: AppQueueConfig::getQueues(),
                        wheres: [
                            ['id', $selectedIds],
                        ]
                    ) as $failedJob
            ) {
                $uuids[] = is_scalar($failedJob->uuid) ? (string) $failedJob->uuid : '';
            }

            resolve(FailedJobRepositoryInterface::class)->retry($uuids);

            $this->alertSuccess(trans('app-queues::messages.retryed_all_successfully'));
        } catch (Exception $exception) {
            report($exception);
            $this->alertError($exception->getMessage());
        }
    }

    /**
     * @param  array<int, string>  $selectedIds
     */
    public function deleteSelected(array $selectedIds): void
    {
        try {
            if ($selectedIds === []) {
                $this->alertError(trans('app-queues::queue.select_at_least_one'));

                return;
            }

            resolve(FailedJobRepositoryInterface::class)->deleteWhere([
                ['id', $selectedIds],
            ],
                AppQueueConfig::getQueues()
            );
            $this->alertSuccess(trans('app-queues::messages.deleted_successfully'));
        } catch (Exception $exception) {
            report($exception);
            $this->alertError($exception->getMessage());
        }
    }

    public function retryAllFailed(): void
    {
        try {
            resolve(FailedJobRepositoryInterface::class)->retry([
                'all',
            ]);

            $this->alertSuccess(trans('app-queues::messages.retryed_all_successfully'));
        } catch (Exception $exception) {
            report($exception);
            $this->alertError('Failed to retry job: '.$exception->getMessage());
        }
    }

    public function clearAllFailed(): void
    {
        try {
            resolve(FailedJobRepositoryInterface::class)->truncate();

            $this->alertSuccess(trans('app-queues::messages.deleted_successfully'));

        } catch (Exception $exception) {
            report($exception);
            $this->alertError('Failed to retry job: '.$exception->getMessage());
        }
    }

    public function render(): View
    {
        return view('app-queues::livewire.failed-jobs')
            ->layout('app-queues::layout');
    }

    /**
     * @return array<int, string>
     */
    #[Computed]
    public function queues(): array
    {
        return AppQueueConfig::getQueues();
    }
}
