@php use Illuminate\Support\Carbon; @endphp
@extends('app-queues::layout')

@section('title', 'Failed Jobs')

@section('content')
<div class="container">
  <livewire:app-queues::failed-jobs />
</div>
@endsection
