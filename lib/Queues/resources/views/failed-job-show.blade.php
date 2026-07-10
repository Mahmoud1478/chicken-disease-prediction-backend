@php use Illuminate\Support\Carbon; @endphp
@extends('app-queues::layout')

@section('title', 'Failed Job Details')

@section('content')
<div class="container">
    <!-- Header -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{ route('app-queues.index') }}">Dashboard</a></li>
                            <li class="breadcrumb-item"><a href="{{ route('app-queues.failed') }}">Failed Jobs</a></li>
                            <li class="breadcrumb-item active">Job #{{ $job->id }}</li>
                        </ol>
                    </nav>
                    @php
                        $payloadData = $job->payload ? json_decode($job->payload, true, 512, JSON_THROW_ON_ERROR) : null;
                        $name = $payloadData['displayName'] ?? 'Unknown Job';
                        $failedAt = $job->failed_at ? Carbon::parse($job->failed_at) : null;
                    @endphp
                    <h1 class="h2 mb-2">
                        <i class="bi bi-exclamation-triangle text-danger me-2"></i>
                        {{ $name }}
                    </h1>
                    <p class="text-muted mb-0">Job ID: <code>#{{ $job->id }}</code></p>
                </div>
                <div class="d-flex gap-2">
                    <button class="btn btn-success" onclick="retryJob()">
                        <i class="bi bi-arrow-counterclockwise me-1"></i> Retry Job
                    </button>
                    <button class="btn btn-danger" onclick="deleteJob()">
                        <i class="bi bi-trash me-1"></i> Delete Job
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Job Status Card -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="alert alert-danger d-flex align-items-center" role="alert">
                <i class="bi bi-exclamation-circle-fill fs-4 me-3"></i>
                <div class="flex-grow-1">
                    <h5 class="alert-heading mb-1">Job Failed</h5>
                    <p class="mb-0">This job failed {{ $failedAt ? $failedAt->diffForHumans() : 'at an unknown time' }} and is waiting to be retried or removed.</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Job Information -->
    <div class="row g-4 mb-4">
        <!-- Metadata Card -->
        <div class="col-md-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white border-bottom">
                    <h5 class="card-title mb-0">
                        <i class="bi bi-info-circle me-2"></i>
                        Job Metadata
                    </h5>
                </div>
                <div class="card-body">
                    <table class="table table-sm mb-0">
                        <tbody>
                            <tr>
                                <th width="40%">Job ID</th>
                                <td><code>{{ $job->id }}</code></td>
                            </tr>
                            <tr>
                                <th>UUID</th>
                                <td><code>{{ $job->uuid ?? 'N/A' }}</code></td>
                            </tr>
                            <tr>
                                <th>Queue</th>
                                <td><span class="badge bg-secondary">{{ $job->queue }}</span></td>
                            </tr>
                            <tr>
                                <th>Connection</th>
                                <td><span class="badge bg-info">{{ $job->connection }}</span></td>
                            </tr>
                            <tr>
                                <th>Failed At</th>
                                <td>
                                    @if($failedAt)
                                        <span class="text-muted">{{ $failedAt->format('Y-m-d H:i:s') }}</span>
                                        <small class="text-muted d-block">({{ $failedAt->diffForHumans() }})</small>
                                    @else
                                        <span class="text-muted">N/A</span>
                                    @endif
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Quick Stats Card -->
        <div class="col-md-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white border-bottom">
                    <h5 class="card-title mb-0">
                        <i class="bi bi-graph-up me-2"></i>
                        Quick Stats
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-6">
                            <div class="text-center p-3 bg-light rounded">
                                <div class="text-muted small mb-1">Time in Queue</div>
                                <div class="fs-4 fw-bold text-primary">
                                    @if($failedAt)
                                        {{ number_format($failedAt->diffInMinutes(now()),2) }}m
                                    @else
                                        N/A
                                    @endif
                                </div>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="text-center p-3 bg-light rounded">
                                <div class="text-muted small mb-1">Exception Type</div>
                                <div class="fs-6 fw-bold text-danger">
                                    @php
                                        $exceptionClass = 'Unknown';
                                        if ($job->exception) {
                                            preg_match('/([^\\\]+Exception)/', $job->exception, $matches);
                                            $exceptionClass = $matches[1] ?? 'Unknown';
                                        }
                                    @endphp
                                    {{ $exceptionClass }}
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Exception Details -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-bottom">
                    <h5 class="card-title mb-0">
                        <i class="bi bi-bug me-2 text-danger"></i>
                        Exception Details
                    </h5>
                </div>
                <div class="card-body">
                    @if($job->exception)
                        @php
                            // Extract exception message
                            $exceptionLines = explode("\n", $job->exception);
                            $exceptionMessage = $exceptionLines[0] ?? 'Unknown error';
                        @endphp

                        <div class="alert alert-danger mb-3">
                            <strong>Exception Message:</strong><br>
                            <code class="text-danger">{{ $exceptionMessage }}</code>
                        </div>

                        <div class="mb-2">
                            <strong>Full Stack Trace:</strong>
                            <button class="btn btn-sm btn-outline-secondary ms-2" onclick="copyStackTrace()">
                                <i class="bi bi-clipboard me-1"></i> Copy
                            </button>
                        </div>

                        <div class="position-relative">
                            <pre id="stackTrace" class="bg-dark text-light p-3 rounded" style="max-height: 400px; overflow-y: auto;"><code>{{ $job->exception }}</code></pre>
                        </div>
                    @else
                        <div class="alert alert-warning mb-0">
                            <i class="bi bi-exclamation-triangle me-2"></i>
                            No exception information available for this job.
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Job Payload -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-bottom">
                    <div class="d-flex justify-content-between align-items-center">
                        <h5 class="card-title mb-0">
                            <i class="bi bi-file-code me-2"></i>
                            Job Payload
                        </h5>
                        <button class="btn btn-sm btn-outline-secondary" onclick="copyPayload()">
                            <i class="bi bi-clipboard me-1"></i> Copy
                        </button>
                    </div>
                </div>
                <div class="card-body">
                    @if($job->payload)
                        <pre id="jobPayload" class="bg-light p-3 rounded mb-0" style="max-height: 400px; overflow-y: auto;"><code>{{ json_encode($payloadData, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES) }}</code></pre>
                    @else
                        <div class="alert alert-warning mb-0">
                            <i class="bi bi-exclamation-triangle me-2"></i>
                            No payload information available for this job.
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Action Buttons -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <h5 class="card-title mb-3">Actions</h5>
                    <div class="d-flex flex-wrap gap-2">
                        <button class="btn btn-success" onclick="retryJob()">
                            <i class="bi bi-arrow-counterclockwise me-1"></i> Retry This Job
                        </button>
                        <button class="btn btn-danger" onclick="deleteJob()">
                            <i class="bi bi-trash me-1"></i> Delete This Job
                        </button>
                        <a href="{{ route('app-queues.failed') }}" class="btn btn-outline-secondary">
                            <i class="bi bi-arrow-left me-1"></i> Back to Failed Jobs
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
    .card {
        transition: transform 0.2s;
    }
    pre {
        margin: 0;
        font-size: 0.875rem;
        line-height: 1.5;
    }
    pre code {
        color: inherit;
    }
    .table th {
        font-weight: 600;
    }
    .breadcrumb {
        margin-bottom: 0.5rem;
    }
