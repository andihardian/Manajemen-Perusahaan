@extends('layouts.app')

@section('title', 'Dashboard Admin')
@section('page-title', 'Dashboard')

@section('content')

{{-- Stat Cards --}}
<div class="row g-4 mb-4">
    <div class="col-sm-6 col-xl-3">
        <div class="card stat-card h-100">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="icon-box bg-primary bg-opacity-10">
                    <i class="bi bi-file-earmark-text text-primary"></i>
                </div>
                <div>
                    <div class="text-muted small">Total Pengajuan</div>
                    <div class="fs-2 fw-bold text-dark">{{ $stats['total_pengajuan'] }}</div>
                </div>
            </div>
            <div class="card-footer py-2 px-3">
                <a href="{{ route('admin.pengajuan.index') }}" class="text-primary small text-decoration-none">
                    Lihat semua <i class="bi bi-arrow-right"></i>
                </a>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="card stat-card h-100">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="icon-box bg-warning bg-opacity-10">
                    <i class="bi bi-hourglass-split text-warning"></i>
                </div>
                <div>
                    <div class="text-muted small">Pending</div>
                    <div class="fs-2 fw-bold text-dark">{{ $stats['pending'] }}</div>
                </div>
            </div>
            <div class="card-footer py-2 px-3">
                <a href="{{ route('admin.pengajuan.index') }}?status=pending" class="text-warning small text-decoration-none">
                    Lihat pending <i class="bi bi-arrow-right"></i>
                </a>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="card stat-card h-100">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="icon-box bg-success bg-opacity-10">
                    <i class="bi bi-check-circle text-success"></i>
                </div>
                <div>
                    <div class="text-muted small">Disetujui</div>
                    <div class="fs-2 fw-bold text-dark">{{ $stats['disetujui'] }}</div>
                </div>
            </div>
            <div class="card-footer py-2 px-3">
                <a href="{{ route('admin.pengajuan.index') }}?status=disetujui" class="text-success small text-decoration-none">
                    Lihat disetujui <i class="bi bi-arrow-right"></i>
                </a>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="card stat-card h-100">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="icon-box bg-danger bg-opacity-10">
                    <i class="bi bi-x-circle text-danger"></i>
                </div>
                <div>
                    <div class="text-muted small">Ditolak</div>
                    <div class="fs-2 fw-bold text-dark">{{ $stats['ditolak'] }}</div>
                </div>
            </div>
            <div class="card-footer py-2 px-3">
                <a href="{{ route('admin.pengajuan.index') }}?status=ditolak" class="text-danger small text-decoration-none">
                    Lihat ditolak <i class="bi bi-arrow-right"></i>
                </a>
            </div>
        </div>
    </div>
</div>

{{-- Pengajuan Terbaru --}}
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span class="fw-semibold"><i class="bi bi-clock-history me-2 text-primary"></i>Pengajuan Terbaru</span>
        <a href="{{ route('admin.pengajuan.index') }}" class="btn btn-sm btn-outline-primary">
            Lihat Semua <i class="bi bi-arrow-right ms-1"></i>
        </a>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th>Pegawai</th>
                        <th>Jenis</th>
                        <th>Mulai</th>
                        <th>Selesai</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($pengajuanTerbaru as $p)
                    <tr>
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                <div class="bg-primary bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center"
                                    style="width:34px;height:34px;flex-shrink:0">
                                    <i class="bi bi-person text-primary small"></i>
                                </div>
                                <div>
                                    <div class="fw-semibold small">{{ $p->user->name }}</div>
                                    <div class="text-muted" style="font-size:.75rem">{{ $p->user->email }}</div>
                                </div>
                            </div>
                        </td>
                        <td>
                            <span class="badge {{ $p->jenis === 'cuti' ? 'bg-info' : 'bg-purple' }} text-dark">
                                <i class="bi bi-{{ $p->jenis === 'cuti' ? 'calendar-x' : 'mortarboard' }} me-1"></i>
                                {{ ucfirst($p->jenis) }}
                            </span>
                        </td>
                        <td><small>{{ $p->tanggal_mulai->format('d M Y') }}</small></td>
                        <td><small>{{ $p->tanggal_selesai->format('d M Y') }}</small></td>
                        <td>
                            @if($p->status === 'pending')
                                <span class="badge bg-warning text-dark">
                                    <i class="bi bi-hourglass-split me-1"></i>Pending
                                </span>
                            @elseif($p->status === 'disetujui')
                                <span class="badge bg-success">
                                    <i class="bi bi-check-circle me-1"></i>Disetujui
                                </span>
                            @else
                                <span class="badge bg-danger">
                                    <i class="bi bi-x-circle me-1"></i>Ditolak
                                </span>
                            @endif
                        </td>
                        <td>
                            <a href="{{ route('admin.pengajuan.show', $p) }}"
                                class="btn btn-sm btn-outline-primary">
                                <i class="bi bi-eye"></i>
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted py-5">
                            <i class="bi bi-inbox fs-2 d-block mb-2"></i>
                            Belum ada pengajuan
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

@endsection