@extends('layouts.auth')

@section('title', 'Login')

@section('content')
<div class="card">
  <div class="card-body">

    <h4 class="mb-2">Welcome</h4>
    <p class="mb-4">Login to your account</p>

    {{-- Errors --}}
    @if ($errors->any())
      <div class="alert alert-danger">{{ $errors->first() }}</div>
    @endif

    {{-- Lockout banner --}}
    @if (!empty($lockoutData))
      <div class="alert alert-warning d-flex align-items-center gap-2" id="lockout_banner">
        <i class="ti tabler-lock me-1"></i>
        Account locked. Try again in <strong id="countdown_display" class="ms-1"></strong>
      </div>
    @endif

    <form method="POST" action="/login" id="loginForm">
      @csrf

      <div class="mb-3">
        <label>Email</label>
        <input type="email" name="email" class="form-control"
               value="{{ old('email', session('last_email')) }}"
               {{ !empty($lockoutData) ? 'disabled' : '' }}>
      </div>

      <div class="mb-3">
        <label>Password</label>
        <input type="password" name="password" class="form-control"
               {{ !empty($lockoutData) ? 'disabled' : '' }}>
      </div>

      <div class="mb-3">
        <button type="submit" class="btn btn-primary w-100" id="loginBtn"
                {{ !empty($lockoutData) ? 'disabled' : '' }}>
          @if (!empty($lockoutData))
            <i class="ti tabler-lock me-1"></i> Account Locked
          @else
            Login
          @endif
        </button>
      </div>

    </form>

    <p class="text-center">
      <a href="/register">Create account</a>
    </p>

  </div>
</div>
@endsection

@section('page-js')
<script>
  @if (!empty($lockoutData))
    let remaining = {{ $lockoutData }};

    const display = document.getElementById('countdown_display');
    const btn     = document.getElementById('loginBtn');
    const banner  = document.getElementById('lockout_banner');

    function formatTime(sec) {
      if (sec >= 3600) {
        const h = Math.floor(sec / 3600);
        const m = Math.floor((sec % 3600) / 60);
        const s = sec % 60;
        return m > 0 ? `${h}h ${m}m ${s}s` : `${h}h ${s}s`;
      }
      const m = Math.floor(sec / 60);
      const s = sec % 60;
      return `${m}m ${s}s`;
    }

    display.textContent = formatTime(remaining);

    const timer = setInterval(() => {
      remaining--;

      if (remaining <= 0) {
        clearInterval(timer);

        // Re-enable form
        btn.disabled = false;
        btn.innerHTML = 'Login';
        document.querySelectorAll('#loginForm input').forEach(el => el.disabled = false);

        // Update banner to success
        banner.classList.replace('alert-warning', 'alert-success');
        banner.innerHTML = '<i class="ti tabler-circle-check me-1"></i> Lockout expired. You can try again.';
      } else {
        display.textContent = formatTime(remaining);
      }
    }, 1000);
  @endif
</script>
@endsection