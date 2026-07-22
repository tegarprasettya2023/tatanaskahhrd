@extends('layout.main')

@section('content')
<x-breadcrumb :values="[__('menu.transaction.menu'), 'Surat Pribadi', 'Buat Berita Acara']" />

@if ($errors->any())
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <strong>Terjadi Kesalahan!</strong>
        <ul class="mb-0">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

<div class="card mb-4">
    <form action="{{ route('transaction.personal.beritaacara.store') }}" method="POST" id="form-berita-acara">
        @csrf

        <div class="card-header">
            <h5>Buat Berita Acara</h5>
        </div>

        <div class="card-body row">
            {{-- Informasi Dasar --}}
            <div class="col-12 mb-4">
                <h6 class="border-bottom pb-2">Informasi Dasar</h6>
            </div>

            <div class="col-md-6 mb-3">
                <label for="kop_type" class="form-label">Pilih Kop Surat <span class="text-danger">*</span></label>
                <select class="form-select @error('kop_type') is-invalid @enderror" id="kop_type" name="kop_type" required>
                    <option value="">-- Pilih Kop --</option>
                    <option value="klinik" {{ old('kop_type') == 'klinik' ? 'selected' : '' }}>Klinik</option>
                    <option value="lab" {{ old('kop_type') == 'lab' ? 'selected' : '' }}>Laboratorium</option>
                    <option value="pt" {{ old('kop_type') == 'pt' ? 'selected' : '' }}>PT</option>
                </select>
                @error('kop_type')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-6 mb-3">
                <label for="nomor" class="form-label">Nomor <span class="text-danger">*</span></label>
                <input type="text" class="form-control @error('nomor') is-invalid @enderror" 
                       id="nomor" name="nomor" placeholder="…/…. /…../….." 
                       value="{{ old('nomor') }}" required>
                @error('nomor')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-12 mb-3">
                <label for="tanggal_acara" class="form-label">Tanggal Acara <span class="text-danger">*</span></label>
                <input type="date" class="form-control @error('tanggal_acara') is-invalid @enderror" 
                       id="tanggal_acara" name="tanggal_acara" 
                       value="{{ old('tanggal_acara', date('Y-m-d')) }}" required>
                <small class="text-muted">Untuk: Pada hari ini, ..…. tanggal …., bulan …., tahun ….</small>
                @error('tanggal_acara')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            {{-- Pihak Pertama --}}
            <div class="col-12 mb-4 mt-3">
                <h6 class="border-bottom pb-2">Pihak Pertama</h6>
            </div>

            <div class="col-md-4 mb-3 position-relative">
                <label for="nama_pihak_pertama" class="form-label">Nama Pihak Pertama <span class="text-danger">*</span></label>
                <input type="text" class="form-control @error('nama_pihak_pertama') is-invalid @enderror" 
                       id="nama_pihak_pertama" name="nama_pihak_pertama" autocomplete="off"
                       placeholder="Ketik nama untuk mencari akun user..." 
                       value="{{ old('nama_pihak_pertama') }}" required>
                <input type="hidden" name="pihak_pertama_user_id" id="pihak_pertama_user_id" value="{{ old('pihak_pertama_user_id') }}">
                <div id="hasil_pihak_pertama" class="list-group position-absolute w-100" style="z-index:1050; max-height:200px; overflow-y:auto;"></div>
                @error('nama_pihak_pertama')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-4 mb-3">
                <label for="nip_pihak_pertama" class="form-label">NIP <span class="text-danger">*</span></label>
                <input type="text" class="form-control @error('nip_pihak_pertama') is-invalid @enderror" 
                       id="nip_pihak_pertama" name="nip_pihak_pertama" 
                       placeholder="NIP" 
                       value="{{ old('nip_pihak_pertama') }}" required>
                @error('nip_pihak_pertama')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-4 mb-3">
                <label for="jabatan_pihak_pertama" class="form-label">Jabatan <span class="text-danger">*</span></label>
                <input type="text" class="form-control @error('jabatan_pihak_pertama') is-invalid @enderror" 
                       id="jabatan_pihak_pertama" name="jabatan_pihak_pertama" 
                       placeholder="Jabatan" 
                       value="{{ old('jabatan_pihak_pertama') }}" required>
                @error('jabatan_pihak_pertama')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            {{-- Tanda Tangan Pihak Pertama --}}
            <div class="col-12 mb-3">
                <label class="form-label">Tanda Tangan Pihak Pertama</label>
                <div class="form-check mb-2">
                    <input class="form-check-input" type="checkbox" id="pakai_ttd_tersimpan_pertama">
                    <label class="form-check-label" for="pakai_ttd_tersimpan_pertama">
                        Gunakan tanda tangan tersimpan (jika pernah membuat surat sebelumnya)
                    </label>
                </div>
                <div class="signature-pad-wrapper border rounded p-2" style="max-width: 400px;">
                    <canvas id="pad_pihak_pertama" class="signature-pad-canvas" style="width:100%; height:150px; touch-action:none; background:#fff;"></canvas>
                </div>
                <div class="mt-2">
                    <button type="button" class="btn btn-sm btn-outline-secondary btn-clear-sign" data-target="pad_pihak_pertama">
                        <i class="bi bi-eraser"></i> Hapus Tanda Tangan
                    </button>
                </div>
                <input type="hidden" name="ttd_pihak_pertama" id="ttd_pihak_pertama_input">
            </div>

            {{-- Pihak Kedua --}}
            <div class="col-12 mb-4 mt-3">
                <h6 class="border-bottom pb-2">Pihak Kedua</h6>
            </div>

            <div class="col-md-12 mb-3 position-relative">
                <label for="pihak_kedua" class="form-label">Nama Pihak Kedua <span class="text-danger">*</span></label>
                <input type="text" class="form-control @error('pihak_kedua') is-invalid @enderror" 
                       id="pihak_kedua" name="pihak_kedua" autocomplete="off"
                       placeholder="Ketik nama untuk mencari akun user..." 
                       value="{{ old('pihak_kedua') }}" required>
                <input type="hidden" name="pihak_kedua_user_id" id="pihak_kedua_user_id" value="{{ old('pihak_kedua_user_id') }}">
                <div id="hasil_pihak_kedua" class="list-group position-absolute w-100" style="z-index:1050; max-height:200px; overflow-y:auto;"></div>
                @error('pihak_kedua')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-12 mb-3">
                <label for="nik_pihak_kedua" class="form-label">NIK Pihak Kedua</label>
                <input type="text" class="form-control @error('nik_pihak_kedua') is-invalid @enderror"
                    id="nik_pihak_kedua" name="nik_pihak_kedua"
                    placeholder="NIK Kepegawaian"
                    value="{{ old('nik_pihak_kedua') }}">
                @error('nik_pihak_kedua')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            {{-- Tanda Tangan Pihak Kedua --}}
            <div class="col-12 mb-3">
                <label class="form-label">Tanda Tangan Pihak Kedua</label>
                <div class="form-check mb-2">
                    <input class="form-check-input" type="checkbox" id="pakai_ttd_tersimpan_kedua">
                    <label class="form-check-label" for="pakai_ttd_tersimpan_kedua">
                        Gunakan tanda tangan tersimpan (jika pernah membuat surat sebelumnya)
                    </label>
                </div>
                <div class="signature-pad-wrapper border rounded p-2" style="max-width: 400px;">
                    <canvas id="pad_pihak_kedua" class="signature-pad-canvas" style="width:100%; height:150px; touch-action:none; background:#fff;"></canvas>
                </div>
                <div class="mt-2">
                    <button type="button" class="btn btn-sm btn-outline-secondary btn-clear-sign" data-target="pad_pihak_kedua">
                        <i class="bi bi-eraser"></i> Hapus Tanda Tangan
                    </button>
                </div>
                <input type="hidden" name="ttd_pihak_kedua" id="ttd_pihak_kedua_input">
            </div>

            {{-- Telah Melaksanakan --}}
            <div class="col-12 mb-4 mt-3">
                <h6 class="border-bottom pb-2">Telah Melaksanakan</h6>
            </div>

            <div class="col-12 mb-3">
                <label for="telah_melaksanakan" class="form-label">Keterangan <span class="text-danger">*</span></label>
                <textarea class="form-control @error('telah_melaksanakan') is-invalid @enderror" 
                          id="telah_melaksanakan" name="telah_melaksanakan" rows="2" 
                          placeholder="Contoh: serah terima dokumen" required>{{ old('telah_melaksanakan') }}</textarea>
                @error('telah_melaksanakan')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            {{-- Kegiatan Dinamis --}}
            <div class="col-12 mb-4 mt-3">
                <div class="d-flex justify-content-between align-items-center border-bottom pb-2">
                    <h6 class="mb-0">Daftar Kegiatan</h6>
                    <button type="button" id="add-kegiatan" class="btn btn-sm btn-outline-primary">
                        <i class="bi bi-plus-circle"></i> Tambah Kegiatan
                    </button>
                </div>
            </div>

            <div class="col-12">
                <div id="kegiatan-wrapper">
                    <div class="kegiatan-item mb-2">
                        <div class="input-group">
                            <span class="input-group-text">1.</span>
                            <input type="text" name="kegiatan[]" class="form-control" 
                                   placeholder="Isi kegiatan" required>
                            <button type="button" class="btn btn-outline-danger remove-kegiatan" style="display:none;">
                                <i class="bi bi-trash"></i>
                            </button>
                        </div>
                    </div>
                    <div class="kegiatan-item mb-2">
                        <div class="input-group">
                            <span class="input-group-text">2.</span>
                            <input type="text" name="kegiatan[]" class="form-control" 
                                   placeholder="Isi kegiatan" required>
                            <button type="button" class="btn btn-outline-danger remove-kegiatan" style="display:none;">
                                <i class="bi bi-trash"></i>
                            </button>
                        </div>
                    </div>
                    <div class="kegiatan-item mb-2">
                        <div class="input-group">
                            <span class="input-group-text">3.</span>
                            <input type="text" name="kegiatan[]" class="form-control" 
                                   placeholder="dan seterusnya" required>
                            <button type="button" class="btn btn-outline-danger remove-kegiatan">
                                <i class="bi bi-trash"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Dibuat Berdasarkan --}}
            <div class="col-12 mb-4 mt-3">
                <h6 class="border-bottom pb-2">Penutup</h6>
            </div>

            <div class="col-12 mb-3">
                <label for="dibuat_berdasarkan" class="form-label">Berita acara ini dibuat dengan sesungguhnya berdasarkan <span class="text-danger">*</span></label>
                <textarea class="form-control @error('dibuat_berdasarkan') is-invalid @enderror" 
                          id="dibuat_berdasarkan" name="dibuat_berdasarkan" rows="2" 
                          placeholder="Isi keterangan..." required>{{ old('dibuat_berdasarkan') }}</textarea>
                @error('dibuat_berdasarkan')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            {{-- Tempat & Tanggal TTD --}}
            <div class="col-12 mb-4 mt-3">
                <h6 class="border-bottom pb-2">Penandatangan</h6>
            </div>

            <div class="col-md-6 mb-3">
                <label for="tempat_ttd" class="form-label">Tempat <span class="text-danger">*</span></label>
                <input type="text" class="form-control @error('tempat_ttd') is-invalid @enderror" 
                       id="tempat_ttd" name="tempat_ttd" 
                       value="{{ old('tempat_ttd', 'Surabaya') }}" required>
                @error('tempat_ttd')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-6 mb-3">
                <label for="tanggal_ttd" class="form-label">Tanggal TTD <span class="text-danger">*</span></label>
                <input type="date" class="form-control @error('tanggal_ttd') is-invalid @enderror" 
                       id="tanggal_ttd" name="tanggal_ttd" 
                       value="{{ old('tanggal_ttd', date('Y-m-d')) }}" required>
                @error('tanggal_ttd')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

{{-- Mengetahui/Mengesahkan --}}
<div class="col-12 mb-3 position-relative">
    <label for="nama_mengetahui" class="form-label">Mengetahui/Mengesahkan - Nama <span class="text-danger">*</span></label>
    <input type="text" class="form-control @error('nama_mengetahui') is-invalid @enderror" 
           id="nama_mengetahui" name="nama_mengetahui" autocomplete="off"
           placeholder="Ketik nama untuk mencari akun user..." 
           value="{{ old('nama_mengetahui') }}" required>
    <input type="hidden" name="mengetahui_user_id" id="mengetahui_user_id" value="{{ old('mengetahui_user_id') }}">
    <div id="hasil_mengetahui" class="list-group position-absolute w-100" style="z-index:1050; max-height:200px; overflow-y:auto;"></div>
    @error('nama_mengetahui')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

            <div class="col-md-6 mb-3">
                <label for="jabatan_mengetahui" class="form-label">Jabatan <span class="text-danger">*</span></label>
                <input type="text" class="form-control @error('jabatan_mengetahui') is-invalid @enderror" 
                       id="jabatan_mengetahui" name="jabatan_mengetahui" 
                       placeholder="Nama Jabatan" 
                       value="{{ old('jabatan_mengetahui') }}" required>
                @error('jabatan_mengetahui')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-6 mb-3">
                <label for="nik_mengetahui" class="form-label">NIK</label>
                <input type="text" class="form-control @error('nik_mengetahui') is-invalid @enderror" 
                       id="nik_mengetahui" name="nik_mengetahui" 
                       placeholder="NIK Kepegawaian" 
                       value="{{ old('nik_mengetahui') }}">
                @error('nik_mengetahui')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            {{-- Tanda Tangan Mengetahui/Mengesahkan --}}
            <div class="col-12 mb-3">
                <label class="form-label">Tanda Tangan Mengetahui/Mengesahkan</label>
                <div class="signature-pad-wrapper border rounded p-2" style="max-width: 400px;">
                    <canvas id="pad_mengetahui" class="signature-pad-canvas" style="width:100%; height:150px; touch-action:none; background:#fff;"></canvas>
                </div>
                <div class="mt-2">
                    <button type="button" class="btn btn-sm btn-outline-secondary btn-clear-sign" data-target="pad_mengetahui">
                        <i class="bi bi-eraser"></i> Hapus Tanda Tangan
                    </button>
                </div>
                <input type="hidden" name="ttd_mengetahui" id="ttd_mengetahui_input">
            </div>
        </div>

        <div class="card-footer">
            <button type="submit" class="btn btn-primary">
                <i class="bi bi-save"></i> Simpan Berita Acara
            </button>
            <a href="{{ route('transaction.personal.templates') }}" class="btn btn-secondary">
                <i class="bi bi-arrow-left"></i> Kembali
            </a>
        </div>
    </form>
