@if (session('reset_credentials'))
  @php $cred = session('reset_credentials'); @endphp
  <div class="modal fade" id="resetPasswordModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title"><i class="bi bi-key" aria-hidden="true"></i> Password Reset</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <p class="mb-2">New login for <strong>{{ $cred['name'] }}</strong>. Copy this now — it won't be shown again.</p>

          <label class="form-label small text-muted">Username</label>
          <div class="input-group mb-3">
            <input type="text" class="form-control" id="credUsername" value="{{ $cred['username'] }}" readonly>
            <button class="btn btn-outline-secondary copy-btn" type="button" data-target="credUsername">
              <i class="bi bi-clipboard" aria-hidden="true"></i>
            </button>
          </div>

          <label class="form-label small text-muted">Password</label>
          <div class="input-group">
            <input type="text" class="form-control" id="credPassword" value="{{ $cred['password'] }}" readonly>
            <button class="btn btn-outline-secondary copy-btn" type="button" data-target="credPassword">
              <i class="bi bi-clipboard" aria-hidden="true"></i>
            </button>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-primary" data-bs-dismiss="modal">Done</button>
        </div>
      </div>
    </div>
  </div>

  <script>
    document.addEventListener('DOMContentLoaded', function () {
      const modal = new bootstrap.Modal(document.getElementById('resetPasswordModal'));
      modal.show();

      document.querySelectorAll('.copy-btn').forEach(function (btn) {
        btn.addEventListener('click', function () {
          const input = document.getElementById(btn.dataset.target);
          navigator.clipboard.writeText(input.value).then(function () {
            const icon = btn.querySelector('i');
            icon.classList.remove('bi-clipboard');
            icon.classList.add('bi-clipboard-check', 'text-success');
            setTimeout(function () {
              icon.classList.remove('bi-clipboard-check', 'text-success');
              icon.classList.add('bi-clipboard');
            }, 1500);
          });
        });
      });
    });
  </script>
@endif

@include('Admin.include.header')

