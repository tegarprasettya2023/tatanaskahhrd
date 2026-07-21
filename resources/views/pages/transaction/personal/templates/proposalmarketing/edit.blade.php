@extends('layout.main')

@section('content')
<x-breadcrumb :values="[__('menu.transaction.menu'), 'Surat Pribadi', 'Proposal Marketing CSR', 'Edit']" />

@if ($errors->any())
    <div class="alert alert-danger alert-dismissible fade show">
        <strong>Terjadi Kesalahan!</strong>
        <ul class="mb-0">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

<div class="card mb-4">
    <form action="{{ route('transaction.personal.proposalmarketing.update', $data->id) }}" method="POST" enctype="multipart/form-data" id="formProposalMarketing">
        @csrf
        @method('PUT')

        <div class="card-header"><h5>Edit Proposal Marketing CSR</h5></div>

        <div class="card-body row">

            <div class="col-12 mb-3"><h6 class="border-bottom pb-2">Header Surat</h6></div>

            <div class="col-md-4 mb-3">
                <label class="form-label">Kop Surat <span class="text-danger">*</span></label>
                <select class="form-select" name="kop_type" required>
                    <option value="">-- Pilih Kop --</option>
                    <option value="klinik" {{ old('kop_type',$data->kop_type)=='klinik'?'selected':'' }}>Klinik</option>
                    <option value="lab"    {{ old('kop_type',$data->kop_type)=='lab'?'selected':'' }}>Laboratorium</option>
                    <option value="pt"     {{ old('kop_type',$data->kop_type)=='pt'?'selected':'' }}>PT</option>
                </select>
            </div>

            <div class="col-md-4 mb-3">
                <x-input-form name="tempat_tanggal" label="Tempat" :value="old('tempat_tanggal',$data->tempat_tanggal)" />
                <small class="text-muted">Akan ditampilkan rata kanan di PDF (mengikuti tanggal).</small>
            </div>
            <div class="col-md-4 mb-3">
                <x-input-form name="tanggal" type="date" label="Tanggal"
                    :value="old('tanggal', $data->tanggal?->format('Y-m-d'))" :required="true" />
            </div>
            <div class="col-md-6 mb-3">
                <x-input-form name="nomor" label="Nomor Surat" :value="old('nomor',$data->nomor)" :required="true" />
            </div>
            <div class="col-md-6 mb-3">
                <x-input-form name="perihal" label="Perihal" :value="old('perihal',$data->perihal)" :required="true" />
            </div>

            <div class="col-12 mb-3 mt-2"><h6 class="border-bottom pb-2">Tujuan Surat</h6></div>
            <div class="col-md-6 mb-3">
                <x-input-form name="nama_tujuan" label="Nama Perusahaan/Instansi" :value="old('nama_tujuan',$data->nama_tujuan)" :required="true" />
            </div>
            <div class="col-md-3 mb-3">
                <x-input-form name="alamat_tujuan" label="Alamat" :value="old('alamat_tujuan',$data->alamat_tujuan)" />
            </div>
            <div class="col-md-3 mb-3">
                <x-input-form name="kota_tujuan" label="Kota" :value="old('kota_tujuan',$data->kota_tujuan)" />
            </div>

            <div class="col-12 mb-3 mt-2"><h6 class="border-bottom pb-2">Isi Surat</h6></div>
            <div class="col-12 mb-3">
                <label class="form-label">Isi Surat</label>
                <div id="editor-isi" style="height:350px; background:white;"></div>
                <input type="hidden" name="isi_surat" id="input-isi" value="{{ old('isi_surat',$data->isi_surat) }}">
                <small class="text-muted">Setiap paragraf otomatis menjorok di hasil PDF.</small>
            </div>

            <div class="col-12 mb-3 mt-2"><h6 class="border-bottom pb-2">Penutup</h6></div>
            <div class="col-12 mb-3">
                <label class="form-label">Kalimat Penutup</label>
                <div id="editor-penutup" style="height:120px; background:white;"></div>
                <input type="hidden" name="penutup" id="input-penutup" value="{{ old('penutup',$data->penutup) }}">
            </div>

            <div class="col-12 mb-3 mt-2"><h6 class="border-bottom pb-2">PIC Marketing</h6></div>
            <div class="col-md-4 mb-3">
                <x-input-form name="nama_pic" label="Nama PIC" :value="old('nama_pic',$data->nama_pic)" />
            </div>
            <div class="col-md-4 mb-3">
                <x-input-form name="jabatan_pic" label="Jabatan PIC" :value="old('jabatan_pic',$data->jabatan_pic)" />
            </div>
            <div class="col-md-4 mb-3">
                <x-input-form name="pic_hp" label="No. HP PIC" :value="old('pic_hp',$data->pic_hp)" />
            </div>
            <div class="col-md-4 mb-3">
                <x-input-form name="pic_email" label="Email PIC" :value="old('pic_email',$data->pic_email)" />
            </div>

            <div class="col-12 mb-3 mt-2"><h6 class="border-bottom pb-2">Supervisor Marketing</h6></div>
            <div class="col-md-6 mb-3">
                <x-input-form name="nama_spv" label="Nama Supervisor" :value="old('nama_spv',$data->nama_spv)" />
            </div>
            <div class="col-md-6 mb-3">
                <x-input-form name="jabatan_spv" label="Jabatan SPV" :value="old('jabatan_spv',$data->jabatan_spv)" />
            </div>

            {{-- ===== TTD DIGITAL ===== --}}
            <div class="col-12 mb-3 mt-2"><h6 class="border-bottom pb-2">Tanda Tangan Digital</h6></div>

            <div class="col-md-6 mb-3">
                <label class="form-label">TTD PIC Marketing</label>
                @if($data->ttd_pic)
                    <div class="mb-2">
                        <img src="{{ $data->ttd_pic }}" style="max-width:200px; max-height:80px; border:1px solid #ddd; padding:4px;">
                        <small class="d-block text-muted">TTD saat ini</small>
                    </div>
                @endif
                <div class="signature-container">
                    <canvas id="signaturePadPic" class="signature-pad"></canvas>
                </div>
                <input type="hidden" name="ttd_pic" id="ttd_pic_input" value="">
                <div class="mt-2">
                    <button type="button" class="btn btn-sm btn-warning" onclick="clearSig(window.sigPic,'ttd_pic_input')">
                        <i class="bi bi-eraser"></i> Hapus Tanda Tangan
                    </button>
                </div>
                <small class="text-muted">Kosongkan (jangan menggambar) jika tidak ingin mengubah TTD.</small>
            </div>

            <div class="col-md-6 mb-3">
                <label class="form-label">TTD Supervisor Marketing</label>
                @if($data->ttd_spv)
                    <div class="mb-2">
                        <img src="{{ $data->ttd_spv }}" style="max-width:200px; max-height:80px; border:1px solid #ddd; padding:4px;">
                        <small class="d-block text-muted">TTD saat ini</small>
                    </div>
                @endif
                <div class="signature-container">
                    <canvas id="signaturePadSpv" class="signature-pad"></canvas>
                </div>
                <input type="hidden" name="ttd_spv" id="ttd_spv_input" value="">
                <div class="mt-2">
                    <button type="button" class="btn btn-sm btn-warning" onclick="clearSig(window.sigSpv,'ttd_spv_input')">
                        <i class="bi bi-eraser"></i> Hapus Tanda Tangan
                    </button>
                </div>
                <small class="text-muted">Kosongkan (jangan menggambar) jika tidak ingin mengubah TTD.</small>
            </div>

            {{-- ===== LAMPIRAN DEFINISI (tabel terstruktur, prefill data lama) ===== --}}
            <div class="col-12 mb-3 mt-2"><h6 class="border-bottom pb-2">Lampiran: Definisi dan Fungsi Pemeriksaan</h6></div>

            <div class="col-12 mb-3">
                <x-input-form name="judul_lampiran_definisi" label="Judul"
                    :value="old('judul_lampiran_definisi',$data->judul_lampiran_definisi)" />
            </div>

            <div class="col-12 mb-3">
                <label class="form-label">Warna Header Tabel Definisi</label>
                @php $defColor = $data->lampiran_definisi[0]['header_color'] ?? '#d3d3d3'; @endphp
                <input type="color" class="form-control form-control-color"
                    name="lampiran_definisi_header_color"
                    value="{{ old('lampiran_definisi_header_color', $defColor) }}"
                    title="Pilih warna header tabel definisi"
                    style="width:80px;">
            </div>
            
            <div class="col-12 mb-3">
                <label class="form-label">Tabel Definisi (Jenis Pemeriksaan / Definisi / Fungsi)</label>
                <div class="table-responsive">
                    <table class="table table-bordered align-middle" id="tabel-definisi">
                        <thead class="table-light">
                            <tr>
                                <th style="width:18%">Jenis Pemeriksaan</th>
                                <th style="width:38%">Definisi</th>
                                <th style="width:38%">Fungsi</th>
                                <th style="width:40px"></th>
                            </tr>
                        </thead>
                        <tbody id="tabel-definisi-body">
