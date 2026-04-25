@extends('layouts.app')

@section('title', 'Data Pegawai')
@section('page-title', 'Data Pegawai')

@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span class="fw-semibold"><i class="bi bi-people me-2 text-primary"></i>Daftar Pegawai</span>
        <div class="d-flex align-items-center gap-2">
            <span class="badge bg-primary">{{ $pegawais->total() }} pegawai</span>
            <a href="{{ route('admin.pegawai.create') }}" class="btn btn-sm btn-primary">
                <i class="bi bi-plus-lg me-1"></i>Tambah Pegawai
            </a>
        </div>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Pegawai</th>
                        <th>Email</th>
                        <th>Bergabung</th>
                        <th>Total Pengajuan</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($pegawais as $pegawai)
                    <tr>
                        <td>{{ $loop->iteration + ($pegawais->currentPage() - 1) * $pegawais->perPage() }}</td>
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                <div class="bg-success bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center"
                                    style="width:38px;height:38px;flex-shrink:0">
                                    <span class="text-success fw-bold small">
                                        {{ strtoupper(substr($pegawai->name, 0, 1)) }}
                                    </span>
                                </div>
                                <div class="fw-semibold small">{{ $pegawai->name }}</div>
                            </div>
                        </td>
                        <td><small class="text-muted">{{ $pegawai->email }}</small></td>
                        <td><small>{{ $pegawai->created_at?->format('d M Y') ?? '-' }}</small></td>
                        <td>
                            <span class="badge bg-light text-dark border">
                                {{ $pegawai->pengajuans->count() }} pengajuan
                            </span>
                        </td>
                        <td>
                            <div class="d-flex gap-1">
                                <a href="{{ route('admin.pegawai.edit', $pegawai) }}"
                                    class="btn btn-sm btn-outline-warning" title="Edit">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <form method="POST" action="{{ route('admin.pegawai.destroy', $pegawai) }}"
                                    onsubmit="return confirm('Hapus pegawai {{ $pegawai->name }}?')">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-sm btn-outline-danger" title="Hapus">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted py-5">
                            <i class="bi bi-people fs-2 d-block mb-2"></i>
                            Belum ada pegawai
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($pegawais->hasPages())
    <div class="card-footer">
        {{ $pegawais->links() }}
    </div>
    @endif
</div>
@endsection