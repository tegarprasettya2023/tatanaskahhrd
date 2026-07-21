<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Proposal Marketing CSR - {{ $pm->nomor ?? '' }}</title>
    <style>
        @page {
            margin-top: 110px;
            margin-bottom: 70px;
            margin-left: 20mm;
            margin-right: 15mm;
        }

        body {
            font-family: 'Arial', sans-serif;
            font-size: 10px;
            line-height: 1.5;
            margin: 0;
            padding: 0;
            color: #000;
        }

        /* ===== HEADER & FOOTER FIXED ===== */
        .header {
            position: fixed;
            top: -110px;
            left: -20mm;
            right: -15mm;
            width: auto;
            height: 90px;
            z-index: 1000;
        }
        .header img {
            width: 100%;
            height: 90px;
            object-fit: cover;
            display: block;
        }

        .footer {
            position: fixed;
            bottom: -70px;
            left: 0;
            right: 0;
            width: 100%;
            height: 50px;
            z-index: 1000;
        }
        .footer img {
            width: 100%;
            height: 40px;
            object-fit: cover;
            display: block;
        }

        /* ===== SURAT UTAMA ===== */
        .content { margin: 0; }

        .info-table {
            width: 100%;
            border-collapse: collapse;
            border-spacing: 0;
            margin: 0 0 10px 0;
        }
        .info-table td {
            border: none;
            padding: 2px 4px;
            vertical-align: top;
            font-size: 10px;
        }
        .info-label { width: 70px; padding-left: 0; }
        .info-colon { width: 12px; }
        .info-value { }
        .text-right { text-align: right; }

        .kepada-block {
            margin: 10px 0;
            padding: 0;
            font-size: 10px;
        }

        .isi-surat {
            font-size: 10px;
            text-align: justify;
            line-height: 1.6;
            margin: 10px 0;
        }

        /* Setiap paragraf menjorok di baris pertama, seperti Word */
        .isi-surat p { margin: 0 0 8px 0; text-align: justify; text-indent: 30px; }
        .isi-surat ul { margin: 5px 0 5px 20px; padding: 0; }
        .isi-surat ol { margin: 5px 0 5px 20px; padding: 0; }
        .isi-surat li { margin-bottom: 3px; }
        .isi-surat strong { font-weight: bold; }
        .isi-surat em { font-style: italic; }
        .isi-surat u { text-decoration: underline; }
        .isi-surat h1 { font-size: 13px; font-weight: bold; margin: 10px 0 5px; text-indent: 0; }
        .isi-surat h2 { font-size: 12px; font-weight: bold; margin: 8px 0 4px; text-indent: 0; }
        .isi-surat h3 { font-size: 11px; font-weight: bold; margin: 6px 0 3px; text-indent: 0; }
        .isi-surat .ql-align-center { text-align: center; text-indent: 0; }
        .isi-surat .ql-align-right { text-align: right; text-indent: 0; }
        .isi-surat .ql-align-justify { text-align: justify; }
        .isi-surat blockquote {
            border-left: 3px solid #ccc;
            padding-left: 10px;
            margin-left: 0;
            font-style: italic;
            text-indent: 0;
        }
        /* Fungsi indent (+/-) dari toolbar Quill */
        .isi-surat .ql-indent-1 { padding-left: 3em; }
        .isi-surat .ql-indent-2 { padding-left: 6em; }
        .isi-surat .ql-indent-3 { padding-left: 9em; }
        .isi-surat .ql-indent-4 { padding-left: 12em; }
        .isi-surat .ql-indent-5 { padding-left: 15em; }
        .isi-surat .ql-indent-6 { padding-left: 18em; }
        .isi-surat .ql-indent-7 { padding-left: 21em; }
        .isi-surat .ql-indent-8 { padding-left: 24em; }

        .pic-block {
            margin: 10px 0;
            font-size: 10px;
        }
        .pic-table { width: 100%; border-collapse: collapse; }
        .pic-table td { border: none; padding: 1px 4px; vertical-align: top; }
        .pic-label { width: 60px; }
        .pic-colon { width: 10px; }

        .penutup {
            font-size: 10px;
            margin: 10px 0;
        }

        .penutup-akhir {
            font-size: 10px;
            margin: 10px 0;
        }

        /* ===== TTD (tanpa garis/kotak) ===== */
        .ttd-table {
            width: 100%;
            border-collapse: collapse;
            table-layout: fixed;
            margin-top: 20px;
        }
        .ttd-table td {
            border: none;
            padding: 8px 10px;
            vertical-align: top;
            font-size: 10px;
            width: 50%;
        }
        .ttd-label { font-weight: bold; margin-bottom: 3px; height: 14px; line-height: 14px; }
        .ttd-space { height: 60px; }
        .ttd-name { font-weight: bold; text-decoration: underline; }
        .ttd-jabatan { font-size: 9px; }

        /* ===== TTD DIGITAL ===== */
        .ttd-img {
            max-width: 120px;
            max-height: 60px;
            display: block;
            margin: 5px 0;
        }

        /* ===== PAGE BREAK ===== */
        .page-break { page-break-before: always; }

        /* ===== LAMPIRAN ===== */
        .lampiran-header {
            font-size: 11px;
            font-weight: bold;
            margin-bottom: 10px;
            text-align: center;
        }

        .lampiran-isi {
            font-size: 10px;
            text-align: justify;
            line-height: 1.6;
        }
        .lampiran-isi p { margin: 0 0 6px 0; text-align: justify; }
        .lampiran-isi ul { margin: 4px 0 4px 20px; padding: 0; }
        .lampiran-isi ol { margin: 4px 0 4px 20px; padding: 0; }
        .lampiran-isi li { margin-bottom: 3px; }
        .lampiran-isi strong { font-weight: bold; }
        .lampiran-isi em { font-style: italic; }
        .lampiran-isi u { text-decoration: underline; }
        .lampiran-isi .ql-align-center { text-align: center; }
        .lampiran-isi .ql-align-right { text-align: right; }
        .lampiran-isi .ql-indent-1 { padding-left: 3em; }
        .lampiran-isi .ql-indent-2 { padding-left: 6em; }
        .lampiran-isi .ql-indent-3 { padding-left: 9em; }
        .lampiran-isi .ql-indent-4 { padding-left: 12em; }

        /* ===== TABEL UMUM (definisi & paket) ===== */
        .tbl {
            width: 100%;
            border-collapse: collapse;
            margin: 8px 0 16px 0;
            font-size: 9px;
        }
        .tbl th {
            border: 1px solid #000;
            padding: 4px 5px;
            text-align: center;
            font-weight: bold;
        }
        .tbl td {
            border: 1px solid #000;
            padding: 3px 5px;
            vertical-align: top;
            text-align: left;
        }
        .tbl td.center { text-align: center; }
        .tbl td.bold { font-weight: bold; }

        /* ===== TABEL PAKET ===== */
        .paket-section { margin-top: 4px; }
        .paket-title {
            font-size: 10px;
            font-weight: bold;
            margin: 10px 0 5px;
        }
    </style>
