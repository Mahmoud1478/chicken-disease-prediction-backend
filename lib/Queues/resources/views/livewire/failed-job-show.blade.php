@php use Illuminate\Support\Carbon; @endphp

<div class="">
  @if(!$job)
    <div class="row">
      <div class="col-12">
        <div class="alert alert-danger">
          <i class="bi bi-exclamation-triangle me-2"></i>
          {{ __('app-queues::queue.job_not_found') }}
        </div>
      </div>
    </div>
  @else
    <!-- Header -->
    <div class="row mb-4">
      <div class="col-12">
        <div class="d-flex justify-content-between align-items-center">
          <div>
            <nav aria-label="breadcrumb">
              <ol class="breadcrumb mb-2">
                <li class="breadcrumb-item">
                  <a wire:navigate href="{{ route('app-queues.failed.index') }}">
                    {{ __('app-queues::queue.failed_jobs_title') }}
                  </a>
                </li>
                <li class="breadcrumb-item active" aria-current="page">{{ __('app-queues::queue.job_details') }}</li>
              </ol>
            </nav>
            <h1 class="h2 mb-2">{{ __('app-queues::queue.failed_job_details') }} #{{ $job->id }}</h1>
            <p class="text-muted mb-0">{{ __('app-queues::queue.failed_job_subtitle') }}</p>
          </div>
          <div class="d-flex gap-2">
            <button class="btn btn-primary"
                    wire:click="retryJob"
                    wire:confirm="{{ __('app-queues::queue.confirm_retry_job') }}"
                    wire:loading.attr="disabled">
                        <span wire:loading.remove wire:target="retryJob">
                            <i class="bi bi-arrow-counterclockwise me-1"></i> {{ __('app-queues::queue.retry') }}
                        </span>
              <span wire:loading wire:target="retryJob">
                            <span class="spinner-border spinner-border-sm me-1"></span> {{ __('app-queues::queue.retrying') }}
                        </span>
            </button>
            <button class="btn btn-outline-danger"
                    wire:confirm-click="{{ __('app-queues::queue.confirm_delete_job') }} | deleteJob"
                    wire:loading.attr="disabled">
                        <span wire:loading.remove wire:target="deleteJob">
                            <i class="bi bi-trash me-1"></i> {{ __('app-queues::queue.delete') }}
                        </span>
              <span wire:loading wire:target="deleteJob">
                            <span class="spinner-border spinner-border-sm me-1"></span> {{ __('app-queues::queue.deleting') }}
                        </span>
            </button>
          </div>
        </div>
      </div>
    </div>

    <!-- Job Information Cards -->
    <div class="row g-3 mb-4">
      <!-- Basic Information -->
      <div class="col-md-6">
        <div class="card border-0 shadow-sm h-100">
          <div class="card-header bg-white border-bottom">
            <h5 class="card-title mb-0">
              <i class="bi bi-info-circle text-primary me-2"></i>
              {{ __('app-queues::queue.basic_information') }}
            </h5>
          </div>
          <div class="card-body">
            <dl class="row mb-0">
              <dt class="col-sm-4">{{ __('app-queues::queue.id') }}</dt>
              <dd class="col-sm-8"><code>#{{ $job->id }}</code></dd>

              <dt class="col-sm-4">{{ __('app-queues::queue.uuid') }}</dt>
              <dd class="col-sm-8"><code>{{ $job->uuid }}</code></dd>

              <dt class="col-sm-4">{{ __('app-queues::queue.queue') }}</dt>
              <dd class="col-sm-8"><span class="badge bg-secondary">{{ $job->queue }}</span></dd>

              <dt class="col-sm-4">{{ __('app-queues::queue.connection') }}</dt>
              <dd class="col-sm-8"><span class="badge bg-info">{{ $job->connection }}</span></dd>

              <dt class="col-sm-4">{{ __('app-queues::queue.failed_at') }}</dt>
              <dd class="col-sm-8">
                @php
                  $failedAt = $job->failed_at ? Carbon::parse($job->failed_at) : null;
                @endphp
                @if($failedAt)
                  <span class="text-muted">{{ $failedAt->diffForHumans() }}</span>
                  <div class="small text-muted">{{ $failedAt->format('Y-m-d H:i:s') }}</div>
                @else
                  <span class="text-muted">N/A</span>
                @endif
              </dd>
            </dl>
          </div>
        </div>
      </div>

      <!-- Job Name -->
      <div class="col-md-6">
        <div class="card border-0 shadow-sm h-100">
          <div class="card-header bg-white border-bottom">
            <h5 class="card-title mb-0">
              <i class="bi bi-briefcase text-success me-2"></i>
              {{ __('app-queues::queue.job_information') }}
            </h5>
          </div>
          <div class="card-body">
            <dl class="row mb-0">
              <dt class="col-sm-4">{{ __('app-queues::queue.job_name') }}</dt>
              <dd class="col-sm-8">
                <div class="fw-semibold">{{ $payload['displayName'] ?? 'N/A' }}</div>
              </dd>

              <dt class="col-sm-4">{{ __('app-queues::queue.job_class') }}</dt>
              <dd class="col-sm-8">
                @if(isset($payload['data']['commandName']))
                  <code class="small">{{ $payload['data']['commandName'] }}</code>
                @else
                  <span class="text-muted">N/A</span>
                @endif
              </dd>

              <dt class="col-sm-4">{{ __('app-queues::queue.attempts') }}</dt>
              <dd class="col-sm-8">
                <span class="badge bg-warning">{{ $payload['maxTries'] ?? 'N/A' }}</span>
              </dd>

              <dt class="col-sm-4">{{ __('app-queues::queue.timeout') }}</dt>
              <dd class="col-sm-8">
                <span class="badge bg-secondary">{{ $payload['timeout'] ?? 'N/A' }}s</span>
              </dd>
            </dl>
          </div>
        </div>
      </div>
    </div>

    <!-- Exception Details -->
    <div class="row mb-4">
      <div class="col-12">
        <div class="card border-0 shadow-sm border-danger border-2">
          <div class="card-header bg-danger bg-opacity-10 border-bottom border-danger">
            <h5 class="card-title mb-0 text-danger">
              <i class="bi bi-exclamation-triangle me-2"></i>
              {{ __('app-queues::queue.exception_details') }}
            </h5>
          </div>
          <div class="card-body">
            @if($exception)
              <pre class="bg-light p-3 rounded mb-0" style="max-height: 400px; overflow-y: auto;"><code
                  class="text-danger small">{{ $exception }}</code></pre>
            @else
              <p class="text-muted mb-0">{{ __('app-queues::queue.no_exception_available') }}</p>
            @endif
          </div>
        </div>
      </div>
    </div>

    <!-- Payload Details -->
    <div class="row mb-4">
      <div class="col-12">
        <div class="card border-0 shadow-sm">
          <div class="card-header bg-white border-bottom">
            <div class="d-flex justify-content-between align-items-center">
              <h5 class="card-title mb-0">
                <i class="bi bi-code-square text-info me-2"></i>
                {{ __('app-queues::queue.payload_data') }}
              </h5>
              <button class="btn btn-sm btn-outline-secondary" onclick="copyPayload()">
                <i class="bi bi-clipboard me-1"></i>
                {{ __('app-queues::queue.copy') }}
              </button>
            </div>
          </div>
          <div class="card-body">
            @if($payload)
              <pre id="payload-content" class="bg-light p-3 rounded mb-0"
                   style="max-height: 500px; overflow-y: auto;"><code
                  class="small">{{ json_encode($payload, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) }}</code></pre>
            @else
              <p class="text-muted mb-0">{{ __('app-queues::queue.no_payload_available') }}</p>
            @endif
          </div>
        </div>
      </div>
    </div>

    <!-- Raw Payload -->
    <div class="row mb-4">
      <div class="col-12">
        <div class="card border-0 shadow-sm">
          <div class="card-header bg-white border-bottom">
            <div class="d-flex justify-content-between align-items-center">
              <h5 class="card-title mb-0">
                <i class="bi bi-file-text text-secondary me-2"></i>
                {{ __('app-queues::queue.raw_payload') }}
              </h5>
              <button class="btn btn-sm btn-outline-secondary" onclick="copyRawPayload()">
                <i class="bi bi-clipboard me-1"></i>
                {{ __('app-queues::queue.copy') }}
              </button>
            </div>
          </div>
          <div class="card-body">
            <pre id="raw-payload-content" class="bg-light p-3 rounded mb-0"
                 style="max-height: 300px; overflow-y: auto;"><code class="small">{{ $job->payload }}</code></pre>
          </div>
        </div>
      </div>
    </div>
  @endif
