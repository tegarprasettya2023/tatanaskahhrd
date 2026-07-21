@extends('layout.main')

@section('content')
<x-breadcrumb :values="[__('menu.transaction.menu'), 'Surat Pribadi', 'Surat Kuasa']" />

<div class="card mb-4">
    <form action="{{ route('transaction.personal.suratkuasa.update', $data->id) }}" method="POST" id="letterForm">
        @csrf
        @method('PUT')
        <input type="hidden" name="template_type" value="suratkuasa">

        <div class="card-header">
            <h5>Edit Surat Kuasa</h5>
        </div>

        <div class="card-body row">
            {{-- Informasi Dasar --}}
            <div class="col-12 mb-4">
                <h6 class="border-bottom pb-2">Informasi Dasar</h6>
            </div>

            <!-- Pilih Kop -->
            <div class="col-md-6 mb-3">
                <label for="kop_type" class="form-label">Pilih Kop Surat</label>
                <select class="form-select" id="kop_type" name="kop_type" required>
                    <option value="klinik" {{ old('kop_type', $data->kop_type) == 'klinik' ? 'selected' : '' }}>Klinik</option>
                    <option value="lab" {{ old('kop_type', $data->kop_type) == 'lab' ? 'selected' : '' }}>Laboratorium</option>
                    <option value="pt" {{ old('kop_type', $data->kop_type) == 'pt' ? 'selected' : '' }}>PT</option>
                </select>
            </div>

            <div class="col-md-6 mb-3">
                <x-input-form name="nomor" label="Nomor Surat" 
                    placeholder="KUASA/001/I/2025"
                    :value="old('nomor', $data->nomor)" />
            </div>

            <div class="col-md-6 mb-3">
                <x-input-form name="letter_date" type="date" label="Tanggal Surat"
                    :value="old('letter_date', $data->letter_date ? $data->letter_date->format('Y-m-d') : '')" />
            </div>

            <div class="col-md-6 mb-3">
                <x-input-form name="tempat" label="Tempat Penandatanganan" placeholder="Surabaya"
                    :value="old('tempat', $data->tempat)" />
            </div>

            {{-- Pemberi Kuasa --}}
            <div class="col-12 mb-4 mt-3">
                <h6 class="border-bottom pb-2">Pemberi Kuasa</h6>
            </div>

            <div class="col-md-6 mb-3">
                <x-input-form name="nama_pemberi" label="Nama"
                    :value="old('nama_pemberi', $data->nama_pemberi)" />
            </div>
            <div class="col-md-6 mb-3">
                <x-input-form name="nip_pemberi" label="NIP"
                    :value="old('nip_pemberi', $data->nip_pemberi)" />
            </div>
            <div class="col-md-6 mb-3">
                <x-input-form name="jabatan_pemberi" label="Jabatan"
                    :value="old('jabatan_pemberi', $data->jabatan_pemberi)" />
            </div>
            <div class="col-md-6 mb-3">
                <x-input-form name="alamat_pemberi" label="Alamat"
                    :value="old('alamat_pemberi', $data->alamat_pemberi)" />
            </div>

            {{-- Tanda Tangan Pemberi Kuasa --}}
            <div class="col-12 mb-3">
                <label class="form-label">Tanda Tangan Pemberi Kuasa</label>
                <div class="signature-pad-wrapper border rounded p-2" style="max-width: 400px;">
                    <canvas id="pad_pemberi" class="signature-pad-canvas" style="width:100%; height:150px; touch-action:none; background:#fff;"></canvas>
                </div>
                <div class="mt-2">
                    <button type="button" class="btn btn-sm btn-outline-secondary btn-clear-sign" data-target="pad_pemberi">
                        <i class="bi bi-eraser"></i> Hapus Tanda Tangan
                    </button>
                </div>
                <input type="hidden" name="ttd_pemberi" id="ttd_pemberi_input" value="{{ old('ttd_pemberi', $data->ttd_pemberi) }}">
            </div>

            {{-- Penerima Kuasa --}}
            <div class="col-12 mb-4 mt-3">
                <h6 class="border-bottom pb-2">Penerima Kuasa</h6>
            </div>

            <div class="col-md-6 mb-3">
                <x-input-form name="nama_penerima" label="Nama"
                    :value="old('nama_penerima', $data->nama_penerima)" />
            </div>
            <div class="col-md-6 mb-3">
                <x-input-form name="nip_penerima" label="NIP"
                    :value="old('nip_penerima', $data->nip_penerima)" />
            </div>
            <div class="col-md-6 mb-3">
                <x-input-form name="jabatan_penerima" label="Jabatan"
                    :value="old('jabatan_penerima', $data->jabatan_penerima)" />
            </div>
            <div class="col-md-6 mb-3">
                <x-input-form name="alamat_penerima" label="Alamat"
                    :value="old('alamat_penerima', $data->alamat_penerima)" />
            </div>

            {{-- Tanda Tangan Penerima Kuasa --}}
            <div class="col-12 mb-3">
                <label class="form-label">Tanda Tangan Penerima Kuasa</label>
                <div class="signature-pad-wrapper border rounded p-2" style="max-width: 400px;">
                    <canvas id="pad_penerima" class="signature-pad-canvas" style="width:100%; height:150px; touch-action:none; background:#fff;"></canvas>
                </div>
                <div class="mt-2">
                    <button type="button" class="btn btn-sm btn-outline-secondary btn-clear-sign" data-target="pad_penerima">
                        <i class="bi bi-eraser"></i> Hapus Tanda Tangan
                    </button>
                </div>
                <input type="hidden" name="ttd_penerima" id="ttd_penerima_input" value="{{ old('ttd_penerima', $data->ttd_penerima) }}">
            </div>

            {{-- Keperluan --}}
            <div class="col-12 mb-4 mt-3">
                <h6 class="border-bottom pb-2">Keperluan Kuasa</h6>
            </div>

            <div class="col-12 mb-3">
                <label for="isi" class="form-label">Untuk</label>
                <textarea class="form-control" id="isi" name="isi" rows="3" placeholder="Tuliskan keperluan kuasa...">{{ old('isi', $data->isi) }}</textarea>
            </div>
        </div>

        <div class="card-footer">
            <button type="submit" class="btn btn-primary">
                <i class="bi bi-save"></i> Perbarui Surat
            </button>
                <a href="{{ route('transaction.personal.index') }}" class="btn btn-secondary">
                    <i class="bi bi-arrow-left"></i> Kembali
                </a>
        </div>
    </form>
