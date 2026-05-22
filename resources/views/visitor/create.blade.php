@extends('layouts.app')
@section('title', 'Create Visitor Pass')

@section('page-css')
<style>
  .section-label {
    font-size: 0.7rem;
    text-transform: uppercase;
    letter-spacing: 1px;
    color: #888;
    margin-bottom: 6px;
    font-weight: 600;
  }
  .datetime-group {
    background: #f8f8fb;
    border: 1px solid #e0e0ef;
    border-radius: 10px;
    padding: 14px 16px;
  }
  .datetime-group.is-invalid-group {
    border-color: #dc3545;
  }
  .datetime-group .group-title {
    font-weight: 600;
    font-size: 0.85rem;
    color: #555;
    margin-bottom: 10px;
  }

  /* Fix: Bootstrap is-invalid border gets overridden inside custom containers */
  .datetime-group input.is-invalid {
    border-color: #dc3545 !important;
    padding-right: calc(1.5em + 0.75rem);
    background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 12 12' width='12' height='12' fill='none' stroke='%23dc3545'%3e%3ccircle cx='6' cy='6' r='4.5'/%3e%3cpath stroke-linejoin='round' d='M5.8 3.6h.4L6 6.5z'/%3e%3ccircle cx='6' cy='8.2' r='.6' fill='%23dc3545' stroke='none'/%3e%3c/svg%3e");
    background-repeat: no-repeat;
    background-position: right calc(0.375em + 0.1875rem) center;
    background-size: calc(0.75em + 0.375rem) calc(0.75em + 0.375rem);
  }

  /* Fix: Force invalid-feedback to show inside datetime-group */
  .datetime-group input.is-invalid ~ .invalid-feedback {
    display: block;
  }
</style>
@endsection

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
  <h4 class="mb-0">Create Visitor Pass</h4>
  <a href="{{ route('visitor.index') }}" class="btn btn-outline-secondary">
    <i class="ti tabler-arrow-left me-1"></i> Back
  </a>
</div>

<div class="card" style="max-width: 640px;">
  <div class="card-body">

    @if ($errors->any())
      <div class="alert alert-danger">{{ $errors->first() }}</div>
    @endif

    {{-- novalidate disables browser popups; JS handles everything --}}
    <form method="POST" action="{{ route('visitor.store') }}" id="passForm" novalidate>
      @csrf

      {{-- Hidden combined fields --}}
      <input type="hidden" name="valid_from" id="valid_from">
      <input type="hidden" name="valid_to"   id="valid_to">

      {{-- Visitor Name --}}
      <div class="mb-3">
        <div class="section-label">Visitor Name</div>
        <input type="text" name="visitor_name" id="visitor_name" class="form-control"
               placeholder="e.g. Rahul Sharma"
               value="{{ old('visitor_name') }}">
        <div class="invalid-feedback">Visitor name is required.</div>
      </div>

      {{-- Purpose --}}
      <div class="mb-4">
        <div class="section-label">Purpose of Visit</div>
        <input type="text" name="purpose" id="purpose" class="form-control"
               placeholder="e.g. Meeting, Delivery"
               value="{{ old('purpose') }}">
        <div class="invalid-feedback">Purpose of visit is required.</div>
      </div>

      {{-- Valid From --}}
      <div class="mb-3">
        <div class="section-label">📅 Valid From</div>
        <div class="datetime-group" id="from_group">
          <div class="row g-3">
            <div class="col-md-6">
              <label class="form-label text-muted small mb-1">Date</label>
              <input type="date" id="from_date" class="form-control">
              <div class="invalid-feedback">Please select a start date.</div>
            </div>
            <div class="col-md-6">
              <label class="form-label text-muted small mb-1">Time</label>
              <input type="time" id="from_time" class="form-control">
              <div class="invalid-feedback">Please select a start time.</div>
            </div>
          </div>
        </div>
      </div>

      {{-- Valid To --}}
      <div class="mb-4">
        <div class="section-label">📅 Valid To</div>
        <div class="datetime-group" id="to_group">
          <div class="row g-3">
            <div class="col-md-6">
              <label class="form-label text-muted small mb-1 autoload">Date</label>
              <input type="date" id="to_date" class="form-control">
              <div class="invalid-feedback">Please select an end date.</div>
            </div>
            <div class="col-md-6">
              <label class="form-label text-muted small mb-1">Time</label>
              <input type="time" id="to_time" class="form-control">
              <div class="invalid-feedback">Please select an end time.</div>
            </div>
          </div>
          {{-- Range error shown below the whole group --}}
          <div id="range_error" class="text-danger small mt-2" style="display:none;">
            "Valid To" must be after "Valid From".
          </div>
        </div>
      </div>

      <button type="submit" class="btn btn-primary w-100">
        <i class="ti tabler-send me-1"></i> Submit Request
      </button>

    </form>
  </div>
