@extends('layouts.app')

@section('title', 'Ajukan Cuti / Pelatihan')
@section('page-title', 'Buat Pengajuan')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-7">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white d-flex justify-content-between">
                <span class="fw-semibold">Form Pengajuan</span>
                <a href="{{ route('pegawai.pengajuan.index') }}" class="btn btn-sm btn-outline-secondary">
                    <i class="bi bi-arrow-left me-1"></i>Kembali
                </a>
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('pegawai.pengajuan.store') }}">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Jenis Pengajuan</label>
                        <select name="jenis" class="form-select @error('jenis') is-invalid @enderror" required>
                            <option value="">-- Pilih --</option>
                            <option value="cuti"      {{ old('jenis') === 'cuti'      ? 'selected' : '' }}>Cuti</option>
                            <option value="pelatihan" {{ old('jenis') === 'pelatihan' ? 'selected' : '' }}>Pelatihan</option>
                        </select>
                        @error('jenis')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Keterangan</label>
                        <textarea name="keterangan" rows="3"
                            class="form-control @error('keterangan') is-invalid @enderror"
                            placeholder="Jelaskan alasan pengajuan..." required>{{ old('keterangan') }}</textarea>
                        @error('keterangan')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Tanggal Mulai</label>
                            <input type="date" name="tanggal_mulai" value="{{ old('tanggal_mulai') }}"
                                class="form-control @error('tanggal_mulai') is-invalid @enderror"
                                min="{{ date('Y-m-d') }}" required>
                            @error('tanggal_mulai')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Tanggal Selesai</label>
                            <input type="date" name="tanggal_selesai" value="{{ old('tanggal_selesai') }}"
                                class="form-control @error('tanggal_selesai') is-invalid @enderror"
                                min="{{ date('Y-m-d') }}" required>
                            @error('tanggal_selesai')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary w-100 mt-2">
                        <i class="bi bi-send me-2"></i>Kirim Pengajuan
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection