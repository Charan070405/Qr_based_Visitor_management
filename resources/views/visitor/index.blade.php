@extends('layouts.app')

@section('title', 'My Visitor Passes')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
  <h4 class="mb-0">My Visitor Passes</h4>
  <a href="{{ route('visitor.form') }}" class="btn btn-primary">
    <i class="ti tabler-plus me-1"></i> Create Pass
  </a>
</div>

@if(session('success'))
  <div class="alert alert-success alert-dismissible fade show">
    {{ session('success') }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button>
  </div>
@endif

<div class="card">
  <div class="card-body p-0">
    @if($passes->isEmpty())
      <div class="text-center py-5 text-muted">
        <i class="ti tabler-qrcode" style="font-size:3rem"></i>
        <p class="mt-2">No visitor passes yet. Click <strong>Create Pass</strong> to get started.</p>
      </div>
    @else
      <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
          <thead class="table-light">
            <tr>
              <th>Visitor Name</th>
              <th>Purpose</th>
              <th>Valid From</th>
              <th>Valid To</th>
              <th>Status</th>
              <th>QR Code</th>
            </tr>
          </thead>
          <tbody>
            @foreach($passes as $pass)
            <tr>
              <td>{{ $pass->visitor_name }}</td>
              <td>{{ $pass->purpose }}</td>
              <td>{{ \Carbon\Carbon::parse($pass->valid_from)->format('d M Y, h:i A') }}</td>
              <td>{{ \Carbon\Carbon::parse($pass->valid_to)->format('d M Y, h:i A') }}</td>
              <td>
                @php
                  $badge = ['pending'=>'warning','approved'=>'success','rejected'=>'danger'][$pass->status] ?? 'secondary';
                @endphp
                <span class="badge bg-{{ $badge }}">{{ ucfirst($pass->status) }}</span>

                {{-- Show expired badge if time passed --}}
                @if($pass->status === 'approved' && now() > \Carbon\Carbon::parse($pass->valid_to))
                  <span class="badge bg-secondary ms-1">Expired</span>
                @endif
              </td>
              <td>
                @if($pass->status === 'approved')
                  <a href="{{ route('visitor.show', $pass->id) }}" class="btn btn-sm btn-outline-primary" title="View QR Code">
                    <i class="ti tabler-qrcode"></i> View QR
                  </a>
                @else
                  <span class="text-muted small">—</span>
                @endif
              </td>
            </tr>
            @endforeach
          </tbody>
        </table>
      </div>
    @endif
  </div>
</div>

@endsection
