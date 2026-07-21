@extends('layout.main')

@section('content')
<x-breadcrumb :values="[__('menu.transaction.menu'), 'Surat Pribadi', 'Formulir Disposisi', 'Edit']" />

<div class="card mb-4">
    <form action="{{ route('transaction.personal.suratdisposisi.update', $data->id) }}" method="POST" id="formDisposisi">
        @csrf
        @method('PUT')
        <input type="hidden" name="template_type" value="suratdisposisi">
        <input type="hidden" name="signature" id="signatureInput" value="{{ $data->signature }}">
        <input type="hidden" name="lampiran_kiri" id="lampiranKiriInput" value="{{ old('lampiran_kiri', $data->lampiran_kiri) }}">
        <input type="hidden" name="lampiran_kanan" id="lampiranKananInput" value="{{ old('lampiran_kanan', $data->lampiran_kanan) }}">

        <div class="card-header">
            <h5>Edit Formulir Disposisi</h5>
        </div>

        <div class="card-body row">
            {{-- Informasi Header --}}
            <div class="col-12 mb-4">
                <h6 class="border-bottom pb-2">Informasi Dasar</h6>
            </div>

            <div class="col-md-4 mb-3">
                <label for="logo_type" class="form-label">Pilih Logo</label>
                <select class="form-select" id="logo_type" name="logo_type" required>
                    <option value="klinik" {{ old('logo_type', $data->logo_type) == 'klinik' ? 'selected' : '' }}>Klinik</option>
                    <option value="lab" {{ old('logo_type', $data->logo_type) == 'lab' ? 'selected' : '' }}>Laboratorium</option>
                    <option value="pt" {{ old('logo_type', $data->logo_type) == 'pt' ? 'selected' : '' }}>PT</option>
                </select>
            </div>

            <div class="col-md-4 mb-3">
                <label for="kop_type" class="form-label">Pilih Kop Surat</label>
                <select class="form-select" id="kop_type" name="kop_type" required>
                    <option value="klinik" {{ old('kop_type', $data->kop_type) == 'klinik' ? 'selected' : '' }}>Klinik</option>
                    <option value="lab" {{ old('kop_type', $data->kop_type) == 'lab' ? 'selected' : '' }}>Laboratorium</option>
                    <option value="pt" {{ old('kop_type', $data->kop_type) == 'pt' ? 'selected' : '' }}>PT</option>
                </select>
            </div>

            <div class="col-md-4 mb-3">
            <x-input-form name="nomor" label="No. Dokumen" 
                placeholder="LD/001/X/2025" :value="old('nomor', $data->nomor)" />
            </div>

            <div class="col-md-6 mb-3">
                <x-input-form name="no_revisi" label="No. Revisi" 
                    placeholder="00" :value="old('no_revisi', $data->no_revisi)" />
            </div>

            <div class="col-md-6 mb-3">
                <x-input-form name="halaman_dari" type="number" label="Halaman dari" 
                    :value="old('halaman_dari', $data->halaman_dari)" />
            </div>

            {{-- Tabel Kiri --}}
            <div class="col-12 mb-4 mt-3">
                <h6 class="border-bottom pb-2">Catatan Pembuat (Tabel Kiri)</h6>
            </div>

            <div class="col-md-6 mb-3">
                <x-input-form name="bagian_pembuat" label="Dari (Bagian Pembuat)" 
                    :value="old('bagian_pembuat', $data->bagian_pembuat)" />
            </div>

            <div class="col-md-6 mb-3">
                <x-input-form name="nomor_tanggal" label="Nomor/Tanggal" 
                    placeholder="001/2025" :value="old('nomor_tanggal', $data->nomor_tanggal)" />
            </div>

            <div class="col-md-6 mb-3">
                <x-input-form name="perihal" label="Perihal" 
                    :value="old('perihal', $data->perihal)" />
            </div>

            <div class="col-md-6 mb-3">
                <x-input-form name="kepada" label="Kepada" 
                    :value="old('kepada', $data->kepada)" />
            </div>

            <div class="col-12 mb-3">
                <label for="ringkasan_isi" class="form-label">Ringkasan Isi</label>
                <textarea class="form-control" id="ringkasan_isi" name="ringkasan_isi" rows="3">{{ old('ringkasan_isi', $data->ringkasan_isi) }}</textarea>
            </div>

            <div class="col-12 mb-3">
                <label for="instruksi_1" class="form-label">Instruksi (Tabel Kiri)</label>
                <textarea class="form-control" id="instruksi_1" name="instruksi_1" rows="3">{{ old('instruksi_1', $data->instruksi_1) }}</textarea>
            </div>

            {{-- Lampiran Tabel Kiri --}}
            <div class="col-12 mb-3">
                <label class="form-label">Lampiran (Tabel Kiri) <small class="text-muted">(Opsional)</small></label>
                <div id="editor-lampiran-kiri" class="rich-editor"></div>
                <small class="text-muted">Bisa berisi teks terformat dan gambar (maks 2MB per gambar: jpg, jpeg, png, gif).</small>
            </div>

            {{-- Tabel Kanan --}}
            <div class="col-12 mb-4 mt-3">
                <h6 class="border-bottom pb-2">Informasi Disposisi (Tabel Kanan)</h6>
            </div>

            <div class="col-md-4 mb-3">
                <x-input-form name="tanggal_pembuatan" type="date" label="Tanggal (Pembuatan)" 
                    :value="old('tanggal_pembuatan', $data->tanggal_pembuatan ? $data->tanggal_pembuatan->format('Y-m-d') : '')" />
            </div>

            <div class="col-md-4 mb-3">
                <x-input-form name="no_agenda" label="No. Agenda" 
                    :value="old('no_agenda', $data->no_agenda)" />
            </div>

            {{-- Tanda Tangan Digital --}}
            <div class="col-md-12 mb-3">
                <label class="form-label">Tanda Tangan Digital</label>
                
                @if($data->signature)
                <div class="mb-2">
                    <p class="text-sm text-muted mb-2">Tanda tangan saat ini:</p>
                    <img src="{{ $data->signature }}" alt="Signature" class="border rounded" style="max-height: 100px;">
                </div>
                @endif

                <div class="signature-container">
                    <canvas id="signaturePad" class="signature-pad"></canvas>
                </div>
                <div class="mt-2">
                    <button type="button" class="btn btn-sm btn-warning" onclick="clearSignature()">
                        <i class="bi bi-eraser"></i> Hapus Tanda Tangan
                    </button>
                    @if($data->signature)
                    <button type="button" class="btn btn-sm btn-info" onclick="loadExistingSignature()">
                        <i class="bi bi-arrow-clockwise"></i> Muat Tanda Tangan Lama
                    </button>
                    @endif
                </div>
                <small class="text-muted">Tanda tangan di area canvas di atas. Kosongkan jika tidak ingin mengubah.</small>
            </div>

            <div class="col-12 mb-3">
                <label class="form-label">Diteruskan Kepada</label>
                <div id="diteruskan-container">
                    @if(old('diteruskan_kepada', $data->diteruskan_kepada))
                        @foreach(old('diteruskan_kepada', $data->diteruskan_kepada ?? []) as $item)
                        <div class="input-group mb-2">
                            <input type="text" class="form-control" name="diteruskan_kepada[]" value="{{ $item }}" placeholder="Nama/Jabatan">
                            <button type="button" class="btn btn-danger" onclick="this.parentElement.remove()">
                                <i class="bi bi-trash"></i>
                            </button>
                        </div>
                        @endforeach
                    @else
                        <div class="input-group mb-2">
                            <input type="text" class="form-control" name="diteruskan_kepada[]" placeholder="Nama/Jabatan">
                            <button type="button" class="btn btn-success" onclick="addDiteruskan()">
                                <i class="bi bi-plus"></i>
                            </button>
                        </div>
                    @endif
                </div>
                <button type="button" class="btn btn-sm btn-success mt-2" onclick="addDiteruskan()">
                    <i class="bi bi-plus"></i> Tambah Baris
                </button>
            </div>

            <div class="col-md-6 mb-3">
                <x-input-form name="tanggal_diserahkan" type="date" label="Tanggal Diserahkan" 
                    :value="old('tanggal_diserahkan', $data->tanggal_diserahkan ? $data->tanggal_diserahkan->format('Y-m-d') : '')" />
            </div>

            <div class="col-md-6 mb-3">
                <x-input-form name="tanggal_kembali" type="date" label="Tanggal Kembali" 
                    :value="old('tanggal_kembali', $data->tanggal_kembali ? $data->tanggal_kembali->format('Y-m-d') : '')" />
            </div>

            <div class="col-12 mb-3">
                <label for="instruksi_2" class="form-label">Responden (Tabel Kanan)</label>
                <textarea class="form-control" id="instruksi_2" name="instruksi_2" rows="3">{{ old('instruksi_2', $data->instruksi_2) }}</textarea>
            </div>

            {{-- Lampiran Tabel Kanan --}}
            <div class="col-12 mb-3">
                <label class="form-label">Lampiran (Tabel Kanan) <small class="text-muted">(Opsional)</small></label>
                <div id="editor-lampiran-kanan" class="rich-editor"></div>
                <small class="text-muted">Bisa berisi teks terformat dan gambar (maks 2MB per gambar: jpg, jpeg, png, gif).</small>
            </div>
        </div>

        <div class="card-footer">
            <button type="submit" class="btn btn-primary">
                <i class="bi bi-save"></i> Perbarui Formulir
            </button>
            <a href="{{ route('transaction.personal.index') }}" class="btn btn-secondary">
                <i class="bi bi-arrow-left"></i> Kembali
            </a>
        </div>
    </form>
