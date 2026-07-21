@extends('layout.main')

@section('content')
<x-breadcrumb :values="[__('menu.transaction.menu'), 'Surat Pribadi', 'Proposal Marketing CSR', 'Buat']" />

@if ($errors->any())
    <div class="alert alert-danger alert-dismissible fade show">
        <strong>Terjadi Kesalahan!</strong>
        <ul class="mb-0">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

<div class="card mb-4">
    <form action="{{ route('transaction.personal.proposalmarketing.store') }}" method="POST" enctype="multipart/form-data" id="formProposalMarketing">
        @csrf

        <div class="card-header"><h5>Buat Proposal Marketing CSR</h5></div>

        <div class="card-body row">

            {{-- ===== HEADER ===== --}}
            <div class="col-12 mb-3"><h6 class="border-bottom pb-2">Header Surat</h6></div>

            <div class="col-md-4 mb-3">
                <label class="form-label">Kop Surat <span class="text-danger">*</span></label>
                <select class="form-select @error('kop_type') is-invalid @enderror" name="kop_type" required>
                    <option value="">-- Pilih Kop --</option>
                    <option value="klinik" {{ old('kop_type')=='klinik'?'selected':'' }}>Klinik</option>
                    <option value="lab"    {{ old('kop_type','lab')=='lab'?'selected':'' }}>Laboratorium</option>
                    <option value="pt"     {{ old('kop_type')=='pt'?'selected':'' }}>PT</option>
                </select>
                @error('kop_type')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            <div class="col-md-4 mb-3">
                <x-input-form name="tempat_tanggal" label="Tempat" placeholder="Surabaya"
                    :value="old('tempat_tanggal','Surabaya')" />
                <small class="text-muted">Akan ditampilkan rata kanan di PDF (mengikuti tanggal).</small>
            </div>

            <div class="col-md-4 mb-3">
                <x-input-form name="tanggal" type="date" label="Tanggal"
                    :value="old('tanggal', date('Y-m-d'))" :required="true" />
            </div>

            <div class="col-md-6 mb-3">
                <x-input-form name="nomor" label="Nomor Surat" placeholder="147/GDC/MKT/V/2026"
                    :value="old('nomor')" :required="true" />
            </div>

            <div class="col-md-6 mb-3">
                <x-input-form name="perihal" label="Perihal" placeholder="Penawaran Kerjasama Program CSR"
                    :value="old('perihal','Penawaran Kerjasama Program CSR')" :required="true" />
            </div>

            {{-- ===== TUJUAN ===== --}}
            <div class="col-12 mb-3 mt-2"><h6 class="border-bottom pb-2">Tujuan Surat</h6></div>

            <div class="col-md-6 mb-3">
                <x-input-form name="nama_tujuan" label="Nama Perusahaan/Instansi" placeholder="Surabaya Taipei School (STS)"
                    :value="old('nama_tujuan')" :required="true" />
            </div>

            <div class="col-md-3 mb-3">
                <x-input-form name="alamat_tujuan" label="Alamat" placeholder="Jl. Cokroaminoto, DR. Soetomo"
                    :value="old('alamat_tujuan')" />
            </div>

            <div class="col-md-3 mb-3">
                <x-input-form name="kota_tujuan" label="Kota" placeholder="Surabaya"
                    :value="old('kota_tujuan')" />
            </div>

            {{-- ===== ISI SURAT ===== --}}
            <div class="col-12 mb-3 mt-2"><h6 class="border-bottom pb-2">Isi Surat</h6></div>

            <div class="col-12 mb-3">
                <label class="form-label">Isi Surat <span class="text-danger">*</span></label>
                <div id="editor-isi" style="height:350px; background:white;"></div>
                <input type="hidden" name="isi_surat" id="input-isi" value="{{ old('isi_surat') }}">
                <small class="text-muted">
                    Template baku CSR sudah terisi otomatis. Placeholder <strong>[Nama Perusahaan/Instansi]</strong> akan otomatis terganti dengan isian field "Nama Perusahaan/Instansi" saat PDF dibuat — tidak perlu diganti manual. Gunakan toolbar untuk format bold, list, heading, dll. Setiap paragraf otomatis menjorok (indent baris pertama) di hasil PDF, jadi tidak perlu menambahkan spasi/tab manual di awal kalimat — cukup tekan Enter untuk paragraf baru.
                </small>
            </div>

            {{-- ===== PENUTUP ===== --}}
            <div class="col-12 mb-3 mt-2"><h6 class="border-bottom pb-2">Penutup</h6></div>

            <div class="col-12 mb-3">
                <label class="form-label">Kalimat Penutup</label>
                <div id="editor-penutup" style="height:120px; background:white;"></div>
                <input type="hidden" name="penutup" id="input-penutup" value="{{ old('penutup') }}">
                <small class="text-muted">Kalimat "Atas perhatian dan kerjasamanya kami mengucapkan Terimakasih." akan otomatis ditambahkan setelah data PIC di PDF, tidak perlu ditulis di sini.</small>
            </div>

            {{-- ===== PIC ===== --}}
            <div class="col-12 mb-3 mt-2"><h6 class="border-bottom pb-2">PIC Marketing</h6></div>

            <div class="col-md-4 mb-3">
                <x-input-form name="nama_pic" label="Nama PIC Marketing" placeholder="Nama Lengkap"
                    :value="old('nama_pic')" />
            </div>
            <div class="col-md-4 mb-3">
                <x-input-form name="jabatan_pic" label="Jabatan PIC" placeholder="Staf Marketing Perusahaan"
                    :value="old('jabatan_pic','Staf Marketing Perusahaan')" />
            </div>
            <div class="col-md-4 mb-3">
                <x-input-form name="pic_hp" label="No. HP PIC" placeholder="08xx-xxxx-xxxx"
                    :value="old('pic_hp')" />
            </div>
            <div class="col-md-4 mb-3">
                <x-input-form name="pic_email" label="Email PIC" placeholder="marketing@email.com"
                    :value="old('pic_email')" />
            </div>
            <div class="col-12 mb-3">
                <small class="text-muted">Jika dikosongkan, kontak yang ditampilkan di PDF akan otomatis menggunakan data Supervisor Marketing baku (AMELIA DIAN ARTANTI / 087702766757 / marketingspv.trisensa@gmail.com).</small>
            </div>

            {{-- ===== SUPERVISOR ===== --}}
            <div class="col-12 mb-3 mt-2"><h6 class="border-bottom pb-2">Supervisor Marketing</h6></div>

            <div class="col-md-6 mb-3">
                <x-input-form name="nama_spv" label="Nama Supervisor" placeholder="Nama SPV Marketing"
                    :value="old('nama_spv','AMELIA DIAN ARTANTI')" />
            </div>
            <div class="col-md-6 mb-3">
                <x-input-form name="jabatan_spv" label="Jabatan SPV" placeholder="Supervisor Marketing"
                    :value="old('jabatan_spv','Supervisor Marketing')" />
            </div>

            {{-- ===== TTD DIGITAL ===== --}}
            <div class="col-12 mb-3 mt-2"><h6 class="border-bottom pb-2">Tanda Tangan Digital</h6></div>

            <div class="col-md-6 mb-3">
                <label class="form-label">TTD PIC Marketing</label>
                <div class="signature-container">
                    <canvas id="signaturePadPic" class="signature-pad"></canvas>
                </div>
                <input type="hidden" name="ttd_pic" id="ttd_pic_input" value="{{ old('ttd_pic') }}">
                <div class="mt-2">
                    <button type="button" class="btn btn-sm btn-warning" onclick="clearSig(window.sigPic,'ttd_pic_input')">
                        <i class="bi bi-eraser"></i> Hapus Tanda Tangan
                    </button>
                </div>
                <small class="text-muted">Tanda tangan langsung di area canvas di atas.</small>
                @error('ttd_pic')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
            </div>

            <div class="col-md-6 mb-3">
                <label class="form-label">TTD Supervisor Marketing</label>
                <div class="signature-container">
                    <canvas id="signaturePadSpv" class="signature-pad"></canvas>
                </div>
                <input type="hidden" name="ttd_spv" id="ttd_spv_input" value="{{ old('ttd_spv') }}">
                <div class="mt-2">
                    <button type="button" class="btn btn-sm btn-warning" onclick="clearSig(window.sigSpv,'ttd_spv_input')">
                        <i class="bi bi-eraser"></i> Hapus Tanda Tangan
                    </button>
                </div>
                <small class="text-muted">Tanda tangan langsung di area canvas di atas.</small>
                @error('ttd_spv')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
            </div>

            {{-- ===== LAMPIRAN DEFINISI (tabel terstruktur) ===== --}}
            <div class="col-12 mb-3 mt-2"><h6 class="border-bottom pb-2">Lampiran: Definisi dan Fungsi Pemeriksaan</h6></div>

            <div class="col-12 mb-3">
                <x-input-form name="judul_lampiran_definisi" label="Judul Lampiran Definisi"
                    placeholder="Lampiran Definisi dan Fungsi Pemeriksaan"
                    :value="old('judul_lampiran_definisi','Lampiran Definisi dan Fungsi Pemeriksaan')" />
            </div>
            <div class="col-12 mb-3">
                <label class="form-label">Warna Header Tabel Definisi</label>
                <input type="color" class="form-control form-control-color"
                    name="lampiran_definisi_header_color"
                    value="{{ old('lampiran_definisi_header_color', '#d3d3d3') }}"
                    title="Pilih warna header tabel definisi"
                    style="width:80px;">
            </div>

            <div class="col-12 mb-3">
                <label class="form-label">Tabel Definisi (Jenis Pemeriksaan / Definisi / Fungsi)</label>
                <small class="text-muted d-block mb-2">Baris di bawah sudah terisi template baku, bisa ditambah/dihapus/diedit sesuai kebutuhan.</small>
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
                        <tbody id="tabel-definisi-body"></tbody>
                    </table>
                </div>
                <button type="button" class="btn btn-sm btn-outline-primary" id="add-definisi-row">
                    <i class="bi bi-plus-circle"></i> Tambah Baris
                </button>
            </div>

            {{-- ===== LAMPIRAN PAKET (multi-paket, tabel No/Nama/Harga merge) ===== --}}
            <div class="col-12 mb-3 mt-2">
                <div class="d-flex justify-content-between align-items-center border-bottom pb-2">
                    <h6 class="mb-0">Lampiran: Harga Paket</h6>
                    <button type="button" class="btn btn-sm btn-outline-primary" id="add-paket">
                        <i class="bi bi-plus-circle"></i> Tambah Paket
                    </button>
                </div>
            </div>

            <div class="col-12 mb-3">
                <x-input-form name="judul_lampiran_paket" label="Judul Lampiran Paket"
                    placeholder="Harga Paket CSR"
                    :value="old('judul_lampiran_paket','Harga Paket CSR')" />
            </div>

            <div class="col-12" id="paket-wrapper"></div>

            {{-- ===== LAMPIRAN TAMBAHAN ===== --}}
            <div class="col-12 mb-3 mt-2">
                <div class="d-flex justify-content-between align-items-center border-bottom pb-2">
                    <h6 class="mb-0">Lampiran Tambahan (Opsional)</h6>
                    <button type="button" class="btn btn-sm btn-outline-primary" id="add-lampiran">
                        <i class="bi bi-plus-circle"></i> Tambah Lampiran
                    </button>
                </div>
            </div>
            <div class="col-12" id="lampiran-wrapper"></div>

        </div>

        <div class="card-footer">
            <button type="submit" class="btn btn-primary">
                <i class="bi bi-save"></i> Simpan Proposal Marketing CSR
            </button>
            <a href="{{ route('transaction.personal.templates') }}" class="btn btn-secondary">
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

    // ===== Template baku (paten) — isi surat & penutup =====
    const DEFAULT_ISI_SURAT = `<p>Medical Check Up juga dikenal sebagai pemeriksaan fisik atau pemeriksaan kesehatan sebagai deteksi dini melalui tes rutin yang dilakukan oleh dokter atau profesional medis untuk menilai kesehatan seseorang.</p><p>Dalam rangka meningkatkan derajat kesehatan sumber daya manusia pada umumnya dan khususnya di lingkup pekerjaan, kami Klinik Utama Gleneagles Surabaya yang beralamat di Jalan TAIS Nasution No 5 Surabaya mengajukan penawaran kerjasama program CSR dengan <strong>[Nama Perusahaan/Instansi]</strong>.</p><p>Kami memberikan pelayanan Medical Check Up dengan menggunakan perangkat teknologi yang canggih dan didukung oleh pelayanan laboratorium, Radiologi dan Kardiografi serta berkomitmen untuk senantiasa memberikan mutu pelayanan terbaik dengan mengutamakan kecepatan, keramahan, keakuratan serta tanggap terhadap kebutuhan pelanggan.</p><p>Hasil pemeriksaan Medical Check Up Klinik Utama Gleneagles Surabaya dapat direkomendasikan untuk pemeriksaan kesehatan di 3 (tiga) negara selain Indonesia, yaitu Singapore, Malaysia dan China.</p><p>Adapun pelayanan CSR Medical Check Up yang ada di Klinik Utama Gleneagles Surabaya dengan ketentuan sebagai berikut:</p><p><strong>Medical Check Up untuk kegiatan CSR</strong></p><ul><li>Target: peserta (yang mendaftar melalui PIC penyelenggara kegiatan CSR)</li><li>Pelaksanaan CSR dapat dilakukan maksimal 3x kegiatan selama masa perjanjian kerjasama</li><li>Jadwal kegiatan CSR ditentukan oleh pihak Klinik Utama Gleneagles dengan persetujuan dari penyelenggara CSR</li><li>Harga paket mengikuti ketentuan minimum publish rate dari Klinik Utama Gleneagles Surabaya</li><li><strong>Jumlah peserta minimal 100 dan maksimal 500 untuk 1 kali kegiatan CSR</strong></li><li><strong>Hasil diberikan dalam bentuk soft copy</strong></li><li>Pelunasan CSR dilakukan maksimal 2 minggu setelah hasil CSR diberikan ke <strong>[Nama Perusahaan/Instansi]</strong></li><li><strong>Kami memberikan discount sebesar 10%-25% untuk transaksi pemeriksaan tambahan saat hari H</strong></li><li><strong>Fasilitas CASH BACK 5% dari total jumlah omset pemeriksaan diluar paket harga khusus.</strong></li><li>Pengembalian CASH BACK akan kami berikan apabila semua tagihan sudah dilunasi.</li><li>Minimum Harga Paket yang boleh dipublish (Public Rate) adalah <strong>Rp 360.000,-</strong></li></ul>`;

    const DEFAULT_PENUTUP = `<p>Demikian surat penawaran ini kami sampaikan, besar harapan kami untuk dapat bekerja sama dengan <strong>[Nama Perusahaan/Instansi]</strong>. Apabila ada hal-hal yang perlu dibicarakan lebih lanjut, kami persilahkan menghubungi:</p>`;

    // ===== Template baku (paten) — lampiran definisi & fungsi pemeriksaan =====
    const DEFAULT_LAMPIRAN_DEFINISI = [
        { jenis: 'Darah Lengkap', definisi: 'analisis darah yang mencakup penghitungan sel darah merah, sel darah putih, dan trombosit, serta pengukuran kadar hemoglobin dan hematokrit.', fungsi: 'mengevaluasi kesehatan umum, mengidentifikasi infeksi, anemia, dan gangguan darah lainnya.', merge_above: false },
        { jenis: 'SGOT (Serum Glutamic Oxaloacetic Transaminase)', definisi: 'enzim hati yang ditemukan dalam darah.', fungsi: 'menilai kerusakan hati dan mendiagnosis penyakit hati seperti hepatitis.', merge_above: false },
        { jenis: 'SGPT (Serum Glutamic Pyruvic Transaminase)', definisi: '', fungsi: '', merge_above: true },
        { jenis: 'Ureum dan Kreatinin', definisi: 'produk sisa metabolisme yang diekskresikan oleh ginjal. Pemeriksaan ini digunakan untuk menilai fungsi ginjal.', fungsi: 'menilai fungsi ginjal. Kadar ureum dan kreatinin yang tinggi dapat mengindikasikan masalah ginjal.', merge_above: false },
        { jenis: 'LDL (Low-Density Lipoprotein)', definisi: 'kolesterol "buruk," dan kolesterol total mencakup semua jenis kolesterol dalam darah.', fungsi: 'mengevaluasi risiko penyakit jantung. Kadar LDL yang tinggi dapat meningkatkan risiko penyakit jantung.', merge_above: false },
        { jenis: 'Trigliserida', definisi: 'jenis lemak dalam darah.', fungsi: 'menilai risiko penyakit jantung. Tingkat trigliserida yang tinggi dapat menjadi faktor risiko.', merge_above: false },
        { jenis: 'Glukosa Puasa', definisi: 'mengukur kadar gula darah setelah puasa semalam, sedangkan HbA1c mencerminkan kontrol gula darah jangka panjang (3 bulan).', fungsi: 'diagnosis dan pemantauan diabetes. Glukosa puasa menilai kadar gula darah saat itu, sementara HbA1c memberikan gambaran kontrol gula darah jangka panjang.', merge_above: false },
        { jenis: 'Urin Lengkap', definisi: 'analisis urin untuk mengevaluasi komponen seperti protein, sel darah, dan zat lainnya.', fungsi: 'untuk mendeteksi masalah ginjal, infeksi saluran kemih, atau kondisi kesehatan lainnya.', merge_above: false },
        { jenis: 'Elektrokardiografi (EKG)', definisi: 'tes yang merekam aktivitas listrik jantung.', fungsi: 'mengevaluasi fungsi jantung, mendeteksi aritmia, dan mengidentifikasi masalah jantung lainnya.', merge_above: false },
        { jenis: 'Foto Thorax', definisi: 'gambar sinar-X dada.', fungsi: 'mendeteksi gangguan paru-paru, seperti infeksi, kanker, atau cedera.', merge_above: false },
        { jenis: 'USG Abdomen', definisi: 'prosedur medis non-invasif yang menggunakan gelombang suara tinggi (ultrasonografi) untuk menciptakan gambar struktur internal abdomen, seperti hati, ginjal, lambung, usus, kandung kemih, dan organ lainnya.', fungsi: 'mendeteksi adanya gangguan fungsi atau gambaran dari organ internal abdomen.', merge_above: false },
        { jenis: 'Treadmill Test', definisi: 'tes di mana pasien berjalan atau berlari di atas treadmill (alat lari bergerak) sementara aktivitas jantung dan tekanan darah dipantau.', fungsi: 'mengukur sejauh mana jantung dan sistem sirkulasi berfungsi selama aktivitas fisik seperti deteksi iskemik jantung, evaluasi stamina seseorang, mengetahui kondisi tekanan darah saat aktivitas, mengetahui listrik jantung seseorang saat aktivitas.', merge_above: false },
        { jenis: 'HBSAG (Hepatitis B Surface Antigen)', definisi: 'tes darah yang digunakan untuk mendeteksi keberadaan Virus Hepatitis B.', fungsi: 'mendeteksi penyakit Hepatitis B.', merge_above: false },
        { jenis: 'CEA (Carcinoembryonic Antigen)', definisi: 'tes darah yang mengukur kadar CEA dalam darah pasien.', fungsi: 'pengawasan kanker, pemeriksaan kanker kolorektal, pemantauan metastase, evaluasi tumor lain, evaluasi kanker paru.', merge_above: false },
        { jenis: 'Pap Smear', definisi: 'pemeriksaan di mana dokter atau perawat mengambil sampel sel-sel dari leher rahim (serviks) untuk kemudian dianalisis di laboratorium.', fungsi: 'mendeteksi perubahan sel-sel yang dapat mengindikasikan adanya kanker serviks atau kondisi prekanker.', merge_above: false },
    ];

    const toolbarOptions = [
        [{ 'header': [1, 2, 3, 4, 5, 6, false] }],
        ['bold', 'italic', 'underline', 'strike'],
        [{ 'color': [] }, { 'background': [] }],
        [{ 'list': 'ordered'}, { 'list': 'bullet' }],
        [{ 'indent': '-1'}, { 'indent': '+1' }],
        [{ 'align': [] }],
        ['link', 'blockquote'],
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
        const q = new Quill('#' + containerId, {
            theme: 'snow',
            modules: { toolbar },
            placeholder: options.placeholder || 'Ketik di sini...'
        });
        const inp = document.getElementById(inputId);
        if (inp && inp.value) {
            q.root.innerHTML = inp.value;
        } else if (options.defaultHtml) {
            q.root.innerHTML = options.defaultHtml;
            if (inp) inp.value = options.defaultHtml;
        }
        q.on('text-change', () => { if (inp) inp.value = q.root.innerHTML; });
        return q;
    }

    // Init editor isi & penutup, dengan template baku sebagai default
    initQuill('editor-isi',     'input-isi',     { placeholder: 'Tulis isi surat... (tekan Enter untuk paragraf baru, otomatis menjorok)', defaultHtml: DEFAULT_ISI_SURAT });
    initQuill('editor-penutup', 'input-penutup', { placeholder: 'Tulis penutup...', defaultHtml: DEFAULT_PENUTUP });

    // ===== Tabel Definisi (Jenis / Definisi / Fungsi) =====
    let defIdx = 0;
    function addDefinisiRow(val = {}) {
    const tbody = document.getElementById('tabel-definisi-body');
    const tr = document.createElement('tr');
    const mergeChecked = val.merge_above ? 'checked' : '';
    tr.innerHTML = `
        <td>
            <input type="text" class="form-control mb-1" name="lampiran_definisi[${defIdx}][jenis]"
                placeholder="Darah Lengkap" value="${val.jenis || ''}">
            <div class="form-check mt-1">
                <input class="form-check-input merge-check" type="checkbox"
                    name="lampiran_definisi[${defIdx}][merge_above]" value="1" ${mergeChecked}
                    id="merge-${defIdx}">
                <label class="form-check-label text-muted small" for="merge-${defIdx}">
                    Gabungkan Def &amp; Fungsi dengan baris di atas
                </label>
            </div>
        </td>
        <td><textarea class="form-control" name="lampiran_definisi[${defIdx}][definisi]"
            rows="2" placeholder="Definisi...">${val.definisi || ''}</textarea></td>
        <td><textarea class="form-control" name="lampiran_definisi[${defIdx}][fungsi]"
            rows="2" placeholder="Fungsi...">${val.fungsi || ''}</textarea></td>
        <td class="text-center align-middle">
            <button type="button" class="btn btn-sm btn-outline-danger remove-row">
                <i class="bi bi-trash"></i>
            </button>
        </td>
    `;
    // Saat checkbox merge dicentang, disable textarea di/atas di bawah baris ini (visual hint)
    tr.querySelector('.merge-check').addEventListener('change', function() {
        const defArea = tr.querySelector('textarea[name*="[definisi]"]');
        const funArea = tr.querySelector('textarea[name*="[fungsi]"]');
        defArea.disabled = this.checked;
        funArea.disabled = this.checked;
        if (this.checked) { defArea.value = ''; funArea.value = ''; }
    });
    if (val.merge_above) {
        tr.querySelector('textarea[name*="[definisi]"]').disabled = true;
        tr.querySelector('textarea[name*="[fungsi]"]').disabled   = true;
    }
    tbody.appendChild(tr);
    defIdx++;
}
    document.getElementById('add-definisi-row').addEventListener('click', addDefinisiRow);
    // baris awal — prefill dengan template baku (bisa diedit/ditambah/dihapus)
    DEFAULT_LAMPIRAN_DEFINISI.forEach(row => addDefinisiRow(row));

    // ===== Lampiran Paket (multi-paket) =====
    let pakIdx = 0;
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
    // paket awal
    addPaketBlock();
