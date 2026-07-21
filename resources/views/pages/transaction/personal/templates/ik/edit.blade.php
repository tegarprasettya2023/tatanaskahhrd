@extends('layout.main')

@section('content')
<x-breadcrumb :values="[__('menu.transaction.menu'), 'Surat Pribadi', 'IK', 'Edit']" />

<div class="card mb-4">
    <form action="{{ route('transaction.personal.ik.update', $data->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="card-header">
            <h5>Edit Instruksi Kerja (IK)</h5>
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
                    <option value="klinik" {{ old('logo_kiri',$data->logo_kiri)=='klinik'?'selected':'' }}>Klinik</option>
                    <option value="lab"    {{ old('logo_kiri',$data->logo_kiri)=='lab'   ?'selected':'' }}>Laboratorium</option>
                    <option value="pt"     {{ old('logo_kiri',$data->logo_kiri)=='pt'    ?'selected':'' }}>PT</option>
                </select>
                @error('logo_kiri')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            <div class="col-md-4 mb-3">
                <label class="form-label">Logo Kanan <span class="text-danger">*</span></label>
                <select class="form-select @error('logo_kanan') is-invalid @enderror" name="logo_kanan" required>
                    <option value="">-- Pilih Logo Kanan --</option>
                    <option value="klinik" {{ old('logo_kanan',$data->logo_kanan)=='klinik'?'selected':'' }}>Klinik</option>
                    <option value="lab"    {{ old('logo_kanan',$data->logo_kanan)=='lab'   ?'selected':'' }}>Laboratorium</option>
                    <option value="pt"     {{ old('logo_kanan',$data->logo_kanan)=='pt'    ?'selected':'' }}>PT</option>
                </select>
                @error('logo_kanan')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            <div class="col-md-4 mb-3">
                <label class="form-label">Kop Surat <span class="text-danger">*</span></label>
                <select class="form-select @error('kop_type') is-invalid @enderror" name="kop_type" required>
                    <option value="">-- Pilih Kop --</option>
                    <option value="klinik" {{ old('kop_type',$data->kop_type)=='klinik'?'selected':'' }}>Kop Klinik</option>
                    <option value="lab"    {{ old('kop_type',$data->kop_type)=='lab'   ?'selected':'' }}>Kop Laboratorium</option>
                    <option value="pt"     {{ old('kop_type',$data->kop_type)=='pt'    ?'selected':'' }}>Kop PT</option>
                </select>
                @error('kop_type')<div class="invalid-feedback">{{ $message }}</div>@enderror
                <small class="text-muted">Header & Footer PDF</small>
            </div>

            <div class="col-12 mb-3">
                <x-input-form name="judul_ik" label="Judul IK"
                    placeholder="JUDUL IK" :value="old('judul_ik',$data->judul_ik)" :required="true" />
            </div>

            <div class="col-md-6 mb-3">
                <x-input-form name="no_dokumen" label="No. Dokumen"
                    placeholder="IK/001/X/2025" :value="old('no_dokumen',$data->no_dokumen)" :required="true" />
            </div>
            <div class="col-md-6 mb-3">
                <x-input-form name="no_revisi" label="No. Revisi"
                    placeholder="00" :value="old('no_revisi',$data->no_revisi)" />
            </div>
            <div class="col-md-6 mb-3">
                <x-input-form name="tanggal_terbit" type="date" label="Tanggal Terbit"
                    :value="old('tanggal_terbit', $data->tanggal_terbit?->format('Y-m-d'))" :required="true" />
            </div>
            <div class="col-md-6 mb-3">
                <x-input-form name="halaman" label="Halaman"
                    placeholder="60/75" :value="old('halaman',$data->halaman)" />
            </div>

            {{-- ===== DITETAPKAN OLEH ===== --}}
            <div class="col-12 mb-3 mt-2">
                <h6 class="border-bottom pb-2">Ditetapkan Oleh</h6>
            </div>
            <div class="col-md-4 mb-3">
                <x-input-form name="jabatan_menetapkan" label="Jabatan"
                    placeholder="Kepala Laboratorium Utama Trisensa"
                    :value="old('jabatan_menetapkan',$data->jabatan_menetapkan)" />
            </div>
            <div class="col-md-4 mb-3">
                <x-input-form name="nama_menetapkan" label="Nama"
                    placeholder="Dr. dr. Herni Suprapti, M. Kes"
                    :value="old('nama_menetapkan',$data->nama_menetapkan)" />
            </div>
            <div class="col-md-4 mb-3">
                <x-input-form name="nip_menetapkan" label="NIP"
                    placeholder="208111505"
                    :value="old('nip_menetapkan',$data->nip_menetapkan)" />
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
                                value="{{ old('label_'.$i, $data->{'label_'.$i}) }}" placeholder="Label...">
                        </div>
                        <div class="col-md-9">
                            <label class="form-label">Isi</label>
                            <textarea class="form-control" name="content_{{ $i }}" rows="2"
                                placeholder="Masukkan isi...">{{ old('content_'.$i, $data->{'content_'.$i}) }}</textarea>
                        </div>
                    </div>
                </div>
            @endforeach

            {{-- 5. Header --}}
            <div class="col-12 mb-3">
                <label class="form-label fw-semibold">5. Label Prosedur Kerja</label>
                <input type="text" class="form-control" name="label_5"
                    value="{{ old('label_5', $data->label_5) }}" placeholder="Label utama...">
            </div>

            {{-- 5.1 --}}
            <div class="col-12 mb-3 ps-4">
                <div class="row g-2">
                    <div class="col-md-3">
                        <label class="form-label">5.1 Label</label>
                        <input type="text" class="form-control" name="label_5_1"
                            value="{{ old('label_5_1', $data->label_5_1) }}" placeholder="Label...">
                    </div>
                    <div class="col-md-9">
                        <label class="form-label">Isi</label>
                        <textarea class="form-control" name="content_5_1" rows="2"
                            placeholder="Masukkan isi...">{{ old('content_5_1', $data->content_5_1) }}</textarea>
                    </div>
                </div>
            </div>

            {{-- Tabel 5.2/5.3/5.4 --}}
            <div class="col-12 mb-3 ps-4">
                <div class="card border-secondary">
                    <div class="card-header bg-light py-2">
                        <div class="row g-2">
                            <div class="col-md-4">
                                <label class="form-label mb-1">5.2 Label</label>
                                <input type="text" class="form-control form-control-sm" name="label_5_2"
                                    value="{{ old('label_5_2', $data->label_5_2) }}">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label mb-1">5.3 Label</label>
                                <input type="text" class="form-control form-control-sm" name="label_5_3"
                                    value="{{ old('label_5_3', $data->label_5_3) }}">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label mb-1">5.4 Label</label>
                                <input type="text" class="form-control form-control-sm" name="label_5_4"
                                    value="{{ old('label_5_4', $data->label_5_4) }}">
                            </div>
                        </div>
                    </div>
                    <div class="card-body p-2">
                        <label class="form-label">Tabel 5.2 / 5.3 / 5.4</label>
                        <div id="tabel-524-container">
                            @php
                                $tabel524 = old('tabel_5_2_3_4', $data->tabel_5_2_3_4 ?? [['metode'=>'','sampel'=>'','reagen'=>'']]);
                            @endphp
                            @foreach($tabel524 as $idx => $row)
                                <div class="row g-1 mb-1 tabel-524-row">
                                    <div class="col-md-4">
                                        <input type="text" class="form-control form-control-sm"
                                            name="tabel_5_2_3_4[{{ $idx }}][metode]" placeholder="Metode"
                                            value="{{ $row['metode'] ?? '' }}">
                                    </div>
                                    <div class="col-md-3">
                                        <input type="text" class="form-control form-control-sm"
                                            name="tabel_5_2_3_4[{{ $idx }}][sampel]" placeholder="Sampel"
                                            value="{{ $row['sampel'] ?? '' }}">
                                    </div>
                                    <div class="col-md-4">
                                        <input type="text" class="form-control form-control-sm"
                                            name="tabel_5_2_3_4[{{ $idx }}][reagen]" placeholder="Reagen"
                                            value="{{ $row['reagen'] ?? '' }}">
                                    </div>
                                    @if($idx > 0)
                                        <div class="col-md-1">
                                            <button type="button" class="btn btn-outline-danger btn-sm remove-524">
                                                <i class="bi bi-x"></i>
                                            </button>
                                        </div>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                        <button type="button" class="btn btn-sm btn-outline-primary mt-1" id="add-524">
                            <i class="bi bi-plus-circle"></i> Tambah Baris
                        </button>
                    </div>
                </div>
            </div>

            {{-- Tabel 5.5/5.6 --}}
            <div class="col-12 mb-3 ps-4">
                <div class="card border-secondary">
                    <div class="card-header bg-light py-2">
                        <div class="row g-2">
                            <div class="col-md-6">
                                <label class="form-label mb-1">5.5 Label</label>
                                <input type="text" class="form-control form-control-sm" name="label_5_5"
                                    value="{{ old('label_5_5', $data->label_5_5) }}">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label mb-1">5.6 Label</label>
                                <input type="text" class="form-control form-control-sm" name="label_5_6"
                                    value="{{ old('label_5_6', $data->label_5_6) }}">
                            </div>
                        </div>
                    </div>
                    <div class="card-body p-2">
                        <label class="form-label">Tabel 5.5 / 5.6</label>
                        <div id="tabel-556-container">
                            @php
                                $tabel556 = old('tabel_5_5_6', $data->tabel_5_5_6 ?? [['bahan_kontrol'=>'','kalibrator'=>'']]);
                            @endphp
                            @foreach($tabel556 as $idx => $row)
                                <div class="row g-1 mb-1 tabel-556-row">
                                    <div class="col-md-5">
                                        <input type="text" class="form-control form-control-sm"
                                            name="tabel_5_5_6[{{ $idx }}][bahan_kontrol]" placeholder="Bahan Kontrol"
                                            value="{{ $row['bahan_kontrol'] ?? '' }}">
                                    </div>
                                    <div class="col-md-5">
                                        <input type="text" class="form-control form-control-sm"
                                            name="tabel_5_5_6[{{ $idx }}][kalibrator]" placeholder="Kalibrator"
                                            value="{{ $row['kalibrator'] ?? '' }}">
                                    </div>
                                    @if($idx > 0)
                                        <div class="col-md-2">
                                            <button type="button" class="btn btn-outline-danger btn-sm remove-556">
                                                <i class="bi bi-x"></i>
                                            </button>
                                        </div>
                                    @endif
                                </div>
                            @endforeach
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
                    '5_7'  => ['label' => $data->label_5_7  ?? 'Prosedur',          'num' => '5.7'],
                    '5_8'  => ['label' => $data->label_5_8  ?? 'Spesifikasi',       'num' => '5.8'],
                    '5_9'  => ['label' => $data->label_5_9  ?? 'Nilai Rujukan',     'num' => '5.9'],
                    '5_10' => ['label' => $data->label_5_10 ?? 'Tindakan Keamanan', 'num' => '5.10'],
                    '5_11' => ['label' => $data->label_5_11 ?? 'Traceability',      'num' => '5.11'],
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
                                placeholder="Masukkan isi...">{{ old('content_'.$key, $data->{'content_'.$key}) }}</textarea>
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
                                value="{{ old('label_'.$i, $data->{'label_'.$i}) }}" placeholder="Label...">
                        </div>
                        <div class="col-md-9">
                            <label class="form-label">Isi</label>
                            <textarea class="form-control" name="content_{{ $i }}" rows="2"
                                placeholder="Masukkan isi...">{{ old('content_'.$i, $data->{'content_'.$i}) }}</textarea>
                        </div>
                    </div>
                </div>
            @endforeach

            {{-- 10. Rekaman Historis --}}
            <div class="col-12 mb-3">
                <label class="form-label">10. Label</label>
                <input type="text" class="form-control mb-2" name="label_10"
                    value="{{ old('label_10', $data->label_10) }}" placeholder="Label...">

                <label class="form-label">Tabel Rekaman Historis</label>
                <div id="historis-container">
                    @php
                        $historisList = old('rekaman_historis', $data->rekaman_historis ?? []);
                        if(empty($historisList)) $historisList = [['no'=>'','yang_diubah'=>'','isi_perubahan'=>'','tanggal_berlaku'=>'']];
                    @endphp
                    @foreach($historisList as $idx => $h)
                        <div class="row g-1 mb-1 historis-row align-items-center">
                            <div class="col-md-1">
                                <input type="text" class="form-control form-control-sm"
                                    name="rekaman_historis[{{ $idx }}][no]" placeholder="No."
                                    value="{{ $h['no'] ?? '' }}">
                            </div>
                            <div class="col-md-3">
                                <input type="text" class="form-control form-control-sm"
                                    name="rekaman_historis[{{ $idx }}][yang_diubah]" placeholder="Yang Diubah"
                                    value="{{ $h['yang_diubah'] ?? '' }}">
                            </div>
                            <div class="col-md-3">
                                <input type="text" class="form-control form-control-sm"
                                    name="rekaman_historis[{{ $idx }}][isi_perubahan]" placeholder="Isi Perubahan"
                                    value="{{ $h['isi_perubahan'] ?? '' }}">
                            </div>
                            <div class="col-md-4">
                                <input type="date" class="form-control form-control-sm"
                                    name="rekaman_historis[{{ $idx }}][tanggal_berlaku]"
                                    value="{{ $h['tanggal_berlaku'] ?? '' }}">
                            </div>
                            @if($idx > 0)
                                <div class="col-md-1">
                                    <button type="button" class="btn btn-outline-danger btn-sm remove-historis">
                                        <i class="bi bi-x"></i>
                                    </button>
                                </div>
                            @endif
                        </div>
                    @endforeach
                </div>
                <button type="button" class="btn btn-sm btn-outline-primary" id="add-historis">
                    <i class="bi bi-plus-circle"></i> Tambah Baris
                </button>
            </div>

            {{-- ===== PERSETUJUAN ===== --}}
            <div class="col-12 mb-3 mt-2">
                <h6 class="border-bottom pb-2">Persetujuan Dokumen</h6>
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label fw-semibold">Dibuat oleh:</label>
                <x-input-form name="dibuat_jabatan" label="Jabatan"
                    placeholder="Jabatan pembuat" :value="old('dibuat_jabatan',$data->dibuat_jabatan)" />
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label fw-semibold">Direview oleh:</label>
                <x-input-form name="direview_jabatan" label="Jabatan"
                    placeholder="Jabatan reviewer" :value="old('direview_jabatan',$data->direview_jabatan)" />
            </div>
            <div class="col-md-6 mb-3">
                <x-input-form name="dibuat_nama" label="Nama"
                    placeholder="Nama pembuat" :value="old('dibuat_nama',$data->dibuat_nama)" />
            </div>
            <div class="col-md-6 mb-3">
                <x-input-form name="direview_nama" label="Nama"
                    placeholder="Nama reviewer" :value="old('direview_nama',$data->direview_nama)" />
            </div>
            <div class="col-md-6 mb-3">
                <x-input-form name="dibuat_tanggal" type="date" label="Tanggal"
                    :value="old('dibuat_tanggal', $data->dibuat_tanggal?->format('Y-m-d'))" />
            </div>
            <div class="col-md-6 mb-3">
                <x-input-form name="direview_tanggal" type="date" label="Tanggal"
                    :value="old('direview_tanggal', $data->direview_tanggal?->format('Y-m-d'))" />
            </div>

        </div>{{-- card-body --}}

        <div class="card-footer">
            <button type="submit" class="btn btn-primary">
                <i class="bi bi-save"></i> Perbarui IK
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
.border-bottom { border-bottom: 2px solid #dee2e6 !important; }
</style>
@endpush

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    let count524 = document.querySelectorAll('.tabel-524-row').length;
    document.getElementById('add-524').addEventListener('click', function () {
        const c = document.getElementById('tabel-524-container');
        const row = document.createElement('div');
        row.className = 'row g-1 mb-1 tabel-524-row';
        row.innerHTML = `
            <div class="col-md-4"><input type="text" class="form-control form-control-sm" name="tabel_5_2_3_4[${count524}][metode]" placeholder="Metode"></div>
            <div class="col-md-3"><input type="text" class="form-control form-control-sm" name="tabel_5_2_3_4[${count524}][sampel]" placeholder="Sampel"></div>
            <div class="col-md-4"><input type="text" class="form-control form-control-sm" name="tabel_5_2_3_4[${count524}][reagen]" placeholder="Reagen"></div>
            <div class="col-md-1"><button type="button" class="btn btn-outline-danger btn-sm remove-524"><i class="bi bi-x"></i></button></div>`;
        c.appendChild(row); count524++;
    });

    let count556 = document.querySelectorAll('.tabel-556-row').length;
    document.getElementById('add-556').addEventListener('click', function () {
        const c = document.getElementById('tabel-556-container');
        const row = document.createElement('div');
        row.className = 'row g-1 mb-1 tabel-556-row';
        row.innerHTML = `
            <div class="col-md-5"><input type="text" class="form-control form-control-sm" name="tabel_5_5_6[${count556}][bahan_kontrol]" placeholder="Bahan Kontrol"></div>
            <div class="col-md-5"><input type="text" class="form-control form-control-sm" name="tabel_5_5_6[${count556}][kalibrator]" placeholder="Kalibrator"></div>
            <div class="col-md-2"><button type="button" class="btn btn-outline-danger btn-sm remove-556"><i class="bi bi-x"></i></button></div>`;
        c.appendChild(row); count556++;
    });

    let historisCount = document.querySelectorAll('.historis-row').length;
    document.getElementById('add-historis').addEventListener('click', function () {
        const c = document.getElementById('historis-container');
        const row = document.createElement('div');
        row.className = 'row g-1 mb-1 historis-row align-items-center';
        row.innerHTML = `
            <div class="col-md-1"><input type="text" class="form-control form-control-sm" name="rekaman_historis[${historisCount}][no]" placeholder="No."></div>
            <div class="col-md-3"><input type="text" class="form-control form-control-sm" name="rekaman_historis[${historisCount}][yang_diubah]" placeholder="Yang Diubah"></div>
            <div class="col-md-3"><input type="text" class="form-control form-control-sm" name="rekaman_historis[${historisCount}][isi_perubahan]" placeholder="Isi Perubahan"></div>
            <div class="col-md-4"><input type="date" class="form-control form-control-sm" name="rekaman_historis[${historisCount}][tanggal_berlaku]"></div>
            <div class="col-md-1"><button type="button" class="btn btn-outline-danger btn-sm remove-historis"><i class="bi bi-x"></i></button></div>`;
        c.appendChild(row); historisCount++;
    });

    document.addEventListener('click', function (e) {
        if (e.target.closest('.remove-524'))    e.target.closest('.tabel-524-row').remove();
        if (e.target.closest('.remove-556'))    e.target.closest('.tabel-556-row').remove();
        if (e.target.closest('.remove-historis')) e.target.closest('.historis-row').remove();
    });
});
</script>
@endpush