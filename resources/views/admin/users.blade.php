@extends('layouts.app')
@section('title', 'User Management')

@section('content')

@if(session('success'))
  <div class="alert alert-success alert-dismissible fade show">{{ session('success') }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
@endif
@if ($errors->any())
  <div class="alert alert-danger">{{ $errors->first() }}</div>
@endif

<div class="row">

  {{-- CREATE USER --}}
  <div class="col-md-4 mb-4">
    <div class="card">
      <div class="card-header"><h5 class="mb-0"><i class="ti tabler-user-plus me-2"></i>Create User</h5></div>
      <div class="card-body">
        <form method="POST" action="{{ route('admin.users.store') }}">
          @csrf

          <div class="mb-3">
            <label class="form-label fw-semibold">Full Name</label>
            <input type="text" name="name" class="form-control" value="{{ old('name') }}" required>
          </div>

          <div class="mb-3">
            <label class="form-label fw-semibold">Email</label>
            <input type="email" name="email" class="form-control" value="{{ old('email') }}" autocomplete="off" required>
          </div>

          <div class="mb-3">
            <label class="form-label fw-semibold">Password</label>
            <input type="password" name="password" class="form-control" autocomplete="new-password"  required>
          </div>

          <div class="mb-3">
            <label class="form-label fw-semibold">Assign Role</label>
            <select name="role" class="form-select" required>
              <option value="">-- Select Role --</option>
              @foreach($roles as $role)
                <option value="{{ $role->slug }}" {{ old('role') == $role->slug ? 'selected' : '' }}>
                  {{ $role->name }}
                </option>
              @endforeach
            </select>
          </div>

          <button class="btn btn-primary w-100">Create User</button>
        </form>
      </div>
    </div>
  </div>

  {{-- USER LIST --}}
  <div class="col-md-8">
    <div class="card">
      <div class="card-header"><h5 class="mb-0"><i class="ti tabler-users me-2"></i>All Users</h5></div>
      <div class="card-body p-0">
        <div class="table-responsive">
          <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
              <tr>
                <th>#</th>
                <th>Name</th>
                <th>Email</th>
                <th>Current Role</th>
                <th>Change Role</th>
                <th>Delete</th>
              </tr>
            </thead>
            <tbody>
              @foreach($users as $user)
              <tr>
                <td>{{ $loop->iteration }}</td>
                <td>
                  {{ $user->name }}
                  @if($user->id === auth()->id())
                    <span class="badge bg-secondary ms-1">You</span>
                  @endif
                </td>
                <td><small>{{ $user->email }}</small></td>
                <td>
                  @php
                    $colors = ['admin'=>'danger','security'=>'warning','resident'=>'primary'];
                    $color = $colors[$user->role] ?? 'secondary';
                  @endphp
                  <span class="badge bg-{{ $color }}">
                    {{ $user->roleModel->name ?? ucfirst($user->role) }}
                  </span>
                </td>

                {{-- Change Role --}}
                <td>
                  @if($user->id !== auth()->id())
                  <form method="POST" action="{{ route('admin.users.role', $user->id) }}" class="d-flex gap-1">
                    @csrf
                    <select name="role" class="form-select form-select-sm" style="min-width:110px">
                      @foreach($roles as $role)
                        <option value="{{ $role->slug }}" {{ $user->role === $role->slug ? 'selected' : '' }}>
                          {{ $role->name }}
                        </option>
                      @endforeach
                    </select>
                    <button class="btn btn-sm btn-outline-success" title="Save">
                      <i class="ti tabler-check"></i>
                    </button>
                  </form>
                  @else
                    <span class="text-muted small">—</span>
                  @endif
                </td>

                {{-- Delete --}}
                <td>
                  @if($user->id !== auth()->id())
                  <form method="POST" action="{{ route('admin.users.delete', $user->id) }}"
                        onsubmit="return confirm('Delete {{ addslashes($user->name) }}?')">
                    @csrf
                    <button class="btn btn-sm btn-danger"><i class="ti tabler-trash"></i></button>
                  </form>
                  @endif
                </td>
              </tr>
              @endforeach
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
</div>
@endsection
