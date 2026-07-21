@extends('layout.main')

@section('content')
<x-breadcrumb :values="[__('menu.transaction.menu'), 'Surat Pribadi', 'Perjanjian Kerja Sama']" />

<div class="card mb-4">
    <form action="{{ route('transaction.personal.perjanjian.store') }}" method="POST" id="letterForm">
        @csrf
        <input type="hidden" name="template_type" value="perjanjian_kerjasama">

        <div class="card-header">
            <h5>Buat Surat Perjanjian Kerja Sama</h5>
        </div>

        <div class="card-body row">
            {{-- Informasi Dasar --}}
            <div class="col-12 mb-4">
                <h6 class="border-bottom pb-2">Informasi Dasar</h6>
            </div>

            <!-- Pilih Kop -->
            <div class="col-md-6 mb-3">
                <label for="kop_type" class="form-label">Pilih Kop Surat <span class="text-danger">*</span></label>
                <select class="form-select" id="kop_type" name="kop_type" required>
                    <option value="klinik">Klinik</option>
                    <option value="lab">Laboratorium</option>
                    <option value="pt">PT</option>
                </select>
            </div>

            <div class="col-md-6 mb-3">
                <x-input-form name="nomor" label="Nomor SPK" placeholder="SPK/001/01/2025" required="true" />
            </div>

            <div class="col-md-6 mb-3">
                <x-input-form name="letter_date" type="date" label="Tanggal Surat" required="true" />
            </div>

            <div class="col-md-6 mb-3">
                <x-input-form name="tempat" label="Tempat Penandatanganan" placeholder="Surabaya" required="true" />
            </div>

            {{-- Informasi Pihak --}}
            <div class="col-12 mb-4 mt-3">
                <h6 class="border-bottom pb-2">Informasi Para Pihak</h6>
            </div>

            <div class="col-md-6">
                <h6 class="text-primary">Pihak I</h6>
                <x-input-form name="pihak1" label="Nama Pihak I" required="true" />
                <x-input-form name="institusi1" label="Nama Institusi" required="true" />
                <x-input-form name="jabatan1" label="Jabatan" required="true" />
                <x-input-form name="nama1" label="Nama Lengkap" required="true" />

                {{-- Tanda Tangan Pihak I --}}
                <div class="mb-3">
                    <label class="form-label">Tanda Tangan Pihak I</label>
                    <div class="signature-pad-wrapper border rounded p-2">
                        <canvas id="pad_pihak1" class="signature-pad-canvas" style="width:100%; height:150px; touch-action:none; background:#fff;"></canvas>
                    </div>
                    <div class="mt-2">
                        <button type="button" class="btn btn-sm btn-outline-secondary btn-clear-sign" data-target="pad_pihak1">
                            <i class="bi bi-eraser"></i> Hapus Tanda Tangan
                        </button>
                    </div>
                    <input type="hidden" name="ttd_pihak1" id="ttd_pihak1_input">
                </div>
            </div>

            <div class="col-md-6">
                <h6 class="text-primary">Pihak II</h6>
                <x-input-form name="pihak2" label="Nama Pihak II" required="true" />
                <x-input-form name="institusi2" label="Nama Institusi" required="true" />
                <x-input-form name="jabatan2" label="Jabatan" required="true" />
                <x-input-form name="nama2" label="Nama Lengkap" required="true" />

                {{-- Tanda Tangan Pihak II --}}
                <div class="mb-3">
                    <label class="form-label">Tanda Tangan Pihak II</label>
                    <div class="signature-pad-wrapper border rounded p-2">
                        <canvas id="pad_pihak2" class="signature-pad-canvas" style="width:100%; height:150px; touch-action:none; background:#fff;"></canvas>
                    </div>
                    <div class="mt-2">
                        <button type="button" class="btn btn-sm btn-outline-secondary btn-clear-sign" data-target="pad_pihak2">
                            <i class="bi bi-eraser"></i> Hapus Tanda Tangan
                        </button>
                    </div>
                    <input type="hidden" name="ttd_pihak2" id="ttd_pihak2_input">
                </div>
            </div>

            {{-- Tentang Kerja Sama --}}
            <div class="col-12 mb-3 mt-3">
                <h6 class="border-bottom pb-2">Objek Kerja Sama</h6>
                <x-input-form name="tentang" label="Tentang Kerja Sama" placeholder="Bidang kerja sama yang akan dilakukan" required="true" />
            </div>

            {{-- Pasal Dinamis --}}
            <div class="col-12 mb-3 mt-3">
                <div class="d-flex justify-content-between align-items-center border-bottom pb-2">
                    <h6 class="mb-0">Isi Perjanjian (Pasal)</h6>
                    <button type="button" id="add-pasal" class="btn btn-sm btn-success">
                        <i class="bi bi-plus-circle"></i> Tambah Pasal
                    </button>
                </div>
            </div>

            <div class="col-12">
                <div id="pasal-wrapper">
                    @php $oldPasal = old('pasal', [['title' => '', 'content' => '']]); @endphp
                    @foreach ($oldPasal as $i => $p)
                    <div class="pasal-item mb-3" data-index="{{ $i }}">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <label class="form-label fw-bold mb-0">Pasal {{ $i + 1 }}</label>
                            @if($i > 0)
                            <button type="button" class="btn btn-sm btn-danger remove-pasal">
                                <i class="bi bi-trash"></i> Hapus
                            </button>
                            @endif
                        </div>
                        <input type="text" name="pasal[{{ $i }}][title]" class="form-control mb-2"
                               placeholder="Judul Pasal (opsional)" value="{{ $p['title'] }}">
                        <textarea name="pasal[{{ $i }}][content]" rows="4" class="form-control"
                                  placeholder="Isi pasal {{ $i + 1 }}..." required>{{ $p['content'] }}</textarea>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>

        <div class="card-footer">
            <button type="submit" class="btn btn-primary">
                <i class="bi bi-save"></i> Simpan Surat
            </button>
            <a href="{{ route('transaction.personal.templates') }}" class="btn btn-secondary">
                <i class="bi bi-arrow-left"></i> Kembali
            </a>
        </div>
    </form>