</head>
<body>

{{-- ===== HEADER FIXED ===== --}}
<div class="header">
    @php
        $kopType = $pm->kop_type ?? 'lab';
        if ($kopType === 'klinik')     $headerPath = public_path('kop/header_klinik.png');
        elseif ($kopType === 'lab')    $headerPath = public_path('kop/header_lab.png');
        else                           $headerPath = public_path('kop/header_pt.png');
        if (file_exists($headerPath)) {
            $d = base64_encode(file_get_contents($headerPath));
            $m = mime_content_type($headerPath);
            echo '<img src="data:'.$m.';base64,'.$d.'" alt="Header">';
        }
    @endphp
</div>

{{-- ===== FOOTER FIXED ===== --}}
<div class="footer">
    @php
        if ($kopType === 'klinik')     $footerPath = public_path('footer/footer_klinik.png');
        elseif ($kopType === 'lab')    $footerPath = public_path('footer/footer_lab.png');
        else                           $footerPath = public_path('footer/footer_pt.png');
        if (file_exists($footerPath)) {
            $d = base64_encode(file_get_contents($footerPath));
            $m = mime_content_type($footerPath);
            echo '<img src="data:'.$m.';base64,'.$d.'" alt="Footer">';
        }
    @endphp
</div>

{{-- ===== KONTEN SURAT ===== --}}
<div class="content">

    {{-- Info Surat — Tempat & Tanggal rata kanan --}}
    <table class="info-table">
        <tr>
            <td colspan="3" class="text-right">
                {{ $pm->tempat_tanggal ?? 'Surabaya' }}, {{ $pm->tanggal ? $pm->tanggal->translatedFormat('d F Y') : '' }}
            </td>
        </tr>
        <tr><td colspan="3" style="height:8px;"></td></tr>
        <tr>
            <td class="info-label">Nomor</td>
            <td class="info-colon">:</td>
            <td class="info-value">{{ $pm->nomor ?? '' }}</td>
        </tr>
        <tr>
            <td class="info-label">Perihal</td>
            <td class="info-colon">:</td>
            <td class="info-value">{{ $pm->perihal ?? '' }}</td>
        </tr>
    </table>

    {{-- Kepada --}}
    <div class="kepada-block">
        Kepada Yth.<br>
        <strong>{{ $pm->nama_tujuan ?? '' }}</strong><br>
        @if(!empty($pm->alamat_tujuan))
            {{ $pm->alamat_tujuan }}<br>
        @endif
        @if(!empty($pm->kota_tujuan))
            <strong>{{ strtoupper($pm->kota_tujuan) }}</strong>
        @endif
    </div>

    @php
        // ===== Placeholder [Nama Perusahaan/Instansi] otomatis diganti nama_tujuan =====
        $namaTujuanValue = $pm->nama_tujuan ?? '[Nama Perusahaan/Instansi]';
        $isiSuratHtml    = str_replace('[Nama Perusahaan/Instansi]', e($namaTujuanValue), $pm->isi_surat ?? '');
        $penutupHtml     = str_replace('[Nama Perusahaan/Instansi]', e($namaTujuanValue), $pm->penutup ?? '');

        // ===== Cek apakah data PIC diisi =====
        $hasPic = !empty(trim($pm->nama_pic ?? ''));

        // ===== Fallback data PIC → pakai data SPV baku jika PIC tidak diisi =====
        $picNamaTampil  = $pm->nama_pic  ?: 'AMELIA DIAN ARTANTI';
        $picHpTampil    = $pm->pic_hp    ?: '087702766757';
        $picEmailTampil = $pm->pic_email ?: 'marketingspv.trisensa@gmail.com';
    @endphp

    {{-- Isi Surat --}}
    <div class="isi-surat">
        {!! $isiSuratHtml !!}
    </div>

    {{-- Penutup --}}
    <div class="penutup">
        {!! $penutupHtml !!}
    </div>

    {{-- PIC (data kontak — fallback ke data SPV jika PIC kosong) --}}
    <div class="pic-block">
        <table class="pic-table">
            <tr>
                <td class="pic-label">NAMA</td>
                <td class="pic-colon">:</td>
                <td>{{ $picNamaTampil }}</td>
            </tr>
            <tr>
                <td class="pic-label">Hp</td>
                <td class="pic-colon">:</td>
                <td>{{ $picHpTampil }}</td>
            </tr>
            <tr>
                <td class="pic-label">Email</td>
                <td class="pic-colon">:</td>
                <td>{{ $picEmailTampil }}</td>
            </tr>
        </table>
    </div>

    {{-- Penutup akhir (baku, selalu tampil setelah data PIC — sesuai urutan surat asli) --}}
    <div class="penutup-akhir">
        Atas perhatian dan kerjasamanya kami mengucapkan Terimakasih.
    </div>

    {{-- Tanda Tangan (tanpa garis/kotak) —
         Jika data PIC diisi: tampilkan 2 kolom (PIC & SPV) sejajar.
         Jika data PIC TIDAK diisi: kolom PIC dihilangkan, hanya tampilkan kolom SPV. --}}
    <table class="ttd-table">
        <tr>
            @if($hasPic)
                <td>
                    <div class="ttd-label">Hormat saya,</div>
                    @if($pm->ttd_pic)
                        <img src="{{ $pm->ttd_pic }}" class="ttd-img" alt="TTD PIC">
                    @else
                        <div class="ttd-space"></div>
                    @endif
                    <div class="ttd-name">{{ $pm->nama_pic ?? '' }}</div>
                    <div class="ttd-jabatan">{{ $pm->jabatan_pic ?? 'Staf Marketing Perusahaan' }}</div>
                </td>
                <td>
                    <div class="ttd-label">&nbsp;</div>
                    @if($pm->ttd_spv)
                        <img src="{{ $pm->ttd_spv }}" class="ttd-img" alt="TTD SPV">
                    @else
                        <div class="ttd-space"></div>
                    @endif
                    <div class="ttd-name">{{ $pm->nama_spv ?? '' }}</div>
                    <div class="ttd-jabatan">{{ $pm->jabatan_spv ?? 'Supervisor Marketing' }}</div>
                </td>
            @else
                <td colspan="2">
                    <div class="ttd-label">Hormat saya,</div>
                    @if($pm->ttd_spv)
                        <img src="{{ $pm->ttd_spv }}" class="ttd-img" alt="TTD SPV">
                    @else
                        <div class="ttd-space"></div>
                    @endif
                    <div class="ttd-name">{{ $pm->nama_spv ?? '' }}</div>
                    <div class="ttd-jabatan">{{ $pm->jabatan_spv ?? 'Supervisor Marketing' }}</div>
                </td>
            @endif
        </tr>
    </table>

