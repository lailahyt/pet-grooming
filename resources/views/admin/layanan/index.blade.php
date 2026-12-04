@extends('layouts.admin')

@section('judul', 'Layanan')

@section('isi')
    <div class="d-flex justify-content-between align-items-center mb-3 gap-2">
        <h1 class="mb-0">Layanan</h1>
        <a class="btn btn-primary px-3" href="{{ route('admin.layanan.create') }}">
            <i class="bi bi-plus-lg me-1"></i>Tambah
        </a>
    </div>

    @if ($daftar->isEmpty())
        <div class="bg-surface rounded-3 p-4 text-center">Belum ada layanan. Tekan Tambah untuk membuat yang pertama.</div>
    @else
        <div class="row g-3">
            @foreach ($daftar as $l)
                <div class="col-12 col-md-6 col-xl-4">
                    <div class="bg-surface rounded-4 p-3 h-100">
                        <div class="d-flex justify-content-between align-items-start gap-2 mb-1">
                            <div class="fw-semibold fs-5">{{ $l->nama }}</div>
                            @if ($l->aktif)
                                <span class="badge-status badge-ok">Aktif</span>
                            @else
                                <span class="badge-status badge-selesai">Nonaktif</span>
                            @endif
                        </div>
                        <div class="mb-3">
                            {{ $l->durasi_menit }} menit · <span
                                class="fw-semibold">Rp{{ number_format($l->harga, 0, ',', '.') }}</span>
                        </div>
                        <div class="d-flex gap-2">
                            <a class="btn btn-outline-primary grow" href="{{ route('admin.layanan.edit', $l) }}">Ubah</a>
                            <form method="POST" action="{{ route('admin.layanan.toggle', $l) }}" class="grow"
                                @if ($l->aktif) data-konfirmasi="Layanan {{ $l->nama }} tidak akan muncul di form booking. Booking lama tetap tersimpan."
                                    data-judul="Nonaktifkan layanan?" data-tombol="Ya, nonaktifkan" data-gaya="danger" @endif>
                                @csrf
                                <button type="submit"
                                    class="btn {{ $l->aktif ? 'btn-outline-danger' : 'btn-primary' }} w-100">
                                    {{ $l->aktif ? 'Nonaktifkan' : 'Aktifkan' }}
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
@endsection