</div>

@endsection

@push('styles')
<style>
.border-bottom {
    border-bottom: 2px solid #dee2e6 !important;
}
.text-primary {
    color: #0d6efd !important;
}
.pasal-item {
    background-color: #f8f9fa;
    padding: 15px;
    border-radius: 8px;
    border: 1px solid #dee2e6;
}
.signature-pad-canvas {
    cursor: crosshair;
}
</style>
@endpush

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/signature_pad@4.1.7/dist/signature_pad.umd.min.js"></script>
<script>
document.addEventListener("DOMContentLoaded", function () {
    const wrapper = document.getElementById("pasal-wrapper");
    const addBtn = document.getElementById("add-pasal");

    // Fungsi untuk mendapatkan index tertinggi
    function getMaxIndex() {
        const items = wrapper.querySelectorAll('.pasal-item');
        let maxIndex = -1;
        items.forEach(item => {
            const idx = parseInt(item.getAttribute('data-index'));
            if (idx > maxIndex) maxIndex = idx;
        });
        return maxIndex;
    }

    // Fungsi untuk reindex semua pasal
    function reindexPasal() {
        const items = wrapper.querySelectorAll('.pasal-item');
        items.forEach((item, idx) => {
            item.setAttribute('data-index', idx);
            item.querySelector('label').textContent = `Pasal ${idx + 1}`;

            const titleInput = item.querySelector('input[name*="[title]"]');
            const contentTextarea = item.querySelector('textarea[name*="[content]"]');

            titleInput.name = `pasal[${idx}][title]`;
            contentTextarea.name = `pasal[${idx}][content]`;
            contentTextarea.placeholder = `Isi pasal ${idx + 1}...`;

            // Show/hide remove button
            const removeBtn = item.querySelector('.remove-pasal');
            if (idx === 0 && removeBtn) {
                removeBtn.remove();
            } else if (idx > 0 && !removeBtn) {
                const btnDiv = item.querySelector('.d-flex');
                const newBtn = document.createElement('button');
                newBtn.type = 'button';
                newBtn.className = 'btn btn-sm btn-danger remove-pasal';
                newBtn.innerHTML = '<i class="bi bi-trash"></i> Hapus';
                btnDiv.appendChild(newBtn);
            }
        });
    }

    // Tambah pasal baru
    addBtn.addEventListener("click", function () {
        const newIndex = getMaxIndex() + 1;
        const div = document.createElement("div");
        div.classList.add("pasal-item", "mb-3");
        div.setAttribute('data-index', newIndex);
        div.innerHTML = `
            <div class="d-flex justify-content-between align-items-center mb-2">
                <label class="form-label fw-bold mb-0">Pasal ${newIndex + 1}</label>
                <button type="button" class="btn btn-sm btn-danger remove-pasal">
                    <i class="bi bi-trash"></i> Hapus
                </button>
            </div>
            <input type="text" name="pasal[${newIndex}][title]" class="form-control mb-2" placeholder="Judul Pasal (opsional)">
            <textarea name="pasal[${newIndex}][content]" rows="4" class="form-control" placeholder="Isi pasal ${newIndex + 1}..." required></textarea>
        `;
        wrapper.appendChild(div);
    });

    // Hapus pasal
    wrapper.addEventListener('click', function(e) {
        if (e.target.classList.contains('remove-pasal') || e.target.closest('.remove-pasal')) {
            const items = wrapper.querySelectorAll('.pasal-item');
            if (items.length > 1) {
                const pasalItem = e.target.closest('.pasal-item');
                pasalItem.remove();
                reindexPasal();
            } else {
                alert('Minimal harus ada 1 pasal!');
            }
        }
    });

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

    ['pad_pihak1', 'pad_pihak2'].forEach(function (id) {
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

    document.getElementById('letterForm').addEventListener('submit', function () {
        document.getElementById('ttd_pihak1_input').value =
            signaturePads['pad_pihak1'].isEmpty() ? '' : signaturePads['pad_pihak1'].toDataURL('image/png');

        document.getElementById('ttd_pihak2_input').value =
            signaturePads['pad_pihak2'].isEmpty() ? '' : signaturePads['pad_pihak2'].toDataURL('image/png');
    });
});
</script>
@endpush