<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SIBAS WebGIS | Sistem Informasi Banjir Semarang</title>

    {{-- Bootstrap CSS --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">

    {{-- Font Awesome --}}
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css"
        integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />

    <style>
        :root {
            --sibas-primary: #0d6efd;
            --sibas-dark: #083b7a;
            --sibas-soft: #eaf3ff;
            --sibas-bg: #f5f7fb;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            background-color: var(--sibas-bg);
            color: #1f2937;
        }

        .page-wrapper {
            min-height: calc(100vh - 70px);
        }

        .card {
            border: none;
        }

        .btn {
            border-radius: 10px;
        }

        .btn-primary {
            box-shadow: 0 6px 14px rgba(13, 110, 253, 0.18);
        }

        .text-sibas {
            color: var(--sibas-primary);
        }

        .bg-sibas-soft {
            background-color: var(--sibas-soft);
        }
    </style>

    @yield('styles')

</head>

<body>
    @include('components.navbar')

    <main class="page-wrapper">
        @yield('content')
    </main>

    {{-- Bootstrap JS --}}
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"
        crossorigin="anonymous"></script>

    @yield('scripts')

    @include('components.toast')

</body>

</html>
