<!doctype html>

<html lang="id">

<head>
    <meta charset="utf-8" />
    <meta content="width=device-width,initial-scale=1" name="viewport" />
    <meta content="#102b61" name="theme-color" />
    <title>@yield('title', 'PT Nusantara Connection Abadi')</title>
    <meta
        content="PT Nusantara Connection Abadi menyediakan layanan media, pengadaan, riset, konsultasi, pendidikan, dan pelatihan."
        name="description" />
    <meta content="PT Nusantara Connection Abadi" name="author" />
    <meta content="index, follow" name="robots" />
    <meta content="Beranda | PT Nusantara Connection Abadi" property="og:title" />
    <meta
        content="PT Nusantara Connection Abadi menyediakan layanan media, pengadaan, riset, konsultasi, pendidikan, dan pelatihan."
        property="og:description" />
    <meta content="website" property="og:type" />
    <meta content="id_ID" property="og:locale" />
    <meta content="PT Nusantara Connection Abadi" property="og:site_name" />
    <meta content="summary" name="twitter:card" />
    <meta content="Beranda | PT Nusantara Connection Abadi" name="twitter:title" />
    <meta
        content="PT Nusantara Connection Abadi menyediakan layanan media, pengadaan, riset, konsultasi, pendidikan, dan pelatihan."
        name="twitter:description" />
    <link href="https://fonts.googleapis.com" rel="preconnect" />
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&amp;display=swap"
        rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link href="{{ asset('assets/style.css') }}" rel="stylesheet" />
</head>

<body>
    @include('partials.navbar')

    <main>
        @yield('content')
    </main>

    @include('partials.footer')

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('assets/common.js') }}"></script>
    @stack('scripts')
</body>

</html>