// ↓ TAMBAH function renumber di sini
    function renumberPaket() {
        document.querySelectorAll('#paket-wrapper .paket-block').forEach(function(block, index) {
            const header = block.querySelector('.card-header strong');
            if (header) header.textContent = 'Paket ' + (index + 1);
        });
    }

    // ↓ Ganti event listener lama dengan ini
    document.addEventListener('click', function (e) {
        if (e.target.closest('.remove-paket')) {
            e.target.closest('.paket-block').remove();
            renumberPaket(); // ← ini yang bikin nomor paket reset
        }
        if (e.target.closest('.remove-row')) {
            e.target.closest('tr').remove();
        }
    });

    // ===== Lampiran Tambahan (opsional, tetap pakai Quill + table) =====
    let lampIdx = 0;
    document.getElementById('add-lampiran').addEventListener('click', function () {
        const wrapper = document.getElementById('lampiran-wrapper');
        const div = document.createElement('div');
        div.className = 'card mb-3 lampiran-extra';
        div.innerHTML = `
            <div class="card-header d-flex justify-content-between">
                <strong>Lampiran Tambahan ${lampIdx + 1}</strong>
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
        initQuill('editor-extra-' + lampIdx, 'input-extra-' + lampIdx, { table: true, placeholder: 'Bisa berupa teks maupun tabel (blok sel → klik kanan → Merge).' });
        lampIdx++;
    });

    document.addEventListener('click', function (e) {
        if (e.target.closest('.remove-lamp')) {
            e.target.closest('.lampiran-extra').remove();
        }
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