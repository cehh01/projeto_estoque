<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Controle de Estoque')</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>

    <div class="d-flex">

        {{-- Menu lateral --}}
        <aside class="bg-dark vh-100 p-3" style="width: 250px;">

            <h4 class="mb-4">Meu Sistema</h4>

            <nav class="nav flex-column">


                <a href="{{ url('/relatorios') }}" class="nav-link">
                    Dashboard
                </a>

            </nav>

        </aside>

        <main class="flex-grow-1">

            <header class="bg-white border-bottom px-4 py-3 d-flex align-items-center justify-content-between">

                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h2>@yield('page-title')</h2>
                </div>

                @yield('content')

            
            </header>

            @yield('content')

        </main>

    </div>

</body>
</html>