<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Controle de Estoque')</title>

    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-body-secondary">

    <div class="row g-0 min-vh-100 align-items-center justify-content-center p-3">

        <main class="col-sm-10 col-md-7 col-lg-5 col-xl-4">

            <div class="text-center mb-4">
                <i class="bi bi-box-seam d-inline-block bg-primary text-white rounded-3 p-2 fs-1 lh-1 mb-2" aria-hidden="true"></i>
                <h4 class="fw-bold mb-0">Controle de Estoque</h4>
            </div>

            <div class="card border-0 shadow-sm">
                <div class="card-body p-4">
                    @yield('content')
                </div>
            </div>

        </main>

    </div>

</body>
</html>
