<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>IK - {{ $ik->judul_ik }}</title>
<style>
    @page { 
        margin-top: 110px;
        margin-bottom: 70px;
        margin-left: 15mm;
        margin-right: 15mm;
    }

    body {
        font-family: 'Arial', sans-serif;
        font-size: 10px;
        line-height: 1.3;
        margin: 0;
        padding: 0;
    }

    .header { 
        position: fixed; 
        top: -110px; 
        left: -15mm; 
        right: -15mm;
        width: auto; 
        height: 90px; 
        text-align: center;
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
        text-align: center;
        z-index: 1000;
    }
    .footer img { 
        width: 100%; 
        height: 40px; 
        object-fit: cover; 
        display: block; 
    }

    table {
        width: 100%;
        border-collapse: collapse;
        border: 1px solid #000;
        page-break-inside: auto;
    }

    tr {
        page-break-inside: avoid;
        page-break-after: auto;
    }

    td, th {
        border: 1px solid #000;
        padding: 4px;
        vertical-align: top;
    }

    .header-table td {
        padding: 5px;
        text-align: center;
        vertical-align: middle;
    }

    .logo-cell {
        width: 22%;
        text-align: center;
    }

    .logo-cell img {
        max-width: 150px;
        max-height: 100px;
    }

    .ik-label {
        width: 5%;
        text-align: center;
        font-size: 12px;
        font-weight: bold;
    }

    .title-cell {
        width: 48%;
        text-align: center;
        padding: 0;
    }

    .title-header {
        font-weight: bold;
        font-size: 12px;
        padding: 6px 0;
        border-bottom: 1px solid #000;
        margin: 0;
        width: 100%;
    }

    .info-table {
        border: none;
        font-size: 9px;
        width: 100%;
    }

    .info-table td {
        border: none;
        border-bottom: 1px solid #000;
        padding: 2px 15px;
    }

    .info-table .label-col { width: 30%; text-align: left; }
    .info-table .colon-col { width: 5%; text-align: center; }
    .info-table .data-col  { width: 65%; text-align: left; padding-left: 10px; }
    .info-table tr:last-child td { border-bottom: none; }

    .ditetapkan-section { page-break-inside: avoid; page-break-after: avoid; }

    .ditetapkan-inner {
        width: 45%;
        margin-left: auto;
        margin-right: -20px;
        text-align: center;
        padding: 10px 0;
    }

    .content-table { margin-top: 10px; }
    .content-table td { text-align: justify; text-justify: inter-word; }
    .content-table .label-cell { width: 25%; }

    .prosedur-header { background-color: #d3d3d3; font-weight: bold; }

    .sub-table { width: 100%; border-collapse: collapse; border: none; }
    .sub-table th {
        border: 1px solid #000;
        padding: 3px 5px;
        font-size: 9px;
        background-color: #f0f0f0;
        text-align: left;
        font-weight: bold;
    }
    .sub-table td {
        border: 1px solid #000;
        padding: 3px 5px;
        font-size: 9px;
        vertical-align: top;
        text-align: left;
    }

    .histori-table { font-size: 8px; width: 100%; border-collapse: collapse; border: none; }
    .histori-table th {
        border: 1px solid #000;
        background-color: #f0f0f0;
        font-weight: bold;
        text-align: center;
        padding: 3px 4px;
    }
    .histori-table td { border: 1px solid #000; padding: 3px 4px; text-align: left; }

    .approval-table { font-size: 10px; border: none; border-collapse: collapse; }
    .approval-table td { border: 0.5px solid #000 !important; text-align: center; border-top: none; }
    .approval-table .label-row { background-color: #e0e0e0; }
</style>
</head>
<body>

{{-- HEADER FIXED --}}
<div class="header">
    @php
        $kopType = $ik->kop_type ?? 'lab';
        if ($kopType === 'klinik')     $headerPath = public_path('kop/header_klinik.png');
        elseif ($kopType === 'lab')    $headerPath = public_path('kop/header_lab.png');
        else                           $headerPath = public_path('kop/header_pt.png');

        if (file_exists($headerPath)) {
            $imgData = base64_encode(file_get_contents($headerPath));
            $mime    = mime_content_type($headerPath);
            echo '<img src="data:' . $mime . ';base64,' . $imgData . '" alt="Header">';
        }
    @endphp
</div>

{{-- FOOTER FIXED --}}
<div class="footer">
    @php
        if ($kopType === 'klinik')     $footerPath = public_path('footer/footer_klinik.png');
        elseif ($kopType === 'lab')    $footerPath = public_path('footer/footer_lab.png');
        else                           $footerPath = public_path('footer/footer_pt.png');

        if (file_exists($footerPath)) {
            $imgData = base64_encode(file_get_contents($footerPath));
            $mime    = mime_content_type($footerPath);
            echo '<img src="data:' . $mime . ';base64,' . $imgData . '" alt="Footer">';
        }
    @endphp
</div>

{{-- CONTENT --}}
<div class="content">

    {{-- HEADER TABLE --}}
    <table class="header-table">
        <tr>
            <td class="logo-cell">
                @php
                    $logoKiri = $ik->logo_kiri ?? 'pt';
                    if ($logoKiri === 'klinik')     $logoKiriPath = public_path('logo/logo_klinik.png');
                    elseif ($logoKiri === 'lab')    $logoKiriPath = public_path('logo/logo_lab.png');
                    else                            $logoKiriPath = public_path('logo/logo_pt.png');
                    if (file_exists($logoKiriPath)) {
                        $imgData = base64_encode(file_get_contents($logoKiriPath));
                        $mime    = mime_content_type($logoKiriPath);
                        echo '<img src="data:' . $mime . ';base64,' . $imgData . '" alt="Logo Kiri">';
                    }
                @endphp
            </td>

            <td class="ik-label">IK</td>

            <td class="title-cell">
                <div class="title-header">{{ strtoupper($ik->judul_ik ?? 'JUDUL IK') }}</div>
                <table class="info-table">
                    <tr>
                        <td class="label-col">No. Dokumen</td>
                        <td class="colon-col">:</td>
                        <td class="data-col">{{ $ik->no_dokumen ?? '' }}</td>
                    </tr>
                    <tr>
                        <td class="label-col">No. Revisi</td>
                        <td class="colon-col">:</td>
                        <td class="data-col">{{ $ik->no_revisi ?? '00' }}</td>
                    </tr>
                    <tr>
                        <td class="label-col">Tanggal Terbit</td>
                        <td class="colon-col">:</td>
                        <td class="data-col">{{ $ik->tanggal_terbit ? $ik->tanggal_terbit->format('d/m/Y') : '../../....' }}</td>
                    </tr>
                    <tr>
                        <td class="label-col">Halaman</td>
                        <td class="colon-col">:</td>
                        <td class="data-col">{{ $ik->halaman ?? '1/1' }}</td>
                    </tr>
                </table>
            </td>

            <td class="logo-cell">
                @php
                    $logoKanan = $ik->logo_kanan ?? 'lab';
                    if ($logoKanan === 'klinik')    $logoKananPath = public_path('logo/logo_klinik.png');
                    elseif ($logoKanan === 'lab')   $logoKananPath = public_path('logo/logo_lab.png');
                    else                            $logoKananPath = public_path('logo/logo_pt.png');
                    if (file_exists($logoKananPath)) {
                        $imgData = base64_encode(file_get_contents($logoKananPath));
                        $mime    = mime_content_type($logoKananPath);
                        echo '<img src="data:' . $mime . ';base64,' . $imgData . '" alt="Logo Kanan">';
                    }
                @endphp
            </td>
        </tr>
    </table>

    {{-- DITETAPKAN OLEH --}}
    @if($ik->jabatan_menetapkan || $ik->nama_menetapkan || $ik->nip_menetapkan)
    <table class="ditetapkan-section">
        <tr>
            <td>
                <div class="ditetapkan-inner">
                    Ditetapkan Oleh<br>
                    {{ $ik->jabatan_menetapkan ?? 'Kepala Laboratorium Utama Trisensa' }}<br><br><br>
                    {{ $ik->nama_menetapkan ?? '' }}<br>
                    {{ $ik->nip_menetapkan ?? '' }}
                </div>
            </td>
        </tr>
    </table>
    @endif

    {{-- ISI DOKUMEN --}}
    <table class="content-table">

        {{-- 1 - 4 --}}
        @foreach([1,2,3,4] as $i)
        <tr>
            <td class="label-cell">{{ $i }}.&nbsp;&nbsp; {{ $ik->{'label_'.$i} ?? '' }}</td>
            <td>{!! nl2br(e($ik->{'content_'.$i} ?? '')) !!}</td>
        </tr>
        @endforeach

        {{-- 5. Header --}}
        <tr>
            <td class="label-cell prosedur-header" colspan="2">
                5.&nbsp;&nbsp; {{ $ik->label_5 ?? 'Prosedur Kerja/Langkah-langkah kerja' }}
            </td>
        </tr>

        {{-- 5.1 --}}
        <tr>
            <td class="label-cell" style="padding-left:15px;">5.1&nbsp; {{ $ik->label_5_1 ?? 'Prinsip' }}</td>
            <td>{!! nl2br(e($ik->content_5_1 ?? '')) !!}</td>
        </tr>

        {{-- 5.2 / 5.3 / 5.4 --}}
        <tr>
            <td class="label-cell" style="padding-left:15px; vertical-align:top;">
                5.2&nbsp; {{ $ik->label_5_2 ?? 'Metode' }}<br>
                5.3&nbsp; {{ $ik->label_5_3 ?? 'Sampel' }}<br>
                5.4&nbsp; {{ $ik->label_5_4 ?? 'Reagen' }}
            </td>
            <td style="padding:4px;">
                <table class="sub-table">
                    <thead>
                        <tr>
                            <th style="width:33%;">{{ $ik->label_5_2 ?? 'Metode' }}</th>
                            <th style="width:33%;">{{ $ik->label_5_3 ?? 'Sampel' }}</th>
                            <th style="width:34%;">{{ $ik->label_5_4 ?? 'Reagen' }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php $tabel524 = $ik->tabel_5_2_3_4 ?? []; if(empty($tabel524)) $tabel524=[['metode'=>'','sampel'=>'','reagen'=>'']]; @endphp
                        @foreach($tabel524 as $row)
                        <tr>
                            <td>{{ $row['metode'] ?? '' }}</td>
                            <td>{{ $row['sampel'] ?? '' }}</td>
                            <td>{{ $row['reagen'] ?? '' }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </td>
        </tr>

        {{-- 5.5 / 5.6 --}}
        <tr>
            <td class="label-cell" style="padding-left:15px; vertical-align:top;">
                5.5&nbsp; {{ $ik->label_5_5 ?? 'Bahan Kontrol' }}<br>
                5.6&nbsp; {{ $ik->label_5_6 ?? 'Kalibrator' }}
            </td>
            <td style="padding:4px;">
                <table class="sub-table">
                    <thead>
                        <tr>
                            <th style="width:50%;">{{ $ik->label_5_5 ?? 'Bahan Kontrol' }}</th>
                            <th style="width:50%;">{{ $ik->label_5_6 ?? 'Kalibrator' }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php $tabel556 = $ik->tabel_5_5_6 ?? []; if(empty($tabel556)) $tabel556=[['bahan_kontrol'=>'','kalibrator'=>'']]; @endphp
                        @foreach($tabel556 as $row)
                        <tr>
                            <td>{{ $row['bahan_kontrol'] ?? '' }}</td>
                            <td>{{ $row['kalibrator'] ?? '' }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </td>
        </tr>

        {{-- 5.7 - 5.11 --}}
        @php
            $subItems = [
                '5_7'  => ['num'=>'5.7',  'default'=>'Prosedur'],
                '5_8'  => ['num'=>'5.8',  'default'=>'Spesifikasi'],
                '5_9'  => ['num'=>'5.9',  'default'=>'Nilai Rujukan'],
                '5_10' => ['num'=>'5.10', 'default'=>'Tindakan Keamanan'],
                '5_11' => ['num'=>'5.11', 'default'=>'Traceability'],
            ];
        @endphp
        @foreach($subItems as $key => $item)
        <tr>
            <td class="label-cell" style="padding-left:15px;">
                {{ $item['num'] }}&nbsp; {{ $ik->{'label_'.$key} ?? $item['default'] }}
            </td>
            <td>{!! nl2br(e($ik->{'content_'.$key} ?? '')) !!}</td>
        </tr>
        @endforeach

        {{-- 6 - 9 --}}
        @foreach([6,7,8,9] as $i)
        <tr>
            <td class="label-cell">{{ $i }}.&nbsp;&nbsp; {{ $ik->{'label_'.$i} ?? '' }}</td>
            <td>{!! nl2br(e($ik->{'content_'.$i} ?? '')) !!}</td>
        </tr>
        @endforeach

        {{-- 10. Rekaman Historis --}}
        <tr>
            <td class="label-cell" style="vertical-align:top;">
                10.&nbsp; {{ $ik->label_10 ?? 'Rekaman Historis Perubahan' }}
            </td>
            <td style="padding:4px;">
                <table class="histori-table">
                    <thead>
                        <tr>
                            <th style="width:10%;">No.</th>
                            <th style="width:30%;">Yang Diubah</th>
                            <th style="width:40%;">Isi Perubahan</th>
                            <th style="width:20%;">Tanggal Mulai Diberlakukan</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php
                            $historisList = $ik->rekaman_historis ?? [];
                            if(empty($historisList)) $historisList=[['no'=>'','yang_diubah'=>'','isi_perubahan'=>'','tanggal_berlaku'=>'']];
                        @endphp
                        @foreach($historisList as $h)
                        <tr>
                            <td style="text-align:center;">{{ $h['no'] ?? '' }}</td>
                            <td>{{ $h['yang_diubah'] ?? '' }}</td>
                            <td>{{ $h['isi_perubahan'] ?? '' }}</td>
                            <td style="text-align:center;">{{ $h['tanggal_berlaku'] ?? '' }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </td>
        </tr>

        {{-- PERSETUJUAN --}}
        <tr>
            <td colspan="2" style="padding:0; border:none;">
                <table class="approval-table">
                    <tr class="label-row">
                        <td rowspan="2" style="width:20%; vertical-align:middle;">Jabatan :</td>
                        <td style="width:40%;">Dibuat oleh :</td>
                        <td style="width:40%;">Direview oleh :</td>
                    </tr>
                    <tr>
                        <td>{{ $ik->dibuat_jabatan ?? '...................' }}</td>
                        <td>{{ $ik->direview_jabatan ?? '...................' }}</td>
                    </tr>
                    <tr>
                        <td style="text-align:center;">Tanda Tangan :</td>
                        <td style="height:40px;"></td>
                        <td style="height:40px;"></td>
                    </tr>
                    <tr>
                        <td style="text-align:center;">Tanggal :</td>
                        <td style="text-align:center; font-weight:bold;">
                            @if($ik->dibuat_tanggal) {{ $ik->dibuat_tanggal->format('d/m/Y') }} @else Tanggal/Bulan/Tahun @endif
                        </td>
                        <td style="text-align:center; font-weight:bold;">
                            @if($ik->direview_tanggal) {{ $ik->direview_tanggal->format('d/m/Y') }} @else Tanggal/Bulan/Tahun @endif
                        </td>
                    </tr>
                </table>
            </td>
        </tr>

    </table>
</div>

</body>
</html>