@php $defRows = old('lampiran_definisi', $data->lampiran_definisi ?? []); @endphp
@foreach($defRows as $i => $row)
@php $mergeAbove = !empty($row['merge_above']); @endphp
<tr>
    <td>
        <input type="text" class="form-control mb-1"
            name="lampiran_definisi[{{ $i }}][jenis]"
            value="{{ $row['jenis'] ?? '' }}">
        <div class="form-check mt-1">
            <input class="form-check-input merge-check" type="checkbox"
                name="lampiran_definisi[{{ $i }}][merge_above]"
                value="1" id="merge-{{ $i }}"
                {{ $mergeAbove ? 'checked' : '' }}>
            <label class="form-check-label text-muted small" for="merge-{{ $i }}">
                Gabungkan Def &amp; Fungsi dengan baris di atas
            </label>
        </div>
    </td>
    <td>
        <textarea class="form-control"
            name="lampiran_definisi[{{ $i }}][definisi]"
            rows="2"
            {{ $mergeAbove ? 'disabled' : '' }}>{{ $mergeAbove ? '' : ($row['definisi'] ?? '') }}</textarea>
    </td>
    <td>
        <textarea class="form-control"
            name="lampiran_definisi[{{ $i }}][fungsi]"
            rows="2"
            {{ $mergeAbove ? 'disabled' : '' }}>{{ $mergeAbove ? '' : ($row['fungsi'] ?? '') }}</textarea>
    </td>
    <td class="text-center align-middle">
        <button type="button" class="btn btn-sm btn-outline-danger remove-row">
            <i class="bi bi-trash"></i>
        </button>
    </td>
