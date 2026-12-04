@extends('layouts.admin')

@php $edit = $layanan->exists; @endphp

@section('judul', $edit ? 'Ubah Layanan' : 'Tambah Layanan')

@section('isi')
    <a class="btn btn-outline-primary btn-sm px-3 mb-3" style="min-height:40px" href="{{ route('admin.layanan.index') }}">
        <i class="bi bi-arrow-left me-2"></i>Kembali ke daftar
    </a>
    <h1 class="mb-3">{{ $edit ? 'Ubah Layanan' : 'Tambah Layanan' }}</h1>

    <form method="POST" style="max-width:480px" novalidate
        action="{{ $edit ? route('admin.layanan.update', $layanan) : route('admin.layanan.store') }}">
        @csrf
        @if ($edit)
            @method('PUT')
        @endif

        <div class="mb-3">
            <label class="form-label" for="nama">Nama layanan</label>
            <input class="form-control @error('nama') is-invalid @enderror" type="text" id="nama" name="nama"
                value="{{ old('nama', $layanan->nama) }}" required>
            @error('nama')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label class="form-label" for="harga">Harga (Rp)</label>
            <input class="form-control @error('harga') is-invalid @enderror" type="number" inputmode="numeric"
                min="1" id="harga" name="harga" value="{{ old('harga', $layanan->harga) }}" placeholder="50000"
                required>
            @error('harga')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-4">
            <label class="form-label" for="durasi_menit">Durasi (menit)</label>
            <input class="form-control @error('durasi_menit') is-invalid @enderror" type="number" inputmode="numeric"
                min="30" step="30" id="durasi_menit" name="durasi_menit"
                value="{{ old('durasi_menit', $layanan->durasi_menit) }}" placeholder="60" required>
            <div class="form-text">Kelipatan 30 menit: 30, 60, 90, 120, ...</div>
            @error('durasi_menit')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <button type="submit" class="btn btn-primary w-100">Simpan</button>
    </form>
@endsection