</div>

@push('scripts')
  <script>
    function copyPayload() {
      const content = document.getElementById('payload-content');
      const text = content.textContent;

      navigator.clipboard.writeText(text).then(() => {
        new Swal({
          icon: 'success',
          title: '{{ __('app-queues::queue.copied') }}',
          text: '{{ __('app-queues::queue.payload_copied') }}',
          timer: 2000,
          showConfirmButton: false
        });
      }).catch(err => {
        new Swal({
          icon: 'error',
          title: '{{ __('app-queues::queue.error') }}',
          text: '{{ __('app-queues::queue.copy_failed') }}',
        });
      });
    }

    function copyRawPayload() {
      const content = document.getElementById('raw-payload-content');
      const text = content.textContent;

      navigator.clipboard.writeText(text).then(() => {
        new Swal({
          icon: 'success',
          title: '{{ __('app-queues::queue.copied') }}',
          text: '{{ __('app-queues::queue.raw_payload_copied') }}',
          timer: 2000,
          showConfirmButton: false
        });
      }).catch(err => {
        new Swal({
          icon: 'error',
          title: '{{ __('app-queues::queue.error') }}',
          text: '{{ __('app-queues::queue.copy_failed') }}',
        });
      });
    }
  </script>
@endpush

@push('styles')
  <style>
    .card {
      transition: transform 0.2s;
    }

    pre {
      white-space: pre-wrap;
      word-wrap: break-word;
    }

    code {
      font-size: 0.875rem;
      line-height: 1.5;
    }

    dl dt {
      font-weight: 600;
      margin-bottom: 0.5rem;
    }

    dl dd {
      margin-bottom: 1rem;
    }

    dl dd:last-child {
      margin-bottom: 0;
    }
  </style>
@endpush