</tr>
@endforeach
                        </tbody>
                    </table>
                </div>
                <button type="button" class="btn btn-sm btn-outline-primary" id="add-definisi-row">
                    <i class="bi bi-plus-circle"></i> Tambah Baris
                </button>
            </div>

            {{-- ===== LAMPIRAN PAKET (prefill data lama) ===== --}}
            <div class="col-12 mb-3 mt-2">
                <div class="d-flex justify-content-between align-items-center border-bottom pb-2">
                    <h6 class="mb-0">Lampiran: Harga Paket</h6>
                    <button type="button" class="btn btn-sm btn-outline-primary" id="add-paket">
                        <i class="bi bi-plus-circle"></i> Tambah Paket
                    </button>
                </div>
            </div>

            <div class="col-12 mb-3">
                <x-input-form name="judul_lampiran_paket" label="Judul"
                    :value="old('judul_lampiran_paket',$data->judul_lampiran_paket)" />
            </div>

            <div class="col-12" id="paket-wrapper">
    @php $pakets = old('lampiran_paket', $data->lampiran_paket ?? []); @endphp
@foreach($pakets as $i => $paket)
<div class="card mb-3 paket-block">
    <div class="card-header d-flex justify-content-between">
        <strong>Paket {{ $i+1 }}</strong>
        <button type="button" class="btn btn-sm btn-outline-danger remove-paket">
            <i class="bi bi-trash"></i>
        </button>
    </div>
    <div class="card-body row">
