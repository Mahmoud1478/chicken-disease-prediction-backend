@php use Illuminate\Support\Carbon; @endphp
@extends('app-queues::layout')

@section('title', 'Queue Dashboard')

@section('content')
<div class="container">
    <div class="row mb-4">
        <div class="col-12">
            <h1 class="h2 mb-3">Queue Dashboard</h1>
            <p class="text-muted">Monitor and manage your queue jobs</p>
        </div>
    </div>
  <livewire:app-queues::dashboard />
</div>
@endsection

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
    function refreshDashboard() {
        location.reload();
    }

    function startQueue() {
        if(confirm('Are you sure you want to start the queue?')) {
            // Add your start queue logic here
            console.log('Starting queue...');
        }
    }

    function pauseQueue() {
        if(confirm('Are you sure you want to pause the queue?')) {
            // Add your pause queue logic here
            console.log('Pausing queue...');
        }
    }

    function clearFailedJobs() {
        if(confirm('Are you sure you want to clear all failed jobs? This action cannot be undone.')) {
            // Add your clear failed jobs logic here
            console.log('Clearing failed jobs...');
        }
    }

    function retryFailedJobs() {
        if(confirm('Are you sure you want to retry all failed jobs?')) {
            // Add your retry failed jobs logic here
            console.log('Retrying failed jobs...');
        }
    }

    function viewJob(jobId) {
        // Add your view job logic here
        console.log('Viewing job:', jobId);
    }

    function retryJob(jobId) {
        if(confirm('Are you sure you want to retry this job?')) {
            // Add your retry job logic here
            console.log('Retrying job:', jobId);
        }
    }

    function deleteJob(jobId) {
        if(confirm('Are you sure you want to delete this job?')) {
            // Add your delete job logic here
            console.log('Deleting job:', jobId);
        }
    }
</script>
@endpush
