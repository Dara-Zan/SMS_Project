@include('Admin.include.header')

<style>
    .student-form-wrapper {
        background: linear-gradient(135deg, #eaf6f8 0%, #f7fbfc 100%);
        padding: 40px 0;
        min-height: 100vh;
    }

    .student-form-card {
        max-width: 1200px;
        margin: 0 auto;
        background: #ffffff;
        border-radius: 18px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.06);
        padding: 36px 42px;
    }

    .student-form-header {
        display: flex;
        align-items: center;
        gap: 12px;
        margin-bottom: 6px;
    }

    .student-form-header i {
        color: #17a2b8;
        font-size: 26px;
    }

    .student-form-header h1 {
        font-size: 1.6rem;
        font-weight: 700;
        color: #17384a;
        margin: 0;
        line-height: 1.2;
    }

    .student-form-header .subtitle {
        font-size: 0.9rem;
        color: #6c8791;
        margin: 2px 0 0;
        font-weight: 500;
    }

    .student-form-underline {
        width: 60px;
        height: 3px;
        background: #17a2b8;
        border-radius: 2px;
        margin-bottom: 30px;
    }

    .section-title {
        font-size: 1.05rem;
        font-weight: 700;
        color: #17384a;
        margin: 10px 0 6px;
        padding-top: 22px;
        border-top: 1px solid #eef2f4;
    }

    .section-hint {
        font-size: 0.85rem;
        color: #6c8791;
        margin-bottom: 14px;
    }

    .form-row {
        display: flex;
        gap: 1.25rem;
        flex-wrap: wrap;
    }

    .form-row .form-group {
        flex: 1;
        min-width: 200px;
    }

    .form-group {
        margin-bottom: 1.5rem;
    }

    .form-label {
        display: block;
        font-weight: 500;
        font-size: 0.95rem;
        color: #17384a;
        margin-bottom: 6px;
    }

    .form-label .lang-note {
        font-size: 0.82rem;
        font-weight: 400;
        color: #6c8791;
        margin-left: 4px;
    }

    .form-label .required {
        color: #e35d6a;
        margin-left: 2px;
    }

    .form-control,
    .form-select {
        width: 100%;
        border: 1px solid #d9e6ea;
        border-radius: 10px;
        padding: 12px 16px;
        background: #fbfdfe;
        color: #1f2937;
        font-size: 1rem;
        transition: border-color 0.2s, box-shadow 0.2s;
    }

    .form-control:focus,
    .form-select:focus {
        outline: none;
        border-color: #17a2b8;
        box-shadow: 0 0 0 3px rgba(23, 162, 184, 0.15);
        background: #ffffff;
    }

    .form-control::placeholder {
        color: #a9b8bd;
    }

    .form-select {
        appearance: none;
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 12 12'%3E%3Cpath fill='%236c8791' d='M6 9L1 4h10z'/%3E%3C/svg%3E");
        background-repeat: no-repeat;
        background-position: right 1rem center;
        padding-right: 2.5rem;
    }

    .form-control.is-invalid,
    .form-select.is-invalid {
        border-color: #dc2626;
        background-color: rgba(220, 38, 38, 0.02);
    }

    .invalid-feedback {
        display: block;
        font-size: 0.85rem;
        color: #dc2626;
        margin-top: 6px;
        font-weight: 500;
    }

    .form-hint {
        font-size: 0.85rem;
        color: #6c8791;
        margin-top: 6px;
        display: block;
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

    .parent-link-table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 10px;
    }

    .parent-link-table th {
        text-align: left;
        font-size: 0.82rem;
        color: #6c8791;
        font-weight: 600;
        padding: 8px;
        border-bottom: 1.5px solid #eef2f4;
    }

    .parent-link-table td {
        padding: 10px 8px;
        border-bottom: 1px solid #eef2f4;
        vertical-align: middle;
        font-size: 0.92rem;
        color: #17384a;
    }

    .parent-link-table input[type="text"] {
        padding: 8px 10px;
        font-size: 0.9rem;
        border: 1px solid #d9e6ea;
        border-radius: 8px;
        width: 100%;
        background-color: #fbfdfe;
        color: #1f2937;
    }

    .parent-link-table input[type="text"]:focus {
        outline: none;
        border-color: #17a2b8;
        box-shadow: 0 0 0 3px rgba(23, 162, 184, 0.15);
        background: #ffffff;
    }

    .student-form-divider {
        border-top: 1px solid #eef2f4;
        margin: 30px 0 24px;
    }

    .student-form-actions {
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
        text-decoration: none;
        display: inline-flex;
        align-items: center;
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
        cursor: pointer;
    }

    .btn-save-gradient:hover {
        opacity: 0.95;
        color: #ffffff;
    }

    @media (max-width: 640px) {
        .student-form-card {
            padding: 24px 20px;
        }

        .student-form-actions {
            flex-direction: column-reverse;
        }

        .btn-cancel-soft,
        .btn-save-gradient {
            width: 100%;
            justify-content: center;
        }
    }
