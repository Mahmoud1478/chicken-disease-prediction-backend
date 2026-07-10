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
                  <a wire:navigate href="{{ route('app-queues.running.index') }}">
                    {{ __('app-queues::queue.running_jobs_title') }}
                  </a>
                </li>
                <li class="breadcrumb-item active" aria-current="page">{{ __('app-queues::queue.job_details') }}</li>
              </ol>
            </nav>
            <h1 class="h2 mb-2">
              <span class="badge bg-info me-2">
                <i class="bi bi-gear-fill me-1"></i>
                {{ __('app-queues::queue.processing') }}
              </span>
              {{ __('app-queues::queue.running_job_details') }} #{{ $job->id }}
            </h1>
            <p class="text-muted mb-0">{{ __('app-queues::queue.running_job_subtitle') }}</p>
          </div>
          <div class="d-flex gap-2">
            <button class="btn btn-warning"
                    wire:click="releaseJob"
                    wire:confirm="{{ __('app-queues::queue.confirm_release_job') }}"
                    wire:loading.attr="disabled">
              <span wire:loading.remove wire:target="releaseJob">
                <i class="bi bi-arrow-counterclockwise me-1"></i> {{ __('app-queues::queue.release') }}
              </span>
              <span wire:loading wire:target="releaseJob">
                <span class="spinner-border spinner-border-sm me-1"></span> {{ __('app-queues::queue.releasing') }}
              </span>
            </button>
            <button class="btn btn-outline-danger"
                    wire:click="cancelJob"
                    wire:confirm="{{ __('app-queues::queue.confirm_cancel_job') }}"
                    wire:loading.attr="disabled">
              <span wire:loading.remove wire:target="cancelJob">
                <i class="bi bi-x-circle me-1"></i> {{ __('app-queues::queue.cancel') }}
              </span>
              <span wire:loading wire:target="cancelJob">
                <span class="spinner-border spinner-border-sm me-1"></span> {{ __('app-queues::queue.cancelling') }}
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
        <div class="card border-0 shadow-sm h-100 border-info border-2">
          <div class="card-header bg-info bg-opacity-10 border-bottom border-info">
            <h5 class="card-title mb-0 text-info">
              <i class="bi bi-info-circle me-2"></i>
              {{ __('app-queues::queue.basic_information') }}
            </h5>
          </div>
          <div class="card-body">
            <dl class="row mb-0">
              <dt class="col-sm-4">{{ __('app-queues::queue.id') }}</dt>
              <dd class="col-sm-8"><code>#{{ $job->id }}</code></dd>

              <dt class="col-sm-4">{{ __('app-queues::queue.queue') }}</dt>
              <dd class="col-sm-8"><span class="badge bg-secondary">{{ $job->queue ?? 'default' }}</span></dd>

              <dt class="col-sm-4">{{ __('app-queues::queue.status') }}</dt>
              <dd class="col-sm-8">
                <span class="badge bg-info">
                  <i class="bi bi-gear-fill me-1 spinner-grow spinner-grow-sm"></i>
                  {{ __('app-queues::queue.processing') }}
                </span>
              </dd>

              <dt class="col-sm-4">{{ __('app-queues::queue.attempts') }}</dt>
              <dd class="col-sm-8">
                <span class="badge bg-light text-dark">{{ $job->attempts ?? 0 }}</span>
              </dd>

              <dt class="col-sm-4">{{ __('app-queues::queue.created_at') }}</dt>
              <dd class="col-sm-8">
                @php
                  $createdAt = $job->created_at ? Carbon::createFromTimestamp($job->created_at) : null;
                @endphp
                @if($createdAt)
                  <span class="text-muted">{{ $createdAt->diffForHumans() }}</span>
                  <div class="small text-muted">{{ $createdAt->format('Y-m-d H:i:s') }}</div>
                @else
                  <span class="text-muted">N/A</span>
                @endif
              </dd>

              <dt class="col-sm-4">{{ __('app-queues::queue.reserved_at') }}</dt>
              <dd class="col-sm-8">
                @php
                  $reservedAt = $job->reserved_at ? Carbon::createFromTimestamp($job->reserved_at) : null;
                @endphp
                @if($reservedAt)
                  <span class="text-muted">{{ $reservedAt->diffForHumans() }}</span>
                  <div class="small text-muted">{{ $reservedAt->format('Y-m-d H:i:s') }}</div>
                @else
                  <span class="text-muted">N/A</span>
                @endif
              </dd>

              <dt class="col-sm-4">{{ __('app-queues::queue.available_at') }}</dt>
              <dd class="col-sm-8">
                @php
                  $availableAt = $job->available_at ? Carbon::createFromTimestamp($job->available_at) : null;
                @endphp
                @if($availableAt)
                  <span class="text-muted">{{ $availableAt->diffForHumans() }}</span>
                  <div class="small text-muted">{{ $availableAt->format('Y-m-d H:i:s') }}</div>
                @else
                  <span class="text-muted">N/A</span>
                @endif
              </dd>
            </dl>
          </div>
        </div>
      </div>

      <!-- Job Details -->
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

              <dt class="col-sm-4">{{ __('app-queues::queue.max_tries') }}</dt>
              <dd class="col-sm-8">
                <span class="badge bg-warning">{{ $payload['maxTries'] ?? 'N/A' }}</span>
              </dd>

              <dt class="col-sm-4">{{ __('app-queues::queue.timeout') }}</dt>
              <dd class="col-sm-8">
                <span class="badge bg-secondary">{{ $payload['timeout'] ?? 'N/A' }}s</span>
              </dd>

              @if($createdAt)
                <dt class="col-sm-4">{{ __('app-queues::queue.wait_time') }}</dt>
                <dd class="col-sm-8">
                  @php
                    $waitMinutes = $createdAt->diffInMinutes($reservedAt ?? now());
                  @endphp
                  <span class="badge bg-secondary">{{ $waitMinutes }} minutes</span>
                </dd>
              @endif

              @if($reservedAt)
                <dt class="col-sm-4">{{ __('app-queues::queue.processing_time') }}</dt>
                <dd class="col-sm-8">
                  @php
                    $processingMinutes = $reservedAt->diffInMinutes(now());
                  @endphp
                  @if($processingMinutes < 5)
                    <span class="badge bg-success">{{ $processingMinutes }} minutes</span>
                  @elseif($processingMinutes < 30)
                    <span class="badge bg-warning">{{ $processingMinutes }} minutes</span>
                  @else
                    <span class="badge bg-danger">{{ $processingMinutes }} minutes (Stuck?)</span>
                  @endif
                </dd>
              @endif
            </dl>
          </div>
        </div>
      </div>
    </div>

    <!-- Processing Status Alert -->
    @if($reservedAt && $reservedAt->diffInMinutes(now()) > 30)
      <div class="row mb-4">
        <div class="col-12">
          <div class="alert alert-warning border-warning" role="alert">
            <div class="d-flex align-items-center">
              <i class="bi bi-exclamation-triangle fs-4 me-3"></i>
              <div>
                <h5 class="alert-heading mb-1">{{ __('app-queues::queue.long_running_job') }}</h5>
                <p class="mb-0">{{ __('app-queues::queue.long_running_job_message') }}</p>
              </div>
            </div>
          </div>
        </div>
      </div>
    @endif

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
              <pre id="payload-content" class="bg-light p-3 rounded mb-0" style="max-height: 500px; overflow-y: auto;"><code class="small">{{ json_encode($payload, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) }}</code></pre>
            @else
              <p class="text-muted mb-0">{{ __('app-queues::queue.no_payload_available') }}</p>
            @endif
          </div>
        </div>
      </div>
    </div>

    <!-- Job Data (if available) -->
    @if(isset($payload['data']['command']))
      <div class="row mb-4">
        <div class="col-12">
          <div class="card border-0 shadow-sm">
            <div class="card-header bg-white border-bottom">
              <div class="d-flex justify-content-between align-items-center">
                <h5 class="card-title mb-0">
                  <i class="bi bi-database text-primary me-2"></i>
                  {{ __('app-queues::queue.command_data') }}
                </h5>
                <button class="btn btn-sm btn-outline-secondary" onclick="copyCommandData()">
                  <i class="bi bi-clipboard me-1"></i>
                  {{ __('app-queues::queue.copy') }}
                </button>
              </div>
            </div>
            <div class="card-body">
              <pre id="command-content" class="bg-light p-3 rounded mb-0" style="max-height: 400px; overflow-y: auto;"><code class="small">{{ $payload['data']['command'] }}</code></pre>
            </div>
          </div>
        </div>
      </div>
    @endif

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
            <pre id="raw-payload-content" class="bg-light p-3 rounded mb-0" style="max-height: 300px; overflow-y: auto;"><code class="small">{{ $job->payload }}</code></pre>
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

    function copyCommandData() {
      const content = document.getElementById('command-content');
      const text = content.textContent;

      navigator.clipboard.writeText(text).then(() => {
        new Swal({
          icon: 'success',
          title: '{{ __('app-queues::queue.copied') }}',
          text: '{{ __('app-queues::queue.command_copied') }}',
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

    @keyframes spinner-grow {
      0% {
        transform: scale(0);
      }
      50% {
        opacity: 1;
        transform: none;
      }
    }

    .spinner-grow {
      display: inline-block;
      animation: spinner-grow 0.75s linear infinite;
    }

    .spinner-grow-sm {
      width: 0.5rem;
      height: 0.5rem;
    }
  </style>
@endpush
