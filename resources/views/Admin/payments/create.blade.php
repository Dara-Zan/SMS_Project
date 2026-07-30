@include('Admin.include.header')

<style>
  .form-card {
    background: linear-gradient(180deg, #ffffff 0%, #f4f9fc 100%);
    border-radius: 16px;
    box-shadow: 0 4px 20px rgba(15, 55, 90, 0.08);
    padding: 2rem 2.25rem;
  }

  .form-card-header {
    display: flex;
    align-items: center;
    gap: 0.75rem;
    margin-bottom: 1.75rem;
  }

  .form-card-header .icon-box {
    width: 40px;
    height: 40px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 10px;
    background: #e6f3f8;
    color: #1a8fb5;
    font-size: 1.1rem;
  }

  .form-card-header h1 {
    font-size: 1.5rem;
    font-weight: 700;
    color: #16324a;
    margin: 0;
    position: relative;
    padding-bottom: 8px;
  }

  .form-card-header h1::after {
    content: "";
    position: absolute;
    left: 0;
    bottom: 0;
    width: 42px;
    height: 3px;
    border-radius: 2px;
    background: #2fb5c9;
  }

  .form-card .form-label {
    font-weight: 500;
    color: #2c3e50;
    margin-bottom: 0.4rem;
  }

  .form-card .form-label .req {
    color: #e05263;
    margin-left: 2px;
  }

  .form-card .form-control,
  .form-card .form-select {
    border: 1px solid #d8e3ea;
    border-radius: 10px;
    padding: 0.65rem 0.9rem;
    background: #fff;
    transition: border-color 0.15s ease, box-shadow 0.15s ease;
  }

  .form-card .form-control:focus,
  .form-card .form-select:focus {
    border-color: #2fb5c9;
    box-shadow: 0 0 0 3px rgba(47, 181, 201, 0.15);
  }

  .form-card .form-control::placeholder {
    color: #a9b7c2;
  }

  .form-card-footer {
    display: flex;
    justify-content: flex-end;
    gap: 0.75rem;
    margin-top: 1.75rem;
    padding-top: 1.25rem;
    border-top: 1px solid #e7edf1;
  }

  .btn-cancel-soft {
    background: #fff;
    border: 1px solid #d8e3ea;
    color: #2c3e50;
    border-radius: 10px;
    padding: 0.6rem 1.5rem;
    font-weight: 500;
  }

  .btn-cancel-soft:hover {
    background: #f4f7f9;
    color: #2c3e50;
  }

  .btn-save-gradient {
    background: linear-gradient(90deg, #2fa8d6 0%, #1d7bb0 100%);
    border: none;
    color: #fff;
    border-radius: 10px;
    padding: 0.6rem 1.75rem;
    font-weight: 600;
    box-shadow: 0 4px 12px rgba(29, 123, 176, 0.35);
  }

  .btn-save-gradient:hover {
    background: linear-gradient(90deg, #2896c2 0%, #196a99 100%);
    color: #fff;
  }
</style>

<main class="dashboard-content">
  <div class="container-fluid px-3 px-lg-4 py-4">

    @if ($errors->any())
      <div class="alert alert-danger mt-3">
        <ul class="mb-0">
          @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
          @endforeach
        </ul>
      </div>
    @endif

    <div class="form-card mt-3">

      <div class="form-card-header">
        <span class="icon-box"><i class="bi bi-cash-coin" aria-hidden="true"></i></span>
        <h1>បន្ថែមការទូទាត់ / Add Payment</h1>
      </div>

      <form method="POST" action="{{ route('admin.payments.store') }}">
        @csrf

        <div class="row g-4">
          <div class="col-12 col-md-6">
            <label class="form-label" for="student_id">សិស្ស / Student <span class="req">*</span></label>
            <select name="student_id" id="student_id" class="form-select" required>
              <option value="">-- ជ្រើសរើស / Select --</option>
              @foreach ($students as $student)
                <option value="{{ $student->student_id }}" {{ old('student_id') === $student->student_id ? 'selected' : '' }}>
                  {{ $student->first_name }} {{ $student->last_name }} ({{ $student->student_id }})
                </option>
              @endforeach
            </select>
          </div>

          <div class="col-12 col-md-6">
            <label class="form-label" for="description">ការពិពណ៌នា / Description</label>
            <input type="text" name="description" id="description" class="form-control" placeholder="ឧ. ថ្លៃសិក្សាឆមាសទី១ / e.g. Term 1 Tuition" value="{{ old('description') }}">
          </div>

          <div class="col-12 col-md-4">
            <label class="form-label" for="total_fee">តម្លៃសរុប / Total Fee <span class="req">*</span></label>
            <input type="number" step="0.01" min="0" name="total_fee" id="total_fee" class="form-control" value="{{ old('total_fee') }}" required>
          </div>

          <div class="col-12 col-md-4">
            <label class="form-label" for="discount">បញ្ចុះតម្លៃ / Discount</label>
            <input type="number" step="0.01" min="0" name="discount" id="discount" class="form-control" value="{{ old('discount', 0) }}">
          </div>

          <div class="col-12 col-md-4">
            <label class="form-label" for="amount_paid">ចំនួនបានបង់ / Amount Paid <span class="req">*</span></label>
            <input type="number" step="0.01" min="0" name="amount_paid" id="amount_paid" class="form-control" value="{{ old('amount_paid', 0) }}" required>
          </div>

          <div class="col-12 col-md-6">
            <label class="form-label" for="payment_date">កាលបរិច្ឆេទ / Payment Date <span class="req">*</span></label>
            <input type="date" name="payment_date" id="payment_date" class="form-control" value="{{ old('payment_date', now()->toDateString()) }}" required>
          </div>
        </div>

        <div class="form-card-footer">
          <a href="{{ route('admin.payments.index') }}" class="btn btn-cancel-soft">បោះបង់ / Cancel</a>
          <button type="submit" class="btn btn-save-gradient">
            <i class="bi bi-save" aria-hidden="true"></i> រក្សាទុក / Save
          </button>
        </div>
      </form>
    </div>

  </div>
</main>

@include('Admin.include.footer')