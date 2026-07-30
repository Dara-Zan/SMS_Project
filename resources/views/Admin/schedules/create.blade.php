@include('Admin.include.header')

<style>
    body {
        background: linear-gradient(135deg, #eaf6ff, #fff);
    }

    .glass-form-wrapper {
        max-width: 900px;
        margin: 30px auto;
        background: rgba(255, 255, 255, 0.35);
        backdrop-filter: blur(18px);
        -webkit-backdrop-filter: blur(18px);
        border: 1px solid rgba(255, 255, 255, 0.5);
        border-radius: 18px;
        padding: 30px 35px;
        color: #1c3a52;
        box-shadow: 0 8px 32px rgba(31, 130, 200, 0.15);
    }

    .glass-form-wrapper h3 {
        display: flex;
        align-items: center;
        gap: 10px;
        color: #12385a;
        font-weight: 700;
        margin-bottom: 5px;
    }

    .glass-form-wrapper h3 i {
        color: #2fa8e0;
    }

    html[data-theme="dark"] .glass-form-wrapper {
        background: rgba(15, 23, 42, 0.82);
        border-color: rgba(255, 255, 255, 0.14);
        color: #f8fafc;
        box-shadow: 0 8px 32px rgba(2, 6, 23, 0.45);
    }

    html[data-theme="dark"] .glass-form-wrapper h3,
    html[data-theme="dark"] .glass-form-wrapper h3 i,
    html[data-theme="dark"] .glass-form-wrapper label,
    html[data-theme="dark"] .glass-form-wrapper .btn-reset-subject,
    html[data-theme="dark"] .glass-form-wrapper .btn-reset-subject:hover {
        color: #f8fafc;
    }

    html[data-theme="dark"] .glass-form-wrapper .form-control,
    html[data-theme="dark"] .glass-form-wrapper .form-select {
        background-color: rgba(15, 23, 42, 0.72);
        border-color: rgba(148, 163, 184, 0.4);
        color: #f8fafc;
    }

    html[data-theme="dark"] .glass-form-wrapper .form-control::placeholder {
        color: #cbd5e1;
    }

    html[data-theme="dark"] .glass-form-wrapper .form-control:focus,
    html[data-theme="dark"] .glass-form-wrapper .form-select:focus {
        background-color: rgba(15, 23, 42, 0.9);
        color: #f8fafc;
        border-color: #60a5fa;
        box-shadow: 0 0 0 3px rgba(96, 165, 250, 0.25);
    }

    .form-underline {
        width: 60px;
        height: 3px;
        background: #2fa8e0;
        border-radius: 3px;
        margin-bottom: 25px;
    }

    .glass-form-wrapper label {
        font-size: 14px;
        font-weight: 600;
        color: #1c3a52;
        margin-bottom: 6px;
        display: block;
    }

    .glass-form-wrapper label .required {
        color: #ff5c5c;
        margin-left: 3px;
    }

    .glass-form-wrapper .form-control,
    .glass-form-wrapper .form-select {
        background-color: rgba(255, 255, 255, 0.55);
        border: 1px solid rgba(47, 168, 224, 0.35);
        color: #12385a;
        border-radius: 10px;
        padding: 10px 14px;
        font-size: 14px;
    }

    .glass-form-wrapper .form-control::placeholder {
        color: #6a8ba3;
    }

    .glass-form-wrapper .form-control:focus,
    .glass-form-wrapper .form-select:focus {
        border-color: #2fa8e0;
        box-shadow: 0 0 0 3px rgba(47, 168, 224, 0.25);
        background-color: rgba(255, 255, 255, 0.75);
        color: #12385a;
    }

    .glass-form-wrapper .invalid-feedback,
    .glass-form-wrapper .alert-danger {
        color: #d9534f;
        background: rgba(217, 83, 79, 0.08);
        border: 1px solid rgba(217, 83, 79, 0.25);
        border-radius: 10px;
    }

    .row-2col {
        display: flex;
        flex-wrap: wrap;
        gap: 20px;
        margin-bottom: 18px;
    }

    .col-half {
        flex: 1 1 45%;
    }

    .form-actions {
        display: flex;
        justify-content: flex-end;
        gap: 12px;
        margin-top: 30px;
        border-top: 1px solid rgba(47, 168, 224, 0.2);
        padding-top: 20px;
    }

    .btn-reset-subject {
        background: rgba(255, 255, 255, 0.5);
        border: 1px solid rgba(28, 58, 82, 0.25);
        color: #1c3a52;
        padding: 10px 22px;
        border-radius: 10px;
        font-weight: 600;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
    }

    .btn-reset-subject:hover {
        background: rgba(255, 255, 255, 0.75);
        color: #12385a;
    }

    .btn-save-subject {
        background: linear-gradient(90deg, #2fa8e0, #59c3f0);
        border: none;
        color: #fff;
        font-weight: 700;
        padding: 10px 24px;
        border-radius: 10px;
        box-shadow: 0 4px 14px rgba(47, 168, 224, 0.4);
        transition: 0.2s ease;
        cursor: pointer;
    }

    .btn-save-subject:hover {
        opacity: 0.9;
        color: #fff;
    }
</style>

<div class="glass-form-wrapper">
    <h3><i class="bi bi-calendar-plus"></i> បន្ថែមកាលវិភាគ (Add Schedule)</h3>
    <div class="form-underline"></div>

    @if ($errors->any())
        <div class="alert alert-danger rounded-3 mb-4 p-3">
            <ul class="mb-0 ps-3">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('admin.schedules.store') }}">
        @csrf

        <div class="row-2col">
            <div class="col-half">
                <label for="class_id">ថ្នាក់ (Class) <span class="required">*</span></label>
                <select name="class_id" id="class_id" class="form-select @error('class_id') is-invalid @enderror" required>
                    <option value="">-- ជ្រើសរើស --</option>
                    @foreach ($classes as $class)
                        <option value="{{ $class->class_id }}" {{ old('class_id') === $class->class_id ? 'selected' : '' }}>
                            {{ $class->class_name }}
                        </option>
                    @endforeach
                </select>
                @error('class_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="col-half">
                <label for="subject_id">មុខវិជ្ជា (Subject) <span class="required">*</span></label>
                <select name="subject_id" id="subject_id" class="form-select @error('subject_id') is-invalid @enderror" required>
                    <option value="">-- ជ្រើសរើស --</option>
                    @foreach ($subjects as $subject)
                        <option value="{{ $subject->subject_id }}" {{ old('subject_id') === $subject->subject_id ? 'selected' : '' }}>
                            {{ $subject->subject_name }}
                        </option>
                    @endforeach
                </select>
                @error('subject_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
        </div>

        <div class="row-2col">
            <div class="col-half">
                <label for="teacher_id">គ្រូ (Teacher) <span class="required">*</span></label>
                <select name="teacher_id" id="teacher_id" class="form-select @error('teacher_id') is-invalid @enderror" required>
                    <option value="">-- ជ្រើសរើស --</option>
                    @foreach ($teachers as $teacher)
                        <option value="{{ $teacher->teacher_id }}" {{ old('teacher_id') === $teacher->teacher_id ? 'selected' : '' }}>
                            {{ $teacher->first_name }} {{ $teacher->last_name }}
                        </option>
                    @endforeach
                </select>
                @error('teacher_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="col-half">
                <label for="day_of_week">ថ្ងៃ (Day) <span class="required">*</span></label>
                <select name="day_of_week" id="day_of_week" class="form-select @error('day_of_week') is-invalid @enderror" required>
                    <option value="">-- ជ្រើសរើស --</option>
                    @foreach ($days as $day)
                        <option value="{{ $day }}" {{ old('day_of_week') === $day ? 'selected' : '' }}>{{ $day }}</option>
                    @endforeach
                </select>
                @error('day_of_week') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
        </div>

        <div class="row-2col">
            <div class="col-half">
                <label for="start_time">ម៉ោងចាប់ផ្ដើម (Start Time) <span class="required">*</span></label>
                <input type="time" name="start_time" id="start_time"
                    class="form-control @error('start_time') is-invalid @enderror"
                    value="{{ old('start_time') }}" required>
                @error('start_time') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="col-half">
                <label for="end_time">ម៉ោងបញ្ចប់ (End Time) <span class="required">*</span></label>
                <input type="time" name="end_time" id="end_time"
                    class="form-control @error('end_time') is-invalid @enderror"
                    value="{{ old('end_time') }}" required>
                @error('end_time') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
        </div>

        <div class="form-actions">
            <a href="{{ route('admin.schedules.index') }}" class="btn-reset-subject">បោះបង់ (Cancel)</a>
            <button type="submit" class="btn-save-subject"><i class="bi bi-save"></i> រក្សាទុក (Save)</button>
        </div>
    </form>
</div>

@include('Admin.include.footer')