</style>

<div class="student-form-wrapper">
    <div class="student-form-card">

        <div class="student-form-header">
            <i class="fas fa-user-graduate"></i>
            <div>
                <h1>បង្កើតសិស្សថ្មី</h1>
                <p class="subtitle">Create a new student</p>
            </div>
        </div>
        <div class="student-form-underline"></div>

        <form action="{{ route('admin.students.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="form-row">
                <div class="form-group">
                    <label class="form-label">
                        នាមខ្លួន
                        <span class="lang-note">(First name)</span>
                        <span class="required">*</span>
                    </label>
                    <input
                        type="text"
                        name="first_name"
                        class="form-control @error('first_name') is-invalid @enderror"
                        value="{{ old('first_name') }}"
                        required
                        maxlength="50"
                    >
                    @error('first_name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label class="form-label">
                        នាមត្រកូល
                        <span class="lang-note">(Last name)</span>
                        <span class="required">*</span>
                    </label>
                    <input
                        type="text"
                        name="last_name"
                        class="form-control @error('last_name') is-invalid @enderror"
                        value="{{ old('last_name') }}"
                        required
                        maxlength="50"
                    >
                    @error('last_name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label class="form-label">
                        ភេទ
                        <span class="lang-note">(Gender)</span>
                    </label>
                    <select name="gender" class="form-select @error('gender') is-invalid @enderror">
                        <option value="">-- ជ្រើសរើសភេទ --</option>
                        <option value="M" {{ old('gender') == 'M' ? 'selected' : '' }}>ប្រុស (Male)</option>
                        <option value="F" {{ old('gender') == 'F' ? 'selected' : '' }}>ស្រី (Female)</option>
                    </select>
                    @error('gender')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label class="form-label">
                        ថ្ងៃខែឆ្នាំកំណើត
                        <span class="lang-note">(Date of birth)</span>
                        <span class="required">*</span>
                    </label>
                    <input
                        type="date"
                        name="date_of_birth"
                        class="form-control @error('date_of_birth') is-invalid @enderror"
                        value="{{ old('date_of_birth') }}"
                        required
                    >
                    @error('date_of_birth')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label class="form-label">
                        ថ្នាក់រៀន
                        <span class="lang-note">(Class)</span>
                    </label>
                    <select name="class_id" class="form-select @error('class_id') is-invalid @enderror">
                        <option value="">-- ជ្រើសរើសថ្នាក់រៀន --</option>
                        @foreach ($classes as $class)
                            <option value="{{ $class->class_id }}" {{ old('class_id') == $class->class_id ? 'selected' : '' }}>
                                {{ $class->class_name }}
                            </option>
                        @endforeach
                    </select>
                    @error('class_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label class="form-label">
                        ស្ថានភាព
                        <span class="lang-note">(Status)</span>
                        <span class="required">*</span>
                    </label>
                    <select name="status" class="form-select @error('status') is-invalid @enderror" required>
                        <option value="active" {{ old('status', 'active') == 'active' ? 'selected' : '' }}>សកម្ម (Active)</option>
                        <option value="inactive" {{ old('status') == 'inactive' ? 'selected' : '' }}>អសកម្ម (Inactive)</option>
                        <option value="graduated" {{ old('status') == 'graduated' ? 'selected' : '' }}>បញ្ចប់ការសិក្សា (Graduated)</option>
                        <option value="transferred" {{ old('status') == 'transferred' ? 'selected' : '' }}>ផ្ទេរសាលា (Transferred)</option>
                    </select>
                    @error('status')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="form-group">
                <label class="form-label" for="photo">
                    រូបថត
                    <span class="lang-note">(Photo)</span>
                </label>
                <input type="file" name="photo" id="photo" class="form-control" accept="image/*">

                @if (isset($student) && $student->photo)
                    <div class="photo-preview-box">
                        <img src="{{ asset('storage/' . $student->photo) }}" alt="Current photo"
                             class="rounded" style="width:70px;height:70px;object-fit:cover;">
                        <p class="text-muted small mb-0">Current photo / រូបថតបច្ចុប្បន្ន</p>
                    </div>
                @endif
            </div>

            <div class="form-group">
                <label class="form-label">
                    លេខទូរស័ព្ទឪពុកម្តាយ
                    <span class="lang-note">(Parent contact phone)</span>
                </label>
                <input
                    type="text"
                    name="parent_phone"
                    class="form-control @error('parent_phone') is-invalid @enderror"
                    value="{{ old('parent_phone') }}"
                    maxlength="20"
                >
                @error('parent_phone')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="section-title">ភ្ជាប់ជាមួយឪពុកម្តាយ (Linked Parents)</div>
            <p class="section-hint">ជ្រើសរើសឪពុកម្តាយដែលភ្ជាប់ជាមួយសិស្សនេះ (Select which parents belong to this student)</p>

            <table class="parent-link-table">
                <thead>
                    <tr>
                        <th style="width: 36px;"></th>
                        <th>ឈ្មោះ (Name)</th>
                        <th>ទំនាក់ទំនង (Relationship)</th>
                        <th style="width: 90px;">ចម្បង (Primary)</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($parents as $parent)
                        <tr>
                            <td>
                                <input type="checkbox" name="parent_ids[]" value="{{ $parent->parent_id }}" {{ in_array($parent->parent_id, old('parent_ids', [])) ? 'checked' : '' }}>
                            </td>
                            <td>{{ $parent->fullName() }} <span class="form-hint" style="display:inline;">({{ $parent->phone }})</span></td>
                            <td>
                                <input type="text" name="relationships[{{ $parent->parent_id }}]" value="{{ old('relationships.' . $parent->parent_id) }}" placeholder="ឧ.ម្តាយ (Mother)">
                            </td>
                            <td style="text-align:center;">
                                <input type="radio" name="primary_parent_id" value="{{ $parent->parent_id }}" {{ old('primary_parent_id') == $parent->parent_id ? 'checked' : '' }}>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" style="text-align:center; color: #6c8791; padding: 1rem;">
                                មិនទាន់មានឪពុកម្តាយក្នុងប្រព័ន្ធនៅឡើយទេ។ <a href="{{ route('admin.parents.create') }}">បន្ថែមម្នាក់សិន</a>.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

            <div class="student-form-divider"></div>

            <div class="student-form-actions">
                <a href="{{ route('admin.students.index') }}" class="btn-cancel-soft">បកក្រោយ</a>
                <button type="submit" class="btn-save-gradient">រក្សាទុក</button>
            </div>
        </form>
    </div>
</div>

@include('Admin.include.footer')