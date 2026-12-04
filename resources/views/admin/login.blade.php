@extends('layouts.pelanggan')

@section('judul', 'Login Admin · ' . config('grooming.nama_usaha'))

@section('isi')
    <div class="container form-wrap py-3">
        <h1 class="mb-3">Login Admin</h1>

        <form method="POST" action="{{ route('login.proses') }}" novalidate>
            @csrf
            <div class="mb-3">
                <label class="form-label" for="email">Email</label>
                <input class="form-control @error('email') is-invalid @enderror" type="email" id="email" name="email"
                    value="{{ old('email') }}" autocomplete="username" required autofocus>
                @error('email')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            <div class="mb-3">
                <label class="form-label" for="password">Kata sandi</label>
                <input class="form-control @error('password') is-invalid @enderror" type="password" id="password"
                    name="password" autocomplete="current-password" required>
                @error('password')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            <button type="submit" class="btn btn-primary w-100">Masuk</button>
        </form>
    </div>
@endsection
