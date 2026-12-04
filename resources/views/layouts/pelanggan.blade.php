<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('judul', config('grooming.nama_usaha'))</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Fraunces:wght@600;700&family=Plus+Jakarta+Sans:wght@400;600;700&display=swap"
        rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>

<body class="@yield('body-class')">
    @include('partials.flash')
    @include('partials.modal-konfirmasi')
    <header class="py-3">
        <div class="container">
            <a class="brand" href="{{ route('beranda') }}">{{ config('grooming.nama_usaha') }}</a>
        </div>
    </header>

    <main>
        @yield('isi')
    </main>

    <footer class="py-4 text-center text-muted-c small">
        <div class="container">Demo sistem booking · data hanya contoh</div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('js/tanggal.js') }}"></script>
    <script src="{{ asset('js/toast.js') }}"></script>
    <script src="{{ asset('js/konfirmasi.js') }}"></script>
    @stack('scripts')
</body>

</html>
