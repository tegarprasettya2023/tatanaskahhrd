@extends('layout.main')

@section('content')
    <x-breadcrumb :values="[__('menu.transaction.menu'), 'Surat Pribadi', 'Pilih Template']" />

    @php
        // $allowedTemplateKeys dikirim dari BasePersonalLetterController::templates()
        // null  => admin, semua template terbuka
        // array => hanya template_key yang ada di dalam array ini yang terbuka
        $canAccess = function (string $key) use ($allowedTemplateKeys) {
            if (is_null($allowedTemplateKeys)) {
                return true;
            }
            return in_array($key, $allowedTemplateKeys);
        };
    @endphp

    <div class="card mb-4">
        <div class="card-header">
            <h5>Pilih Template Surat</h5>
            <p class="text-muted mb-0">Pilih jenis surat yang ingin dibuat</p>
        </div>
    </div>

    <div class="row">
        <!-- Template Perjanjian Kerjasama -->
        @php $locked = !$canAccess('perjanjian'); @endphp
        <div class="col-md-6 col-lg-4 mb-4">
            <div class="card h-100 border-primary {{ $locked ? 'template-locked' : '' }}">
                <div class="card-body text-center position-relative">
                    @if($locked)
                        <div class="lock-overlay">
                            <i class="bi bi-lock-fill"></i>
                            <span>Tidak Ada Akses</span>
                        </div>
                    @endif
                    <div class="mb-3">
                        <i class="bi bi-people fs-1 text-primary"></i>
                    </div>
                    <h5 class="card-title">Surat Perjanjian Kerja Sama</h5>
                    <ul class="list-unstyled text-start small">
                        <li><i class="bi bi-check-circle text-success"></i> Header & Footer Otomatis</li>
                        <li><i class="bi bi-check-circle text-success"></i> Pasal Dinamis (bisa tambah/kurang)</li>
                        <li><i class="bi bi-check-circle text-success"></i> Tanda Tangan 2 Pihak</li>
                    </ul>
                    @if($locked)
                        <button type="button" class="btn btn-primary" disabled>
                           <i class="bi bi-lock-fill"></i> Terkunci
                        </button>
                    @else
                        <a href="{{ route('transaction.personal.create', ['template' => 'perjanjian_kerjasama']) }}"
                           class="btn btn-primary">
                           <i class="bi bi-plus-circle"></i> Buat Surat
                        </a>
                    @endif
                </div>
            </div>
        </div>

        <!-- Template Surat Dinas -->
        @php $locked = !$canAccess('surat_dinas'); @endphp
        <div class="col-md-6 col-lg-4 mb-4">
            <div class="card h-100 border-success {{ $locked ? 'template-locked' : '' }}">
                <div class="card-body text-center position-relative">
                    @if($locked)
                        <div class="lock-overlay">
                            <i class="bi bi-lock-fill"></i>
                            <span>Tidak Ada Akses</span>
                        </div>
                    @endif
                    <div class="mb-3">
                        <i class="bi bi-envelope-paper fs-1 text-success"></i>
                    </div>
                    <h5 class="card-title">Surat Dinas</h5>
                    <ul class="list-unstyled text-start small">
                        <li><i class="bi bi-check-circle text-success"></i> Header & Footer Otomatis</li>
                        <li><i class="bi bi-check-circle text-success"></i> Nomor, Sifat, Lampiran, Perihal</li>
                        <li><i class="bi bi-check-circle text-success"></i> Tembusan Dinamis</li>
                    </ul>
                    @if($locked)
                        <button type="button" class="btn btn-success" disabled>
                           <i class="bi bi-lock-fill"></i> Terkunci
                        </button>
                    @else
                        <a href="{{ route('transaction.personal.surat_dinas.create') }}"
                           class="btn btn-success">
                           <i class="bi bi-plus-circle"></i> Buat Surat
                        </a>
                    @endif
                </div>
            </div>
        </div>

        <!-- Template Surat Keterangan -->
        @php $locked = !$canAccess('surat_keterangan'); @endphp
        <div class="col-md-6 col-lg-4 mb-4">
            <div class="card h-100 border-warning {{ $locked ? 'template-locked' : '' }}">
                <div class="card-body text-center position-relative">
                    @if($locked)
                        <div class="lock-overlay">
                            <i class="bi bi-lock-fill"></i>
                            <span>Tidak Ada Akses</span>
                        </div>
                    @endif
                    <div class="mb-3">
                        <i class="bi bi-file-earmark-text fs-1 text-warning"></i>
                    </div>
                    <h5 class="card-title">Surat Keterangan</h5>
                    <ul class="list-unstyled text-start small">
                        <li><i class="bi bi-check-circle text-success"></i> Header & Footer Otomatis</li>
                        <li><i class="bi bi-check-circle text-success"></i> Yang Menerangkan & Diterangkan</li>
                        <li><i class="bi bi-check-circle text-success"></i> Format Standar</li>
                    </ul>
                    @if($locked)
                        <button type="button" class="btn btn-warning" disabled>
                           <i class="bi bi-lock-fill"></i> Terkunci
                        </button>
                    @else
                        <a href="{{ route('transaction.personal.surat_keterangan.create') }}" class="btn btn-warning">
                           <i class="bi bi-plus-circle"></i> Buat Surat
                        </a>
                    @endif
                </div>
            </div>
        </div>

        <!-- Template Surat Perintah -->
        @php $locked = !$canAccess('surat_perintah'); @endphp
        <div class="col-md-6 col-lg-4 mb-4">
            <div class="card h-100 border-danger {{ $locked ? 'template-locked' : '' }}">
                <div class="card-body text-center position-relative">
                    @if($locked)
                        <div class="lock-overlay">
                            <i class="bi bi-lock-fill"></i>
                            <span>Tidak Ada Akses</span>
                        </div>
                    @endif
                    <div class="mb-3">
                        <i class="bi bi-clipboard-check fs-1 text-danger"></i>
                    </div>
                    <h5 class="card-title">Surat Perintah/Tugas</h5>
                    <ul class="list-unstyled text-start small">
                        <li><i class="bi bi-check-circle text-success"></i> Header & Footer Otomatis</li>
                        <li><i class="bi bi-check-circle text-success"></i> Menimbang & Dasar</li>
                        <li><i class="bi bi-check-circle text-success"></i> Tugas/Perjalanan Dinas</li>
                    </ul>
                    @if($locked)
                        <button type="button" class="btn btn-danger" disabled>
                           <i class="bi bi-lock-fill"></i> Terkunci
                        </button>
                    @else
                        <a href="{{ route('transaction.personal.surat_perintah.create') }}"
                           class="btn btn-danger">
                           <i class="bi bi-plus-circle"></i> Buat Surat
                        </a>
                    @endif
                </div>
            </div>
        </div>

        <!-- Template Surat Kuasa -->
        @php $locked = !$canAccess('suratkuasa'); @endphp
        <div class="col-md-6 col-lg-4 mb-4">
            <div class="card h-100 border-danger {{ $locked ? 'template-locked' : '' }}">
                <div class="card-body text-center position-relative">
                    @if($locked)
                        <div class="lock-overlay">
                            <i class="bi bi-lock-fill"></i>
                            <span>Tidak Ada Akses</span>
                        </div>
                    @endif
                    <div class="mb-3">
                        <i class="bi bi-person-check fs-1 text-danger"></i>
                    </div>
                    <h5 class="card-title">Surat Kuasa</h5>
                    <ul class="list-unstyled text-start small">
                        <li><i class="bi bi-check-circle text-success"></i> Header & Footer Otomatis</li>
                        <li><i class="bi bi-check-circle text-success"></i> Format Kuasa 2 Pihak</li>
                        <li><i class="bi bi-check-circle text-success"></i> Tanda Tangan Pemberi & Penerima</li>
                    </ul>
                    @if($locked)
                        <button type="button" class="btn btn-danger" disabled>
                           <i class="bi bi-lock-fill"></i> Terkunci
                        </button>
                    @else
                        <a href="{{ route('transaction.personal.suratkuasa.create') }}"
                           class="btn btn-danger">
                           <i class="bi bi-plus-circle"></i> Buat Surat
                        </a>
                    @endif
                </div>
            </div>
        </div>

        <!-- Template Surat Undangan -->
        @php $locked = !$canAccess('surat_undangan'); @endphp
        <div class="col-md-6 col-lg-4 mb-4">
            <div class="card h-100 border-info {{ $locked ? 'template-locked' : '' }}">
                <div class="card-body text-center position-relative">
                    @if($locked)
                        <div class="lock-overlay">
                            <i class="bi bi-lock-fill"></i>
                            <span>Tidak Ada Akses</span>
                        </div>
                    @endif
                    <div class="mb-3">
                        <i class="bi bi-calendar-event fs-1 text-info"></i>
                    </div>
                    <h5 class="card-title">Surat Undangan</h5>
                    <ul class="list-unstyled text-start small">
                        <li><i class="bi bi-check-circle text-success"></i> Header & Footer Otomatis</li>
                        <li><i class="bi bi-check-circle text-success"></i> Nomor, Sifat, Lampiran, Perihal</li>
                        <li><i class="bi bi-check-circle text-success"></i> Daftar Undangan Opsional</li>
                    </ul>
                    @if($locked)
                        <button type="button" class="btn btn-info" disabled>
                           <i class="bi bi-lock-fill"></i> Terkunci
                        </button>
                    @else
                        <a href="{{ route('transaction.personal.surat_undangan.create') }}"
                           class="btn btn-info">
                           <i class="bi bi-plus-circle"></i> Buat Surat
                        </a>
                    @endif
                </div>
            </div>
        </div>

        <!-- Template Surat Panggilan -->
        @php $locked = !$canAccess('surat_panggilan'); @endphp
        <div class="col-md-6 col-lg-4 mb-4">
            <div class="card h-100 border-secondary {{ $locked ? 'template-locked' : '' }}">
                <div class="card-body text-center position-relative">
                    @if($locked)
                        <div class="lock-overlay">
                            <i class="bi bi-lock-fill"></i>
                            <span>Tidak Ada Akses</span>
                        </div>
                    @endif
                    <div class="mb-3">
                        <i class="bi bi-telephone-forward fs-1 text-secondary"></i>
                    </div>
                    <h5 class="card-title">Surat Panggilan</h5>
                    <ul class="list-unstyled text-start small">
                        <li><i class="bi bi-check-circle text-success"></i> Header & Footer Otomatis</li>
                        <li><i class="bi bi-check-circle text-success"></i> Nomor Otomatis (001/bln/thn)</li>
                        <li><i class="bi bi-check-circle text-success"></i> Pilih Hari, Tanggal & Jam</li>
                    </ul>
                    @if($locked)
                        <button type="button" class="btn btn-secondary" disabled>
                           <i class="bi bi-lock-fill"></i> Terkunci
                        </button>
                    @else
                        <a href="{{ route('transaction.personal.surat_panggilan.create') }}"
                        class="btn btn-secondary">
                        <i class="bi bi-plus-circle"></i> Buat Surat
                        </a>
                    @endif
                </div>
            </div>
        </div>
        <!-- Template Internal Memo -->
        @php $locked = !$canAccess('memo'); @endphp
        <div class="col-md-6 col-lg-4 mb-4">
            <div class="card h-100 border-dark {{ $locked ? 'template-locked' : '' }}">
                <div class="card-body text-center position-relative">
                    @if($locked)
                        <div class="lock-overlay">
                            <i class="bi bi-lock-fill"></i>
                            <span>Tidak Ada Akses</span>
                        </div>
                    @endif
                    <div class="mb-3">
                        <i class="bi bi-journal-text fs-1 text-dark"></i>
                    </div>
                    <h5 class="card-title">Internal Memo</h5>
                    <ul class="list-unstyled text-start small">
                        <li><i class="bi bi-check-circle text-success"></i> Header & Footer Otomatis</li>
                        <li><i class="bi bi-check-circle text-success"></i> Format Memo Internal Perusahaan</li>
                        <li><i class="bi bi-check-circle text-success"></i> Isi & Penutup Standar</li>
                    </ul>
                    @if($locked)
                        <button type="button" class="btn btn-dark" disabled>
                           <i class="bi bi-lock-fill"></i> Terkunci
                        </button>
                    @else
                        <a href="{{ route('transaction.personal.memo.create') }}"
                        class="btn btn-dark">
                        <i class="bi bi-plus-circle"></i> Buat Surat
                        </a>
                    @endif
                </div>
            </div>
        </div>
        <!-- Template Pengumuman -->
        @php $locked = !$canAccess('pengumuman'); @endphp
        <div class="col-md-6 col-lg-4 mb-4">
            <div class="card h-100 border-primary {{ $locked ? 'template-locked' : '' }}">
                <div class="card-body text-center position-relative">
                    @if($locked)
                        <div class="lock-overlay">
                            <i class="bi bi-lock-fill"></i>
                            <span>Tidak Ada Akses</span>
                        </div>
                    @endif
                    <div class="mb-3">
                        <i class="bi bi-megaphone fs-1 text-primary"></i>
                    </div>
                    <h5 class="card-title">Surat Pengumuman</h5>
                    <ul class="list-unstyled text-start small">
                        <li><i class="bi bi-check-circle text-success"></i> Header & Footer Otomatis</li>
                        <li><i class="bi bi-check-circle text-success"></i> Nomor Otomatis (UM/001/bln/thn)</li>
                        <li><i class="bi bi-check-circle text-success"></i> Space TTD & Stempel Otomatis</li>
                    </ul>
                    @if($locked)
                        <button type="button" class="btn btn-primary" disabled>
                           <i class="bi bi-lock-fill"></i> Terkunci
                        </button>
                    @else
                        <a href="{{ route('transaction.personal.pengumuman.create') }}"
                           class="btn btn-primary">
                           <i class="bi bi-plus-circle"></i> Buat Surat
                        </a>
                    @endif
                </div>
            </div>
        </div>
        <!-- Template Notulen -->
        @php $locked = !$canAccess('notulen'); @endphp
        <div class="col-md-6 col-lg-4 mb-4">
            <div class="card h-100 border-success {{ $locked ? 'template-locked' : '' }}">
                <div class="card-body text-center position-relative">
                    @if($locked)
                        <div class="lock-overlay">
                            <i class="bi bi-lock-fill"></i>
                            <span>Tidak Ada Akses</span>
                        </div>
                    @endif
                    <div class="mb-3">
                        <i class="bi bi-journal-text fs-1 text-success"></i>
                    </div>
                    <h5 class="card-title">Notulen Rapat</h5>
                    <ul class="list-unstyled text-start small">
                        <li><i class="bi bi-check-circle text-success"></i> Header & Footer Otomatis</li>
                        <li><i class="bi bi-check-circle text-success"></i> Tabel Kegiatan Rapat Dinamis</li>
                        <li><i class="bi bi-check-circle text-success"></i> Dokumentasi dengan Upload Gambar</li>
                    </ul>
                    @if($locked)
                        <button type="button" class="btn btn-success" disabled>
                           <i class="bi bi-lock-fill"></i> Terkunci
                        </button>
                    @else
                        <a href="{{ route('transaction.personal.notulen.create') }}"
                           class="btn btn-success">
                           <i class="bi bi-plus-circle"></i> Buat Surat
                        </a>
                    @endif
                </div>
            </div>
        </div>
        <!-- Template Berita Acara  -->
        @php $locked = !$canAccess('beritaacara'); @endphp
        <div class="col-md-6 col-lg-4 mb-4">
            <div class="card h-100 border-warning {{ $locked ? 'template-locked' : '' }}">
                <div class="card-body text-center position-relative">
                    @if($locked)
                        <div class="lock-overlay">
                            <i class="bi bi-lock-fill"></i>
                            <span>Tidak Ada Akses</span>
                        </div>
                    @endif
                    <div class="mb-3">
                        <i class="bi bi-file-earmark-ruled fs-1 text-warning"></i>
                    </div>
                    <h5 class="card-title">Berita Acara</h5>
                    <ul class="list-unstyled text-start small">
                        <li><i class="bi bi-check-circle text-success"></i> Header & Footer Otomatis</li>
                        <li><i class="bi bi-check-circle text-success"></i> 2 Pihak (Pejabat & Pihak Lain)</li>
                        <li><i class="bi bi-check-circle text-success"></i> Daftar Kegiatan Dinamis</li>
                    </ul>
                    @if($locked)
                        <button type="button" class="btn btn-warning" disabled>
                           <i class="bi bi-lock-fill"></i> Terkunci
                        </button>
                    @else
                        <a href="{{ route('transaction.personal.beritaacara.create') }}"
                           class="btn btn-warning">
                           <i class="bi bi-plus-circle"></i> Buat Surat
                        </a>
                    @endif
                </div>
            </div>
        </div>