</div>
@endsection

@push('style')
<style>
.border-bottom {
    border-bottom: 2px solid #dee2e6 !important;
}
.kegiatan-item {
    background-color: #f8f9fa;
    padding: 10px;
    border-radius: 5px;
}
.signature-pad-canvas {
    cursor: crosshair;
}

/* ⬇️ TAMBAHKAN DI SINI, MASIH DI DALAM TAG <style> YANG SAMA ⬇️ */
#hasil_pihak_pertama,
#hasil_pihak_kedua,
#hasil_mengetahui {
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.35);
    border-radius: 6px;
    overflow: hidden;
}

#hasil_pihak_pertama .list-group-item,
#hasil_pihak_kedua .list-group-item,
#hasil_mengetahui .list-group-item {
    background-color: #ffffff !important;
    color: #1a1a1a !important;
    border-color: #dee2e6 !important;
}

#hasil_pihak_pertama .list-group-item small,
#hasil_pihak_kedua .list-group-item small,
#hasil_mengetahui .list-group-item small {
    color: #6c757d !important;
}

#hasil_pihak_pertama .list-group-item:hover,
#hasil_pihak_pertama .list-group-item:focus,
#hasil_pihak_kedua .list-group-item:hover,
#hasil_pihak_kedua .list-group-item:focus,
#hasil_mengetahui .list-group-item:hover,
#hasil_mengetahui .list-group-item:focus {
    background-color: #696cff !important;
    color: #ffffff !important;
}

#hasil_pihak_pertama .list-group-item:hover small,
#hasil_pihak_kedua .list-group-item:hover small,
#hasil_mengetahui .list-group-item:hover small {
    color: rgba(255, 255, 255, 0.85) !important;
}
/* ⬆️ SAMPAI SINI ⬆️ */
</style>
@endpush

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/signature_pad@4.1.7/dist/signature_pad.umd.min.js"></script>
<script>
document.addEventListener("DOMContentLoaded", function () {
    const wrapper = document.getElementById("kegiatan-wrapper");
    const addBtn = document.getElementById("add-kegiatan");
    let kegiatanCount = 3;

    addBtn.addEventListener("click", function () {
        kegiatanCount++;
        const div = document.createElement("div");
        div.classList.add("kegiatan-item", "mb-2");
        div.innerHTML = `
            <div class="input-group">
                <span class="input-group-text">${kegiatanCount}.</span>
                <input type="text" name="kegiatan[]" class="form-control" 
                       placeholder="Isi kegiatan" required>
                <button type="button" class="btn btn-outline-danger remove-kegiatan">
                    <i class="bi bi-trash"></i>
                </button>
            </div>
        `;
        wrapper.appendChild(div);
        updateRemoveButtons();
    });

    wrapper.addEventListener('click', function(e) {
        if (e.target.classList.contains('remove-kegiatan') || e.target.closest('.remove-kegiatan')) {
            const items = wrapper.querySelectorAll('.kegiatan-item');
            if (items.length > 1) {
                const kegiatanItem = e.target.closest('.kegiatan-item');
                kegiatanItem.remove();
                reindexKegiatan();
                updateRemoveButtons();
            } else {
                alert('Minimal harus ada 1 kegiatan!');
            }
        }
    });

    function reindexKegiatan() {
        const items = wrapper.querySelectorAll('.kegiatan-item');
        kegiatanCount = items.length;
        items.forEach((item, idx) => {
            item.querySelector('.input-group-text').textContent = `${idx + 1}.`;
        });
    }

    function updateRemoveButtons() {
        const items = wrapper.querySelectorAll('.kegiatan-item');
        items.forEach((item, idx) => {
            const removeBtn = item.querySelector('.remove-kegiatan');
            if (items.length <= 1) {
                removeBtn.style.display = 'none';
            } else {
                removeBtn.style.display = 'inline-block';
            }
        });
    }

    updateRemoveButtons();

    // ===== Signature Pad Setup =====
    const signaturePads = {};

    function resizeCanvas(canvas) {
        const ratio = Math.max(window.devicePixelRatio || 1, 1);
        const data = signaturePads[canvas.id] ? signaturePads[canvas.id].toData() : null;
        canvas.width = canvas.offsetWidth * ratio;
        canvas.height = canvas.offsetHeight * ratio;
        canvas.getContext("2d").scale(ratio, ratio);
        if (signaturePads[canvas.id]) {
            signaturePads[canvas.id].clear();
            if (data && data.length) {
                signaturePads[canvas.id].fromData(data);
            }
        }
    }

    function initSignaturePad(canvasId) {
        const canvas = document.getElementById(canvasId);
        const pad = new SignaturePad(canvas, {
            backgroundColor: 'rgb(255, 255, 255)',
            penColor: 'rgb(0, 0, 0)'
        });
        signaturePads[canvasId] = pad;
        resizeCanvas(canvas);
        return pad;
    }

    ['pad_pihak_pertama', 'pad_pihak_kedua', 'pad_mengetahui'].forEach(function (id) {
        initSignaturePad(id);
    });

    window.addEventListener('resize', function () {
        Object.keys(signaturePads).forEach(function (id) {
            resizeCanvas(document.getElementById(id));
        });
    });

    document.querySelectorAll('.btn-clear-sign').forEach(function (btn) {
        btn.addEventListener('click', function () {
            const target = btn.getAttribute('data-target');
            if (signaturePads[target]) {
                signaturePads[target].clear();
            }
        });
    });

    document.getElementById('form-berita-acara').addEventListener('submit', function () {
        document.getElementById('ttd_pihak_pertama_input').value =
            signaturePads['pad_pihak_pertama'].isEmpty() ? '' : signaturePads['pad_pihak_pertama'].toDataURL('image/png');

        document.getElementById('ttd_pihak_kedua_input').value =
            signaturePads['pad_pihak_kedua'].isEmpty() ? '' : signaturePads['pad_pihak_kedua'].toDataURL('image/png');

        document.getElementById('ttd_mengetahui_input').value =
            signaturePads['pad_mengetahui'].isEmpty() ? '' : signaturePads['pad_mengetahui'].toDataURL('image/png');
    });

    // ============ AUTOCOMPLETE PIHAK PERTAMA & KEDUA ============
    function setupPihakSearch(inputId, hiddenIdField, resultBoxId, onSelect) {
        const input = document.getElementById(inputId);
        const box = document.getElementById(resultBoxId);
        let timer = null;

        input.addEventListener('input', function () {
            const q = this.value.trim();
            clearTimeout(timer);
            document.getElementById(hiddenIdField).value = '';

            if (q.length < 2) {
                box.innerHTML = '';
                return;
            }

            timer = setTimeout(() => {
                fetch(`{{ route('user.users.search') }}?q=${encodeURIComponent(q)}`)
                    .then(res => res.json())
                    .then(data => {
                        if (!data.length) {
                            box.innerHTML = '<div class="list-group-item text-muted small">Tidak ditemukan</div>';
                            return;
                        }
                        box.innerHTML = data.map(u => `
                            <button type="button" class="list-group-item list-group-item-action" data-user='${JSON.stringify(u)}'>
                                ${u.name}
                                <small class="d-block text-muted">${u.jabatan ?? '-'} &middot; ${u.departemen ?? '-'}</small>
                            </button>
                        `).join('');
                    });
            }, 300);
        });

        box.addEventListener('click', function (e) {
            const btn = e.target.closest('button[data-user]');
            if (!btn) return;
            const u = JSON.parse(btn.dataset.user);
            onSelect(u);
            box.innerHTML = '';
        });

        document.addEventListener('click', function (e) {
            if (!e.target.closest('#' + inputId) && !e.target.closest('#' + resultBoxId)) {
                box.innerHTML = '';
            }
        });
    }

    setupPihakSearch('nama_pihak_pertama', 'pihak_pertama_user_id', 'hasil_pihak_pertama', function (u) {
        document.getElementById('nama_pihak_pertama').value = u.name;
        document.getElementById('pihak_pertama_user_id').value = u.id;
        document.getElementById('nip_pihak_pertama').value = u.nik ?? '';
        document.getElementById('jabatan_pihak_pertama').value = u.jabatan ?? '';
    });

    setupPihakSearch('pihak_kedua', 'pihak_kedua_user_id', 'hasil_pihak_kedua', function (u) {
        document.getElementById('pihak_kedua').value = u.name;
        document.getElementById('pihak_kedua_user_id').value = u.id;
        document.getElementById('nik_pihak_kedua').value = u.nik ?? '';
    });
setupPihakSearch('nama_mengetahui', 'mengetahui_user_id', 'hasil_mengetahui', function (u) {
        document.getElementById('nama_mengetahui').value = u.name;
        document.getElementById('mengetahui_user_id').value = u.id;
        document.getElementById('jabatan_mengetahui').value = u.jabatan ?? '';
        document.getElementById('nik_mengetahui').value = u.nik ?? '';
    });
    // ============ PAKAI TTD TERSIMPAN ============
    function setupTtdTersimpan(checkboxId, hiddenUserIdField, canvasId) {
        document.getElementById(checkboxId).addEventListener('change', function () {
            const userId = document.getElementById(hiddenUserIdField).value;
            const checkbox = this;

            if (!checkbox.checked) {
                signaturePads[canvasId].clear();
                return;
            }

            if (!userId) {
                Toast.fire({ icon: 'warning', title: 'Pilih dulu nama dari hasil pencarian di atas.' });
                checkbox.checked = false;
                return;
            }

            fetch(`{{ route('user.users.signature') }}?user_id=${userId}`)
                .then(res => res.json())
                .then(data => {
                    if (data.ttd) {
                        const canvas = document.getElementById(canvasId);
                        const img = new Image();
                        img.onload = function () {
                            const ctx = canvas.getContext('2d');
                            const ratio = Math.max(window.devicePixelRatio || 1, 1);
                            signaturePads[canvasId].clear();
                            ctx.drawImage(img, 0, 0, canvas.width / ratio, canvas.height / ratio);
                        };
                        img.src = data.ttd;
                    } else {
                        Toast.fire({ icon: 'info', title: 'Belum ada tanda tangan tersimpan untuk user ini.' });
                        checkbox.checked = false;
                    }
                });
        });
    }

    setupTtdTersimpan('pakai_ttd_tersimpan_pertama', 'pihak_pertama_user_id', 'pad_pihak_pertama');
    setupTtdTersimpan('pakai_ttd_tersimpan_kedua', 'pihak_kedua_user_id', 'pad_pihak_kedua');
});
</script>
@endpush