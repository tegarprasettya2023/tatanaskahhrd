@extends('layout.main')

@section('content')
<x-breadcrumb :values="[__('menu.transaction.menu'), 'Surat Pribadi', 'IK', 'Buat']" />

<div class="card mb-4">
    <form action="{{ route('transaction.personal.ik.store') }}" method="POST">
        @csrf

        <div class="card-header">
            <h5>Buat Instruksi Kerja (IK)</h5>
        </div>

        <div class="card-body row">

            {{-- ===== INFORMASI HEADER ===== --}}
            <div class="col-12 mb-3">
                <h6 class="border-bottom pb-2">Informasi Header</h6>
            </div>

            <div class="col-md-4 mb-3">
                <label class="form-label">Logo Kiri <span class="text-danger">*</span></label>
                <select class="form-select @error('logo_kiri') is-invalid @enderror" name="logo_kiri" required>
                    <option value="">-- Pilih Logo Kiri --</option>
                    <option value="klinik" {{ old('logo_kiri')=='klinik'?'selected':'' }}>Klinik</option>
                    <option value="lab"    {{ old('logo_kiri')=='lab'   ?'selected':'' }}>Laboratorium</option>
                    <option value="pt"     {{ old('logo_kiri')=='pt'    ?'selected':'' }}>PT</option>
                </select>
                @error('logo_kiri')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            <div class="col-md-4 mb-3">
                <label class="form-label">Logo Kanan <span class="text-danger">*</span></label>
                <select class="form-select @error('logo_kanan') is-invalid @enderror" name="logo_kanan" required>
                    <option value="">-- Pilih Logo Kanan --</option>
                    <option value="klinik" {{ old('logo_kanan')=='klinik'?'selected':'' }}>Klinik</option>
                    <option value="lab"    {{ old('logo_kanan')=='lab'   ?'selected':'' }}>Laboratorium</option>
                    <option value="pt"     {{ old('logo_kanan')=='pt'    ?'selected':'' }}>PT</option>
                </select>
                @error('logo_kanan')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            <div class="col-md-4 mb-3">
                <label class="form-label">Kop Surat <span class="text-danger">*</span></label>
                <select class="form-select @error('kop_type') is-invalid @enderror" name="kop_type" required>
                    <option value="">-- Pilih Kop --</option>
                    <option value="klinik" {{ old('kop_type')=='klinik'?'selected':'' }}>Kop Klinik</option>
                    <option value="lab"    {{ old('kop_type')=='lab'   ?'selected':'' }}>Kop Laboratorium</option>
                    <option value="pt"     {{ old('kop_type')=='pt'    ?'selected':'' }}>Kop PT</option>
                </select>
                @error('kop_type')<div class="invalid-feedback">{{ $message }}</div>@enderror
                <small class="text-muted">Header & Footer PDF</small>
            </div>

            <div class="col-12 mb-3">
                <x-input-form name="judul_ik" label="Judul IK"
                    placeholder="JUDUL IK" :value="old('judul_ik')" :required="true" />
            </div>

            <div class="col-md-6 mb-3">
                <x-input-form name="no_dokumen" label="No. Dokumen"
                    placeholder="IK/001/X/2025" :value="old('no_dokumen')" :required="true" />
            </div>

            <div class="col-md-6 mb-3">
                <x-input-form name="no_revisi" label="No. Revisi"
                    placeholder="00" :value="old('no_revisi','00')" />
            </div>

            <div class="col-md-6 mb-3">
                <x-input-form name="tanggal_terbit" type="date" label="Tanggal Terbit"
                    :value="old('tanggal_terbit', date('Y-m-d'))" :required="true" />
            </div>

            <div class="col-md-6 mb-3">
                <x-input-form name="halaman" label="Halaman"
                    placeholder="60/75" :value="old('halaman','1/1')" />
            </div>

            {{-- ===== DITETAPKAN OLEH ===== --}}
            <div class="col-12 mb-3 mt-2">
                <h6 class="border-bottom pb-2">Ditetapkan Oleh</h6>
            </div>

            <div class="col-md-4 mb-3">
                <x-input-form name="jabatan_menetapkan" label="Jabatan"
                    placeholder="Kepala Laboratorium Utama Trisensa"
                    :value="old('jabatan_menetapkan')" />
            </div>
            <div class="col-md-4 mb-3">
                <x-input-form name="nama_menetapkan" label="Nama"
                    placeholder="Dr. dr. Herni Suprapti, M. Kes"
                    :value="old('nama_menetapkan')" />
            </div>
            <div class="col-md-4 mb-3">
                <x-input-form name="nip_menetapkan" label="NIP"
                    placeholder="208111505"
                    :value="old('nip_menetapkan')" />
            </div>

            {{-- ===== ISI DOKUMEN ===== --}}
            <div class="col-12 mb-3 mt-2">
                <h6 class="border-bottom pb-2">Isi Dokumen</h6>
            </div>

            @php
                $defaultLabels = [
                    1  => 'Pengertian',
                    2  => 'Tujuan',
                    3  => 'Kebijakan',
                    4  => 'Pelaksana',
                    6  => 'Hal-Hal Yang Perlu Diperhatikan',
                    7  => 'Unit terkait',
                    8  => 'Dokumen terkait',
                    9  => 'Referensi',
                    10 => 'Rekaman Historis Perubahan',
                ];
            @endphp

            {{-- 1 - 4 --}}
            @foreach([1,2,3,4] as $i)
                <div class="col-12 mb-3">
                    <div class="row g-2">
                        <div class="col-md-3">
                            <label class="form-label">{{ $i }}. Label</label>
                            <input type="text" class="form-control" name="label_{{ $i }}"
                                value="{{ old('label_'.$i, $defaultLabels[$i]) }}" placeholder="Label...">
                        </div>
                        <div class="col-md-9">
                            <label class="form-label">Isi</label>
                            <textarea class="form-control" name="content_{{ $i }}" rows="2"
                                placeholder="Masukkan isi...">{{ old('content_'.$i) }}</textarea>
                        </div>
                    </div>
                </div>
            @endforeach

            {{-- 5. Prosedur Kerja (header) --}}
            <div class="col-12 mb-3">
                <div class="row g-2">
                    <div class="col-12">
                        <label class="form-label fw-semibold">5. Label Prosedur Kerja</label>
                        <input type="text" class="form-control" name="label_5"
                            value="{{ old('label_5', 'Prosedur Kerja/Langkah-langkah kerja') }}" placeholder="Label utama...">
                    </div>
                </div>
            </div>

            {{-- 5.1 Prinsip --}}
            <div class="col-12 mb-3 ps-4">
                <div class="row g-2">
                    <div class="col-md-3">
                        <label class="form-label">5.1 Label</label>
                        <input type="text" class="form-control" name="label_5_1"
                            value="{{ old('label_5_1','Prinsip') }}" placeholder="Label...">
                    </div>
                    <div class="col-md-9">
                        <label class="form-label">Isi</label>
                        <textarea class="form-control" name="content_5_1" rows="2"
                            placeholder="Masukkan isi...">{{ old('content_5_1') }}</textarea>
                    </div>
                </div>
            </div>

            {{-- 5.2 Metode / 5.3 Sampel / 5.4 Reagen → 1 tabel --}}
            <div class="col-12 mb-3 ps-4">
                <div class="card border-secondary">
                    <div class="card-header bg-light py-2">
                        <div class="row g-2">
                            <div class="col-md-4">
                                <label class="form-label mb-1">5.2 Label</label>
                                <input type="text" class="form-control form-control-sm" name="label_5_2"
                                    value="{{ old('label_5_2','Metode') }}" placeholder="Label...">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label mb-1">5.3 Label</label>
                                <input type="text" class="form-control form-control-sm" name="label_5_3"
                                    value="{{ old('label_5_3','Sampel') }}" placeholder="Label...">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label mb-1">5.4 Label</label>
                                <input type="text" class="form-control form-control-sm" name="label_5_4"
                                    value="{{ old('label_5_4','Reagen') }}" placeholder="Label...">
                            </div>
                        </div>
                    </div>
                    <div class="card-body p-2">
                        <label class="form-label">Tabel 5.2 / 5.3 / 5.4</label>
                        <div id="tabel-524-container">
                            <div class="row g-1 mb-1 tabel-524-row">
                                <div class="col-md-4">
                                    <input type="text" class="form-control form-control-sm"
                                        name="tabel_5_2_3_4[0][metode]" placeholder="Metode"
                                        value="{{ old('tabel_5_2_3_4.0.metode') }}">
                                </div>
                                <div class="col-md-4">
                                    <input type="text" class="form-control form-control-sm"
                                        name="tabel_5_2_3_4[0][sampel]" placeholder="Sampel"
                                        value="{{ old('tabel_5_2_3_4.0.sampel') }}">
                                </div>
                                <div class="col-md-4">
                                    <input type="text" class="form-control form-control-sm"
                                        name="tabel_5_2_3_4[0][reagen]" placeholder="Reagen"
                                        value="{{ old('tabel_5_2_3_4.0.reagen') }}">
                                </div>
                            </div>
                        </div>
                        <button type="button" class="btn btn-sm btn-outline-primary mt-1" id="add-524">
                            <i class="bi bi-plus-circle"></i> Tambah Baris
                        </button>
                    </div>
                </div>
            </div>

            {{-- 5.5 Bahan Kontrol / 5.6 Kalibrator → 1 tabel --}}
            <div class="col-12 mb-3 ps-4">
                <div class="card border-secondary">
                    <div class="card-header bg-light py-2">
                        <div class="row g-2">
                            <div class="col-md-6">
                                <label class="form-label mb-1">5.5 Label</label>
                                <input type="text" class="form-control form-control-sm" name="label_5_5"
                                    value="{{ old('label_5_5','Bahan Kontrol') }}" placeholder="Label...">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label mb-1">5.6 Label</label>
                                <input type="text" class="form-control form-control-sm" name="label_5_6"
                                    value="{{ old('label_5_6','Kalibrator') }}" placeholder="Label...">
                            </div>
                        </div>
                    </div>
                    <div class="card-body p-2">
                        <label class="form-label">Tabel 5.5 / 5.6</label>
                        <div id="tabel-556-container">
                            <div class="row g-1 mb-1 tabel-556-row">
                                <div class="col-md-6">
                                    <input type="text" class="form-control form-control-sm"
                                        name="tabel_5_5_6[0][bahan_kontrol]" placeholder="Bahan Kontrol"
                                        value="{{ old('tabel_5_5_6.0.bahan_kontrol') }}">
                                </div>
                                <div class="col-md-6">
                                    <input type="text" class="form-control form-control-sm"
                                        name="tabel_5_5_6[0][kalibrator]" placeholder="Kalibrator"
                                        value="{{ old('tabel_5_5_6.0.kalibrator') }}">
                                </div>
                            </div>
                        </div>
                        <button type="button" class="btn btn-sm btn-outline-primary mt-1" id="add-556">
                            <i class="bi bi-plus-circle"></i> Tambah Baris
                        </button>
                    </div>
                </div>
            </div>

            {{-- 5.7 - 5.11 --}}
            @php
                $subItems = [
                    '5_7'  => ['label' => 'Prosedur',          'num' => '5.7'],
                    '5_8'  => ['label' => 'Spesifikasi',       'num' => '5.8'],
                    '5_9'  => ['label' => 'Nilai Rujukan',     'num' => '5.9'],
                    '5_10' => ['label' => 'Tindakan Keamanan', 'num' => '5.10'],
                    '5_11' => ['label' => 'Traceability',      'num' => '5.11'],
                ];
            @endphp

            @foreach($subItems as $key => $item)
                <div class="col-12 mb-3 ps-4">
                    <div class="row g-2">
                        <div class="col-md-3">
                            <label class="form-label">{{ $item['num'] }} Label</label>
                            <input type="text" class="form-control" name="label_{{ $key }}"
                                value="{{ old('label_'.$key, $item['label']) }}" placeholder="Label...">
                        </div>
                        <div class="col-md-9">
                            <label class="form-label">Isi</label>
                            <textarea class="form-control" name="content_{{ $key }}" rows="2"
                                placeholder="Masukkan isi...">{{ old('content_'.$key) }}</textarea>
                        </div>
                    </div>
                </div>
            @endforeach

            {{-- 6 - 9 --}}
            @foreach([6,7,8,9] as $i)
                <div class="col-12 mb-3">
                    <div class="row g-2">
                        <div class="col-md-3">
                            <label class="form-label">{{ $i }}. Label</label>
                            <input type="text" class="form-control" name="label_{{ $i }}"
                                value="{{ old('label_'.$i, $defaultLabels[$i]) }}" placeholder="Label...">
                        </div>
                        <div class="col-md-9">
                            <label class="form-label">Isi</label>
                            <textarea class="form-control" name="content_{{ $i }}" rows="2"
                                placeholder="Masukkan isi...">{{ old('content_'.$i) }}</textarea>
                        </div>
                    </div>
                </div>
            @endforeach

            {{-- 10. Rekaman Historis --}}
            <div class="col-12 mb-3">
                <label class="form-label">10. Label</label>
                <input type="text" class="form-control mb-2" name="label_10"
                    value="{{ old('label_10','Rekaman Historis Perubahan') }}" placeholder="Label...">

                <label class="form-label">Tabel Rekaman Historis</label>
                <div id="historis-container">
                    <div class="row g-1 mb-1 historis-row align-items-center">
                        <div class="col-md-1">
                            <input type="text" class="form-control form-control-sm"
                                name="rekaman_historis[0][no]" placeholder="No."
                                value="{{ old('rekaman_historis.0.no') }}">
                        </div>
                        <div class="col-md-3">
                            <input type="text" class="form-control form-control-sm"
                                name="rekaman_historis[0][yang_diubah]" placeholder="Yang Diubah"
                                value="{{ old('rekaman_historis.0.yang_diubah') }}">
                        </div>
                        <div class="col-md-3">
                            <input type="text" class="form-control form-control-sm"
                                name="rekaman_historis[0][isi_perubahan]" placeholder="Isi Perubahan"
                                value="{{ old('rekaman_historis.0.isi_perubahan') }}">
                        </div>
                        <div class="col-md-4">
                            <input type="date" class="form-control form-control-sm"
                                name="rekaman_historis[0][tanggal_berlaku]"
                                value="{{ old('rekaman_historis.0.tanggal_berlaku') }}">
                        </div>
                    </div>
                </div>
                <button type="button" class="btn btn-sm btn-outline-primary" id="add-historis">
                    <i class="bi bi-plus-circle"></i> Tambah Baris
                </button>
            </div>

            {{-- ===== PERSETUJUAN DOKUMEN ===== --}}
            <div class="col-12 mb-3 mt-2">
                <h6 class="border-bottom pb-2">Persetujuan Dokumen</h6>
            </div>

            <div class="col-md-6 mb-3">
                <label class="form-label fw-semibold">Dibuat oleh:</label>
                <x-input-form name="dibuat_jabatan" label="Jabatan"
                    placeholder="Jabatan pembuat" :value="old('dibuat_jabatan')" />
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label fw-semibold">Direview oleh:</label>
                <x-input-form name="direview_jabatan" label="Jabatan"
                    placeholder="Jabatan reviewer" :value="old('direview_jabatan')" />
            </div>
            <div class="col-md-6 mb-3">
                <x-input-form name="dibuat_nama" label="Nama"
                    placeholder="Nama pembuat" :value="old('dibuat_nama')" />
            </div>
            <div class="col-md-6 mb-3">
                <x-input-form name="direview_nama" label="Nama"
                    placeholder="Nama reviewer" :value="old('direview_nama')" />
            </div>
            <div class="col-md-6 mb-3">
                <x-input-form name="dibuat_tanggal" type="date" label="Tanggal"
                    :value="old('dibuat_tanggal')" />
            </div>
            <div class="col-md-6 mb-3">
                <x-input-form name="direview_tanggal" type="date" label="Tanggal"
                    :value="old('direview_tanggal')" />
            </div>

        </div>{{-- card-body --}}

        <div class="card-footer">
            <button type="submit" class="btn btn-primary">
                <i class="bi bi-save"></i> Simpan IK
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
.border-bottom { border-bottom: 2px solid #dee2e6 !important; }
</style>
@endpush

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {

    // ── Tabel 5.2/5.3/5.4 ─────────────────────────────────────────
    let count524 = 1;
    document.getElementById('add-524').addEventListener('click', function () {
        const c = document.getElementById('tabel-524-container');
        const row = document.createElement('div');
        row.className = 'row g-1 mb-1 tabel-524-row';
        row.innerHTML = `
            <div class="col-md-4">
                <input type="text" class="form-control form-control-sm"
                    name="tabel_5_2_3_4[${count524}][metode]" placeholder="Metode">
            </div>
            <div class="col-md-3">
                <input type="text" class="form-control form-control-sm"
                    name="tabel_5_2_3_4[${count524}][sampel]" placeholder="Sampel">
            </div>
            <div class="col-md-4">
                <input type="text" class="form-control form-control-sm"
                    name="tabel_5_2_3_4[${count524}][reagen]" placeholder="Reagen">
            </div>
            <div class="col-md-1">
                <button type="button" class="btn btn-outline-danger btn-sm remove-524">
                    <i class="bi bi-x"></i>
                </button>
            </div>`;
        c.appendChild(row);
        count524++;
    });
    document.addEventListener('click', function (e) {
        if (e.target.closest('.remove-524')) {
            e.target.closest('.tabel-524-row').remove();
        }
    });

    // ── Tabel 5.5/5.6 ─────────────────────────────────────────────
    let count556 = 1;
    document.getElementById('add-556').addEventListener('click', function () {
        const c = document.getElementById('tabel-556-container');
        const row = document.createElement('div');
        row.className = 'row g-1 mb-1 tabel-556-row';
        row.innerHTML = `
            <div class="col-md-5">
                <input type="text" class="form-control form-control-sm"
                    name="tabel_5_5_6[${count556}][bahan_kontrol]" placeholder="Bahan Kontrol">
            </div>
            <div class="col-md-5">
                <input type="text" class="form-control form-control-sm"
                    name="tabel_5_5_6[${count556}][kalibrator]" placeholder="Kalibrator">
            </div>
            <div class="col-md-2">
                <button type="button" class="btn btn-outline-danger btn-sm remove-556">
                    <i class="bi bi-x"></i>
                </button>
            </div>`;
        c.appendChild(row);
        count556++;
    });
    document.addEventListener('click', function (e) {
        if (e.target.closest('.remove-556')) {
            e.target.closest('.tabel-556-row').remove();
        }
    });

    // ── Rekaman Historis ────────────────────────────────────────────
    let historisCount = 1;
    document.getElementById('add-historis').addEventListener('click', function () {
        const c = document.getElementById('historis-container');
        const row = document.createElement('div');
        row.className = 'row g-1 mb-1 historis-row align-items-center';
        row.innerHTML = `
            <div class="col-md-1">
                <input type="text" class="form-control form-control-sm"
                    name="rekaman_historis[${historisCount}][no]" placeholder="No.">
            </div>
            <div class="col-md-3">
                <input type="text" class="form-control form-control-sm"
                    name="rekaman_historis[${historisCount}][yang_diubah]" placeholder="Yang Diubah">
            </div>
            <div class="col-md-3">
                <input type="text" class="form-control form-control-sm"
                    name="rekaman_historis[${historisCount}][isi_perubahan]" placeholder="Isi Perubahan">
            </div>
            <div class="col-md-4">
                <input type="date" class="form-control form-control-sm"
                    name="rekaman_historis[${historisCount}][tanggal_berlaku]">
            </div>
            <div class="col-md-1">
                <button type="button" class="btn btn-outline-danger btn-sm remove-historis">
                    <i class="bi bi-x"></i>
                </button>
            </div>`;
        c.appendChild(row);
        historisCount++;
    });
    document.addEventListener('click', function (e) {
        if (e.target.closest('.remove-historis')) {
            e.target.closest('.historis-row').remove();
        }
    });
});
</script>
@endpush