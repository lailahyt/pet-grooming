@extends('layouts.admin')

@section('judul', 'Pengaturan')

@section('isi')
    <h1 class="mb-3">Pengaturan</h1>

    <form method="POST" action="{{ route('admin.pengaturan.update') }}" style="max-width:480px" novalidate>
        @csrf
        @method('PUT')

        <div class="row g-2 mb-3">
            <div class="col-6">
                <label class="form-label" for="jam_buka">Jam buka</label>
                <input class="form-control @error('jam_buka') is-invalid @enderror" type="time" id="jam_buka"
                    name="jam_buka" value="{{ old('jam_buka', substr($p->jam_buka, 0, 5)) }}" required>
                @error('jam_buka')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            <div class="col-6">
                <label class="form-label" for="jam_tutup">Jam tutup</label>
                <input class="form-control @error('jam_tutup') is-invalid @enderror" type="time" id="jam_tutup"
                    name="jam_tutup" value="{{ old('jam_tutup', substr($p->jam_tutup, 0, 5)) }}" required>
                @error('jam_tutup')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
        </div>

        <div class="mb-3">
            <label class="form-label" for="jumlah_groomer">Jumlah groomer</label>
            <input class="form-control @error('jumlah_groomer') is-invalid @enderror" type="number" inputmode="numeric"
                min="1" id="jumlah_groomer" name="jumlah_groomer"
                value="{{ old('jumlah_groomer', $p->jumlah_groomer) }}" required>
            <div class="form-text">Jumlah kucing yang bisa digroom bersamaan.</div>
            @error('jumlah_groomer')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label class="form-label" for="batas_batal_jam">Batas pembatalan (jam sebelum jadwal)</label>
            <input class="form-control @error('batas_batal_jam') is-invalid @enderror" type="number" inputmode="numeric"
                min="0" id="batas_batal_jam" name="batas_batal_jam"
                value="{{ old('batas_batal_jam', $p->batas_batal_jam) }}" required>
            @error('batas_batal_jam')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="bg-surface rounded-3 p-3 small mb-4">
            Perubahan hanya berlaku untuk pemesanan berikutnya. Booking yang sudah ada tidak diubah.
        </div>

        <button type="submit" class="btn btn-primary w-100">Simpan</button>
    </form>
@endsection
