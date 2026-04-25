@extends('layouts.app')

@section('title', 'Pengajuan Saya')
@section('page-title', 'Pengajuan Saya')

@section('content')
<div class="card border-0 shadow-sm">
    <div class="card-header bg-white d-flex justify-content-between align-items-center">
        <span class="fw-semibold"><i class="bi bi-list-ul me-2 text-primary"></i>Daftar Pengajuan</span>
        <a href="{{ route('pegawai.pengajuan.create') }}" class="btn btn-sm btn-primary">
            <i class="bi bi-plus-lg me-1"></i>Ajukan Baru
        </a>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>Jenis</th>
                        <th>Keterangan</th>
                        <th>Tanggal Mulai</th>
                        <th>Tanggal Selesai</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($pengajuans as $p)
                    <tr>
                        <td>{{ $loop->iteration + ($pengajuans->currentPage() - 1) * $pengajuans->perPage() }}</td>
                        <td><span class="badge bg-info text-dark">{{ ucfirst($p->jenis) }}</span></td>
                        <td>{{ Str::limit($p->keterangan, 40) }}</td>
                        <td>{{ $p->tanggal_mulai->format('d/m/Y') }}</td>
                        <td>{{ $p->tanggal_selesai->format('d/m/Y') }}</td>
                        <td>
                            @if($p->status === 'pending')
                                <span class="badge bg-warning text-dark">Pending</span>
                            @elseif($p->status === 'disetujui')
                                <span class="badge bg-success">Disetujui</span>
                            @else
                                <span class="badge bg-danger">Ditolak</span>
                            @endif
                        </td>
                        <td class="d-flex gap-1">
                            <a href="{{ route('pegawai.pengajuan.show', $p) }}" class="btn btn-sm btn-outline-primary">
                                <i class="bi bi-eye"></i>
                            </a>
                            @if($p->isPending())
                            <a href="{{ route('pegawai.pengajuan.edit', $p) }}" class="btn btn-sm btn-outline-warning">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <form method="POST" action="{{ route('pegawai.pengajuan.destroy', $p) }}"
                                onsubmit="return confirm('Hapus pengajuan ini?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center text-muted py-5">Belum ada pengajuan.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($pengajuans->hasPages())
    <div class="card-footer bg-white">
        {{ $pengajuans->links() }}
    </div>
    @endif
</div>
@endsection