<!-- Template Formulir Disposisi -->
@php $locked = !$canAccess('suratdisposisi'); @endphp
<div class="col-md-6 col-lg-4 mb-4">
    <div class="card h-100 border-dark {{ $locked ? 'template-locked' : '' }}">
        <div class="card-body text-center position-relative">
            @if($locked)
                <div class="lock-overlay">
                    <i class="bi bi-lock-fill"></i>
                    <span>Tidak Ada Akses</span>
                </div>
            @endif
            <div class="mb-3">
                <i class="bi bi-file-earmark-ruled fs-1 text-dark"></i>
            </div>
            <h5 class="card-title">Formulir Disposisi</h5>
            <ul class="list-unstyled text-start small">
                <li><i class="bi bi-check-circle text-success"></i> Header & Footer Otomatis</li>
                <li><i class="bi bi-check-circle text-success"></i> Logo Customizable (Klinik/Lab/PT)</li>
                <li><i class="bi bi-check-circle text-success"></i> 2 Kolom (Pembuat & Disposisi)</li>
                <li><i class="bi bi-check-circle text-success"></i> Diteruskan Kepada Dinamis</li>
            </ul>
            @if($locked)
                <button type="button" class="btn btn-dark" disabled>
                   <i class="bi bi-lock-fill"></i> Terkunci
                </button>
            @else
                <a href="{{ route('transaction.personal.suratdisposisi.create') }}"
                   class="btn btn-dark">
                   <i class="bi bi-plus-circle"></i> Buat Surat
                </a>
            @endif
        </div>
    </div>
