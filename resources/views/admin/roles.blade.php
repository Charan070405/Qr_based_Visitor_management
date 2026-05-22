@extends('layouts.app')
@section('title', 'Roles & Permissions')

@section('content')

{{-- Alerts --}}
@if(session('success'))
  <div class="alert alert-success alert-dismissible fade show">{{ session('success') }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
@endif
@if ($errors->any())
  <div class="alert alert-danger">{{ $errors->first() }}</div>
@endif

<div class="row">

  {{-- CREATE ROLE --}}
  <div class="col-md-4 mb-4">
    <div class="card h-100">
      <div class="card-header"><h5 class="mb-0"><i class="ti tabler-plus me-2"></i>Create New Role</h5></div>
      <div class="card-body">
        <form method="POST" action="{{ route('admin.roles.store') }}">
          @csrf

          <div class="mb-3">
            <label class="form-label fw-semibold">Role Display Name</label>
            <input type="text" name="name" class="form-control" placeholder="e.g. Security Guard" value="{{ old('name') }}" required>
          </div>

          <div class="mb-3">
            <label class="form-label fw-semibold">Slug <small class="text-muted">(lowercase, no spaces)</small></label>
            <input type="text" name="slug" class="form-control" placeholder="e.g. security" value="{{ old('slug') }}" required>
          </div>

          <div class="mb-3">
            <label class="form-label fw-semibold">Permissions (Sidebar Access)</label>
            @foreach($allPermissions as $key => $label)
            <div class="form-check mb-2">
              <input class="form-check-input" type="checkbox" name="permissions[]"
                     value="{{ $key }}" id="new_{{ $key }}"
                     {{ in_array($key, old('permissions', [])) ? 'checked' : '' }}>
              <label class="form-check-label" for="new_{{ $key }}">{{ $label }}</label>
            </div>
            @endforeach
          </div>

          <button class="btn btn-primary w-100">Create Role</button>
        </form>
      </div>
    </div>
  </div>

  {{-- EXISTING ROLES --}}
  <div class="col-md-8">
    @foreach($roles as $role)
    <div class="card mb-4">
      <div class="card-header d-flex justify-content-between align-items-center">
        <div>
          <h5 class="mb-0">
            {{ $role->name }}
            <span class="badge bg-secondary ms-2">{{ $role->slug }}</span>
            <span class="badge bg-info ms-1">{{ $role->users_count }} user(s)</span>
          </h5>
        </div>
        @if(!in_array($role->slug, ['admin','resident']))
        <form method="POST" action="{{ route('admin.roles.delete', $role->id) }}"
              onsubmit="return confirm('Delete role {{ $role->name }}? Affected users will become Residents.')">
          @csrf
          <button class="btn btn-sm btn-danger"><i class="ti tabler-trash"></i></button>
        </form>
        @endif
      </div>
      <div class="card-body">
        <form method="POST" action="{{ route('admin.roles.update', $role->id) }}">
          @csrf

          <div class="mb-3">
            <label class="form-label fw-semibold">Display Name</label>
            <input type="text" name="name" class="form-control" value="{{ $role->name }}"
                   {{ $role->slug === 'admin' ? 'readonly' : '' }} required>
          </div>

          <label class="form-label fw-semibold">Permissions</label>
          <div class="row">
            @foreach($allPermissions as $key => $label)
            <div class="col-6 col-md-6 mb-2">
              <div class="form-check">
                <input class="form-check-input" type="checkbox"
                       name="permissions[]" value="{{ $key }}"
                       id="{{ $role->slug }}_{{ $key }}"
                       {{ in_array($key, $role->permissions ?? []) ? 'checked' : '' }}
                       {{ $role->slug === 'admin' ? 'disabled checked' : '' }}>
                <label class="form-check-label" for="{{ $role->slug }}_{{ $key }}">
                  {{ $label }}
                </label>
              </div>
            </div>
            @endforeach
          </div>

          @if($role->slug !== 'admin')
            {{-- Send checked values even for admin --}}
            <button class="btn btn-success mt-3">
              <i class="ti tabler-device-floppy me-1"></i>Save Changes
            </button>
          @else
            <p class="text-muted small mt-2">Admin role always has all permissions.</p>
          @endif
        </form>
      </div>
    </div>
    @endforeach
  </div>

</div>
@endsection