{{-- ===== LAMPIRAN DEFINISI ===== --}}
@if(!empty($pm->lampiran_definisi))
<div class="page-break"></div>
<div class="lampiran-header">{{ $pm->judul_lampiran_definisi ?? 'Lampiran Definisi dan Fungsi Pemeriksaan' }}</div>

@php
    $defRows = $pm->lampiran_definisi;
    $n = count($defRows);
    // Hitung rowspan: 0 = cell ini tidak dirender (diambil alih rowspan atas)
    $rowspans = array_fill(0, $n, 1);
    for ($i = $n - 1; $i >= 0; $i--) {
        if (!empty($defRows[$i]['merge_above'])) {
            $rowspans[$i] = 0;
            // cari row owner di atas
            $j = $i - 1;
            while ($j >= 0 && $rowspans[$j] === 0) { $j--; }
            if ($j >= 0) { $rowspans[$j]++; }
        }
    }
@endphp

@php $defHeaderColor = $pm->lampiran_definisi[0]['header_color'] ?? '#d3d3d3'; @endphp
<table class="tbl">
    <tr>
        <th style="width:22%; background-color:{{ $defHeaderColor }};">Jenis Pemeriksaan</th>
        <th style="width:39%; background-color:{{ $defHeaderColor }};">Definisi</th>
        <th style="width:39%; background-color:{{ $defHeaderColor }};">Fungsi</th>
    </tr>
    @foreach($defRows as $i => $row)
    <tr>
        <td class="bold">{{ $row['jenis'] ?? '' }}</td>
        @if($rowspans[$i] > 0)
            <td @if($rowspans[$i] > 1) rowspan="{{ $rowspans[$i] }}" @endif style="vertical-align:top;">{{ $row['definisi'] ?? '' }}</td>
            <td @if($rowspans[$i] > 1) rowspan="{{ $rowspans[$i] }}" @endif style="vertical-align:top;">{{ $row['fungsi'] ?? '' }}</td>
        @endif
    </tr>
    @endforeach
