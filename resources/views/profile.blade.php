@extends('layouts.app')

@section('title', 'Profile')

@section('content')
<div class="card">
  <div class="card-body">
    <h4>My Profile</h4>

    <p><strong>Name:</strong> {{ auth()->user()->name }}</p>
    <p><strong>Email:</strong> {{ auth()->user()->email }}</p>
  </div>
</div>
@endsection
