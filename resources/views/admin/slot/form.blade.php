@extends('layouts.admin')

@section('judul', 'Tambah Tutup Slot')

@section('isi')
    <a class="btn btn-outline-primary btn-sm px-3 mb-3" style="min-height:40px" href="{{ route('admin.slot.index') }}">
        <i class="bi bi-arrow-left me-2"></i>Kembali ke daftar
    </a>
    <h1 class="mb-3">Tutup Slot</h1>

    <form method="POST" action="{{ route('admin.slot.store') }}" style="max-width:480px" novalidate>
        @csrf

        <div class="mb-3">
            <label class="form-label" for="tanggal">Tanggal</label>
            <input class="form-control @error('tanggal') is-invalid @enderror" type="date" id="tanggal" name="tanggal"
                value="{{ old('tanggal') }}" min="{{ now()->toDateString() }}" required>
            @error('tanggal')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="row g-2 mb-3">
            <div class="col-6">
                <label class="form-label" for="jam_mulai">Jam mulai</label>
                <input class="form-control @error('jam_mulai') is-invalid @enderror" type="time" id="jam_mulai"
                    name="jam_mulai" value="{{ old('jam_mulai', '09:00') }}" required>
                @error('jam_mulai')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            <div class="col-6">
                <label class="form-label" for="jam_selesai">Jam selesai</label>
                <input class="form-control @error('jam_selesai') is-invalid @enderror" type="time" id="jam_selesai"
                    name="jam_selesai" value="{{ old('jam_selesai', '17:00') }}" required>
                @error('jam_selesai')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
        </div>

        <div class="mb-4">
            <label class="form-label" for="alasan">Alasan <span class="fw-normal">(opsional)</span></label>
            <input class="form-control @error('alasan') is-invalid @enderror" type="text" id="alasan" name="alasan"
                value="{{ old('alasan') }}" placeholder="Contoh: libur nasional">
            @error('alasan')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <button type="submit" class="btn btn-primary w-100">Tutup Slot</button>
    </form>
@endsection