</table>
@endif

{{-- ===== LAMPIRAN PAKET ===== --}}
@if(!empty($pm->lampiran_paket))
    <div class="page-break"></div>
    <div class="paket-section">
        <div class="lampiran-header">{{ $pm->judul_lampiran_paket ?? 'Harga Paket CSR' }}</div>

        @foreach($pm->lampiran_paket as $paket)
            @php $items = $paket['items'] ?? []; $count = count($items); @endphp
            @if($count > 0)
<table style="width:100%; border:none; border-collapse:collapse; margin:10px 0 5px; font-size:10px;">
    <tr>
        <td style="border:none; padding:0; font-weight:bold; white-space:nowrap; vertical-align:top; width:1%;">
            &gt; {{ $paket['nama_paket'] ?? '' }}
        </td>
        <td style="border:none; padding:0 0 0 4px; font-weight:normal; font-size:9px; vertical-align:top; white-space:nowrap; width:1%;">
            @if(!empty($paket['rate_min']))
                : minimal Publish rate : Rp {{ $paket['rate_min'] }}
            @endif
        </td>
        <td style="border:none; padding:0; width:auto;"></td>
    </tr>
    @if(!empty($paket['rate_max']))
    <tr>
        <td style="border:none; padding:0;"></td>
        <td style="border:none; padding:0 0 0 4px; font-weight:normal; font-size:9px; white-space:nowrap;">
            &nbsp;&nbsp;Maksimal Publish rate : Rp {{ $paket['rate_max'] }}
        </td>
        <td style="border:none; padding:0;"></td>
    </tr>
    @endif
    @if(empty($paket['rate_min']) && empty($paket['rate_max']) && !empty($paket['rate_info']))
    <tr>
        <td style="border:none; padding:0;"></td>
        <td colspan="2" style="border:none; padding:0 0 0 4px; font-weight:normal; font-size:9px;">
            — {{ $paket['rate_info'] }}
        </td>
    </tr>
    @endif
