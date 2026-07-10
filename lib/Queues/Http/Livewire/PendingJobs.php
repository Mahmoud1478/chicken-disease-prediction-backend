<?php

declare(strict_types=1);

namespace Lib\Queues\Http\Livewire;

use Exception;
use Illuminate\Contracts\Container\BindingResolutionException;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Date;
use Illuminate\Support\Facades\DB;
use Lib\Queues\AppQueueConfig;
use Lib\Queues\Contracts\JobRepositoryInterface;
use Lib\Queues\Traits\InteractWithNotifications;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;
use stdClass;

class PendingJobs extends Component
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
        except: 'created_at'
    )]
    public string $sort = 'created_at';

    /**
     * @var array<int, string>
     */
    public array $selected = [];

    public function mount(): void {}

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function updatingQueue(): void
    {
        $this->resetPage();
    }

    public function updatingSort(): void
    {
        $this->resetPage();
    }

    /**
     * @return LengthAwarePaginator<int, stdClass>
     */
    #[Computed]
    public function pendingJobs(): LengthAwarePaginator
    {
        $query = DB::table('jobs')->whereNull('reserved_at');

        // Apply queue filter
        $queues = AppQueueConfig::getQueues();
        if ($queues !== []) {
            $query->whereIn('queue', $queues);
        }

        if ($this->queue !== '' && $this->queue !== '0') {
            $query->where('queue', $this->queue);
        }

        // Apply search filter
        if ($this->search !== '' && $this->search !== '0') {
            $query->where(function ($q): void {
                $q->where('id', 'like', '%'.$this->search.'%')
                    ->orWhere('payload', 'like', '%'.$this->search.'%');
            });
        }

        // Apply sorting
        $sortColumn = match ($this->sort) {
            'priority' => 'queue',
            'attempts' => 'attempts',
            default => 'created_at',
        };

        $query->orderBy($sortColumn, 'desc');

        return $query->paginate(15);
    }

    #[Computed]
    public function totalPending(): int
    {
        return resolve(JobRepositoryInterface::class)->count(AppQueueConfig::getQueues(), [
            ['reserved_at', null],
        ]);
    }

    /**
     * @return Collection<string, int>
     */
    #[Computed]
    public function queuesTotals(): Collection
    {
        return resolve(JobRepositoryInterface::class)->countWithGroupBy(
            queueName: AppQueueConfig::getQueues(),
            wheres: [
                ['reserved_at', null],
            ],
            groupBys: ['queue']
        )
            ->mapWithKeys(fn (stdClass $item): array => [(string) $item->queue => (int) $item->count]);
    }

    #[Computed]
    public function avgWaitTime(): string
    {

        $avgTimestamp = resolve(JobRepositoryInterface::class)
            ->avg(
                'created_at',
                [
                    ['reserved_at', null],
                ],
                AppQueueConfig::getQueues()
            );
        if (! $avgTimestamp) {
            return 0 .'m';
        }

        $avgTime = Date::createFromTimestamp($avgTimestamp);
        $minutes = $avgTime->diffInMinutes(now());

        return number_format($minutes, 0).'m';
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

    /**
     * @param  array<int, string>  $ids
     */
    public function deleteSelected(array $ids): void
    {
        try {
            resolve(JobRepositoryInterface::class)->deleteWhere([
                ['id', 'in', $ids],
                ['reserved_at', null],
            ], AppQueueConfig::getQueues());
            $this->alertSuccess(trans('app-queues::messages.deleted_successfully'));
        } catch (Exception $exception) {
            report($exception);
            $this->alertError($exception->getMessage());
        }
    }

    /**
     * @throws BindingResolutionException
     */
    public function cancelAllPending(): void
    {
        try {
            app()->make(JobRepositoryInterface::class)->deleteWhere([
                ['reserved_at', null],
            ], AppQueueConfig::getQueues());
            $this->alertSuccess(trans('app-queues::messages.deleted_successfully'));
        } catch (Exception $exception) {
            report($exception);
            $this->alertError($exception->getMessage());
        }

    }

    public function render(): View
    {
        return view('app-queues::livewire.pending-jobs')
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
