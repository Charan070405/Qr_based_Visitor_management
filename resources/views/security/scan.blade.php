@extends('layouts.app')
@section('title', 'Security Scanner')

@section('page-css')
<style>
  #reader { border-radius: 12px; overflow: hidden; }
  .result-box { border-radius: 12px; font-size: 1.1rem; }
</style>
@endsection

@section('content')

<h4 class="mb-4"><i class="ti tabler-scan me-2"></i>Gate Scanner</h4>

<div class="row">

  {{-- SCANNER --}}
  <div class="col-md-5 mb-4">
    <div class="card">
      <div class="card-header"><h6 class="mb-0">Scan Visitor QR Code</h6></div>
      <div class="card-body">
        <div id="reader" style="width:100%"></div>

        {{-- Manual UUID entry fallback --}}
        <div class="mt-3">
          <label class="form-label text-muted small">Or enter UUID manually:</label>
          <div class="input-group">
            <input type="text" id="manual-uuid" class="form-control form-control-sm" placeholder="Paste UUID here">
            <button class="btn btn-sm btn-primary" onclick="validateUUID(document.getElementById('manual-uuid').value)">
              Check
            </button>
          </div>
        </div>
      </div>
    </div>
  </div>

  {{-- RESULT --}}
  <div class="col-md-7 mb-4">
    <div class="card h-100">
      <div class="card-header"><h6 class="mb-0">Scan Result</h6></div>
      <div class="card-body d-flex flex-column justify-content-center">

        <div id="result-box" class="result-box alert d-none text-center py-4">
          <div id="result-icon" style="font-size:3rem"></div><br>
          <div id="result-message" class="fw-bold mt-2 fs-5"></div>
          <div id="result-details" class="mt-3 text-start"></div>
        </div>

        <div id="result-placeholder" class="text-center text-muted py-4">
          <i class="ti tabler-scan" style="font-size:3rem"></i>
          <p class="mt-2">Scan result will appear here</p>
        </div>

      </div>
    </div>
  </div>

</div>

{{-- RECENT SCAN LOGS --}}
<div class="card">
  <div class="card-header"><h6 class="mb-0">Recent Scan History</h6></div>
  <div class="card-body p-0">
    <div class="table-responsive">
      <table class="table table-sm align-middle mb-0">
        <thead class="table-light">
          <tr>
            <th>Visitor</th>
            <th>Purpose</th>
            <th>Scanned At</th>
            <th>Result</th>
          </tr>
        </thead>
        <tbody>
          @forelse($recentLogs as $log)
          <tr>
            <td>{{ $log->pass->visitor_name ?? 'Unknown' }}</td>
            <td>{{ $log->pass->purpose ?? '—' }}</td>
            <td>{{ \Carbon\Carbon::parse($log->scanned_at)->format('d M Y, h:i A') }}</td>
            <td>
              @php
                $c = ['allowed'=>'success','expired'=>'danger','invalid'=>'danger','not_approved'=>'warning','found'=>'info'][$log->result] ?? 'secondary';
              @endphp
              <span class="badge bg-{{ $c }}">{{ ucfirst(str_replace('_',' ',$log->result)) }}</span>
            </td>
          </tr>
          @empty
          <tr><td colspan="4" class="text-center text-muted py-3">No scans yet.</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>
</div>

@endsection

@section('page-js')
{{-- html5-qrcode library --}}
<script src="https://cdnjs.cloudflare.com/ajax/libs/html5-qrcode/2.3.8/html5-qrcode.min.js"></script>

<script>
let lastScanned = '';

const html5QrCode = new Html5Qrcode("reader");

html5QrCode.start(
  { facingMode: "environment" },
  { fps: 10, qrbox: { width: 250, height: 250 } },
  (decodedText) => {
    if (decodedText !== lastScanned) {
      lastScanned = decodedText;
      validateUUID(decodedText);
      // Pause for 3 seconds before allowing next scan
      setTimeout(() => { lastScanned = ''; }, 3000);
    }
  },
  () => {} // ignore errors
).catch(err => {
  document.getElementById('reader').innerHTML =
    '<p class="text-danger text-center p-3">Camera not available. Use manual entry below.</p>';
});

function validateUUID(uuid) {
  if (!uuid) return;

  fetch("{{ route('security.scan.check') }}", {
    method: 'POST',
    headers: {
      'Content-Type': 'application/json',
      'X-CSRF-TOKEN': '{{ csrf_token() }}'
    },
    body: JSON.stringify({ uuid: uuid })
  })
  .then(res => res.json())
  .then(data => {
    const box      = document.getElementById('result-box');
    const icon     = document.getElementById('result-icon');
    const message  = document.getElementById('result-message');
    const details  = document.getElementById('result-details');
    const placeholder = document.getElementById('result-placeholder');

    placeholder.classList.add('d-none');
    box.className = `result-box alert alert-${data.color} text-center py-4`;
    box.classList.remove('d-none');

    const icons = {
      allowed:      '✅',
      expired:      '⛔',
      invalid:      '❌',
      not_approved: '⚠️',
      not_yet:      '🕐',
    };

    icon.textContent    = icons[data.status] || '❓';
    message.textContent = data.message;

    if (data.status === 'allowed') {
      details.innerHTML = `
        <table class="table table-sm mb-0">
          <tr><th>Visitor</th><td>${data.visitor_name}</td></tr>
          <tr><th>Purpose</th><td>${data.purpose}</td></tr>
          <tr><th>Valid Until</th><td>${data.valid_to}</td></tr>
        </table>`;
    } else {
      details.innerHTML = '';
    }

    // Reload logs section after scan
    setTimeout(() => location.reload(), 4000);
  });
}
</script>
@endsection