</div>

        <!-- Template Surat Keputusan -->
        @php $locked = !$canAccess('surat_keputusan'); @endphp
        <div class="col-md-6 col-lg-4 mb-4">
            <div class="card h-100 border-info {{ $locked ? 'template-locked' : '' }}">
                <div class="card-body text-center position-relative">
                    @if($locked)
                        <div class="lock-overlay">
                            <i class="bi bi-lock-fill"></i>
                            <span>Tidak Ada Akses</span>
                        </div>
                    @endif
                    <div class="mb-3">
                        <i class="bi bi-file-earmark-check fs-1 text-info"></i>
                    </div>
                    <h5 class="card-title">Surat Keputusan</h5>
                    <ul class="list-unstyled text-start small">
                        <li><i class="bi bi-check-circle text-success"></i> Header & Footer Otomatis</li>
                        <li><i class="bi bi-check-circle text-success"></i> Menimbang & Mengingat Dinamis</li>
                        <li><i class="bi bi-check-circle text-success"></i> Isi Keputusan Fleksibel</li>
                        <li><i class="bi bi-check-circle text-success"></i> Lampiran Opsional</li>
                    </ul>
                    @if($locked)
                        <button type="button" class="btn btn-info" disabled>
                           <i class="bi bi-lock-fill"></i> Terkunci
                        </button>
                    @else
                        <a href="{{ route('transaction.personal.surat_keputusan.create') }}"
                        class="btn btn-info">
                        <i class="bi bi-plus-circle"></i> Buat Surat
                        </a>
                    @endif
                </div>
            </div>
        </div>

