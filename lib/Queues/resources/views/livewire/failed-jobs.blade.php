@php
  use Illuminate\Support\Carbon;
 $failedJobs =  $this->failedJobs
@endphp

<div class="" x-data="table">
  <!-- Header -->
  <div class="row mb-4">
    <div class="col-12">
      <div class="d-flex justify-content-between align-items-center">
        <div>
          <h1 class="h2 mb-2">{{ __('app-queues::queue.failed_jobs_title') }}</h1>
          <p class="text-muted mb-0">{{ __('app-queues::queue.failed_jobs_subtitle') }}</p>
        </div>
        <div class="d-flex gap-2">
          <button class="btn btn-primary"
                  wire:confirm-click="{{ __('app-queues::queue.confirm_retry_all_failed') }} | retryAllFailed"
                  wire:loading.attr="disabled">
                        <span wire:loading.remove wire:target="retryAllFailed">
                            <i class="bi bi-arrow-counterclockwise me-1"></i> {{ __('app-queues::queue.retry_all') }}
                        </span>
            <span wire:loading wire:target="retryAllFailed">
                            <span class="spinner-border spinner-border-sm me-1"></span> {{ __('app-queues::queue.retrying') }}
                        </span>
          </button>
          <button class="btn btn-outline-danger"
                  wire:confirm-click="{{ __('app-queues::queue.confirm_clear_all_failed') }} | clearAllFailed"
                  wire:loading.attr="disabled">
                        <span wire:loading.remove wire:target="clearAllFailed">
                            <i class="bi bi-trash me-1"></i> {{ __('app-queues::queue.clear_all') }}
                        </span>
            <span wire:loading wire:target="clearAllFailed">
                            <span class="spinner-border spinner-border-sm me-1"></span> {{ __('app-queues::queue.clearing') }}
                        </span>
          </button>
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
              <label class="form-label">{{ __('app-queues::queue.date_range') }}</label>
              <select wire:model.live="date_range" class="form-select">
                <option value="">{{ __('app-queues::queue.all_time') }}</option>
                <option value="today">{{ __('app-queues::queue.today') }}</option>
                <option value="week">{{ __('app-queues::queue.this_week') }}</option>
                <option value="month">{{ __('app-queues::queue.this_month') }}</option>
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
    <div class="col-md-4">
      <div class="card border-0 shadow-sm">
        <div class="card-body">
          <div class="d-flex justify-content-between align-items-center">
            <div>
              <h6 class="text-muted mb-2">{{ __('app-queues::queue.total_failed') }}</h6>
              <h2 class="mb-0 text-danger">{{ $this->failedTotal }}</h2>
            </div>
            <div class="bg-danger bg-opacity-10 rounded p-3">
              <i class="bi bi-exclamation-triangle fs-2 text-danger"></i>
            </div>
          </div>
        </div>
      </div>
    </div>
    <div class="col-md-4">
      <div class="card border-0 shadow-sm">
        <div class="card-body">
          <div class="d-flex justify-content-between align-items-center">
            <div>
              <h6 class="text-muted mb-2">{{ __('app-queues::queue.failed_today') }}</h6>
              <h2 class="mb-0">{{ $this->failedToday }}</h2>
            </div>
            <div class="bg-warning bg-opacity-10 rounded p-3">
              <i class="bi bi-calendar-x fs-2 text-warning"></i>
            </div>
          </div>
        </div>
      </div>
    </div>
    <div class="col-md-4">
      <div class="card border-0 shadow-sm">
        <div class="card-body">
          <div class="d-flex justify-content-between align-items-center">
            <div>
              <h6 class="text-muted mb-2">{{ __('app-queues::queue.failed_this_week') }}</h6>
              <h2 class="mb-0">{{ $this->failedThisWeek }}</h2>
            </div>
            <div class="bg-info bg-opacity-10 rounded p-3">
              <i class="bi bi-calendar-week fs-2 text-info"></i>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Failed Jobs Table -->
  <div class="row">
    <div class="col-12">
      <div class="card border-0 shadow-sm">
        <div class="card-header bg-white border-bottom">
          <div class="d-flex justify-content-between align-items-center">
            <h5 class="card-title mb-0">
              <i class="bi bi-exclamation-circle text-danger me-2"></i>
              {{ __('app-queues::queue.failed_jobs_list') }}
            </h5>
            <span class="badge bg-danger">{{ $failedJobs->total() }} {{ __('app-queues::queue.total') }}</span>
          </div>
        </div>
        <div class="card-body p-0">
          <div class="table-responsive">
            <table class="table table-hover mb-0">
              <thead class="table-light">
              @php
                $ids = $failedJobs->pluck('id')->toJson(JSON_THROW_ON_ERROR);
              @endphp
              <tr>
                <th width="50">
                  <input
                    type="checkbox"
                    class="form-check-input"
                    :checked="{{$ids}}.length ? {{$ids}}.every((id) => isSelected(id)) : false"
                    @change="
                      if ($event.target.checked) {
                        {{$ids}}.forEach((id) => select(id));
                      } else {
                        {{$ids}}.forEach((id) => unselect(id));
                      }
                    "
                  >
                </th>
                <th>{{ __('app-queues::queue.id') }}</th>
                <th>{{ __('app-queues::queue.job_name') }}</th>
                <th>{{ __('app-queues::queue.queue') }}</th>
                <th>{{ __('app-queues::queue.exception') }}</th>
                <th>{{ __('app-queues::queue.failed_at') }}</th>
                <th>{{ __('app-queues::queue.actions') }}</th>
              </tr>
              </thead>
              <tbody>
              @forelse($failedJobs as $job)
                @php
                  $createdAt = $job->failed_at ? Carbon::parse($job->failed_at) : null;
                  $payloadData = $job->payload ? json_decode($job->payload, true, 512, JSON_THROW_ON_ERROR) : null;
                  $name = $payloadData['displayName'] ?? 'N/A';
                @endphp
                <tr>
                  <td>
                    <input
                      type="checkbox"
                      class="form-check-input"
                      value="{{ $job->id }}"
                      @change="
                        if ($event.target.checked) {
                          select({{ $job->id }});
                        } else {
                          unselect({{ $job->id }});
                        }
                      "
                      :checked="isSelected({{ $job->id }})"
                    >
                  </td>
                  <td><code>#{{ $job->id }}</code></td>
                  <td>
                    <div class="fw-semibold">{{ $name }}</div>
                    @if($job->payload)
                      <small class="text-muted">{{ Str::limit($job->payload, 50) }}</small>
                    @endif
                  </td>
                  <td><span class="badge bg-secondary">{{ $job->queue }}</span></td>
                  <td>
                    <div class="text-danger small">
                      <i class="bi bi-bug me-1"></i>
                      {{ $job->exception ? Str::limit($job->exception, 50) : __('app-queues::queue.unknown_error') }}
                    </div>
                  </td>
                  <td>
                    <span class="text-muted small">{{ $createdAt ? $createdAt->diffForHumans() : 'N/A' }}</span>
                    <div class="text-muted small">{{ $createdAt ? $createdAt->format('Y-m-d H:i:s') : '' }}</div>
                  </td>
                  <td>
                    <div class="btn-group btn-group-sm" role="group">
                      <button type="button" class="btn btn-outline-primary"
                              wire:confirm-click="{{ __('app-queues::queue.confirm_retry_job') }} | retryJob({{ $job->id }})"
                              wire:loading.attr="disabled"
                              title="{{ __('app-queues::queue.retry') }}">
                        <i class="bi bi-arrow-counterclockwise"></i>
                      </button>
                      <a href="{{route('app-queues.failed.show',$job->id)}}"
                         class="btn btn-outline-secondary"
                         wire:navigate
                         title="{{ __('app-queues::queue.view_details') }}">
                        <i class="bi bi-eye"></i>
                      </a>
                      <button type="button" class="btn btn-outline-danger"
                              wire:confirm-click="{{ __('app-queues::queue.confirm_delete_job') }} | deleteJob({{ $job->id }})"
                              wire:loading.attr="disabled"
                              title="{{ __('app-queues::queue.delete') }}">
                        <i class="bi bi-trash"></i>
                      </button>
                    </div>
                  </td>
                </tr>
              @empty
                <tr>
                  <td colspan="7" class="text-center py-5 text-muted">
                    <i class="bi bi-check-circle fs-1 d-block mb-3 text-success"></i>
                    <h5>{{ __('app-queues::queue.no_failed_jobs') }}</h5>
                    <p class="mb-0">{{ __('app-queues::queue.all_jobs_successful') }}</p>
                  </td>
                </tr>
              @endforelse
              </tbody>
            </table>
          </div>
        </div>
        @if($failedJobs->hasPages())
          <div class="card-footer bg-white border-top">
            <div class="d-flex justify-content-between align-items-center">
              <div class="text-muted small">
                {{ __('app-queues::queue.showing_entries', ['first' => $failedJobs->firstItem(), 'last' => $failedJobs->lastItem(), 'total' => $failedJobs->total()]) }}
              </div>
              {{ $failedJobs->links() }}
            </div>
          </div>
        @endif
      </div>
    </div>
  </div>

  <!-- Bulk Actions -->
  <div class="row mt-3">
    <div class="col-12">
      <div class="card border-0 shadow-sm">
        <div class="card-body">
          <div class="d-flex align-items-center gap-2">
            <span class="text-muted">{{ __('app-queues::queue.with_selected') }}</span>
            <button
              class="btn btn-sm btn-primary"
              @click="retrySelected()"
              wire:loading.attr="disabled"
              :disabled="selectCount() === 0"
            >
              <span wire:loading.remove wire:target="retrySelected">
                  <i class="bi bi-arrow-counterclockwise me-1"></i> {{ __('app-queues::queue.retry') }}
              </span>
              <span wire:loading wire:target="retrySelected">
                  <span class="spinner-border spinner-border-sm me-1"></span> {{ __('app-queues::queue.retrying') }}
              </span>
            </button>
            <button
              class="btn btn-sm btn-outline-danger"
              @click="deleteSelected()"
              wire:loading.attr="disabled"
              :disabled="selectCount() === 0"
            >
                <span wire:loading.remove wire:target="deleteSelected">
                    <i class="bi bi-trash me-1"></i> {{ __('app-queues::queue.delete') }}
                </span>
              <span wire:loading wire:target="deleteSelected">
                <span class="spinner-border spinner-border-sm me-1"></span> {{ __('app-queues::queue.deleting') }}
              </span>
            </button>
            <span
              class="ms-auto text-muted small"
              x-text="'{{ __('app-queues::queue.selected_count', ['count' => ':count']) }}'.replace(':count',selectCount())"></span>
          </div>
        </div>
      </div>
    </div>
  </div>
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
    retrySelected() {
      const message = "@lang('app-queues::queue.confirm_retry_selected')";
      new Swal({
        text: message,
        icon: "warning",
        cancelButtonText: "@lang('dashboard.cancel')",
        showCancelButton: true,
        showCloseButton: true,
        confirmButtonText: '@lang('dashboard.yes')',
      }).then((result) => {
        if (result.isConfirmed) {
          $wire.retrySelected(this.$_selectedJobs).then(() => {
            this.unselectAll();
          });
        }
      })
    },
    deleteSelected() {
      const message = "@lang('app-queues::queue.confirm_delete_selected')";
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
