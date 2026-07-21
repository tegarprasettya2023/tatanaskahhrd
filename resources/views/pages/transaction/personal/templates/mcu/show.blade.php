@extends('layout.main')

@section('content')
<x-breadcrumb :values="[__('menu.transaction.menu'), 'Surat Pribadi', 'Proposal Marketing MCU', 'Detail']" />

<div class="row">
    <div class="col-lg-8">
        <div class="card mb-4">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5><i class="bi bi-file-earmark-text"></i> Detail Proposal Marketing MCU</h5>
                <div class="btn-group">
                    <a href="{{ route('transaction.personal.proposalmcu.preview', $data->id) }}"
                       class="btn btn-success btn-sm" target="_blank">
                        <i class="bi bi-eye"></i> Preview PDF
                    </a>
                    <a href="{{ route('transaction.personal.proposalmcu.download', $data->id) }}"
                       class="btn btn-primary btn-sm">
                        <i class="bi bi-download"></i> Download PDF
                    </a>
                    <a href="{{ route('transaction.personal.proposalmcu.edit', $data->id) }}"
                       class="btn btn-warning btn-sm">
                        <i class="bi bi-pencil"></i> Edit
                    </a>
                </div>
            </div>

            <div class="card-body">
                <div class="row mb-4">
                    <div class="col-12">
                        <h6 class="text-primary border-bottom pb-2 mb-3">
                            <i class="bi bi-info-circle"></i> Informasi Surat
                        </h6>
                    </div>
                    <div class="col-md-4 mb-2">
                        <strong>Kop Surat:</strong><br>
                        <span class="badge bg-info">{{ ucfirst($data->kop_type ?? '-') }}</span>
                    </div>
                    <div class="col-md-4 mb-2">
                        <strong>Tanggal:</strong><br>
                        <span class="text-muted">{{ $data->tanggal?->translatedFormat('d F Y') ?? '-' }}</span>
                    </div>
                    <div class="col-md-4 mb-2">
                        <strong>Nomor:</strong><br>
                        <span class="text-muted">{{ $data->nomor ?? '-' }}</span>
                    </div>
                    <div class="col-md-6 mb-2">
                        <strong>Perihal:</strong><br>
                        <span class="text-muted">{{ $data->perihal ?? '-' }}</span>
                    </div>
                    <div class="col-md-6 mb-2">
                        <strong>Tujuan:</strong><br>
                        <span class="text-muted">{{ $data->nama_tujuan ?? '-' }}</span>
                    </div>
                    <div class="col-md-6 mb-2">
                        <strong>Alamat:</strong><br>
                        <span class="text-muted">{{ $data->alamat_tujuan ?? '-' }}</span>
                    </div>
                    <div class="col-md-6 mb-2">
                        <strong>Kota:</strong><br>
                        <span class="text-muted">{{ $data->kota_tujuan ?? '-' }}</span>
                    </div>
                </div>

                <div class="row mb-4">
                    <div class="col-12">
                        <h6 class="text-primary border-bottom pb-2 mb-3">
                            <i class="bi bi-person-badge"></i> PIC & Supervisor
                        </h6>
                    </div>
                    <div class="col-md-6 mb-2">
                        <strong>PIC Marketing:</strong><br>
                        @if($data->nama_pic)
                            <span class="text-muted">{{ $data->nama_pic }} ({{ $data->jabatan_pic ?? '-' }})</span><br>
                            <span class="text-muted">HP: {{ $data->pic_hp ?? '-' }}</span><br>
                            <span class="text-muted">Email: {{ $data->pic_email ?? '-' }}</span>
                        @else
                            <span class="badge bg-secondary">Tidak diisi — PDF akan menampilkan data Supervisor Marketing</span>
                        @endif
                    </div>
                    <div class="col-md-6 mb-2">
                        <strong>Supervisor:</strong><br>
                        <span class="text-muted">{{ $data->nama_spv ?? '-' }} ({{ $data->jabatan_spv ?? '-' }})</span>
                    </div>
                    @if($data->ttd_pic)
                    <div class="col-md-6 mb-2">
                        <strong>TTD PIC:</strong><br>
                        <img src="{{ $data->ttd_pic }}" style="max-width:150px; max-height:60px; border:1px solid #ddd; padding:3px;">
                    </div>
                    @endif
                    @if($data->ttd_spv)
                    <div class="col-md-6 mb-2">
                        <strong>TTD Supervisor:</strong><br>
                        <img src="{{ $data->ttd_spv }}" style="max-width:150px; max-height:60px; border:1px solid #ddd; padding:3px;">
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card mb-4">
            <div class="card-header">
                <h6><i class="bi bi-file-earmark-pdf"></i> Informasi File</h6>
            </div>
            <div class="card-body">
                @if($data->generated_file)
                    <div class="alert alert-success"><i class="bi bi-check-circle"></i> PDF telah dibuat</div>
                @else
                    <div class="alert alert-warning"><i class="bi bi-exclamation-triangle"></i> PDF belum dibuat</div>
                @endif
                <hr>
                <div class="row text-center">
                    <div class="col-6">
                        <small class="text-muted">Dibuat:</small><br>
                        <small>{{ $data->created_at->format('d/m/Y H:i') }}</small>
                    </div>
                    <div class="col-6">
                        <small class="text-muted">Diupdate:</small><br>
                        <small>{{ $data->updated_at->format('d/m/Y H:i') }}</small>
                    </div>
                </div>
            </div>
        </div>
        <div class="card">
            <div class="card-body text-center">
                <a href="{{ route('transaction.personal.index') }}" class="btn btn-outline-secondary">
                    <i class="bi bi-arrow-left"></i> Kembali ke Daftar
                </a>
            </div>
        </div>
    </div>
</div>
@endsection

@push('style')
<style>.border-bottom { border-bottom: 2px solid #dee2e6 !important; }</style>
@endpush