<div class="col-md-10 mb-2">
            <label class="form-label">Nama Paket</label>
            <input type="text" class="form-control"
                name="lampiran_paket[{{ $i }}][nama_paket]"
                value="{{ $paket['nama_paket'] ?? '' }}">
        </div>
        <div class="col-md-2 mb-2">
            <label class="form-label">Warna Header</label>
            <input type="color" class="form-control form-control-color w-100"
                name="lampiran_paket[{{ $i }}][header_color]"
                value="{{ $paket['header_color'] ?? '#d3d3d3' }}"
                title="Pilih warna header tabel">
        </div>
        <div class="col-md-6 mb-2">
            <label class="form-label">Minimal Publish Rate (Rp)</label>
            <div class="input-group">
                <span class="input-group-text">Rp</span>
                <input type="text" class="form-control"
                    name="lampiran_paket[{{ $i }}][rate_min]"
                    value="{{ $paket['rate_min'] ?? ($paket['rate_info'] ?? '') }}">
            </div>
        </div>
        <div class="col-md-6 mb-2">
            <label class="form-label">Maksimal Publish Rate (Rp)</label>
            <div class="input-group">
                <span class="input-group-text">Rp</span>
                <input type="text" class="form-control"
                    name="lampiran_paket[{{ $i }}][rate_max]"
                    value="{{ $paket['rate_max'] ?? '' }}">
            </div>
        </div>
        <div class="col-md-6 mb-2">
            <label class="form-label">Harga Paket (Rp)</label>
            <div class="input-group">
                <span class="input-group-text">Rp</span>
                <input type="text" class="form-control"
                    name="lampiran_paket[{{ $i }}][harga]"
                    value="{{ $paket['harga'] ?? '' }}">
            </div>
        </div>
        <div class="col-12 mb-2">
            <label class="form-label">
                Nama Pemeriksaan
                <small class="text-muted">(satu nama per baris)</small>
            </label>
            <textarea class="form-control"
                name="lampiran_paket[{{ $i }}][items]"
                rows="6">{{ implode("\n", $paket['items'] ?? []) }}</textarea>
        </div>
    </div>
</div>
@endforeach
            </div>

            {{-- ===== LAMPIRAN TAMBAHAN ===== --}}
            <div class="col-12 mb-3 mt-2">
                <div class="d-flex justify-content-between align-items-center border-bottom pb-2">
                    <h6 class="mb-0">Lampiran Tambahan</h6>
                    <button type="button" class="btn btn-sm btn-outline-primary" id="add-lampiran">
                        <i class="bi bi-plus-circle"></i> Tambah
                    </button>
                </div>
            </div>
            <div class="col-12" id="lampiran-wrapper">
                @if(!empty($data->lampiran_tambahan))
                    @foreach($data->lampiran_tambahan as $idx => $lamp)
                    <div class="card mb-3 lampiran-extra">
                        <div class="card-header d-flex justify-content-between">
                            <strong>Lampiran Tambahan {{ $idx+1 }}</strong>
                            <button type="button" class="btn btn-sm btn-outline-danger remove-lamp"><i class="bi bi-trash"></i></button>
                        </div>
                        <div class="card-body">
                            <div class="mb-2">
                                <label class="form-label">Judul</label>
                                <input type="text" class="form-control" name="lampiran_tambahan[{{ $idx }}][judul]"
                                    value="{{ $lamp['judul'] ?? '' }}" placeholder="Judul lampiran">
                            </div>
                            <label class="form-label">Isi</label>
                            <div id="editor-extra-{{ $idx }}" style="height:250px; background:white;"></div>
                            <input type="hidden" name="lampiran_tambahan[{{ $idx }}][isi]"
                                id="input-extra-{{ $idx }}" value="{{ $lamp['isi'] ?? '' }}">
                        </div>
                    </div>
                    @endforeach
                @endif
            </div>

        </div>

        <div class="card-footer">
            <button type="submit" class="btn btn-primary"><i class="bi bi-save"></i> Perbarui Proposal CSR</button>
            <a href="{{ route('transaction.personal.index') }}" class="btn btn-secondary">
                <i class="bi bi-arrow-left"></i> Kembali
            </a>
        </div>
    </form>
