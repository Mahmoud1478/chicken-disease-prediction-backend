@php
  use Carbon\Carbon;
  $runningJobs = $this->runningJobs;
 $totalQ = $this->queuesTotals;
@endphp

<div class="" x-data="table">
  <!-- Header -->
  <div class="row mb-4">
    <div class="col-12">
      <div class="d-flex justify-content-between align-items-center">
        <div>
          <h1 class="h2 mb-2">{{ __('app-queues::queue.running_jobs_title') }}</h1>
          <p class="text-muted mb-0">{{ __('app-queues::queue.running_jobs_subtitle') }}</p>
        </div>
        <div class="d-flex gap-2">
          {{--          <button class="btn btn-outline-warning"--}}
          {{--                  wire:click="releaseAllRunning"--}}
          {{--                  wire:confirm="{{ __('app-queues::queue.confirm_release_all_running') }}"--}}
          {{--                  wire:loading.attr="disabled">--}}
          {{--            <span wire:loading.remove wire:target="releaseAllRunning">--}}
          {{--              <i class="bi bi-arrow-counterclockwise me-1"></i> {{ __('app-queues::queue.release_all') }}--}}
          {{--            </span>--}}
          {{--            <span wire:loading wire:target="releaseAllRunning">--}}
          {{--              <span class="spinner-border spinner-border-sm me-1"></span> {{ __('app-queues::queue.releasing') }}--}}
          {{--            </span>--}}
          {{--          </button>--}}
        </div>
      </div>
    </div>
  </div>

  <!-- Filters -->
  <div class="row mb-4">
    <div class="col-12">
      <div class="card border-0 shadow-sm">
        <div class="card-body">
          <div class="row g-3">
            <div class="col-md-4">
              <label class="form-label">{{ __('app-queues::queue.search') }}</label>
              <input type="text" wire:model.live.debounce.500ms="search" class="form-control"
                     placeholder="{{ __('app-queues::queue.search_placeholder') }}">
            </div>
            <div class="col-md-3">
              <label class="form-label">{{ __('app-queues::queue.queue') }}</label>
              <select wire:model.live="queue" class="form-select">
                <option value="">{{ __('app-queues::queue.all_queues') }}</option>
                @foreach($this->queues as $queue)
                  <option value="{{$queue}}" wire:key="queue-{{$queue}}">{{$queue}}</option>
                @endforeach
              </select>
            </div>
            <div class="col-md-3">
              <label class="form-label">{{ __('app-queues::queue.sort_by') }}</label>
              <select wire:model.live="sort" class="form-select">
                <option value="reserved_at">{{ __('app-queues::queue.reserved_date') }}</option>
                <option value="created_at">{{ __('app-queues::queue.created_date') }}</option>
                <option value="priority">{{ __('app-queues::queue.priority') }}</option>
                <option value="attempts">{{ __('app-queues::queue.attempts') }}</option>
              </select>
            </div>
            <div class="col-md-2 d-flex align-items-end">
              <span class="text-muted small w-100 text-center">{{ __('app-queues::queue.auto_filtering') }}</span>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Stats -->
  <div class="row g-3 mb-4" wire:poll.keep-alive.1s>
    <div class="col-md-3">
      <div class="card border-0 shadow-sm">
        <div class="card-body">
          <div class="d-flex justify-content-between align-items-center">
            <div>
              <h6 class="text-muted mb-2">{{ __('app-queues::queue.total_running') }}</h6>
              <h2 class="mb-0 text-info">{{ $this->totalRunning }}</h2>
            </div>
            <div class="bg-info bg-opacity-10 rounded p-3">
              <i class="bi bi-gear-fill fs-2 text-info"></i>
            </div>
          </div>
        </div>
      </div>
    </div>
    @foreach($this->queues as $queueName)
      <div class="col-md-3">
        <div class="card border-0 shadow-sm">
          <div class="card-body">
            <div class="d-flex justify-content-between align-items-center">
              <div>
                <h6 class="text-muted mb-2 ">{{ucwords($queueName) }}</h6>
                <h2 class="mb-0">{{$totalQ->get($queueName,0)}}</h2>
              </div>
              <div class="bg-danger bg-opacity-10 rounded p-3">
                <i class="bi bi-arrow-up-circle fs-2 text-danger"></i>
              </div>
            </div>
          </div>
        </div>
      </div>
    @endforeach
    <div class="col-md-3">
      <div class="card border-0 shadow-sm">
        <div class="card-body">
          <div class="d-flex justify-content-between align-items-center">
            <div>
              <h6 class="text-muted mb-2">{{ __('app-queues::queue.avg_processing_time') }}</h6>
              <h2 class="mb-0">{{ $this->avgProcessingTime }}</h2>
            </div>
            <div class="bg-warning bg-opacity-10 rounded p-3">
              <i class="bi bi-hourglass-split fs-2 text-warning"></i>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Running Jobs Table -->
  <div class="row">
    <div class="col-12">
      <div class="card border-0 shadow-sm">
        <div class="card-header bg-white border-bottom">
          <div class="d-flex justify-content-between align-items-center">
            <h5 class="card-title mb-0">
              <i class="bi bi-gear-fill text-info me-2"></i>
              {{ __('app-queues::queue.running_jobs_list') }}
            </h5>
            <span class="badge bg-info">{{ $runningJobs->total() }} {{ __('app-queues::queue.total') }}</span>
          </div>
        </div>
        <div class="card-body p-0">
          <div class="table-responsive">
            <table class="table table-hover mb-0">
              <thead class="table-light">
{{--              @php--}}
{{--                $ids = $runningJobs->pluck('id')->toJson(JSON_THROW_ON_ERROR);--}}
{{--              @endphp--}}
              <tr>
{{--                <th width="50">--}}
{{--                  <input--}}
{{--                    type="checkbox"--}}
{{--                    class="form-check-input"--}}
{{--                    :checked="{{$ids}}.length ? {{$ids}}.every((id) => isSelected(id)) : false"--}}
{{--                    @change="--}}
{{--                      if ($event.target.checked) {--}}
{{--                        {{$ids}}.forEach((id) => select(id));--}}
{{--                      } else {--}}
{{--                        {{$ids}}.forEach((id) => unselect(id));--}}
{{--                      }--}}
{{--                    "--}}
{{--                  >--}}
                </th>
                <th>{{ __('app-queues::queue.id') }}</th>
                <th>{{ __('app-queues::queue.job_name') }}</th>
                <th>{{ __('app-queues::queue.queue') }}</th>
                <th>{{ __('app-queues::queue.attempts') }}</th>
                <th>{{ __('app-queues::queue.reserved_at') }}</th>
                <th>{{ __('app-queues::queue.processing_time') }}</th>
                <th>{{ __('app-queues::queue.actions') }}</th>
              </tr>
              </thead>
              <tbody>
              @forelse($runningJobs as $job)
                @php
                  $reservedAt = $job->reserved_at ? Carbon::createFromTimestamp($job->reserved_at) : null;
                  $payloadData = $job->payload ? json_decode($job->payload, true, 512, JSON_THROW_ON_ERROR) : null;
                  $name = $payloadData['displayName'] ?? 'N/A';
                @endphp
                <tr>
{{--                  <td>--}}
{{--                    <input--}}
{{--                      type="checkbox"--}}
{{--                      class="form-check-input"--}}
{{--                      value="{{ $job->id }}"--}}
{{--                      @change="--}}
{{--                        if ($event.target.checked) {--}}
{{--                          select({{ $job->id }});--}}
{{--                        } else {--}}
{{--                          unselect({{ $job->id }});--}}
{{--                        }--}}
{{--                      "--}}
{{--                      :checked="isSelected({{ $job->id }})"--}}
{{--                    >--}}
{{--                  </td>--}}
                  <td><code>#{{ $job->id }}</code></td>
                  <td>
                    <div class="fw-semibold">{{ $name }}</div>
                    @if($job->payload)
                      <small class="text-muted">{{ Str::limit($job->payload, 50) }}</small>
                    @endif
                  </td>
                  <td>
                    <span class="badge bg-secondary">{{ $job->queue ?? 'default' }}</span>
                  </td>
                  <td>
                    <span class="badge bg-light text-dark">{{ $job->attempts ?? 0 }}</span>
                  </td>
                  <td>
                    <span class="text-muted small">{{ $reservedAt ? $reservedAt->diffForHumans() : 'N/A' }}</span>
                    <div class="text-muted small">{{ $reservedAt ? $reservedAt->format('Y-m-d H:i:s') : '' }}</div>
                  </td>
                  <td>
                    @if($reservedAt)
                      @php
                        $processingMinutes = number_format($reservedAt->diffInMinutes(now()),2);
                      @endphp
                      @if($processingMinutes < 5)
                        <span class="badge bg-success">{{ $processingMinutes }}m</span>
                      @elseif($processingMinutes < 30)
                        <span class="badge bg-warning">{{ $processingMinutes }}m</span>
                      @else
                        <span class="badge bg-danger">{{ $processingMinutes }}m</span>
                      @endif
                    @else
                      <span class="text-muted">-</span>
                    @endif
                  </td>
                  <td>
                    <div class="btn-group btn-group-sm" role="group">
                      <a href="{{route('app-queues.show',$job->id)}}"
                         class="btn btn-outline-secondary"
                         title="{{ __('app-queues::queue.view_details') }}">
                        <i class="bi bi-eye"></i>
                      </a>
                      {{--                      <button type="button" class="btn btn-outline-warning"--}}
                      {{--                              wire:click="releaseJob({{ $job->id }})"--}}
                      {{--                              wire:confirm="{{ __('app-queues::queue.confirm_release_job') }}"--}}
                      {{--                              wire:loading.attr="disabled"--}}
                      {{--                              title="{{ __('app-queues::queue.release') }}">--}}
                      {{--                        <i class="bi bi-arrow-counterclockwise"></i>--}}
                      {{--                      </button>--}}
                      <button
                        type="button"
                        class="btn btn-outline-danger"
                        wire:confirm-click="{{ __('app-queues::queue.confirm_cancel_job') }} | deleteJob({{ $job->id }})"
                        wire:loading.attr="disabled"
                        title="{{ __('app-queues::queue.cancel') }}"
                      >
                        <i class="bi bi-x-circle"></i>
                      </button>
                    </div>
                  </td>
                </tr>
              @empty
                <tr>
                  <td colspan="8" class="text-center py-5 text-muted">
                    <i class="bi bi-inbox fs-1 d-block mb-3"></i>
                    <h5>{{ __('app-queues::queue.no_running_jobs') }}</h5>
                    <p class="mb-0">{{ __('app-queues::queue.all_jobs_idle') }}</p>
                  </td>
                </tr>
              @endforelse
              </tbody>
            </table>
          </div>
        </div>
        @if($runningJobs->hasPages())
          <div class="card-footer bg-white border-top">
            <div class="d-flex justify-content-between align-items-center">
              <div class="text-muted small">
                {{ __('app-queues::queue.showing_entries', ['first' => $runningJobs->firstItem(), 'last' => $runningJobs->lastItem(), 'total' => $runningJobs->total()]) }}
              </div>
              {{ $runningJobs->links() }}
            </div>
          </div>
        @endif
      </div>
    </div>
  </div>

  <!-- Bulk Actions -->
{{--  <div class="row mt-3">--}}
{{--    <div class="col-12">--}}
{{--      <div class="card border-0 shadow-sm">--}}
{{--        <div class="card-body">--}}
{{--          <div class="d-flex align-items-center gap-2">--}}
{{--            <span class="text-muted">{{ __('app-queues::queue.with_selected') }}</span>--}}
{{--            --}}{{--            <button class="btn btn-sm btn-warning"--}}
{{--            --}}{{--                    wire:click="releaseSelected"--}}
{{--            --}}{{--                    wire:confirm="{{ __('app-queues::queue.confirm_release_selected') }}"--}}
{{--            --}}{{--                    wire:loading.attr="disabled"--}}
{{--            --}}{{--                    @if(empty($selected)) disabled @endif>--}}
{{--            --}}{{--              <span wire:loading.remove wire:target="releaseSelected">--}}
{{--            --}}{{--                <i class="bi bi-arrow-counterclockwise me-1"></i> {{ __('app-queues::queue.release') }}--}}
{{--            --}}{{--              </span>--}}
{{--            --}}{{--              <span wire:loading wire:target="releaseSelected">--}}
{{--            --}}{{--                <span class="spinner-border spinner-border-sm me-1"></span> {{ __('app-queues::queue.releasing') }}--}}
{{--            --}}{{--              </span>--}}
{{--            --}}{{--            </button>--}}
{{--            <button class="btn btn-sm btn-outline-danger"--}}
{{--                    wire:click="deleteSelected"--}}
{{--                    wire:confirm="{{ __('app-queues::queue.confirm_cancel_selected') }}"--}}
{{--                    wire:loading.attr="disabled"--}}
{{--                    @if(empty($selected)) disabled @endif>--}}
{{--              <span wire:loading.remove wire:target="deleteSelected">--}}
{{--                <i class="bi bi-x-circle me-1"></i> {{ __('app-queues::queue.cancel') }}--}}
{{--              </span>--}}
{{--              <span wire:loading wire:target="deleteSelected">--}}
{{--                <span class="spinner-border spinner-border-sm me-1"></span> {{ __('app-queues::queue.cancelling') }}--}}
{{--              </span>--}}
{{--            </button>--}}
{{--            <span--}}
{{--              class="ms-auto text-muted small">{{ __('app-queues::queue.selected_count', ['count' => count($selected)]) }}</span>--}}
{{--          </div>--}}
{{--        </div>--}}
{{--      </div>--}}
{{--    </div>--}}
{{--  </div>--}}
</div>

@push('styles')
  <style>
    .card {
      transition: transform 0.2s;
    }
    .table th {
      font-weight: 600;
      text-transform: uppercase;
      font-size: 0.875rem;
      letter-spacing: 0.5px;
    }

    .table tbody tr:hover {
      background-color: #f8f9fa;
    }
  </style>
@endpush
@script
<script>
  Alpine.data('table', () => ({
    $_selectedJobs: [],
    init() {

    },
    selectCount() {
      return this.$_selectedJobs.length;
    },
    select(id) {
      if (!this.isSelected(id)) {
        this.$_selectedJobs.push(id);
      }
    },
    unselect(id) {
      this.$_selectedJobs = this.$_selectedJobs.filter(jobId => jobId !== id);
    },
    unselectAll() {
      this.$_selectedJobs = [];
    },
    isSelected(id) {
      return this.$_selectedJobs.includes(id);
    },
    deleteSelected() {
      const message = "@lang('app-queues::queue.confirm_cancel_selected')";
      new Swal({
        text: message,
        icon: "warning",
        cancelButtonText: "@lang('dashboard.cancel')",
        showCancelButton: true,
        showCloseButton: true,
        confirmButtonText: '@lang('dashboard.yes')',
      }).then((result) => {
        if (result.isConfirmed) {
          $wire.deleteSelected(this.$_selectedJobs).then(() => {
            this.unselectAll();
          });
        }
      })
    },
  }));
</script>
@endscript

