@include('Admin.include.header')

<style>
    .parent-form-wrapper {
        background: linear-gradient(135deg, #eaf6f8 0%, #f7fbfc 100%);
        padding: 40px 0;
        min-height: 100vh;
    }

    .parent-form-card {
        max-width: 1200px;
        margin: 0 auto;
        background: #ffffff;
        border-radius: 18px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.06);
        padding: 36px 42px;
    }

    .parent-form-header {
        display: flex;
        align-items: center;
        gap: 12px;
        margin-bottom: 6px;
    }

    .parent-form-header i {
        color: #17a2b8;
        font-size: 26px;
    }

    .parent-form-header h1 {
        font-size: 1.6rem;
        font-weight: 700;
        color: #17384a;
        margin: 0;
        line-height: 1.2;
    }

    .parent-form-header .subtitle {
        font-size: 0.9rem;
        color: #6c8791;
        margin: 2px 0 0;
        font-weight: 500;
    }

    .parent-form-underline {
        width: 60px;
        height: 3px;
        background: #17a2b8;
        border-radius: 2px;
        margin-bottom: 30px;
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

    .form-control {
        width: 100%;
        border: 1px solid #d9e6ea;
        border-radius: 10px;
        padding: 12px 16px;
        background: #fbfdfe;
        color: #1f2937;
        font-size: 1rem;
        transition: border-color 0.2s, box-shadow 0.2s;
    }

    .form-control:focus {
        outline: none;
        border-color: #17a2b8;
        box-shadow: 0 0 0 3px rgba(23, 162, 184, 0.15);
        background: #ffffff;
    }

    .form-control::placeholder {
        color: #a9b8bd;
    }

    .form-control.is-invalid {
        border-color: #dc2626;
        background-color: rgba(220, 38, 38, 0.02);
    }

    .form-control.is-invalid:focus {
        border-color: #dc2626;
        box-shadow: 0 0 0 3px rgba(220, 38, 38, 0.1);
    }

    .invalid-feedback {
        display: block;
        font-size: 0.85rem;
        color: #dc2626;
        margin-top: 6px;
        font-weight: 500;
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

    .parent-form-divider {
        border-top: 1px solid #eef2f4;
        margin: 30px 0 24px;
    }

    .parent-form-actions {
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
        .parent-form-card {
            padding: 24px 20px;
        }

        .parent-form-actions {
            flex-direction: column-reverse;
        }

        .btn-cancel-soft,
        .btn-save-gradient {
            width: 100%;
            justify-content: center;
        }
    }
</style>

<div class="parent-form-wrapper">
    <div class="parent-form-card">

        <div class="parent-form-header">
            <i class="fas fa-user-friends"></i>
            <div>
                <h1>បង្កើតឪពុកម្តាយថ្មី</h1>
                <p class="subtitle">Create a new parent / guardian</p>
            </div>
        </div>
        <div class="parent-form-underline"></div>

        <form action="{{ route('admin.parents.store') }}" method="POST" enctype="multipart/form-data">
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
                        លេខទូរស័ព្ទ
                        <span class="lang-note">(Phone)</span>
                    </label>
                    <input
                        type="text"
                        name="phone"
                        class="form-control @error('phone') is-invalid @enderror"
                        value="{{ old('phone') }}"
                        maxlength="20"
                    >
                    @error('phone')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label class="form-label">
                        អ៊ីមែល
                        <span class="lang-note">(Email)</span>
                    </label>
                    <input
                        type="email"
                        name="email"
                        class="form-control @error('email') is-invalid @enderror"
                        value="{{ old('email') }}"
                        maxlength="100"
                    >
                    @error('email')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label class="form-label">
                        អត្តសញ្ញាណប័ណ្ណ
                        <span class="lang-note">(National ID)</span>
                    </label>
                    <input
                        type="text"
                        name="national_id"
                        class="form-control @error('national_id') is-invalid @enderror"
                        value="{{ old('national_id') }}"
                        maxlength="30"
                    >
                    @error('national_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label class="form-label" for="photo">
                        រូបថត
                        <span class="lang-note">(Photo)</span>
                    </label>
                    <input type="file" name="photo" id="photo" class="form-control" accept="image/*">

                    @if (isset($parent) && $parent->photo)
                        <div class="photo-preview-box">
                            <img src="{{ asset('storage/' . $parent->photo) }}" alt="Current photo"
                                 class="rounded" style="width:70px;height:70px;object-fit:cover;">
                            <p class="text-muted small mb-0">Current photo / រូបថតបច្ចុប្បន្ន</p>
                        </div>
                    @endif
                </div>
            </div>

            <div class="parent-form-divider"></div>

            <div class="parent-form-actions">
                <a href="{{ route('admin.parents.index') }}" class="btn-cancel-soft">បកក្រោយ</a>
                <button type="submit" class="btn-save-gradient">រក្សាទុក</button>
            </div>
        </form>
    </div>
</div>

@include('Admin.include.footer')