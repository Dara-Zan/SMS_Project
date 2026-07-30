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

  .form-card .form-label .text-muted {
    font-weight: 400;
    font-size: 0.85rem;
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
        <span class="icon-box"><i class="bi bi-send" aria-hidden="true"></i></span>
        <h1>ផ្ញើសារ / Send Notification</h1>
      </div>

      <form method="POST" action="{{ route('admin.notifications.store') }}">
        @csrf

        <div class="row g-4">
          <div class="col-12 col-md-6">
            <label class="form-label" for="recipient_type">ផ្ញើទៅ / Send To <span class="req">*</span></label>
            <select name="recipient_type" id="recipient_type" class="form-select" required>
              <option value="">-- ជ្រើសរើស / Select --</option>
              <option value="student">សិស្សទាំងអស់ / All Students</option>
              <option value="teacher">គ្រូទាំងអស់ / All Teachers</option>
              <option value="parent">មាតាបិតាទាំងអស់ / All Parents</option>
            </select>
          </div>

          <div class="col-12 col-md-6">
            <label class="form-label" for="recipient_id">លេខសម្គាល់ជាក់លាក់ / Specific ID <span class="text-muted">(ស្រេចចិត្ត / optional)</span></label>
            <input type="text" name="recipient_id" id="recipient_id" class="form-control" placeholder="ឧ. STU0001 — ទុកទទេដើម្បីផ្ញើទៅគ្រប់គ្នា" value="{{ old('recipient_id') }}">
          </div>

          <div class="col-12">
            <label class="form-label" for="title">ចំណងជើង / Title <span class="req">*</span></label>
            <input type="text" name="title" id="title" class="form-control" value="{{ old('title') }}" required>
          </div>

          <div class="col-12">
            <label class="form-label" for="body">សារ / Message <span class="req">*</span></label>
            <textarea name="body" id="body" rows="4" class="form-control">{{ old('body') }}</textarea>
          </div>
        </div>

        <div class="form-card-footer">
          <a href="{{ route('admin.notifications.index') }}" class="btn btn-cancel-soft">បោះបង់ / Cancel</a>
          <button type="submit" class="btn btn-save-gradient">
            <i class="bi bi-send" aria-hidden="true"></i> ផ្ញើ / Send
          </button>
        </div>
      </form>
    </div>

  </div>
</main>

@include('Admin.include.footer')