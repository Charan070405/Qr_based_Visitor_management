@extends('layouts.app')

@section('title', 'Approve Passes')

@section('content')

<div class="card">
  <div class="card-header d-flex justify-content-between align-items-center">
    <h5 class="mb-0">Pending Visitor Passes</h5>
  </div>

  <div class="card-body">

    @if(session('success'))
      <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if($passes->isEmpty())
      <p class="text-muted">No pending passes at the moment.</p>
    @else
      <div class="table-responsive">
        <table class="table table-bordered align-middle">
          <thead class="table-light">
            <tr>
              <th>Resident</th>
              <th>Visitor Name</th>
              <th>Purpose</th>
              <th>Valid From</th>
              <th>Valid To</th>
              <th>Requested On</th>
              <th>Actions</th>
            </tr>
          </thead>
          <tbody>
            @foreach($passes as $pass)
            <tr>
              <td>{{ $pass->user->name ?? 'N/A' }}</td>
              <td>{{ $pass->visitor_name }}</td>
              <td>{{ $pass->purpose }}</td>
              <td>{{ \Carbon\Carbon::parse($pass->valid_from)->format('d M Y, h:i A') }}</td>
              <td>{{ \Carbon\Carbon::parse($pass->valid_to)->format('d M Y, h:i A') }}</td>
              <td>{{ $pass->created_at->format('d M Y') }}</td>
              <td>
                <form action="{{ route('admin.approve', $pass->id) }}" method="POST" class="d-inline">
                  @csrf
                  <button class="btn btn-sm btn-success">
                    <i class="ti tabler-check me-1"></i> Approve
                  </button>
                </form>

                <form action="{{ route('admin.reject', $pass->id) }}" method="POST" class="d-inline ms-1"
                      onsubmit="return confirm('Reject this pass?')">
                  @csrf
                  <button class="btn btn-sm btn-danger">
                    <i class="ti tabler-x me-1"></i> Reject
                  </button>
                </form>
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
