@php use Illuminate\Support\Carbon; @endphp

<div class="" wire:poll.keep-alive.1s>
  <!-- Statistics Cards -->
  <div class="row g-3 mb-4">
    <div class="col-md-4">
      <div class="card border-0 shadow-sm">
        <div class="card-body">
          <div class="d-flex justify-content-between align-items-center">
            <div>
              <h6 class="text-muted mb-2">{{ __('app-queues::queue.pending_jobs') }}</h6>
              <h2 class="mb-0">{{ $this->pendingJobs }}</h2>
            </div>
            <div class="bg-primary bg-opacity-10 rounded p-3">
              <i class="bi bi-hourglass-split fs-2 text-primary"></i>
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
              <h6 class="text-muted mb-2">{{ __('app-queues::queue.processing') }}</h6>
              <h2 class="mb-0">{{ $this->processingJobs }}</h2>
            </div>
            <div class="bg-info bg-opacity-10 rounded p-3">
              <i class="bi bi-gear-fill fs-2 text-info"></i>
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
              <h6 class="text-muted mb-2">{{ __('app-queues::queue.failed_jobs') }}</h6>
              <h2 class="mb-0">{{ $this->failedJobs }}</h2>
            </div>
            <div class="bg-danger bg-opacity-10 rounded p-3">
              <i class="bi bi-x-circle-fill fs-2 text-danger"></i>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Queue Controls -->
  <div class="row mb-4">
    <div class="col-12">
      <div class="card border-0 shadow-sm">
        <div class="card-body">
          <h5 class="card-title mb-3">{{ __('app-queues::queue.queue_controls') }}</h5>
          <div class="d-flex flex-wrap gap-2">
            <button
              class="btn btn-primary"
              wire:confirm-click="{{ __('app-queues::queue.confirm_restart_queue') }} |restartQueue"
              wire:loading.attr="disabled">
                <span wire:loading.remove wire:target="restartQueue">
                    <i class="bi bi-arrow-clockwise me-1"></i> {{ __('app-queues::queue.restart_queue') }}
                </span>
              <span wire:loading wire:target="restartQueue">
                  <span class="spinner-border spinner-border-sm me-1"></span> {{ __('app-queues::queue.restarting') }}
              </span>
            </button>
            <button
              class="btn btn-danger"
              wire:confirm-click="{{ __('app-queues::queue.confirm_clear_failed_jobs') }} |clearFailedJobs"
              wire:loading.attr="disabled">
                                <span wire:loading.remove wire:target="clearFailedJobs">
                                    <i class="bi bi-trash me-1"></i> {{ __('app-queues::queue.clear_failed_jobs') }}
                                </span>
              <span wire:loading wire:target="clearFailedJobs">
                                    <span class="spinner-border spinner-border-sm me-1"></span> {{ __('app-queues::queue.clearing') }}
                                </span>
            </button>
            <button
              class="btn btn-outline-primary"
              wire:confirm-click="{{ __('app-queues::queue.confirm_retry_failed_jobs') }} |retryFailedJobs"
              wire:loading.attr="disabled">
                <span wire:loading.remove wire:target="retryFailedJobs">
                    <i class="bi bi-arrow-counterclockwise me-1"></i> {{ __('app-queues::queue.retry_failed') }}
                </span>
              <span wire:loading wire:target="retryFailedJobs">
                  <span class="spinner-border spinner-border-sm me-1"></span> {{ __('app-queues::queue.retrying') }}
                </span>
            </button>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Recent Jobs Table -->
  <div class="row">
    <div class="col-12">
      <div class="card border-0 shadow-sm">
        <div class="card-header">
          <div class="d-flex justify-content-between align-items-center">
            <h5 class="card-title mb-0 text-white">{{ __('app-queues::queue.recent_jobs') }}</h5>
            <div class="input-group" style="width: 300px;">
                                <span class="input-group-text bg-white">
                                    <i class="bi bi-search"></i>
                                </span>
              <input type="text" class="form-control border-start-0"
                     placeholder="{{ __('app-queues::queue.search_jobs') }}">
            </div>
          </div>
        </div>
        <div class="card-body p-0">
          <div class="table-responsive">
            <table class="table table-hover mb-0">
              <thead class="table-light">
              <tr>
                <th>{{ __('app-queues::queue.id') }}</th>
                <th>{{ __('app-queues::queue.job_name') }}</th>
                <th>{{ __('app-queues::queue.queue') }}</th>
                <th>{{ __('app-queues::queue.status') }}</th>
                <th>{{ __('app-queues::queue.attempts') }}</th>
                <th>{{ __('app-queues::queue.created_at') }}</th>
                <th>{{ __('app-queues::queue.actions') }}</th>
              </tr>
              </thead>
              <tbody>
              @forelse($this->recentJobs as $job)
                @php
                  $createdAt = $job->created_at ? Carbon::createFromTimestamp($job->created_at) : null;
                  $payloadData = $job->payload ? json_decode($job->payload, true, 512, JSON_THROW_ON_ERROR) : null;
                  $name = $payloadData['displayName'] ?? 'N/A';
                @endphp
                <tr>
                  <td><code>{{ $job->id }}</code></td>
                  <td>{{ $name }}</td>
                  <td><span class="badge bg-secondary">{{ $job->queue }}</span></td>
                  <td>
                    @if($job->reserved_at)
                      <span class="badge bg-info">{{ __('app-queues::queue.status_processing') }}</span>
                    @else
                      <span class="badge bg-warning">{{ __('app-queues::queue.status_pending') }}</span>
                    @endif
                  </td>
                  <td>{{ $job->attempts ?? 0 }}</td>
                  <td>{{ $createdAt ? $createdAt->diffForHumans() : 'N/A' }}</td>
                  <td>
                    <div class="btn-group btn-group-sm" role="group">
                      <a
                        href="{{route('app-queues.show',$job->id)}}" class="btn btn-outline-primary" wire:navigate>
                        <i class="bi bi-eye"></i>
                      </a>
                      <button type="button" class="btn btn-outline-danger"
                              wire:confirm-click="@lang('app-queues::queue.confirm_delete_job') | destroy('{{$job->id}}')"
                              wire:loading.attr="disabled">
                        <i class="bi bi-trash"></i>
                      </button>
                    </div>
                  </td>
                </tr>
              @empty
                <tr>
                  <td colspan="7" class="text-center py-4 text-muted">
                    <i class="bi bi-inbox fs-1 d-block mb-2"></i>
                    {{ __('app-queues::queue.no_jobs_found') }}
                  </td>
                </tr>
              @endforelse
              </tbody>
            </table>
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

    .card:hover {
      transform: translateY(-2px);
    }

    .table th {
      font-weight: 600;
      text-transform: uppercase;
      font-size: 0.875rem;
      letter-spacing: 0.5px;
    }

  </style>
@endpush

@push('scripts')
  <script>
    function viewJob(jobId) {
      // Add your view job logic here
      console.log('Viewing job:', jobId);
    }

    // Listen for refresh event
    window.addEventListener('dashboard-refreshed', event => {
      // Optional: Show a toast notification
      console.log('Dashboard refreshed');
    });
  </script>
@endpush