<main class="dashboard-content">
  <div class="container-fluid px-3 px-lg-4 py-4">

    {{-- 🧭 Page Heading --}}
    <div class="page-heading">
      <div class="page-heading-copy">
        <span class="page-icon"><i class="bi bi-person-video3" aria-hidden="true"></i></span>
        <div>
          <p class="eyebrow mb-1">Management</p>
          <h1 class="h3 mb-1">Teachers</h1>
          <p class="text-muted mb-0">Review and manage teaching staff.</p>
        </div>
      </div>
      <div class="heading-actions">
        <a class="btn btn-outline-secondary btn-sm" href="#"><i class="bi bi-download" aria-hidden="true"></i> Export</a>
        <a class="btn btn-primary btn-sm" href="{{ route('teachers.create') }}"><i class="bi bi-plus-lg" aria-hidden="true"></i> Add New Teacher</a>
      </div>
    </div>

    {{-- 🔔 Alert Messages --}}
    @if (session('success') || session('error') || session('warning'))
      <div class="mt-3">
        @if (session('success'))
          <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
          </div>
        @endif

        @if (session('error'))
          <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
          </div>
        @endif

        @if (session('warning'))
          <div class="alert alert-warning alert-dismissible fade show" role="alert">
            {{ session('warning') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
          </div>
        @endif
      </div>
    @endif

    {{-- 📊 Metric Summary --}}
    <section class="row g-3 mt-1" aria-label="Teachers summary">
      <div class="col-12 col-sm-6 col-xl-3">
        <article class="metric-card metric-primary">
          <div class="metric-top">
            <span class="metric-label">Total Teachers</span>
            <span class="metric-icon"><i class="bi bi-person-video3" aria-hidden="true"></i></span>
          </div>
          <div class="metric-value">{{ $teachers->total() }}</div>
          <div class="metric-meta">
            <span class="text-success"><i class="bi bi-arrow-up-right"></i> Active</span>
            <span>on staff</span>
          </div>
        </article>
      </div>
    </section>

    {{-- 📊 Table Control & Data Table --}}
    <section class="panel mt-3">
      <div class="panel-header flex-column flex-md-row gap-3">
        <div>
          <h2 class="h5 mb-1 section-title"><i class="bi bi-table" aria-hidden="true"></i><span>Teachers List</span></h2>
          <p class="text-muted mb-0">Search, review, and manage teachers.</p>
        </div>

        <!-- 🔍 Laravel Form Filter & Search -->
        <div class="d-flex flex-grow-1 justify-content-end w-100">
          <form class="d-flex flex-wrap gap-2 w-100 justify-content-md-end" method="GET" action="{{ route('teachers.index') }}">
            <div style="min-width: 220px;">
              <input
                name="search"
                class="form-control form-control-sm"
                type="search"
                value="{{ request('search') }}"
                placeholder="Search by teacher ID, name, email, or contact..."
                aria-label="Search teachers"
              >
            </div>
            <div style="min-width: 160px;">
              <select name="gender" class="form-select form-select-sm">
                <option value="">Filter by Gender</option>
                <option value="Male" {{ request('gender') == 'Male' ? 'selected' : '' }}>Male</option>
                <option value="Female" {{ request('gender') == 'Female' ? 'selected' : '' }}>Female</option>
                <option value="Other" {{ request('gender') == 'Other' ? 'selected' : '' }}>Other</option>
              </select>
            </div>
            <button type="submit" class="btn btn-secondary btn-sm px-3">Apply</button>

            @if(request()->filled('search') || request()->filled('gender'))
              <a class="btn btn-link btn-sm text-decoration-none" href="{{ route('teachers.index') }}">Reset</a>
            @endif
          </form>
        </div>
      </div>

      <div class="table-responsive">
        <table class="table align-middle mb-0" id="teachersTable">
          <thead>
            <tr>
              <th scope="col" class="ps-3" style="width: 160px;">Teacher ID</th>
              <th scope="col">Full Name</th>
              <th scope="col">Gender</th>
              <th scope="col">Email</th>
              <th scope="col">Contact Number</th>
              <th scope="col" class="text-end pe-3">Actions</th>
            </tr>
          </thead>
          <tbody>
            @forelse($teachers as $teacher)
              <tr>
                <!-- 1. Teacher ID -->
                <td class="ps-3 fw-bold text-secondary">
                  {{ $teacher->teacher_id }}
                </td>

                <!-- 2. Photo -->
                <td>
                  @if ($teacher->photo)
                    <img src="{{ asset('storage/' . $teacher->photo) }}" alt="{{ $teacher->first_name }}" class="rounded-circle" style="width:40px;height:40px;object-fit:cover;">
                  @else
                    <span class="d-inline-flex align-items-center justify-content-center rounded-circle bg-secondary bg-opacity-15 text-secondary" style="width:40px;height:40px;">
                      <i class="bi bi-person"></i>
                    </span>
                  @endif
                </td>

                <!-- 3. Full Name -->
                <td>
                  <div class="d-flex align-items-center gap-2">
                    <div class="bg-primary-subtle text-primary rounded px-2 py-1 small">
                      <i class="bi bi-person"></i>
                    </div>
                    <span class="fw-semibold text-dark">{{ $teacher->first_name }} {{ $teacher->last_name }}</span>
                  </div>
                </td>

                <!-- 3. Gender -->
                <td>
                  <span class="badge {{ $teacher->gender == 'Male' ? 'bg-info' : ($teacher->gender == 'Female' ? 'bg-danger' : 'bg-secondary') }} bg-opacity-10 text-{{ $teacher->gender == 'Male' ? 'info' : ($teacher->gender == 'Female' ? 'danger' : 'secondary') }} border border-{{ $teacher->gender == 'Male' ? 'info' : ($teacher->gender == 'Female' ? 'danger' : 'secondary') }}-subtle px-2 py-1">
                    {{ $teacher->gender }}
                  </span>
                </td>

                <!-- 4. Email -->
                <td>
                  <i class="bi bi-envelope text-muted me-1"></i> {{ $teacher->email }}
                </td>

                <!-- 5. Contact Number -->
                <td>
                  <i class="bi bi-telephone text-muted me-1"></i> {{ $teacher->contact_number ?? 'N/A' }}
                </td>

                <!-- 6. Actions -->
                <td class="text-end pe-3">
                  <div class="d-flex justify-content-end gap-1">
                    <a class="btn btn-light btn-sm text-primary border" href="{{ route('teachers.edit', $teacher->teacher_id) }}">
                      <i class="bi bi-pencil-square"></i> Edit
                    </a>

                    <form method="POST" action="{{ route('teachers.reset-password', $teacher->teacher_id) }}" class="d-inline" onsubmit="return confirm('Generate a new password for {{ $teacher->first_name }} {{ $teacher->last_name }}?');">
                      @csrf
                      <button type="submit" class="btn btn-light btn-sm text-warning border" title="Reset password">
                        <i class="bi bi-key"></i>
                      </button>
                    </form>

                    <form action="{{ route('teachers.destroy', $teacher->teacher_id) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this teacher?');">
                      @csrf
                      @method('DELETE')
                      <button type="submit" class="btn btn-light btn-sm text-danger border">
                        <i class="bi bi-trash"></i> Delete
                      </button>
                    </form>
                  </div>
                </td>
              </tr>
            @empty
              <tr>
                <td colspan="6" class="text-center py-4 text-muted italic">
                  <i class="bi bi-folder-x me-1"></i> No teachers found matching your search.
                </td>
              </tr>
            @endforelse
          </tbody>
        </table>
      </div>

      <!-- 📄 Pagination Links -->
      <div class="d-flex flex-column flex-sm-row align-items-sm-center justify-content-between gap-3 mt-3">
        <p class="text-muted small mb-0">Showing {{ $teachers->firstItem() ?? 0 }} to {{ $teachers->lastItem() ?? 0 }} of {{ $teachers->total() }} teachers</p>
        <nav aria-label="Teachers pagination">
          <ul class="pagination pagination-sm mb-0">
            <li class="page-item {{ $teachers->onFirstPage() ? 'disabled' : '' }}">
              <a class="page-link" href="{{ $teachers->previousPageUrl() ?: '#' }}" aria-label="Previous">Previous</a>
            </li>

            @foreach(range(1, $teachers->lastPage()) as $page)
              <li class="page-item {{ $teachers->currentPage() == $page ? 'active' : '' }}">
                <a class="page-link" href="{{ $teachers->url($page) }}">{{ $page }}</a>
              </li>
            @endforeach

            <li class="page-item {{ $teachers->hasMorePages() ? '' : 'disabled' }}">
              <a class="page-link" href="{{ $teachers->nextPageUrl() ?: '#' }}" aria-label="Next">Next</a>
            </li>
          </ul>
        </nav>
      </div>
    </section>
  </div>
</main>

@include('Admin.include.footer')