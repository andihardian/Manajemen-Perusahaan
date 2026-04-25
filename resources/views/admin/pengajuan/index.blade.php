@extends('layouts.app')

@section('title', 'Kelola Pengajuan')
@section('page-title', 'Kelola Pengajuan')

@section('content')

{{-- Filter --}}
<div class="card mb-4">
    <div class="card-body">
        <form method="GET" class="row g-2 align-items-end">
            <div class="col-md-3">
                <label class="form-label small fw-semibold">Status</label>
                <select name="status" class="form-select form-select-sm">
                    <option value="">Semua Status</option>
                    <option value="pending"   {{ request('status') === 'pending'   ? 'selected' : '' }}>Pending</option>
                    <option value="disetujui" {{ request('status') === 'disetujui' ? 'selected' : '' }}>Disetujui</option>
                    <option value="ditolak"   {{ request('status') === 'ditolak'   ? 'selected' : '' }}>Ditolak</option>
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label small fw-semibold">Jenis</label>
                <select name="jenis" class="form-select form-select-sm">
                    <option value="">Semua Jenis</option>
                    <option value="cuti"      {{ request('jenis') === 'cuti'      ? 'selected' : '' }}>Cuti</option>
                    <option value="pelatihan" {{ request('jenis') === 'pelatihan' ? 'selected' : '' }}>Pelatihan</option>
                </select>
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-sm btn-primary w-100">
                    <i class="bi bi-funnel me-1"></i>Filter
                </button>
            </div>
            <div class="col-md-2">
                <a href="{{ route('admin.pengajuan.index') }}" class="btn btn-sm btn-outline-secondary w-100">
                    <i class="bi bi-arrow-counterclockwise me-1"></i>Reset
                </a>
            </div>
        </form>
    </div>
</div>

{{-- Tabel --}}
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span class="fw-semibold"><i class="bi bi-file-earmark-text me-2 text-primary"></i>Daftar Pengajuan</span>
        <span class="badge bg-primary">{{ $pengajuans->total() }} data</span>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Pegawai</th>
                        <th>Jenis</th>
                        <th>Tanggal Mulai</th>
                        <th>Tanggal Selesai</th>
                        <th>Durasi</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($pengajuans as $p)
                    <tr>
                        <td>{{ $loop->iteration + ($pengajuans->currentPage() - 1) * $pengajuans->perPage() }}</td>
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                <div class="bg-primary bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center"
                                    style="width:32px;height:32px;flex-shrink:0">
                                    <i class="bi bi-person text-primary" style="font-size:.8rem"></i>
                                </div>
                                <div>
                                    <div class="fw-semibold small">{{ $p->user->name }}</div>
                                    <div class="text-muted" style="font-size:.72rem">{{ $p->user->email }}</div>
                                </div>
                            </div>
                        </td>
                        <td>
                            <span class="badge {{ $p->jenis === 'cuti' ? 'bg-info text-dark' : 'bg-secondary' }}">
                                <i class="bi bi-{{ $p->jenis === 'cuti' ? 'calendar-x' : 'mortarboard' }} me-1"></i>
                                {{ ucfirst($p->jenis) }}
                            </span>
                        </td>
                        <td><small>{{ $p->tanggal_mulai->format('d M Y') }}</small></td>
                        <td><small>{{ $p->tanggal_selesai->format('d M Y') }}</small></td>
                        <td><span class="badge bg-light text-dark border">{{ $p->durasi_hari }} hari</span></td>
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
                            <div class="d-flex gap-1">
                                <a href="{{ route('admin.pengajuan.show', $p) }}"
                                    class="btn btn-sm btn-outline-primary" title="Detail">
                                    <i class="bi bi-eye"></i>
                                </a>
                                @if($p->isPending())
                                <form method="POST" action="{{ route('admin.pengajuan.approve', $p) }}">
                                    @csrf @method('PATCH')
                                    <button class="btn btn-sm btn-success" title="Setujui">
                                        <i class="bi bi-check-lg"></i>
                                    </button>
                                </form>
                                <form method="POST" action="{{ route('admin.pengajuan.reject', $p) }}">
                                    @csrf @method('PATCH')
                                    <button class="btn btn-sm btn-danger" title="Tolak">
                                        <i class="bi bi-x-lg"></i>
                                    </button>
                                </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="text-center text-muted py-5">
                            <i class="bi bi-inbox fs-2 d-block mb-2"></i>
                            Tidak ada pengajuan
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($pengajuans->hasPages())
    <div class="card-footer">
        {{ $pengajuans->links() }}
    </div>
    @endif
</div>

@endsection