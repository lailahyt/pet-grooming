@extends('layouts.pelanggan')

@section('judul', trim($__env->yieldContent('kode')) . ' · ' . config('grooming.nama_usaha'))

@section('isi')
    <div class="container form-wrap py-5 text-center">
        <div class="fw-bold" style="font-family:var(--font-judul);font-size:4rem;line-height:1;color:var(--accent)">
            @yield('kode')
        </div>
        <h1 class="mt-3 mb-2">@yield('judul-error')</h1>
        <p class="text-muted-c mb-4">@yield('pesan')</p>
        <div class="d-grid gap-2">
            <a class="btn btn-primary" href="{{ url('/') }}">Kembali ke Beranda</a>
            <a class="btn btn-outline-primary" href="{{ url('/booking') }}">Booking Sekarang</a>
        </div>
    </div>
@endsection