<!-- Template SPO -->
@php $locked = !$canAccess('spo'); @endphp
<div class="col-md-6 col-lg-4 mb-4">
    <div class="card h-100 border-primary {{ $locked ? 'template-locked' : '' }}">
        <div class="card-body text-center position-relative">
            @if($locked)
                <div class="lock-overlay">
                    <i class="bi bi-lock-fill"></i>
                    <span>Tidak Ada Akses</span>
                </div>
            @endif
            <div class="mb-3">
                <i class="bi bi-clipboard-check fs-1 text-primary"></i>
            </div>
            <h5 class="card-title">Standar Prosedur Operasional (SPO)</h5>
            <ul class="list-unstyled text-start small">
                <li><i class="bi bi-check-circle text-success"></i> Header & Footer Otomatis</li>
                <li><i class="bi bi-check-circle text-success"></i> Upload Bagan Alir</li>
                <li><i class="bi bi-check-circle text-success"></i> Rekaman Histori Perubahan</li>
            </ul>
            @if($locked)
                <button type="button" class="btn btn-primary" disabled>
                   <i class="bi bi-lock-fill"></i> Terkunci
                </button>
            @else
                <a href="{{ route('transaction.personal.spo.create') }}"
                   class="btn btn-primary">
                   <i class="bi bi-plus-circle"></i> Buat Surat
                </a>
            @endif
        </div>
    </div>
