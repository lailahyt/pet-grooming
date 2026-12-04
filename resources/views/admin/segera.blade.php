@extends('layouts.admin')

@section('judul', $judul)

@section('isi')
    <h1 class="mb-3">{{ $judul }}</h1>
    <div class="bg-surface rounded-3 p-3">Halaman ini dibuat di Langkah 7.</div>
@endsection
