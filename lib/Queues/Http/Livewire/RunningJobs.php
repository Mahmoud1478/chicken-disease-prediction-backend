<?php

declare(strict_types=1);

namespace Lib\Queues\Http\Livewire;

use Exception;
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

class RunningJobs extends Component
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
        except: 'reserved_at'
    )]
    public string $sort = 'reserved_at';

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
    public function runningJobs(): LengthAwarePaginator
    {
        $query = DB::table('jobs')->whereNotNull('reserved_at');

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
            'created_at' => 'created_at',
            default => 'reserved_at',
        };

        $query->orderBy($sortColumn, 'desc');

        return $query->paginate(15);
    }

    #[Computed]
    public function totalRunning(): int
    {
        $query = DB::table('jobs')->whereNotNull('reserved_at');

        $queues = AppQueueConfig::getQueues();
        if ($queues !== []) {
            $query->whereIn('queue', $queues);
        }

        return $query->count();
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
                ['reserved_at', '!=', null],
            ],
            groupBys: ['queue']
        )->mapWithKeys(fn (stdClass $item): array => [(string) $item->queue => (int) $item->count]);
    }

    #[Computed]
    public function avgProcessingTime(): string
    {
        $avgTimestamp = resolve(JobRepositoryInterface::class)
            ->avg(
                'created_at',
                [
                    ['reserved_at', '!=', null],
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

    public function releaseJob(string $jobId): void
    {
        try {
            $job = DB::table('jobs')->where('id', $jobId)->first();

            if (! $job) {
                session()->flash('error', 'Job not found.');

                return;
            }

            if (is_null($job->reserved_at)) {
                session()->flash('error', 'Job is not currently processing.');

                return;
            }

            DB::table('jobs')
                ->where('id', $jobId)
                ->update([
                    'reserved_at' => null,
                    'attempts' => DB::raw('attempts + 1'),
                ]);

            $this->selected = array_diff($this->selected, [$jobId]);

            session()->flash('success', 'Job released back to queue successfully.');
        } catch (Exception $exception) {
            session()->flash('error', 'Failed to release job: '.$exception->getMessage());
        }
    }

    public function deleteJob(string $jobId): void
    {
        try {
            DB::table('jobs')->where('id', $jobId)->delete();

            $this->selected = array_diff($this->selected, [$jobId]);

            session()->flash('success', 'Job cancelled successfully.');
        } catch (Exception $exception) {
            session()->flash('error', 'Failed to cancel job: '.$exception->getMessage());
        }
    }

    public function releaseSelected(): void
    {
        if ($this->selected === []) {
            session()->flash('error', 'Please select at least one job.');

            return;
        }

        try {
            $count = DB::table('jobs')
                ->whereIn('id', $this->selected)
                ->whereNotNull('reserved_at')
                ->update([
                    'reserved_at' => null,
                    'attempts' => DB::raw('attempts + 1'),
                ]);

            $this->selected = [];

            session()->flash('success', $count.' job(s) released back to queue successfully.');
        } catch (Exception $exception) {
            session()->flash('error', 'Failed to release jobs: '.$exception->getMessage());
        }
    }

    public function deleteSelected(): void
    {
        if ($this->selected === []) {
            session()->flash('error', 'Please select at least one job.');

            return;
        }

        try {
            $count = DB::table('jobs')->whereIn('id', $this->selected)->delete();

            $this->selected = [];

            session()->flash('success', $count.' job(s) cancelled successfully.');
        } catch (Exception $exception) {
            session()->flash('error', 'Failed to cancel jobs: '.$exception->getMessage());
        }
    }

    public function releaseAllRunning(): void
    {
        try {
            $query = DB::table('jobs')->whereNotNull('reserved_at');

            $queues = AppQueueConfig::getQueues();
            if ($queues !== []) {
                $query->whereIn('queue', $queues);
            }

            $count = $query->update([
                'reserved_at' => null,
                'attempts' => DB::raw('attempts + 1'),
            ]);

            $this->selected = [];

            session()->flash('success', $count.' running job(s) released back to queue successfully.');
        } catch (Exception $exception) {
            session()->flash('error', 'Failed to release running jobs: '.$exception->getMessage());
        }
    }

    public function render(): View
    {
        return view('app-queues::livewire.running-jobs')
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
