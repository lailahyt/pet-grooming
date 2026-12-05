@extends('layouts.pelanggan')

@section('judul', 'Booking · ' . config('grooming.nama_usaha'))
@section('body-class', 'has-sticky')

@php
    $oldRas = old('ras');
    $rasLainnya = $oldRas === 'Lainnya';
    $pilihanRas = ['Persia', 'Anggora', 'Domestik', 'Maine Coon', 'Lainnya'];

    $oldTanggal = old('tanggal');
    $hariKartu = collect(range(0, 13))->map(fn($i) => now()->startOfDay()->addDays($i));
@endphp

@section('isi')
    <div class="container form-wrap py-3">
        <h1 class="mb-3">Booking</h1>

        <div class="bg-surface rounded-3 p-3 small mb-4">
            Harap datang tepat waktu. Jika telat atau tidak jadi datang, mohon batalkan lewat sistem
            atau hubungi admin agar jam bisa dipakai pelanggan lain.
        </div>

        @if ($errors->has('jam_mulai_penuh'))
            <div class="alert alert-error">{{ $errors->first('jam_mulai_penuh') }}</div>
        @endif

        <form id="form-booking" method="POST" action="{{ url('/booking') }}" data-slot-url="{{ url('/slot') }}"
            data-old-jam="{{ old('jam_mulai') }}" novalidate>
            @csrf

            {{-- 1. Data kucing dan owner --}}
            <section class="mb-4">
                <h2 class="mb-3">1. Data kucing dan owner</h2>

                <div class="mb-3">
                    <label class="form-label" for="nama_kucing">Nama kucing</label>
                    <input class="form-control @error('nama_kucing') is-invalid @enderror" type="text" id="nama_kucing"
                        name="nama_kucing" value="{{ old('nama_kucing') }}" required>
                    @error('nama_kucing')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label" for="owner">Owner</label>
                    <input class="form-control @error('owner') is-invalid @enderror" type="text" id="owner"
                        name="owner" value="{{ old('owner') }}" required>
                    @error('owner')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <div class="form-label" id="label-ras">Jenis ras</div>
                    <div class="pilih-grup" role="radiogroup" aria-labelledby="label-ras">
                        @foreach ($pilihanRas as $r)
                            <div>
                                <input type="radio" class="btn-check" name="ras" id="ras-opsi-{{ $loop->index }}"
                                    value="{{ $r }}" autocomplete="off" @checked($oldRas === $r)>
                                <label class="pilih-opsi" for="ras-opsi-{{ $loop->index }}">{{ $r }}</label>
                            </div>
                        @endforeach
                    </div>
                    @error('ras')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3" id="ras-lainnya-wrap" @if (!$rasLainnya) hidden @endif>
                    <label class="form-label" for="ras_lainnya">Tulis jenis rasnya</label>
                    <input class="form-control @error('ras_lainnya') is-invalid @enderror" type="text" id="ras_lainnya"
                        name="ras_lainnya" value="{{ old('ras_lainnya') }}">
                    @error('ras_lainnya')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label" for="no_wa">No HP/WA</label>
                    <input class="form-control @error('no_wa') is-invalid @enderror" type="tel" inputmode="numeric"
                        id="no_wa" name="no_wa" value="{{ old('no_wa') }}" placeholder="08123456789" required>
                    @error('no_wa')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label" for="instagram">Instagram <span
                            class="text-muted-c fw-normal">(opsional)</span></label>
                    <input class="form-control @error('instagram') is-invalid @enderror" type="text" id="instagram"
                        name="instagram" value="{{ old('instagram') }}" placeholder="@namaakun">
                    @error('instagram')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label" for="catatan">Catatan <span
                            class="text-muted-c fw-normal">(opsional)</span></label>
                    <textarea class="form-control @error('catatan') is-invalid @enderror" id="catatan" name="catatan"
                        placeholder="Contoh: kucing agresif atau punya kutu">{{ old('catatan') }}</textarea>
                    @error('catatan')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </section>

            {{-- 2. Layanan --}}
            <section class="mb-4">
                <h2 class="mb-3">2. Layanan</h2>

                @if ($layanan->isEmpty())
                    <div class="bg-surface rounded-3 p-3">Belum ada layanan yang tersedia saat ini.</div>
                @else
                    <div class="d-grid gap-2">
                        @foreach ($layanan as $l)
                            <div>
                                <input type="radio" class="btn-check" name="layanan_id" id="layanan-{{ $l->id }}"
                                    value="{{ $l->id }}" autocomplete="off" @checked((string) old('layanan_id') === (string) $l->id) required>
                                <label class="layanan-kartu" for="layanan-{{ $l->id }}">
                                    <span>
                                        <span class="fw-semibold d-block">{{ $l->nama }}</span>
                                        <span class="text-muted-c small">{{ $l->durasi_menit }} menit ·
                                            Rp{{ number_format($l->harga, 0, ',', '.') }}</span>
                                    </span>
                                    <span class="centang" aria-hidden="true">✓</span>
                                </label>
                            </div>
                        @endforeach
                    </div>
                @endif
                @error('layanan_id')
                    <div class="text-danger small mt-1">{{ $message }}</div>
                @enderror
            </section>

            {{-- 3. Jadwal --}}
            <section class="mb-4">
                <h2 class="mb-3">3. Jadwal</h2>

                <div class="mb-2">
                    <div class="form-label" id="label-tanggal">Tanggal</div>

                    <div class="hari-scroll" id="hari-scroll" role="radiogroup" aria-labelledby="label-tanggal">
                        @foreach ($hariKartu as $i => $h)
                            <div>
                                <input type="radio" class="btn-check" name="tanggal_kartu"
                                    id="hari-{{ $i }}" value="{{ $h->toDateString() }}" autocomplete="off"
                                    @checked($oldTanggal === $h->toDateString())>
                                <label class="hari-kartu" for="hari-{{ $i }}"
                                    title="{{ $h->translatedFormat('l, j F Y') }}">
                                    <span class="hari-tag">{{ $i === 0 ? 'Hari ini' : '' }}</span>
                                    <span class="hari-nama">{{ $h->translatedFormat('D') }}</span>
                                    <span class="hari-angka">{{ $h->translatedFormat('j') }}</span>
                                    <span class="hari-bulan">{{ $h->translatedFormat('M') }}</span>
                                </label>
                            </div>
                        @endforeach
                    </div>

                    <input type="hidden" name="tanggal" id="tanggal" value="{{ old('tanggal') }}">
                    @error('tanggal')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror
                </div>

                <div class="fw-semibold mb-3" id="hari-teks" style="min-height:24px" aria-live="polite"></div>

                <div class="form-label">Jam</div>
                <div class="legenda d-flex flex-wrap gap-3 mb-2">
                    <span><i></i>Tersedia</span>
                    <span><i class="l-pilih"></i>Dipilih</span>
                    <span><i class="l-penuh"></i>Penuh</span>
                </div>

                <div class="row row-cols-4 row-cols-md-6 g-2" id="jam-grid" aria-live="polite">
                    <div class="col-12 jam-pesan">Pilih layanan dan tanggal dulu.</div>
                </div>

                <input type="hidden" name="jam_mulai" id="jam_mulai" value="{{ old('jam_mulai') }}">
                @error('jam_mulai')
                    <div class="text-danger small mt-2">{{ $message }}</div>
                @enderror
            </section>

            <div class="sticky-bar">
                <button type="submit" class="btn btn-primary" id="btn-kirim" disabled>Kirim Booking</button>
            </div>
        </form>
    </div>
@endsection

@push('scripts')
    <script src="{{ asset('js/booking.js') }}"></script>
@endpush
