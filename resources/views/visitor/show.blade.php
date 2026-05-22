@extends('layouts.app')
@section('title', 'Visitor Pass QR Code')

@section('page-css')
<style>
  .uuid-box {
    background: #f4f4f8;
    border: 1px dashed #bbb;
    border-radius: 8px;
    padding: 10px 14px;
    font-family: monospace;
    font-size: 0.82rem;
    color: #444;
    word-break: break-all;
    letter-spacing: 0.5px;
  }
  .uuid-label {
    font-size: 0.7rem;
    text-transform: uppercase;
    letter-spacing: 1px;
    color: #888;
    margin-bottom: 4px;
  }
  .copy-btn {
    cursor: pointer;
    font-size: 0.78rem;
    color: #696cff;
    border: none;
    background: none;
    padding: 0;
  }
  .copy-btn:hover { text-decoration: underline; }
</style>
@endsection

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
  <h4 class="mb-0">Visitor Pass — QR Code</h4>
  <a href="{{ route('visitor.index') }}" class="btn btn-outline-secondary">
    <i class="ti tabler-arrow-left me-1"></i> Back
  </a>
</div>

<div class="row justify-content-center">
  <div class="col-md-5">
    <div class="card text-center">
      <div class="card-header bg-success text-white">
        <i class="ti tabler-shield-check me-2"></i> <strong>Approved Pass</strong>
      </div>
      <div class="card-body">

        <p class="text-muted mb-1">Show this QR code to security at the gate</p>

        {{-- QR Code --}}
        <div class="my-4 d-flex justify-content-center">
          {!! $qrCode !!}
        </div>

        {{-- UUID below QR --}}
        <div class="mb-4">
          <div class="uuid-label">🔑 Pass UUID — Security can verify using this code</div>
          <div class="uuid-box">
            {{ $pass->uuid }}
          </div>
          <button class="copy-btn mt-2" onclick="copyUUID(this)">
            <i class="ti tabler-copy"></i> Copy UUID
          </button>
        </div>

        <hr>

        <table class="table table-sm text-start mb-0">
          <tr>
            <th>Visitor</th>
            <td>{{ $pass->visitor_name }}</td>
          </tr>
          <tr>
            <th>Purpose</th>
            <td>{{ $pass->purpose }}</td>
          </tr>
          <tr>
            <th>Valid From</th>
            <td>{{ \Carbon\Carbon::parse($pass->valid_from)->format('d M Y, h:i A') }}</td>
          </tr>
          <tr>
            <th>Valid To</th>
            <td>{{ \Carbon\Carbon::parse($pass->valid_to)->format('d M Y, h:i A') }}</td>
          </tr>
          <tr>
            <th>Status</th>
            <td>
              <span class="badge bg-success">Approved</span>
              @if(now() > \Carbon\Carbon::parse($pass->valid_to))
                <span class="badge bg-danger ms-1">Expired</span>
              @endif
            </td>
          </tr>
        </table>

      </div>
    </div>
  </div>
</div>

@endsection

@section('page-js')
<script>
function copyUUID(btn) {
  const uuid = '{{ $pass->uuid }}';
  navigator.clipboard.writeText(uuid).then(() => {
    btn.innerHTML = '<i class="ti tabler-check"></i> Copied!';
    btn.style.color = '#28a745';
    setTimeout(() => {
      btn.innerHTML = '<i class="ti tabler-copy"></i> Copy UUID';
      btn.style.color = '#696cff';
    }, 2000);
  });
}
</script>
@endsection