</table>
<table class="tbl">
    <tr>
        <th style="width:10%; background-color:{{ $paket['header_color'] ?? '#d3d3d3' }};">NO</th>
        <th style="width:55%; background-color:{{ $paket['header_color'] ?? '#d3d3d3' }};">NAMA PEMERIKSAAN</th>
        <th style="width:35%; background-color:{{ $paket['header_color'] ?? '#d3d3d3' }};">HARGA PAKET</th>
    </tr>
                @foreach($items as $i => $item)
                <tr>
                    <td class="center">{{ $i+1 }}</td>
                    <td>{{ $item }}</td>
                    @if($i === 0)
                        <td class="center bold" rowspan="{{ $count }}" style="vertical-align:middle;">
                            Rp {{ $paket['harga'] ?? '' }}
                        </td>
                    @endif
                </tr>
                @endforeach
            </table>
            @endif
        @endforeach
    </div>
@endif

    {{-- ===== LAMPIRAN TAMBAHAN (opsional) ===== --}}
    @if(!empty($pm->lampiran_tambahan) && is_array($pm->lampiran_tambahan))
        @foreach($pm->lampiran_tambahan as $idx => $lamp)
            @php $stripped = strip_tags($lamp['isi'] ?? ''); @endphp
            @if(!empty(trim($stripped)))
            <div class="page-break"></div>
            <div class="lampiran-header">{{ $lamp['judul'] ?? 'Lampiran '.($idx+1) }}</div>
            <div class="lampiran-isi">{!! $lamp['isi'] !!}</div>
            @endif
        @endforeach
    @endif

</div>
</body>
</html>