</div>
@endsection

@push('style')
<link href="https://cdn.jsdelivr.net/npm/quill@1.3.7/dist/quill.snow.css" rel="stylesheet">
<style>
.border-bottom {
    border-bottom: 2px solid #dee2e6 !important;
}

.signature-container {
    border: 2px solid #dee2e6;
    border-radius: 8px;
    background-color: #fff;
    padding: 10px;
}

.signature-pad {
    width: 100%;
    height: 200px;
    border: 1px dashed #ccc;
    border-radius: 4px;
    cursor: crosshair;
    touch-action: none;
}

.rich-editor {
    background-color: #fff;
    min-height: 200px;
}

.rich-editor .ql-editor {
    min-height: 180px;
}

.rich-editor .ql-editor img {
    max-width: 100%;
    height: auto;
}
</style>
@endpush

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/signature_pad@4.1.7/dist/signature_pad.umd.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/quill@1.3.7/dist/quill.js"></script>
<script>
let signaturePad;
const existingSignature = @json($data->signature);
const existingLampiranKiri = @json(old('lampiran_kiri', $data->lampiran_kiri));
const existingLampiranKanan = @json(old('lampiran_kanan', $data->lampiran_kanan));

document.addEventListener('DOMContentLoaded', function() {
    const canvas = document.getElementById('signaturePad');
    signaturePad = new SignaturePad(canvas, {
        backgroundColor: 'rgb(255, 255, 255)',
        penColor: 'rgb(0, 0, 0)'
    });

    // Resize canvas
    function resizeCanvas() {
        const ratio = Math.max(window.devicePixelRatio || 1, 1);
        canvas.width = canvas.offsetWidth * ratio;
        canvas.height = canvas.offsetHeight * ratio;
        canvas.getContext("2d").scale(ratio, ratio);
        
        // Load existing signature if available
        if (existingSignature && signaturePad.isEmpty()) {
            loadExistingSignature();
        }
    }

    window.addEventListener("resize", resizeCanvas);
    resizeCanvas();

    // ===== Rich Text Editor (Quill) untuk Lampiran =====
    const MAX_IMAGE_SIZE = 2 * 1024 * 1024; // 2MB
    const ALLOWED_IMAGE_TYPES = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif'];

    const toolbarOptions = [
        [{ 'header': [1, 2, 3, false] }],
        ['bold', 'italic', 'underline', 'strike'],
        [{ 'color': [] }, { 'background': [] }],
        [{ 'list': 'ordered'}, { 'list': 'bullet' }],
        [{ 'align': [] }],
        ['link', 'image'],
        ['clean']
    ];

    function imageHandlerFor(quillInstance) {
        return function () {
            const input = document.createElement('input');
            input.setAttribute('type', 'file');
            input.setAttribute('accept', 'image/jpeg,image/jpg,image/png,image/gif');
            input.click();

            input.onchange = function () {
                const file = input.files[0];
                if (!file) return;

                if (!ALLOWED_IMAGE_TYPES.includes(file.type)) {
                    alert('Format gambar tidak didukung. Gunakan JPG, JPEG, PNG, atau GIF.');
                    return;
                }

                if (file.size > MAX_IMAGE_SIZE) {
                    alert('Ukuran gambar maksimal 2MB.');
                    return;
                }

                const reader = new FileReader();
                reader.onload = function (e) {
                    const range = quillInstance.getSelection(true);
                    quillInstance.insertEmbed(range.index, 'image', e.target.result, 'user');
                    quillInstance.setSelection(range.index + 1);
                };
                reader.readAsDataURL(file);
            };
        };
    }

    const quillKiri = new Quill('#editor-lampiran-kiri', {
        theme: 'snow',
        modules: {
            toolbar: {
                container: toolbarOptions,
                handlers: {}
            }
        }
    });
    quillKiri.getModule('toolbar').addHandler('image', imageHandlerFor(quillKiri));
    if (existingLampiranKiri) {
        quillKiri.root.innerHTML = existingLampiranKiri;
    }

    const quillKanan = new Quill('#editor-lampiran-kanan', {
        theme: 'snow',
        modules: {
            toolbar: {
                container: toolbarOptions,
                handlers: {}
            }
        }
    });
    quillKanan.getModule('toolbar').addHandler('image', imageHandlerFor(quillKanan));
    if (existingLampiranKanan) {
        quillKanan.root.innerHTML = existingLampiranKanan;
    }

    document.getElementById('formDisposisi').addEventListener('submit', function () {
        // Signature
        if (!signaturePad.isEmpty()) {
            document.getElementById('signatureInput').value = signaturePad.toDataURL();
        } else if (existingSignature) {
            document.getElementById('signatureInput').value = existingSignature;
        }

        // Lampiran kiri & kanan
        const kiriHtml = quillKiri.root.innerHTML;
        const kananHtml = quillKanan.root.innerHTML;

        document.getElementById('lampiranKiriInput').value = 
            (quillKiri.getText().trim() === '' && !kiriHtml.includes('<img')) ? '' : kiriHtml;

        document.getElementById('lampiranKananInput').value = 
            (quillKanan.getText().trim() === '' && !kananHtml.includes('<img')) ? '' : kananHtml;
    });
});

function clearSignature() {
    signaturePad.clear();
}

function loadExistingSignature() {
    if (existingSignature) {
        signaturePad.fromDataURL(existingSignature);
    }
}

function addDiteruskan() {
    const container = document.getElementById('diteruskan-container');
    const div = document.createElement('div');
    div.className = 'input-group mb-2';
    div.innerHTML = `
        <input type="text" class="form-control" name="diteruskan_kepada[]" placeholder="Nama/Jabatan">
        <button type="button" class="btn btn-danger" onclick="this.parentElement.remove()">
            <i class="bi bi-trash"></i>
        </button>
    `;
    container.appendChild(div);
}
</script>
@endpush