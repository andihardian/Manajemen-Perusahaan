@extends('layouts.app')

@section('title', 'Detail Pengajuan')
@section('page-title', 'Detail Pengajuan')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-7">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white d-flex justify-content-between">
                <span class="fw-semibold">Detail Pengajuan #{{ $pengajuan->id }}</span>
                <a href="{{ route('pegawai.pengajuan.index') }}" class="btn btn-sm btn-outline-secondary">
                    <i class="bi bi-arrow-left me-1"></i>Kembali
                </a>
            </div>
            <div class="card-body">
                <table class="table table-borderless">
                    <tr>
                        <th width="160">Jenis</th>
                        <td><span class="badge bg-info text-dark">{{ ucfirst($pengajuan->jenis) }}</span></td>
                    </tr>
                    <tr>
                        <th>Keterangan</th>
                        <td>{{ $pengajuan->keterangan }}</td>
                    </tr>
                    <tr>
                        <th>Tanggal Mulai</th>
                        <td>{{ $pengajuan->tanggal_mulai->format('d F Y') }}</td>
                    </tr>
                    <tr>
                        <th>Tanggal Selesai</th>
                        <td>{{ $pengajuan->tanggal_selesai->format('d F Y') }}</td>
                    </tr>
                    <tr>
                        <th>Durasi</th>
                        <td>{{ $pengajuan->durasi_hari }} hari</td>
                    </tr>
                    <tr>
                        <th>Status</th>
                        <td>
                            @if($pengajuan->status === 'pending')
                                <span class="badge bg-warning text-dark fs-6">Pending</span>
                            @elseif($pengajuan->status === 'disetujui')
                                <span class="badge bg-success fs-6">Disetujui</span>
                            @else
                                <span class="badge bg-danger fs-6">Ditolak</span>
                            @endif
                        </td>
                    </tr>
                    <tr>
                        <th>Tanggal Pengajuan</th>
                        <td>{{ $pengajuan->created_at->format('d F Y H:i') }}</td>
                    </tr>
                </table>

                @if($pengajuan->isPending())
                <hr>
                <div class="d-flex gap-2 justify-content-end">
                    <a href="{{ route('pegawai.pengajuan.edit', $pengajuan) }}" class="btn btn-warning">
                        <i class="bi bi-pencil me-2"></i>Edit
                    </a>
                    <form method="POST" action="{{ route('pegawai.pengajuan.destroy', $pengajuan) }}"
                        onsubmit="return confirm('Hapus pengajuan ini?')">
                        @csrf @method('DELETE')
                        <button class="btn btn-danger">
                            <i class="bi bi-trash me-2"></i>Hapus
                        </button>
                    </form>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection