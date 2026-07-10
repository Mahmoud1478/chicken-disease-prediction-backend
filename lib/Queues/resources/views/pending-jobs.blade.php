@php use Carbon\Carbon; @endphp
@extends('app-queues::layout')

@section('title', 'Pending Jobs')

@section('content')
<div class="container">
  <livewire:app-queues::pending-jobs />
</div>
@endsection