</div>

<!-- Template IK (Instruksi Kerja) -->
@php $locked = !$canAccess('ik'); @endphp
<div class="col-md-6 col-lg-4 mb-4">
    <div class="card h-100 border-success {{ $locked ? 'template-locked' : '' }}">
        <div class="card-body text-center position-relative">
            @if($locked)
                <div class="lock-overlay">
                    <i class="bi bi-lock-fill"></i>
                    <span>Tidak Ada Akses</span>
                </div>
            @endif
            <div class="mb-3">
                <i class="bi bi-journal-check fs-1 text-success"></i>
            </div>
            <h5 class="card-title">Instruksi Kerja (IK)</h5>
            <ul class="list-unstyled text-start small">
                <li><i class="bi bi-check-circle text-success"></i> Header &amp; Footer Otomatis</li>
                <li><i class="bi bi-check-circle text-success"></i> Tabel Metode / Sampel / Reagen</li>
                <li><i class="bi bi-check-circle text-success"></i> Tabel Bahan Kontrol / Kalibrator</li>
                <li><i class="bi bi-check-circle text-success"></i> Sub-prosedur 5.1 – 5.11</li>
            </ul>
            @if($locked)
                <button type="button" class="btn btn-primary" disabled>
                   <i class="bi bi-lock-fill"></i> Terkunci
                </button>
            @else
                <a href="{{ route('transaction.personal.ik.create') }}"
                   class="btn btn-primary">
                   <i class="bi bi-plus-circle"></i> Buat IK
                </a>
            @endif
        </div>
    </div>
</div>

<!-- Template Proposal Marketing -->
@php $locked = !$canAccess('proposalmarketing'); @endphp
<div class="col-md-6 col-lg-4 mb-4">
    <div class="card h-100 border-danger {{ $locked ? 'template-locked' : '' }}">
        <div class="card-body text-center position-relative">
            @if($locked)
                <div class="lock-overlay">
                    <i class="bi bi-lock-fill"></i>
                    <span>Tidak Ada Akses</span>
                </div>
            @endif
            <div class="mb-3">
                <i class="bi bi-file-earmark-medical fs-1 text-danger"></i>
            </div>
            <h5 class="card-title">Proposal Marketing CSR</h5>
            <ul class="list-unstyled text-start small">
                <li><i class="bi bi-check-circle text-success"></i> Header & Footer Otomatis</li>
                <li><i class="bi bi-check-circle text-success"></i> Rich Text Editor (Bold, List, dll)</li>
                <li><i class="bi bi-check-circle text-success"></i> Tabel Definisi & Paket (Merge Cell)</li>
                <li><i class="bi bi-check-circle text-success"></i> Tanda Tangan Digital</li>
            </ul>
            @if($locked)
                <button type="button" class="btn btn-danger" disabled>
                   <i class="bi bi-lock-fill"></i> Terkunci
                </button>
            @else
                <a href="{{ route('transaction.personal.proposalmarketing.create') }}"
                   class="btn btn-danger">
                   <i class="bi bi-plus-circle"></i> Buat Proposal
                </a>
            @endif
        </div>
    </div>
