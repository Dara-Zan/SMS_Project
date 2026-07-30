@include('Admin.include.header')

<style>
  .form-card {
    background: linear-gradient(180deg, #ffffff 0%, #f4f9fc 100%);
    border-radius: 16px;
    box-shadow: 0 4px 20px rgba(15, 55, 90, 0.08);
    padding: 2rem 2.25rem;
    max-width: 900px;
    margin: 0 auto;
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
    outline: none;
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
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    justify-content: center;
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
        <span class="icon-box"><i class="bi bi-journal-text" aria-hidden="true"></i></span>
        <h1>បង្កើតការប្រឡងថ្មី / Add New Exam</h1>
      </div>

      <form action="{{ route('admin.exams.store') }}" method="POST">
        @csrf

        <div class="row g-4">
          <div class="col-12 col-md-6">
            <label class="form-label">មុខវិជ្ជា / Subject <span class="req">*</span></label>
            <select name="subject_id" class="form-select" required>
              <option value="">-- ជ្រើសរើសមុខវិជ្ជា / Select Subject --</option>
              @foreach($subjects as $subject)
                <option value="{{ $subject->subject_id }}">{{ $subject->subject_name }}</option>
              @endforeach
            </select>
          </div>

          <div class="col-12 col-md-6">
            <label class="form-label">ថ្នាក់រៀន / Class</label>
            <select name="class_id" class="form-select">
              <option value="">-- ជ្រើសរើសថ្នាក់ / Select Class --</option>
              @foreach($classes as $class)
                <option value="{{ $class->class_id }}">{{ $class->class_name }}</option>
              @endforeach
            </select>
          </div>

          <div class="col-12 col-md-6">
            <label class="form-label">បន្ទប់ប្រឡង / Exam Room</label>
            <select name="room_id" class="form-select">
              <option value="">-- ជ្រើសរើសបន្ទប់ / Select Room --</option>
              @foreach($rooms as $room)
                <option value="{{ $room->room_id }}">{{ $room->room_name }}</option>
              @endforeach
            </select>
          </div>

          <div class="col-12 col-md-6">
            <label class="form-label">ឆមាស / Semester</label>
            <input type="text" name="semester" class="form-control" placeholder="ឧ. ឆមាសទី១ / e.g. Semester 1">
          </div>

          <div class="col-12 col-md-6">
            <label class="form-label">ថ្ងៃប្រឡង / Exam Date <span class="req">*</span></label>
            <input type="date" name="exam_date" class="form-control" required>
          </div>

          <div class="col-12 col-md-6">
            <label class="form-label">ឆ្នាំសិក្សា / Academic Year</label>
            <input type="number" name="academic_year" class="form-control" value="2026">
          </div>

          <div class="col-12 col-md-6">
            <label class="form-label">ម៉ោងចាប់ផ្តើម / Start Time</label>
            <input type="time" name="start_time" class="form-control">
          </div>

          <div class="col-12 col-md-6">
            <label class="form-label">ម៉ោងបញ្ចប់ / End Time</label>
            <input type="time" name="end_time" class="form-control">
          </div>
        </div>

        <div class="form-card-footer">
          <a href="{{ route('admin.exams.index') }}" class="btn btn-cancel-soft">ត្រឡប់ក្រោយ / Cancel</a>
          <button type="submit" class="btn btn-save-gradient">
            <i class="bi bi-save" aria-hidden="true"></i> រក្សាទុក / Save
          </button>
        </div>
      </form>
    </div>

  </div>
</main>

@include('Admin.include.footer')