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

    <div class="row g-0">

        <aside class="col-lg-auto offcanvas-lg offcanvas-start sticky-lg-top d-flex d-print-none flex-column vh-100 bg-dark text-white"
            id="menu-lateral" tabindex="-1" aria-label="Menu">

            <div class="d-flex align-items-center gap-2 border-bottom border-light border-opacity-10 p-3">
                <i class="bi bi-box-seam bg-primary rounded-3 p-2 fs-5 lh-1" aria-hidden="true"></i>
                <span class="fw-bold">Controle de Estoque</span>
                <button type="button" class="btn-close btn-close-white d-lg-none ms-auto" data-bs-dismiss="offcanvas"
                    data-bs-target="#menu-lateral" aria-label="Fechar menu"></button>
            </div>

            <nav class="nav nav-pills flex-column gap-1 flex-grow-1 px-2 py-3" aria-label="Principal">
                <span class="nav-titulo text-uppercase fw-semibold px-3 pb-1">Navegação</span>
                <a href="{{ route('dashboard') }}" @class(['nav-link', 'active' => request()->routeIs('dashboard')])>
                    <i class="bi bi-speedometer2 me-2" aria-hidden="true"></i>Dashboard
                </a>
                <a href="{{ route('produtos') }}" @class(['nav-link', 'active' => request()->routeIs('produtos*')])>
                    <i class="bi bi-boxes me-2" aria-hidden="true"></i>Produtos
                </a>
                <a href="{{ route('movimentacoes') }}" @class(['nav-link', 'active' => request()->routeIs('movimentacoes*')])>
                    <i class="bi bi-arrow-left-right me-2" aria-hidden="true"></i>Movimentações
                </a>
                @can('admin')
                    <a href="{{ route('registros_acesso') }}" @class(['nav-link', 'active' => request()->routeIs('registros_acesso*')])>
                        <i class="bi bi-journal-text me-2" aria-hidden="true"></i>Registros de acesso
                    </a>
                @endcan
                <a href="{{ route('feedbacks') }}" @class(['nav-link', 'active' => request()->routeIs('feedbacks*')])>
                    <i class="bi bi-chat-left-text me-2" aria-hidden="true"></i>Deixe sua sugestão
                </a>
            </nav>
        </aside>

        <div class="col-lg overflow-hidden">

            <header class="bg-white border-bottom px-4 py-3 d-flex flex-wrap align-items-center gap-3">
                <button type="button" class="btn btn-outline-secondary d-lg-none d-print-none" data-bs-toggle="offcanvas"
                    data-bs-target="#menu-lateral" aria-controls="menu-lateral">
                    <i class="fa-solid fa-bars me-2" aria-hidden="true"></i>Menu
                </button>
                <h5 class="fw-bold mb-0 me-auto" id="pageTitle">@yield('page-title')</h5>

                <div class="dropdown d-print-none">
                    <button type="button" class="btn btn-light btn-sm bg-light rounded-pill d-flex align-items-center gap-2 p-1 pe-3 dropdown-toggle"
                        data-bs-toggle="dropdown" aria-expanded="false" aria-label="Menu do usuário">
                        <i class="bi bi-person bg-primary-subtle text-primary rounded-circle p-1 fs-5 lh-1" aria-hidden="true"></i>
                        <span class="fw-semibold text-capitalize d-none d-sm-inline">{{ auth()->user()->name }}</span>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end border-0 shadow mt-2">
                        <li class="px-3 py-2">
                            <span class="d-block fw-semibold text-capitalize">{{ auth()->user()->name }}</span>
                            <small class="text-body-secondary">{{ auth()->user()->email }}</small>
                        </li>
                        <li><hr class="dropdown-divider"></li>
                        <li>
                            <a href="{{ route('profile.edit') }}" class="dropdown-item py-2">
                                <i class="bi bi-person-gear me-2" aria-hidden="true"></i>Meu perfil
                            </a>
                        </li>
                        <li>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="dropdown-item py-2 text-danger">
                                    <i class="bi bi-box-arrow-right me-2" aria-hidden="true"></i>Sair
                                </button>
                            </form>
                        </li>
                    </ul>
                </div>
            </header>

            <div class="p-4">
                @yield('content')
            </div>

        </div>

    </div>

    @yield('post-script')
</body>
</html>