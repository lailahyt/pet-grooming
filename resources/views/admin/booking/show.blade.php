@extends('layouts.admin')

@section('judul', 'Detail ' . $booking->kode)

@section('isi')
    <a class="btn btn-outline-primary btn-sm px-3 mb-3" style="min-height:40px"
        href="{{ route('admin.booking.index', ['tanggal' => $booking->tanggal->toDateString()]) }}">
        <i class="bi bi-arrow-left me-2"></i>Kembali ke daftar
    </a>

    <div style="max-width:640px">
        <div class="card mb-3">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <div>
                        <div class="small">Kode booking</div>
                        <div class="fw-bold fs-3" style="font-family:var(--font-judul)">{{ $booking->kode }}</div>
                    </div>
                    @include('partials.badge-status', ['status' => $booking->status])
                </div>

                <dl class="row mb-0">
                    <dt class="col-5 fw-semibold">Nama kucing</dt>
                    <dd class="col-7">{{ $booking->nama_kucing }}</dd>

                    <dt class="col-5 fw-semibold">Ras</dt>
                    <dd class="col-7">{{ $booking->ras }}</dd>

                    <dt class="col-5 fw-semibold">Owner</dt>
                    <dd class="col-7">{{ $booking->owner }}</dd>

                    <dt class="col-5 fw-semibold">No WA</dt>
                    <dd class="col-7">{{ $booking->no_wa }}</dd>

                    <dt class="col-5 fw-semibold">Instagram</dt>
                    <dd class="col-7">{{ $booking->instagram ?: '-' }}</dd>

                    <dt class="col-5 fw-semibold">Layanan</dt>
                    <dd class="col-7">
                        {{ $booking->layanan->nama }}<br>
                        <span class="small">Rp{{ number_format($booking->layanan->harga, 0, ',', '.') }}</span>
                    </dd>

                    <dt class="col-5 fw-semibold">Tanggal</dt>
                    <dd class="col-7">{{ $booking->tanggal->translatedFormat('l, d F Y') }}</dd>

                    <dt class="col-5 fw-semibold">Jam</dt>
                    <dd class="col-7">{{ substr($booking->jam_mulai, 0, 5) }} – {{ substr($booking->jam_selesai, 0, 5) }}
                    </dd>

                    <dt class="col-5 fw-semibold">Catatan</dt>
                    <dd class="col-7 mb-0">{{ $booking->catatan ?: '-' }}</dd>
                </dl>
            </div>
        </div>

        <div class="d-grid gap-2">
            <a class="btn btn-primary" target="_blank" rel="noopener" href="{{ $linkWa }}">
                <i class="bi bi-whatsapp me-2"></i>Hubungi lewat WA
            </a>

            @if ($booking->status === 'terkonfirmasi')
                <form method="POST" action="{{ route('admin.booking.selesai', $booking) }}"
                    data-konfirmasi="Booking {{ $booking->kode }} akan ditandai selesai." data-judul="Tandai selesai?"
                    data-tombol="Ya, tandai selesai" data-gaya="primary">
                    @csrf
                    <button class="btn btn-outline-primary w-100" type="submit">Tandai Selesai</button>
                </form>

                <form method="POST" action="{{ route('admin.booking.batal', $booking) }}"
                    data-konfirmasi="Booking {{ $booking->kode }} akan dibatalkan dan jamnya kosong lagi."
                    data-judul="Batalkan booking?" data-tombol="Ya, batalkan" data-gaya="danger">
                    @csrf
                    <button class="btn btn-outline-danger w-100" type="submit">Batalkan Booking</button>
                </form>
            @endif
        </div>
    </div>
@endsection
