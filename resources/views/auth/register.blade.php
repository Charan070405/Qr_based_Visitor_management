@extends('layouts.auth')

@section('title', 'Register')

@section('content')
<div class="card">
  <div class="card-body">

    <h4 class="mb-2">Register </h4>

    {{-- Errors --}}
    @if ($errors->any())
      <div class="alert alert-danger">{{ $errors->first() }}</div>
    @endif

    <form method="POST" action="/register">
      @csrf

      <div class="mb-3">
        <label>Name</label>
        <input type="text" name="name" class="form-control" required>
      </div>

      <div class="mb-3">
        <label>Email</label>
        <input type="email" name="email" class="form-control" required>
      </div>

      <div class="mb-3">
        <label>Password</label>
        <input type="password" name="password" class="form-control" required>
      </div>

      <div class="mb-3">
        <label>Confirm Password</label>
        <input type="password" name="password_confirmation" class="form-control" required>
      </div>

      <button class="btn btn-primary w-100">Register</button>
    </form>

    <p class="text-center mt-3">
      <a href="/login">Already have an account?</a>
    </p>

  </div>
</div>
@endsection