</div>
@endsection

@push('style')
<style>
.signature-pad-canvas {
    cursor: crosshair;
}
</style>
@endpush

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/signature_pad@4.1.7/dist/signature_pad.umd.min.js"></script>
<script>
document.addEventListener("DOMContentLoaded", function () {
    // ===== Signature Pad Setup (dengan preload tanda tangan lama) =====
    const signaturePads = {};
    const existingSignatures = {
        pad_pemberi: document.getElementById('ttd_pemberi_input').value,
        pad_penerima: document.getElementById('ttd_penerima_input').value
    };

    function resizeCanvasAndKeepData(canvas, keepData) {
        const ratio = Math.max(window.devicePixelRatio || 1, 1);
        const prevData = keepData !== undefined ? keepData : (signaturePads[canvas.id] ? signaturePads[canvas.id].toData() : null);
        canvas.width = canvas.offsetWidth * ratio;
        canvas.height = canvas.offsetHeight * ratio;
        canvas.getContext("2d").scale(ratio, ratio);
        if (signaturePads[canvas.id]) {
            signaturePads[canvas.id].clear();
            if (prevData && prevData.length) {
                signaturePads[canvas.id].fromData(prevData);
            }
        }
    }

    function loadImageToCanvas(canvasId, dataUrl) {
        const canvas = document.getElementById(canvasId);
        const ctx = canvas.getContext('2d');
        const img = new Image();
        img.onload = function () {
            const ratio = Math.max(window.devicePixelRatio || 1, 1);
            ctx.drawImage(img, 0, 0, canvas.width / ratio, canvas.height / ratio);
        };
        img.src = dataUrl;
    }

    function initSignaturePad(canvasId) {
        const canvas = document.getElementById(canvasId);
        const pad = new SignaturePad(canvas, {
            backgroundColor: 'rgb(255, 255, 255)',
            penColor: 'rgb(0, 0, 0)'
        });
        signaturePads[canvasId] = pad;
        resizeCanvasAndKeepData(canvas, []);

        if (existingSignatures[canvasId]) {
            loadImageToCanvas(canvasId, existingSignatures[canvasId]);
        }
        return pad;
    }

    ['pad_pemberi', 'pad_penerima'].forEach(function (id) {
        initSignaturePad(id);
    });

    window.addEventListener('resize', function () {
        Object.keys(signaturePads).forEach(function (id) {
            resizeCanvasAndKeepData(document.getElementById(id));
        });
    });

    document.querySelectorAll('.btn-clear-sign').forEach(function (btn) {
        btn.addEventListener('click', function () {
            const target = btn.getAttribute('data-target');
            if (signaturePads[target]) {
                signaturePads[target].clear();
                existingSignatures[target] = '';
            }
        });
    });

    document.getElementById('letterForm').addEventListener('submit', function () {
        function resolveSignature(padId, inputId) {
            const pad = signaturePads[padId];
            const input = document.getElementById(inputId);
            if (!pad.isEmpty()) {
                input.value = pad.toDataURL('image/png');
            } else if (existingSignatures[padId]) {
                input.value = existingSignatures[padId];
            } else {
                input.value = '';
            }
        }

        resolveSignature('pad_pemberi', 'ttd_pemberi_input');
        resolveSignature('pad_penerima', 'ttd_penerima_input');
    });
});
</script>
@endpush