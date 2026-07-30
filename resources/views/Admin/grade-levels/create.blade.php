@include('Admin.include.header')

<style>
    body {
        background: linear-gradient(135deg, #eaf6ff, #fff);
    }

    .glass-form-wrapper {
        max-width: 1200px;
        margin: 40px auto;
        background: rgba(255, 255, 255, 0.35);
        backdrop-filter: blur(18px);
        -webkit-backdrop-filter: blur(18px);
        border: 1px solid rgba(255, 255, 255, 0.5);
        border-radius: 18px;
        padding: 40px 50px;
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
        padding: 14px 16px;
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

    .glass-form-wrapper .invalid-feedback {
        color: #d9534f;
    }

    .glass-form-wrapper .is-invalid {
        border-color: #d9534f !important;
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
    }

    .btn-save-subject:hover {
        opacity: 0.9;
        color: #fff;
    }
</style>

<div class="glass-form-wrapper">
    <h3><i class="bi bi-journal-plus"></i> បន្ថែមមុខវិជ្ជាថ្មី</h3>
    <div class="form-underline"></div>

    <form action="{{ route('admin.subjects.store') }}" method="POST">
        @csrf

        <div class="row-2col">
            <div class="col-half">
                <label>លេខកូដមុខវិជ្ជា (Subject ID) <span class="required">*</span></label>
                <input type="text" name="subject_id"
                    class="form-control @error('subject_id') is-invalid @enderror"
                    value="{{ old('subject_id') }}" placeholder="ឧទាហរណ៍៖ SUB101" required>
                @error('subject_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="col-half">
                <label>ឈ្មោះមុខវិជ្ជា (Subject Name) <span class="required">*</span></label>
                <input type="text" name="subject_name"
                    class="form-control @error('subject_name') is-invalid @enderror"
                    value="{{ old('subject_name') }}" placeholder="បញ្ចូលឈ្មោះមុខវិជ្ជា" required>
                @error('subject_name') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
        </div>

        <div class="row-2col">
            <div class="col-half">
                <label>ជំនាញ/ដេប៉ាតឺម៉ង់ (Department) <span class="required">*</span></label>
                <select name="department" class="form-select @error('department') is-invalid @enderror" required>
                    <option value="">-- ជ្រើសរើសដេប៉ាតឺម៉ង់ --</option>
                    <option value="Information Technology" {{ old('department') == 'Information Technology' ? 'selected' : '' }}>បច្ចេកវិទ្យាព័ត៌មាន (Information Technology)</option>
                    <option value="Computer Science" {{ old('department') == 'Computer Science' ? 'selected' : '' }}>វិទ្យាសាស្ត្រកុំព្យូទ័រ (Computer Science)</option>
                    <option value="Software Engineering" {{ old('department') == 'Software Engineering' ? 'selected' : '' }}>វិស្វកម្មសូហ្វវែរ (Software Engineering)</option>
                    <option value="Data Science" {{ old('department') == 'Data Science' ? 'selected' : '' }}>វិទ្យាសាស្ត្រទិន្នន័យ (Data Science)</option>
                </select>
                @error('department') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="col-half">
                <label>ចំនួនម៉ោងក្រេឌីត (Credit Hours) <span class="required">*</span></label>
                <input type="number" name="credit_hours" min="1" max="6"
                    class="form-control @error('credit_hours') is-invalid @enderror"
                    value="{{ old('credit_hours', 3) }}" required>
                @error('credit_hours') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
        </div>

        <div class="form-actions">
            <a href="{{ route('admin.subjects.index') }}" class="btn-reset-subject">បោះបង់</a>
            <button type="submit" class="btn-save-subject">រក្សាទុកមុខវិជ្ជា</button>
        </div>
    </form>
</div>

@include('Admin.include.footer')