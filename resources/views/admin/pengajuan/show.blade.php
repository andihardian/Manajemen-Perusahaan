@extends('layouts.app')

@section('title', 'Detail Pengajuan')
@section('page-title', 'Detail Pengajuan')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">

        {{-- Info Pegawai --}}
        <div class="card mb-4">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span class="fw-semibold"><i class="bi bi-person-circle me-2 text-primary"></i>Info Pegawai</span>
                <a href="{{ route('admin.pengajuan.index') }}" class="btn btn-sm btn-outline-secondary">
                    <i class="bi bi-arrow-left me-1"></i>Kembali
                </a>
            </div>
            <div class="card-body">
                <div class="d-flex align-items-center gap-3">
                    <div class="bg-primary bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center"
                        style="width:56px;height:56px;flex-shrink:0">
                        <i class="bi bi-person text-primary fs-3"></i>
                    </div>
                    <div>
                        <div class="fw-bold fs-6">{{ $pengajuan->user->name }}</div>
                        <div class="text-muted small">{{ $pengajuan->user->email }}</div>
                        <span class="badge bg-primary mt-1">Pegawai</span>
                    </div>
                </div>
            </div>
        </div>

        {{-- Detail Pengajuan --}}
        <div class="card mb-4">
            <div class="card-header">
                <span class="fw-semibold">
                    <i class="bi bi-file-earmark-text me-2 text-primary"></i>
                    Detail Pengajuan #{{ $pengajuan->id }}
                </span>
            </div>
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-md-6">
                        <div class="bg-light rounded p-3">
                            <div class="text-muted small mb-1">Jenis Pengajuan</div>
                            <span class="badge {{ $pengajuan->jenis === 'cuti' ? 'bg-info text-dark' : 'bg-secondary' }} fs-6">
                                <i class="bi bi-{{ $pengajuan->jenis === 'cuti' ? 'calendar-x' : 'mortarboard' }} me-1"></i>
                                {{ ucfirst($pengajuan->jenis) }}
                            </span>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="bg-light rounded p-3">
                            <div class="text-muted small mb-1">Status</div>
                            @if($pengajuan->status === 'pending')
                                <span class="badge bg-warning text-dark fs-6">
                                    <i class="bi bi-hourglass-split me-1"></i>Pending
                                </span>
                            @elseif($pengajuan->status === 'disetujui')
                                <span class="badge bg-success fs-6">
                                    <i class="bi bi-check-circle me-1"></i>Disetujui
                                </span>
                            @else
                                <span class="badge bg-danger fs-6">
                                    <i class="bi bi-x-circle me-1"></i>Ditolak
                                </span>
                            @endif
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="bg-light rounded p-3">
                            <div class="text-muted small mb-1">Tanggal Mulai</div>
                            <div class="fw-semibold">{{ $pengajuan->tanggal_mulai->format('d F Y') }}</div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="bg-light rounded p-3">
                            <div class="text-muted small mb-1">Tanggal Selesai</div>
                            <div class="fw-semibold">{{ $pengajuan->tanggal_selesai->format('d F Y') }}</div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="bg-light rounded p-3">
                            <div class="text-muted small mb-1">Durasi</div>
                            <div class="fw-semibold">{{ $pengajuan->durasi_hari }} hari</div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="bg-light rounded p-3">
                            <div class="text-muted small mb-1">Tanggal Pengajuan</div>
                            <div class="fw-semibold">{{ $pengajuan->created_at->format('d F Y H:i') }}</div>
                        </div>
                    </div>
                    <div class="col-12">
                        <div class="bg-light rounded p-3">
                            <div class="text-muted small mb-1">Keterangan</div>
                            <div class="fw-semibold">{{ $pengajuan->keterangan }}</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Tombol Aksi --}}
        @if($pengajuan->isPending())
        <div class="card">
            <div class="card-body">
                <h6 class="fw-semibold mb-3">
                    <i class="bi bi-sliders me-2 text-primary"></i>Tindakan
                </h6>
                <div class="d-flex gap-3">
                    <form method="POST" action="{{ route('admin.pengajuan.approve', $pengajuan) }}" class="flex-fill">
                        @csrf @method('PATCH')
                        <button class="btn btn-success w-100 py-2">
                            <i class="bi bi-check-circle me-2"></i>Setujui Pengajuan
                        </button>
                    </form>
                    <form method="POST" action="{{ route('admin.pengajuan.reject', $pengajuan) }}" class="flex-fill">
                        @csrf @method('PATCH')
                        <button class="btn btn-danger w-100 py-2">
                            <i class="bi bi-x-circle me-2"></i>Tolak Pengajuan
                        </button>
                    </form>
                </div>
            </div>
        </div>
        @endif

    </div>
</div>
@endsection