</div>
@endsection

@push('style')
<link href="https://cdn.quilljs.com/1.3.6/quill.snow.css" rel="stylesheet">
<link href="https://unpkg.com/quill-better-table@1.2.10/dist/quill-better-table.css" rel="stylesheet">
<style>
.border-bottom { border-bottom: 2px solid #dee2e6 !important; }
.ql-editor { min-height: 100%; font-size: 13px; }

.signature-container {
    border: 2px solid #dee2e6;
    border-radius: 8px;
    background-color: #fff;
    padding: 10px;
}
.signature-pad {
    width: 100%;
    height: 150px;
    border: 1px dashed #ccc;
    border-radius: 4px;
    cursor: crosshair;
    touch-action: none;
}
.paket-block { border: 1px solid #dee2e6; }
</style>
@endpush

@push('scripts')
<script src="https://cdn.quilljs.com/1.3.6/quill.js"></script>
<script src="https://unpkg.com/quill-better-table@1.2.10/dist/quill-better-table.js"></script>
<script src="https://cdn.jsdelivr.net/npm/signature_pad@4.1.7/dist/signature_pad.umd.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const toolbarOptions = [
        [{ 'header': [1,2,3,4,5,6,false] }],
        ['bold','italic','underline','strike'],
        [{ 'color': [] },{ 'background': [] }],
        [{ 'list': 'ordered'},{ 'list': 'bullet' }],
        [{ 'indent': '-1'},{ 'indent': '+1' }],
        [{ 'align': [] }],
        ['link','blockquote'],
        ['clean']
    ];

    const tableToolbar = [
        [{ 'header': [1, 2, 3, 4, 5, 6, false] }],
        ['bold', 'italic', 'underline', 'strike'],
        [{ 'color': [] }, { 'background': [] }],
        [{ 'list': 'ordered'}, { 'list': 'bullet' }],
        [{ 'align': [] }],
        [{ 'table': 'insert-table' }],
        ['clean']
    ];

    function initQuill(containerId, inputId, options = {}) {
        const toolbar = options.table ? tableToolbar : toolbarOptions;
        const q = new Quill('#' + containerId, { theme: 'snow', modules: { toolbar } });
        const inp = document.getElementById(inputId);
        if (inp && inp.value) q.root.innerHTML = inp.value;
        q.on('text-change', () => { if (inp) inp.value = q.root.innerHTML; });
        return q;
    }

    initQuill('editor-isi', 'input-isi');
    initQuill('editor-penutup', 'input-penutup');

    // Existing extra lampiran — sekarang DIBERI dukungan tabel (sebelumnya tidak ada)
    document.querySelectorAll('[id^="editor-extra-"]').forEach(el => {
        const idx = el.id.replace('editor-extra-','');
        initQuill('editor-extra-'+idx, 'input-extra-'+idx, { table: true });
    });
     // Handle merge checkbox untuk baris yang sudah ada (dari prefill)
    document.querySelectorAll('.merge-check').forEach(function(cb) {
        cb.addEventListener('change', function() {
            const tr = this.closest('tr');
            const defArea = tr.querySelector('textarea[name*="[definisi]"]');
            const funArea = tr.querySelector('textarea[name*="[fungsi]"]');
            defArea.disabled = this.checked;
            funArea.disabled = this.checked;
            if (this.checked) { defArea.value = ''; funArea.value = ''; }
        });
    });

    // ===== Tabel Definisi =====
    let defIdx = {{ count(old('lampiran_definisi', $data->lampiran_definisi ?? [])) }};
    function addDefinisiRow() {
        const tbody = document.getElementById('tabel-definisi-body');
        const tr = document.createElement('tr');
        tr.innerHTML = `
            <td><input type="text" class="form-control" name="lampiran_definisi[${defIdx}][jenis]" placeholder="Darah Lengkap"></td>
            <td><textarea class="form-control" name="lampiran_definisi[${defIdx}][definisi]" rows="2" placeholder="Definisi..."></textarea></td>
            <td><textarea class="form-control" name="lampiran_definisi[${defIdx}][fungsi]" rows="2" placeholder="Fungsi..."></textarea></td>
            <td class="text-center"><button type="button" class="btn btn-sm btn-outline-danger remove-row"><i class="bi bi-trash"></i></button></td>
        `;
        tbody.appendChild(tr);
        defIdx++;
    }
    document.getElementById('add-definisi-row').addEventListener('click', addDefinisiRow);
    if (defIdx === 0) addDefinisiRow();

    // ===== Lampiran Paket =====
 let pakIdx = {{ count(old('lampiran_paket', $data->lampiran_paket ?? [])) }};
    function addPaketBlock(val = {}) {
        const wrapper = document.getElementById('paket-wrapper');
        const div = document.createElement('div');
        div.className = 'card mb-3 paket-block';
        const idx = pakIdx;
        const defaultColor = val.header_color || '#d3d3d3';
        div.innerHTML = `
            <div class="card-header d-flex justify-content-between align-items-center">
                <strong>Paket ${idx + 1}</strong>
                <button type="button" class="btn btn-sm btn-outline-danger remove-paket">
                    <i class="bi bi-trash"></i>
                </button>
            </div>
            <div class="card-body row">
                <div class="col-md-10 mb-2">
                    <label class="form-label">Nama Paket</label>
                    <input type="text" class="form-control"
                        name="lampiran_paket[${idx}][nama_paket]"
                        placeholder="PAKET LENGKAP ${idx + 1}"
                        value="${val.nama_paket || ''}">
                </div>
                <div class="col-md-2 mb-2">
                    <label class="form-label">Warna Header</label>
                    <input type="color" class="form-control form-control-color w-100"
                        name="lampiran_paket[${idx}][header_color]"
                        value="${defaultColor}"
                        title="Pilih warna header tabel">
                </div>
                <div class="col-md-6 mb-2">
                    <label class="form-label">Minimal Publish Rate (Rp)</label>
                    <div class="input-group">
                        <span class="input-group-text">Rp</span>
                        <input type="text" class="form-control"
                            name="lampiran_paket[${idx}][rate_min]"
                            placeholder="360.000"
                            value="${val.rate_min || ''}">
                    </div>
                </div>
                <div class="col-md-6 mb-2">
                    <label class="form-label">Maksimal Publish Rate (Rp)</label>
                    <div class="input-group">
                        <span class="input-group-text">Rp</span>
                        <input type="text" class="form-control"
                            name="lampiran_paket[${idx}][rate_max]"
                            placeholder="370.000"
                            value="${val.rate_max || ''}">
                    </div>
                </div>
                <div class="col-md-6 mb-2">
                    <label class="form-label">Harga Paket (Rp)</label>
                    <div class="input-group">
                        <span class="input-group-text">Rp</span>
                        <input type="text" class="form-control"
                            name="lampiran_paket[${idx}][harga]"
                            placeholder="330.000"
                            value="${val.harga || ''}">
                    </div>
                </div>
                <div class="col-12 mb-2">
                    <label class="form-label">
                        Nama Pemeriksaan
                        <small class="text-muted">(satu nama per baris → otomatis No. 1, 2, 3, ...)</small>
                    </label>
                    <textarea class="form-control"
                        name="lampiran_paket[${idx}][items]"
                        rows="6"
                        placeholder="Darah Lengkap&#10;SGOT/AST&#10;SGPT/ALT">${val.items ? val.items.join('\n') : ''}</textarea>
                </div>
            </div>`;
        wrapper.appendChild(div);
        pakIdx++;
    }
    document.getElementById('add-paket').addEventListener('click', addPaketBlock);
    if (pakIdx === 0) addPaketBlock();

function renumberPaket() {
        document.querySelectorAll('#paket-wrapper .paket-block').forEach(function(block, index) {
            const header = block.querySelector('.card-header strong');
            if (header) header.textContent = 'Paket ' + (index + 1);
        });
    }

    document.addEventListener('click', function (e) {
        if (e.target.closest('.remove-paket')) {
            e.target.closest('.paket-block').remove();
            renumberPaket(); // ← ini yang bikin nomor paket reset
        }
        if (e.target.closest('.remove-row')) e.target.closest('tr').remove();
        if (e.target.closest('.remove-lamp')) e.target.closest('.lampiran-extra').remove();
    });
    
    // ===== Lampiran Tambahan (tambah baru) =====
    let lampIdx = {{ !empty($data->lampiran_tambahan) ? count($data->lampiran_tambahan) : 0 }};
    document.getElementById('add-lampiran').addEventListener('click', function () {
        const wrapper = document.getElementById('lampiran-wrapper');
        const div = document.createElement('div');
        div.className = 'card mb-3 lampiran-extra';
        div.innerHTML = `
            <div class="card-header d-flex justify-content-between">
                <strong>Lampiran Tambahan ${lampIdx+1}</strong>
                <button type="button" class="btn btn-sm btn-outline-danger remove-lamp"><i class="bi bi-trash"></i></button>
            </div>
            <div class="card-body">
                <div class="mb-2">
                    <label class="form-label">Judul</label>
                    <input type="text" class="form-control" name="lampiran_tambahan[${lampIdx}][judul]" placeholder="Judul lampiran">
                </div>
                <label class="form-label">Isi</label>
                <div id="editor-extra-${lampIdx}" style="height:250px; background:white;"></div>
                <input type="hidden" name="lampiran_tambahan[${lampIdx}][isi]" id="input-extra-${lampIdx}">
            </div>`;
        wrapper.appendChild(div);
        initQuill('editor-extra-'+lampIdx, 'input-extra-'+lampIdx, { table: true });
        lampIdx++;
    });

    // ===== Signature Pad TTD =====
    function initPad(canvasId) {
        const canvas = document.getElementById(canvasId);
        const pad = new SignaturePad(canvas, {
            backgroundColor: 'rgb(255, 255, 255)',
            penColor: 'rgb(0, 0, 0)'
        });
        function resize() {
            const ratio = Math.max(window.devicePixelRatio || 1, 1);
            const data = pad.toData();
            canvas.width = canvas.offsetWidth * ratio;
            canvas.height = canvas.offsetHeight * ratio;
            canvas.getContext('2d').scale(ratio, ratio);
            pad.fromData(data);
        }
        window.addEventListener('resize', resize);
        resize();
        return pad;
    }

    window.sigPic = initPad('signaturePadPic');
    window.sigSpv = initPad('signaturePadSpv');

    document.getElementById('formProposalMarketing').addEventListener('submit', function () {
        document.getElementById('ttd_pic_input').value = window.sigPic.isEmpty() ? '' : window.sigPic.toDataURL();
        document.getElementById('ttd_spv_input').value = window.sigSpv.isEmpty() ? '' : window.sigSpv.toDataURL();
    });
});

function clearSig(pad, inputId) {
    pad.clear();
    document.getElementById(inputId).value = '';
}
</script>
@endpush