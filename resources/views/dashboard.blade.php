@extends('layouts.app')

@section('title', 'Dashboard')
@section('content')

<div class="row">
  <div class="col-12 mb-3">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
      <div>
        <small class="text-muted">Gate Pass System</small>
        <h4 class="mb-0">Welcome back, {{ auth()->user()->name }} </h4>
      </div>
      <div class="d-flex gap-2">
        <a href="{{ route('visitor.form') }}" class="btn btn-dark btn-sm">+ New Pass</a>
        <a href="{{ route('visitor.index') }}" class="btn btn-outline-secondary btn-sm">View All</a>
      </div>
    </div>
  </div>

  {{-- Stats --}}
  @foreach ([
    ['label' => 'Total Passes',  'value' => $totalPasses,   'class' => ''],
    ['label' => 'Pending',       'value' => $pendingPasses,  'class' => 'text-warning'],
    ['label' => 'Active',        'value' => $activePasses,   'class' => 'text-success'],
    ['label' => 'Expired',       'value' => $expiredPasses,  'class' => 'text-secondary'],
  ] as $stat)
  <div class="col-6 col-md-3 mb-4">
    <div class="card h-100">
      <div class="card-body">
        <p class="text-muted small text-uppercase mb-1" style="letter-spacing:.04em">{{ $stat['label'] }}</p>
        <h3 class="mb-0 {{ $stat['class'] }}">{{ $stat['value'] }}</h3>
      </div>
    </div>
  </div>
  @endforeach

  {{-- Recent Passes --}}
  <div class="col-md-6 mb-4">
    <div class="card h-100">
      <div class="card-body">
        <h6 class="mb-3">Recent Passes</h6>
        @forelse($recentPasses as $pass)
        <div class="d-flex justify-content-between align-items-center py-2 border-bottom">
          <div class="overflow-hidden">
            <p class="mb-0 fw-medium text-truncate">{{ $pass->visitor_name }}</p>
            <small class="text-muted text-truncate d-block">{{ $pass->purpose }}</small>
          </div>
          <span class="badge ms-2
            {{ $pass->status === 'approved' ? 'bg-success' : ($pass->status === 'rejected' ? 'bg-danger' : 'bg-warning text-dark') }}">
            {{ ucfirst($pass->status) }}
          </span>
        </div>
        @empty
        <p class="text-muted small mb-0">No passes yet.</p>
        @endforelse
        @if($recentPasses->count())
        <a href="{{ route('visitor.index') }}" class="small text-muted mt-2 d-inline-block">View all →</a>
        @endif
      </div>
    </div>
  </div>

  {{-- Upcoming Visits --}}
  <div class="col-md-6 mb-4">
    <div class="card h-100">
      <div class="card-body">
        <h6 class="mb-3">Upcoming Visits</h6>
        @forelse($upcomingPasses as $pass)
        <div class="d-flex gap-3 py-2 border-bottom">
          <div class="text-center bg-light rounded p-2" style="min-width:40px">
            <div class="fw-medium lh-1">{{ \Carbon\Carbon::parse($pass->valid_from)->format('d') }}</div>
            <small class="text-muted">{{ \Carbon\Carbon::parse($pass->valid_from)->format('M') }}</small>
          </div>
          <div class="overflow-hidden">
            <p class="mb-0 fw-medium">{{ $pass->visitor_name }}</p>
            <small class="text-muted d-block">{{ $pass->purpose }}</small>
            <small class="text-muted">Until {{ \Carbon\Carbon::parse($pass->valid_to)->format('d M, h:i A') }}</small>
          </div>
        </div>
        @empty
        <p class="text-muted small mb-0">No upcoming approved visits.</p>
        @endforelse
      </div>
    </div>
  </div>

</div>
@endsection