</div>

<!-- Template Proposal Marketing MCU -->
@php $locked = !$canAccess('proposalmcu'); @endphp
<div class="col-md-6 col-lg-4 mb-4">
    <div class="card h-100 border-info {{ $locked ? 'template-locked' : '' }}">
        <div class="card-body text-center position-relative">
            @if($locked)
                <div class="lock-overlay">
                    <i class="bi bi-lock-fill"></i>
                    <span>Tidak Ada Akses</span>
                </div>
            @endif
            <div class="mb-3">
                <i class="bi bi-file-earmark-medical fs-1 text-info"></i>
            </div>
            <h5 class="card-title">Proposal Marketing MCU</h5>
            <ul class="list-unstyled text-start small">
                <li><i class="bi bi-check-circle text-success"></i> Header & Footer Otomatis</li>
                <li><i class="bi bi-check-circle text-success"></i> Isi Surat & Lampiran Definisi Baku (Bisa Diedit)</li>
                <li><i class="bi bi-check-circle text-success"></i> Tanda Tangan Digital</li>
            </ul>
            @if($locked)
                <button type="button" class="btn btn-info" disabled>
                   <i class="bi bi-lock-fill"></i> Terkunci
                </button>
            @else
                <a href="{{ route('transaction.personal.proposalmcu.create') }}"
                   class="btn btn-info">
                   <i class="bi bi-plus-circle"></i> Buat Proposal
                </a>
            @endif
        </div>
    </div>
</div>
 
    </div>
    </div>

@endsection

@push('style')
<style>
.card {
    transition: transform 0.2s, box-shadow 0.2s;
}
.card:hover:not(.border-secondary) {
    transform: translateY(-5px);
    box-shadow: 0 4px 8px rgba(0,0,0,0.2);
}

/* ==== Lock/unlock template berdasarkan akses departemen ==== */
.card.template-locked {
    opacity: 0.55;
    filter: grayscale(0.6);
    pointer-events: none; /* mencegah klik pada seluruh isi card, termasuk link */
    user-select: none;
}
.card.template-locked:hover {
    transform: none;
    box-shadow: none;
}
.lock-overlay {
    position: absolute;
    top: 8px;
    right: 8px;
    background: rgba(33, 37, 41, 0.85);
    color: #fff;
    padding: 4px 10px;
    border-radius: 20px;
    font-size: 0.75rem;
    display: flex;
    align-items: center;
    gap: 4px;
    z-index: 2;
}
</style>
@endpush