</div>

@endsection

@section('page-js')
<script>
  // Fix: Use LOCAL date instead of UTC (toISOString gives UTC which breaks IST +5:30)
  const now = new Date();
  const today = now.getFullYear() + '-' +
    String(now.getMonth() + 1).padStart(2, '0') + '-' +
    String(now.getDate()).padStart(2, '0');

  document.getElementById('from_date').value = today;
  document.getElementById('to_date').value   = today;

  document.getElementById('passForm').addEventListener('submit', function (e) {
    e.preventDefault(); // always prevent first; submit manually if valid

    let valid = true;

    // Helper: mark a field invalid or clear it
    function validate(id, condition) {
      const el = document.getElementById(id);
      if (condition) {
        el.classList.remove('is-invalid');
      } else {
        el.classList.add('is-invalid');
        valid = false;
      }
    }

    // Text fields — validated in order
    validate('visitor_name', document.getElementById('visitor_name').value.trim() !== '');
    validate('purpose',      document.getElementById('purpose').value.trim() !== '');

    // Date/time fields
    validate('from_date', document.getElementById('from_date').value !== '');
    validate('from_time', document.getElementById('from_time').value !== '');
    validate('to_date',   document.getElementById('to_date').value !== '');
    validate('to_time',   document.getElementById('to_time').value !== '');

    // Range check (only when all four are filled)
    const fromDate   = document.getElementById('from_date').value;
    const fromTime   = document.getElementById('from_time').value;
    const toDate     = document.getElementById('to_date').value;
    const toTime     = document.getElementById('to_time').value;
    const rangeError = document.getElementById('range_error');

    if (valid && new Date(fromDate + 'T' + fromTime) >= new Date(toDate + 'T' + toTime)) {
      document.getElementById('to_date').classList.add('is-invalid');
      document.getElementById('to_time').classList.add('is-invalid');
      document.getElementById('to_group').classList.add('is-invalid-group');
      rangeError.style.display = 'block';
      valid = false;
    } else {
      document.getElementById('to_group').classList.remove('is-invalid-group');
      rangeError.style.display = 'none';
    }

    if (!valid) return;

    // All good — set hidden fields and submit
    document.getElementById('valid_from').value = fromDate + ' ' + fromTime + ':00';
    document.getElementById('valid_to').value   = toDate   + ' ' + toTime   + ':00';
    this.submit();
  });

  // Clear is-invalid as soon as user starts correcting a field
  ['visitor_name', 'purpose', 'from_date', 'from_time', 'to_date', 'to_time'].forEach(function(id) {
    document.getElementById(id).addEventListener('input', function () {
      this.classList.remove('is-invalid');
      // Also clear range error when to_date or to_time is changed
      if (id === 'to_date' || id === 'to_time') {
        document.getElementById('range_error').style.display = 'none';
        document.getElementById('to_group').classList.remove('is-invalid-group');
      }
    });
  });
</script>
@endsection