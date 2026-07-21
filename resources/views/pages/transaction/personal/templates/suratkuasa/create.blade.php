@extends('layout.main')

@section('content')
<x-breadcrumb :values="[__('menu.transaction.menu'), 'Surat Pribadi', 'Surat Kuasa']" />

<div class="card mb-4">
    <form action="{{ route('transaction.personal.suratkuasa.store') }}" method="POST" id="letterForm">
        @csrf
        <input type="hidden" name="template_type" value="suratkuasa">

        <div class="card-header">
            <h5>Buat Surat Kuasa</h5>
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
                    <option value="klinik">Klinik</option>
                    <option value="lab">Laboratorium</option>
                    <option value="pt">PT</option>
                </select>
            </div>

            <div class="col-md-6 mb-3">
                <x-input-form name="nomor" label="Nomor Surat" placeholder="KUASA/001/I/2025" />
            </div>

            <div class="col-md-6 mb-3">
                <x-input-form name="letter_date" type="date" label="Tanggal Surat" />
            </div>

            <div class="col-md-6 mb-3">
                <x-input-form name="tempat" label="Tempat Penandatanganan" placeholder="Surabaya" />
            </div>

            {{-- Pemberi Kuasa --}}
            <div class="col-12 mb-4 mt-3">
                <h6 class="border-bottom pb-2">Pemberi Kuasa</h6>
            </div>

            <div class="col-md-6 mb-3">
                <x-input-form name="nama_pemberi" label="Nama" />
            </div>
            <div class="col-md-6 mb-3">
                <x-input-form name="nip_pemberi" label="NIP" />
            </div>
            <div class="col-md-6 mb-3">
                <x-input-form name="jabatan_pemberi" label="Jabatan" />
            </div>
            <div class="col-md-6 mb-3">
                <x-input-form name="alamat_pemberi" label="Alamat" />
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
                <input type="hidden" name="ttd_pemberi" id="ttd_pemberi_input">
            </div>

            {{-- Penerima Kuasa --}}
            <div class="col-12 mb-4 mt-3">
                <h6 class="border-bottom pb-2">Penerima Kuasa</h6>
            </div>

            <div class="col-md-6 mb-3">
                <x-input-form name="nama_penerima" label="Nama" />
            </div>
            <div class="col-md-6 mb-3">
                <x-input-form name="nip_penerima" label="NIP" />
            </div>
            <div class="col-md-6 mb-3">
                <x-input-form name="jabatan_penerima" label="Jabatan" />
            </div>
            <div class="col-md-6 mb-3">
                <x-input-form name="alamat_penerima" label="Alamat" />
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
                <input type="hidden" name="ttd_penerima" id="ttd_penerima_input">
            </div>

            {{-- Keperluan --}}
            <div class="col-12 mb-4 mt-3">
                <h6 class="border-bottom pb-2">Keperluan Kuasa</h6>
            </div>

            <div class="col-12 mb-3">
                <label for="keperluan" class="form-label">Untuk</label>
<textarea class="form-control" id="isi" name="isi" rows="3" placeholder="Tuliskan keperluan kuasa...">{{ old('isi') }}</textarea>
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
.signature-pad-canvas {
    cursor: crosshair;
}
</style>
@endpush

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/signature_pad@4.1.7/dist/signature_pad.umd.min.js"></script>
<script>
document.addEventListener("DOMContentLoaded", function () {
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

    ['pad_pemberi', 'pad_penerima'].forEach(function (id) {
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
        document.getElementById('ttd_pemberi_input').value =
            signaturePads['pad_pemberi'].isEmpty() ? '' : signaturePads['pad_pemberi'].toDataURL('image/png');

        document.getElementById('ttd_penerima_input').value =
            signaturePads['pad_penerima'].isEmpty() ? '' : signaturePads['pad_penerima'].toDataURL('image/png');
    });
});
</script>
@endpush