</style>
@endpush

@push('scripts')
<script>
    const jobId = {{ $job->id }};

    function retryJob() {
        if(confirm('Are you sure you want to retry this job?')) {
            console.log('Retrying job:', jobId);
            // Add your retry logic here
            // Example: window.location.href = `/app-queues/failed/${jobId}/retry`;
        }
    }

    function deleteJob() {
        if(confirm('Are you sure you want to delete this job? This action cannot be undone.')) {
            console.log('Deleting job:', jobId);
            // Add your delete logic here
            // Example: window.location.href = `/app-queues/failed/${jobId}/delete`;
        }
    }

    function copyStackTrace() {
        const stackTrace = document.getElementById('stackTrace').innerText;
        navigator.clipboard.writeText(stackTrace).then(() => {
            showCopyNotification('Stack trace copied to clipboard!');
        }).catch(err => {
            console.error('Failed to copy:', err);
            alert('Failed to copy stack trace');
        });
    }

    function copyPayload() {
        const payload = document.getElementById('jobPayload').innerText;
        navigator.clipboard.writeText(payload).then(() => {
            showCopyNotification('Payload copied to clipboard!');
        }).catch(err => {
            console.error('Failed to copy:', err);
            alert('Failed to copy payload');
        });
    }

    function showCopyNotification(message) {
        // Create a temporary notification
        const notification = document.createElement('div');
        notification.className = 'position-fixed top-0 end-0 m-3 alert alert-success alert-dismissible fade show';
        notification.style.zIndex = '9999';
        notification.innerHTML = `
            <i class="bi bi-check-circle me-2"></i>
            ${message}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        `;
        document.body.appendChild(notification);

        // Auto remove after 3 seconds
        setTimeout(() => {
            notification.remove();
        }, 3000);
    }
</script>
@endpush
