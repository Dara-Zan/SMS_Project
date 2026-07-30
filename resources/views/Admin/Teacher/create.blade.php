@include('Admin.include.header')

<style>
    .teacher-form-wrapper {
        background: linear-gradient(135deg, #eaf6f8 0%, #f7fbfc 100%);
        padding: 40px 0;
        min-height: 100vh;
    }

    .teacher-form-card {
        max-width: 1200px;
        margin: 0 auto;
        background: #ffffff;
        border-radius: 18px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.06);
        padding: 36px 42px;
    }

    .teacher-form-header {
        display: flex;
        align-items: center;
        gap: 12px;
        margin-bottom: 6px;
    }

    .teacher-form-header i {
        color: #17a2b8;
        font-size: 26px;
    }

    .teacher-form-header h3 {
        font-weight: 700;
        color: #17384a;
        margin: 0;
    }

    .teacher-form-underline {
        width: 60px;
        height: 3px;
        background: #17a2b8;
        border-radius: 2px;
        margin-bottom: 30px;
    }

    .teacher-form-card label.form-label {
        font-weight: 500;
        color: #17384a;
        margin-bottom: 6px;
    }

    .teacher-form-card label.form-label .lbl-kh {
        color: #6c8791;
        font-size: 13px;
        font-weight: 400;
        margin-left: 4px;
    }

    .teacher-form-card label.form-label .required {
        color: #e35d6a;
        margin-left: 2px;
    }

    .teacher-form-card .form-control,
    .teacher-form-card .form-select {
        border: 1px solid #d9e6ea;
        border-radius: 10px;
        padding: 12px 16px;
        background: #fbfdfe;
        transition: border-color 0.2s, box-shadow 0.2s;
    }

    .teacher-form-card .form-control:focus,
    .teacher-form-card .form-select:focus {
        border-color: #17a2b8;
        box-shadow: 0 0 0 3px rgba(23, 162, 184, 0.15);
        background: #ffffff;
    }

    .teacher-form-card .form-control::placeholder {
        color: #a9b8bd;
    }

    .teacher-form-divider {
        border-top: 1px solid #eef2f4;
        margin: 30px 0 24px;
    }

    .teacher-form-actions {
        display: flex;
        justify-content: flex-end;
        gap: 12px;
    }

    .btn-cancel-soft {
        background: #ffffff;
        border: 1px solid #d9e2e5;
        color: #17384a;
        border-radius: 10px;
        padding: 10px 26px;
        font-weight: 500;
    }

    .btn-cancel-soft:hover {
        background: #f4f7f8;
        color: #17384a;
    }

    .btn-save-gradient {
        background: linear-gradient(135deg, #1ec7dd 0%, #1a8fb0 100%);
        border: none;
        color: #ffffff;
        border-radius: 10px;
        padding: 10px 30px;
        font-weight: 600;
        box-shadow: 0 6px 16px rgba(26, 143, 176, 0.35);
    }

    .btn-save-gradient:hover {
        opacity: 0.95;
        color: #ffffff;
    }

    .photo-preview-box {
        display: flex;
        align-items: center;
        gap: 14px;
        margin-top: 10px;
    }

    .photo-preview-box img {
        border: 1px solid #d9e6ea;
    }
</style>

<div class="teacher-form-wrapper">
    <div class="teacher-form-card">

        <div class="teacher-form-header">
            <i class="fas fa-user-plus"></i>
            <h3>Add New Teacher <span class="lbl-kh" style="font-size:16px;">/ បន្ថែមគ្រូថ្មី</span></h3>
        </div>
        <div class="teacher-form-underline"></div>

        <form action="{{ route('teachers.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">
                        First Name<span class="lbl-kh">/ គោត្តនាម</span><span class="required">*</span>
                    </label>
                    <input type="text" name="first_name"
                           class="form-control @error('first_name') is-invalid @enderror"
                           placeholder="e.g., Sokha"
                           value="{{ old('first_name') }}" required>
                    @error('first_name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">
                        Last Name<span class="lbl-kh">/ នាម</span><span class="required">*</span>
                    </label>
                    <input type="text" name="last_name"
                           class="form-control @error('last_name') is-invalid @enderror"
                           placeholder="e.g., Chan"
                           value="{{ old('last_name') }}" required>
                    @error('last_name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">
                        Gender<span class="lbl-kh">/ ភេទ</span><span class="required">*</span>
                    </label>
                    <select name="gender" class="form-select @error('gender') is-invalid @enderror" required>
                        <option value="">Select Gender / ជ្រើសរើសភេទ</option>
                        <option value="Male" {{ old('gender') == 'Male' ? 'selected' : '' }}>Male / ប្រុស</option>
                        <option value="Female" {{ old('gender') == 'Female' ? 'selected' : '' }}>Female / ស្រី</option>
                        <option value="Other" {{ old('gender') == 'Other' ? 'selected' : '' }}>Other / ផ្សេងទៀត</option>
                    </select>
                    @error('gender') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">
                        Email<span class="lbl-kh">/ អ៊ីមែល</span><span class="required">*</span>
                    </label>
                    <input type="email" name="email"
                           class="form-control @error('email') is-invalid @enderror"
                           placeholder="e.g., teacher@example.com"
                           value="{{ old('email') }}" required>
                    @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">
                        Contact Number<span class="lbl-kh">/ លេខទូរស័ព្ទ</span>
                    </label>
                    <input type="text" name="contact_number"
                           class="form-control @error('contact_number') is-invalid @enderror"
                           placeholder="e.g., 012 345 678"
                           value="{{ old('contact_number') }}">
                    @error('contact_number') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label" for="photo">
                        Photo<span class="lbl-kh">/ រូបថត</span>
                    </label>
                    <input type="file" name="photo" id="photo" class="form-control" accept="image/*">

                    @if (isset($teacher) && $teacher->photo)
                        <div class="photo-preview-box">
                            <img src="{{ asset('storage/' . $teacher->photo) }}" alt="Current photo"
                                 class="rounded" style="width:70px;height:70px;object-fit:cover;">
                            <p class="text-muted small mb-0">Current photo / រូបថតបច្ចុប្បន្ន</p>
                        </div>
                    @endif
                </div>
            </div>

            <div class="teacher-form-divider"></div>

            <div class="teacher-form-actions">
                <a href="{{ route('teachers.index') }}" class="btn btn-cancel-soft">Cancel / បោះបង់</a>
                <button type="submit" class="btn btn-save-gradient">Save Teacher / រក្សាទុក</button>
            </div>
        </form>
    </div>
</div>

@include('Admin.include.footer')