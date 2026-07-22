@extends('layout.main')

@push('style')
<style>
    .autocomplete-box {
        position: relative;
    }
    .autocomplete-results {
        position: absolute;
        top: 100%;
        left: 0;
        right: 0;
        z-index: 1060;
        background: #fff;
        border: 1px solid rgba(0,0,0,.1);
        border-radius: 6px;
        max-height: 250px;
        overflow-y: auto;
        box-shadow: 0 4px 12px rgba(0,0,0,.1);
        display: none;
    }
    .autocomplete-results.show { display: block; }
    .autocomplete-item {
        padding: 8px 12px;
        cursor: pointer;
        border-bottom: 1px solid rgba(0,0,0,.05);
    }
    .autocomplete-item:hover { background: rgba(105,108,255,.08); }
    .autocomplete-item small { display: block; color: #8592a3; }

    .badge-status-aktif { background: #28a745; }
    .badge-status-nonaktif { background: #6c757d; }

    html.dark-style .card,
    html.blue-style .card,
    html.green-style .card,
    html.purple-style .card,
    html.red-style .card {
        color: #ffffff !important;
    }
    html.dark-style .autocomplete-results,
    html.blue-style .autocomplete-results,
    html.green-style .autocomplete-results,
    html.purple-style .autocomplete-results,
    html.red-style .autocomplete-results {
        background: #2b2f4a;
        color: #fff;
    }
</style>
@endpush

@section('content')
<x-breadcrumb :values="[__('menu.header.main_menu'), 'User Management']" />

<ul class="nav nav-pills mb-4" id="userMgmtTab" role="tablist">
    <li class="nav-item" role="presentation">
        <button class="nav-link active" id="tab-users-btn" data-bs-toggle="pill" data-bs-target="#tab-users" type="button">
            <i class="bx bx-user me-1"></i> Daftar User
        </button>
    </li>
    <li class="nav-item" role="presentation">
        <button class="nav-link" id="tab-access-btn" data-bs-toggle="pill" data-bs-target="#tab-access" type="button">
            <i class="bx bx-shield-quarter me-1"></i> Akses Template per Departemen
        </button>
    </li>
</ul>

<div class="tab-content">
    {{-- ==================== TAB 1: DAFTAR USER ==================== --}}
    <div class="tab-pane fade show active" id="tab-users" role="tabpanel">

        <div class="card mb-4">
            <div class="card-header d-flex justify-content-between align-items-center flex-wrap gap-2">
                <h5 class="mb-0"><i class="bx bx-group me-1"></i> Manajemen User</h5>
                <div class="d-flex gap-2">
                    <button type="button" class="btn btn-outline-success btn-sm" data-bs-toggle="modal" data-bs-target="#importModal">
                        <i class="bx bx-upload"></i> Import Excel
                    </button>
                    <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#addUserModal">
                        <i class="bx bx-plus"></i> Tambah User
                    </button>
                </div>
            </div>

            <div class="card-body">
                {{-- Search & Filter --}}
                <form method="GET" action="{{ route('user.index') }}" class="row g-2 mb-3">
<div class="col-md-4">
    <input type="text" name="search" id="tableSearchInput" value="{{ $search }}" class="form-control"
           placeholder="Cari nama, email, NIK, atau HP...">
</div>
                    <div class="col-md-3">
                        <select name="departemen" class="form-select">
                            <option value="">Semua Departemen</option>
                            @foreach($departemenList as $dep)
                                <option value="{{ $dep }}" {{ $departemenFilter == $dep ? 'selected' : '' }}>{{ $dep }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3">
                        <select name="role_filter" class="form-select">
                            <option value="">Semua Role</option>
                            <option value="staff" {{ $roleFilter == 'staff' ? 'selected' : '' }}>Staff</option>
                            <option value="staff_pengawas" {{ $roleFilter == 'staff_pengawas' ? 'selected' : '' }}>Staff Pengawas</option>
                            <option value="admin" {{ $roleFilter == 'admin' ? 'selected' : '' }}>Admin</option>
                        </select>
                    </div>
              <div class="col-md-2">
    <button type="submit" class="btn btn-outline-primary w-100">
        <i class="bx bx-search"></i> Cari
    </button>
</div>
<div class="col-md-2">
    <select name="per_page" class="form-select" onchange="this.form.submit()">
        @foreach([5, 10, 25, 50] as $size)
            <option value="{{ $size }}" {{ request('per_page', $data->perPage()) == $size ? 'selected' : '' }}>
                Tampil {{ $size }}
            </option>
        @endforeach
    </select>
</div>
</form>

                <div class="table-responsive">
                    <table class="table table-bordered align-middle">
@php
    $sortColumns = [
        'name' => 'Nama',
        'nik' => 'NIK',
        'jabatan' => 'Jabatan',
        'departemen' => 'Departemen',
        'email' => 'Email',
        'role' => 'Role',
        'is_active' => 'Status',
    ];
    $currentSortBy = request('sort_by', 'name');
    $currentSortDir = request('sort_dir', 'asc');
@endphp
<thead>
    <tr>
        @foreach($sortColumns as $col => $label)
            @php
                $nextDir = ($currentSortBy === $col && $currentSortDir === 'asc') ? 'desc' : 'asc';
            @endphp
            <th>
                <a href="{{ route('user.index', array_merge(request()->except(['sort_by', 'sort_dir', 'page']), ['sort_by' => $col, 'sort_dir' => $nextDir])) }}"
                   class="text-decoration-none text-reset">
                    {{ $label }}
                    @if($currentSortBy === $col)
                        <i class="bx {{ $currentSortDir === 'asc' ? 'bx-chevron-up' : 'bx-chevron-down' }}"></i>
                    @else
                        <i class="bx bx-sort text-muted" style="opacity:.3"></i>
                    @endif
                </a>
            </th>
        @endforeach
        <th width="140">Aksi</th>
    </tr>
</thead>
                        <tbody>
                            @forelse($data as $user)
                                <tr>
                                    <td>{{ $user->name }}</td>
                                    <td>{{ $user->nik ?? '-' }}</td>
                                    <td>{{ $user->jabatan ?? '-' }}</td>
                                    <td>{{ $user->departemen ?? '-' }}</td>
                                    <td>{{ $user->email }}</td>
                                    <td><span class="badge bg-label-info">{{ $user->role }}</span></td>
                                    <td>
                                        <span class="badge {{ $user->is_active ? 'badge-status-aktif' : 'badge-status-nonaktif' }}">
                                            {{ $user->is_active ? 'Aktif' : 'Tidak Aktif' }}
                                        </span>
                                    </td>
                                    <td>
                                        <button type="button" class="btn btn-sm btn-warning"
                                            data-bs-toggle="modal" data-bs-target="#editUserModal"
                                            data-id="{{ $user->id }}"
                                            data-nik="{{ $user->nik }}"
                                            data-name="{{ $user->name }}"
                                            data-nama_panggilan="{{ $user->nama_panggilan }}"
                                            data-jabatan="{{ $user->jabatan }}"
                                            data-departemen="{{ $user->departemen }}"
                                            data-email="{{ $user->email }}"
                                            data-phone="{{ $user->phone }}"
                                            data-role="{{ $user->role }}"
                                            data-is_active="{{ $user->is_active ? 1 : 0 }}"
                                            data-update-url="{{ route('user.update', $user->id) }}">
                                            <i class="bx bx-edit"></i>
                                        </button>

                                        <form action="{{ route('user.destroy', $user->id) }}" method="POST" class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="button" class="btn btn-sm btn-danger btn-delete">
                                                <i class="bx bx-trash"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="text-center text-muted py-4">Belum ada data user.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                {{ $data->links() }}
            </div>
        </div>
    </div>

    {{-- ==================== TAB 2: AKSES TEMPLATE PER DEPARTEMEN ==================== --}}
    <div class="tab-pane fade" id="tab-access" role="tabpanel">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="bx bx-shield-quarter me-1"></i> Akses Template Surat per Departemen</h5>
                <p class="text-muted mb-0 small">Centang template yang boleh dibuat oleh masing-masing departemen. Admin selalu bisa akses semua template.</p>
            </div>
            <div class="card-body">
                @forelse($departemenList as $dep)
  <form action="{{ route('user.template-access.update') }}" method="POST" class="border rounded p-3 mb-3">
    @csrf
    @method('PUT')
    <input type="hidden" name="departemen" value="{{ $dep }}">
                        <h6 class="mb-3">{{ $dep }}</h6>
                        <div class="row">
                            @foreach($templateKeys as $key => $label)
                                <div class="col-md-4 col-lg-3 mb-2">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="template_keys[]"
                                               value="{{ $key }}" id="chk-{{ $dep }}-{{ $key }}"
                                               {{ in_array($key, $accessMatrix[$dep] ?? []) ? 'checked' : '' }}>
                                        <label class="form-check-label" for="chk-{{ $dep }}-{{ $key }}">
                                            {{ $label }}
                                        </label>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                        <button type="submit" class="btn btn-sm btn-primary mt-2">
                            <i class="bx bx-save"></i> Simpan Akses {{ $dep }}
                        </button>
                    </form>
                @empty
                    <p class="text-muted">Belum ada data departemen. Import data karyawan dulu lewat tab "Daftar User".</p>
                @endforelse
            </div>
        </div>
    </div>
</div>

{{-- ==================== MODAL: TAMBAH USER ==================== --}}
<div class="modal fade" id="addUserModal" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <form action="{{ route('user.store') }}" method="POST">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title"><i class="bx bx-plus-circle me-1"></i> Tambah User</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">

                    <div class="mb-3 autocomplete-box">
                        <label class="form-label">Cari Nama Karyawan (opsional, ketik untuk auto-fill)</label>
                        <input type="text" id="searchKaryawanInput" class="form-control"
                               placeholder="Ketik minimal 2 huruf nama karyawan...">
                        <div id="autocompleteResults" class="autocomplete-results"></div>
                    </div>

                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label class="form-label">NIK</label>
                            <input type="text" name="nik" id="add_nik" class="form-control">
                        </div>
                        <div class="col-md-8 mb-3">
                            <label class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
                            <input type="text" name="name" id="add_name" class="form-control" required>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Nama Panggilan</label>
                            <input type="text" name="nama_panggilan" id="add_nama_panggilan" class="form-control">
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Jabatan</label>
                            <input type="text" name="jabatan" id="add_jabatan" class="form-control">
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Departemen</label>
                            <input type="text" name="departemen" id="add_departemen" class="form-control" list="departemenDatalist">
                            <datalist id="departemenDatalist">
                                @foreach($departemenList as $dep)
                                    <option value="{{ $dep }}">
                                @endforeach
                            </datalist>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Email <span class="text-danger">*</span></label>
                            <input type="email" name="email" id="add_email" class="form-control" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">No. HP</label>
                            <input type="text" name="phone" id="add_phone" class="form-control">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Role Sistem <span class="text-danger">*</span></label>
                            <select name="role" class="form-select" required>
                                <option value="staff">Staff</option>
                                <option value="staff_pengawas">Staff Pengawas</option>
                                <option value="admin">Admin</option>
                            </select>
                        </div>
                    </div>

                    <div class="alert alert-info small mb-0">
                        <i class="bx bx-info-circle"></i> Password default akan otomatis dipakai (lihat menu Settings). User bisa ganti password sendiri lewat halaman profil.
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary"><i class="bx bx-save"></i> Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- ==================== MODAL: EDIT USER ==================== --}}
<div class="modal fade" id="editUserModal" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <form id="editUserForm" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-header">
                    <h5 class="modal-title"><i class="bx bx-edit me-1"></i> Edit User</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label class="form-label">NIK</label>
                            <input type="text" name="nik" id="edit_nik" class="form-control">
                        </div>
                        <div class="col-md-8 mb-3">
                            <label class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
                            <input type="text" name="name" id="edit_name" class="form-control" required>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Nama Panggilan</label>
                            <input type="text" name="nama_panggilan" id="edit_nama_panggilan" class="form-control">
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Jabatan</label>
                            <input type="text" name="jabatan" id="edit_jabatan" class="form-control">
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Departemen</label>
                            <input type="text" name="departemen" id="edit_departemen" class="form-control" list="departemenDatalist">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Email <span class="text-danger">*</span></label>
                            <input type="email" name="email" id="edit_email" class="form-control" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">No. HP</label>
                            <input type="text" name="phone" id="edit_phone" class="form-control">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Role Sistem <span class="text-danger">*</span></label>
                            <select name="role" id="edit_role" class="form-select" required>
                                <option value="staff">Staff</option>
                                <option value="staff_pengawas">Staff Pengawas</option>
                                <option value="admin">Admin</option>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3 d-flex align-items-end">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="is_active" id="edit_is_active" value="1">
                                <label class="form-check-label" for="edit_is_active">Akun Aktif</label>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="reset_password" id="edit_reset_password" value="1">
                                <label class="form-check-label" for="edit_reset_password">
                                    Reset password ke password default
                                </label>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary"><i class="bx bx-save"></i> Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- ==================== MODAL: IMPORT EXCEL ==================== --}}
<div class="modal fade" id="importModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <form action="{{ route('user.import-excel') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title"><i class="bx bx-upload me-1"></i> Import Data Karyawan</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">File Excel (.xlsx)</label>
                        <input type="file" name="file_excel" class="form-control" accept=".xlsx,.xls" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Nama Sheet</label>
                        <input type="text" name="sheet_name" class="form-control" value="Daftar Karyawan">
                        <small class="text-muted">Sesuaikan dengan nama tab sheet di file excel kamu.</small>
                    </div>
                    <div class="alert alert-warning small mb-0">
                        <i class="bx bx-error-circle"></i> Baris dengan email kosong/tidak valid otomatis dilewati. Email yang sudah terdaftar tidak akan dibuat ulang.
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-success"><i class="bx bx-upload"></i> Proses Import</button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {

    // ============ AUTOCOMPLETE CARI NAMA KARYAWAN ============
    const searchInput = document.getElementById('searchKaryawanInput');
    const resultsBox = document.getElementById('autocompleteResults');
    let debounceTimer = null;

    searchInput.addEventListener('input', function () {
        const q = this.value.trim();
        clearTimeout(debounceTimer);

        if (q.length < 2) {
            resultsBox.classList.remove('show');
            resultsBox.innerHTML = '';
            return;
        }

        debounceTimer = setTimeout(() => {
            fetch(`{{ route('user.search-karyawan') }}?q=${encodeURIComponent(q)}`)
                .then(res => res.json())
                .then(data => {
                    if (!data.length) {
                        resultsBox.innerHTML = '<div class="autocomplete-item text-muted">Tidak ditemukan</div>';
                        resultsBox.classList.add('show');
                        return;
                    }

                    resultsBox.innerHTML = data.map(k => `
                        <div class="autocomplete-item" data-karyawan='${JSON.stringify(k)}'>
                            ${k.nama_lengkap}
                            <small>${k.jabatan ?? '-'} &middot; ${k.departemen ?? '-'} &middot; ${k.email}</small>
                        </div>
                    `).join('');
                    resultsBox.classList.add('show');
                });
        }, 300);
    });

    resultsBox.addEventListener('click', function (e) {
        const item = e.target.closest('.autocomplete-item');
        if (!item || !item.dataset.karyawan) return;

        const k = JSON.parse(item.dataset.karyawan);

        document.getElementById('add_nik').value = k.nik ?? '';
        document.getElementById('add_name').value = k.nama_lengkap ?? '';
        document.getElementById('add_nama_panggilan').value = k.nama_panggilan ?? '';
        document.getElementById('add_jabatan').value = k.jabatan ?? '';
        document.getElementById('add_departemen').value = k.departemen ?? '';
        document.getElementById('add_email').value = k.email ?? '';

        searchInput.value = k.nama_lengkap;
        resultsBox.classList.remove('show');

        if (k.user_id) {
            Toast.fire({ icon: 'info', title: 'Karyawan ini sudah punya akun user.' });
        }
    });

    document.addEventListener('click', function (e) {
        if (!e.target.closest('.autocomplete-box')) {
            resultsBox.classList.remove('show');
        }
    });

    // ============ ISI MODAL EDIT DARI DATA ATTRIBUTE ============
    const editUserModal = document.getElementById('editUserModal');
    editUserModal.addEventListener('show.bs.modal', function (event) {
        const btn = event.relatedTarget;

        document.getElementById('edit_nik').value = btn.dataset.nik ?? '';
        document.getElementById('edit_name').value = btn.dataset.name ?? '';
        document.getElementById('edit_nama_panggilan').value = btn.dataset.nama_panggilan ?? '';
        document.getElementById('edit_jabatan').value = btn.dataset.jabatan ?? '';
        document.getElementById('edit_departemen').value = btn.dataset.departemen ?? '';
        document.getElementById('edit_email').value = btn.dataset.email ?? '';
        document.getElementById('edit_phone').value = btn.dataset.phone ?? '';
        document.getElementById('edit_role').value = btn.dataset.role ?? 'staff';
        document.getElementById('edit_is_active').checked = btn.dataset.is_active === '1';
        document.getElementById('edit_reset_password').checked = false;

        document.getElementById('editUserForm').action = btn.dataset.updateUrl;
    });

    // ============ AUTO-SUBMIT SEARCH TABEL USER (tanpa perlu Enter/klik) ============
const tableSearchInput = document.getElementById('tableSearchInput');
if (tableSearchInput) {
    let tableSearchTimer = null;
    tableSearchInput.addEventListener('input', function () {
        clearTimeout(tableSearchTimer);
        tableSearchTimer = setTimeout(() => {
            this.closest('form').submit();
        }, 600);
    });
}

// ============ INGAT TAB TERAKHIR (biar balik ke tab yang sama setelah simpan) ============
const tabButtons = document.querySelectorAll('#userMgmtTab button[data-bs-toggle="pill"]');

tabButtons.forEach(btn => {
    btn.addEventListener('shown.bs.tab', function () {
        localStorage.setItem('userMgmtActiveTab', this.getAttribute('data-bs-target'));
    });
});

const savedTab = localStorage.getItem('userMgmtActiveTab');
if (savedTab) {
    const btnToActivate = document.querySelector(`#userMgmtTab button[data-bs-target="${savedTab}"]`);
    if (btnToActivate) {
        const tab = new bootstrap.Tab(btnToActivate);
        tab.show();
    }
}
});
</script>
@endpush