@extends('layouts.admin')

@section('judul', 'Tutup Slot')

@section('isi')
    <div class="d-flex justify-content-between align-items-center mb-3 gap-2">
        <h1 class="mb-0">Tutup Slot</h1>
        <a class="btn btn-primary px-3" href="{{ route('admin.slot.create') }}">
            <i class="bi bi-plus-lg me-1"></i>Tambah
        </a>
    </div>

    <p class="mb-3">Jam yang ditutup tidak bisa dipesan pelanggan. Booking yang sudah ada tidak ikut berubah.</p>

    @if ($daftar->isEmpty())
        <div class="bg-surface rounded-3 p-4 text-center">Tidak ada slot yang ditutup.</div>
    @else
        <div class="row g-3">
            @foreach ($daftar as $s)
                <div class="col-12 col-md-6 col-xl-4">
                    <div class="bg-surface rounded-4 p-3 h-100">
                        <div class="fw-semibold">{{ $s->tanggal->translatedFormat('l, d F Y') }}</div>
                        <div class="b-jam mb-1">{{ substr($s->jam_mulai, 0, 5) }} – {{ substr($s->jam_selesai, 0, 5) }}
                        </div>
                        <div class="mb-3 small">{{ $s->alasan ?: 'Tanpa keterangan' }}</div>
                        <form method="POST" action="{{ route('admin.slot.destroy', $s) }}"
                            data-konfirmasi="Slot ini akan dibuka kembali dan jamnya bisa dipesan pelanggan."
                            data-judul="Buka kembali slot?" data-tombol="Ya, buka kembali" data-gaya="danger">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-outline-danger w-100">Hapus (buka kembali)</button>
                        </form>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
@endsection
