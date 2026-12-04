<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link rel="stylesheet" href="/css/style.css">
    <script src="/js/base.js" defer></script>
    <script src="https://upload-widget.cloudinary.com/global/all.js" type="text/javascript"></script>
    <title>@yield('title', 'Casa Cortina — Loja Online de Cortinados e Afins')</title>
</head>
<body>
    @stack('scripts')

    <header class="site-header">
        <div class="header-inner">
            <div class="brand-area">
                <h1>
                    <a href="{{ route('curtains.index') }}">Casa Cortina</a>
                </h1>
                <span class="brand-subtitle">Cortinados &amp; Têxteis-Lar</span>
            </div>

            <button type="button" class="menu-toggle" id="menuToggle" aria-label="Abrir menu">
                &#9776;
            </button>

            <nav class="main-nav" id="mainNav">
                <a href="{{ route('curtains.index') }}"
                   class="{{ in_array(Route::currentRouteName(), ['curtains.index', 'collections.curtains', 'curtains.show']) ? 'active' : '' }}">
                    Catálogo
                </a>
                <a href="{{ route('collections.index') }}"
                   class="{{ in_array(Route::currentRouteName(), ['collections.index', 'collections.show']) ? 'active' : '' }}">
                    Coleções
                </a>
                <a href="{{ route('contact.index') }}"
                   class="{{ Route::currentRouteName() === 'contact.index' ? 'active' : '' }}">
                    Contactos
                </a>
                @auth
                    <a href="{{ route('dashboard') }}"
                       class="{{ Route::currentRouteName() === 'dashboard' ? 'active' : '' }}">
                        Painel
                    </a>
                    @if (!Auth::user()->isAdmin)
                        <a href="{{ route('orders.index') }}"
                           class="{{ Route::currentRouteName() === 'orders.index' ? 'active' : '' }}">
                            Encomendas
                        </a>
                    @endif
                @endauth
            </nav>

            <div class="auth-area">
                @guest
                    @if (Route::currentRouteName() != 'login' && Route::currentRouteName() != 'register')
                        <a href="{{ route('login') }}" id="accessButton">Entrar</a>
                    @endif
                @endguest

                @auth
                    <div id="userGreet">
                        <a href="{{ route('dashboard') }}" title="Ir para o Painel de Controlo">
                            Olá, {{ Auth::user()->name }}
                            @if (Auth::user()->isAdmin)
                                <span class="badge-admin">Admin</span>
                            @endif
                        </a>
                    </div>
                    <div id="accessButton" onclick="submitForm('logout')">
                        <form id="logout" action="{{ route('logout') }}" method="POST">@csrf</form>
                        Sair
                    </div>
                @endauth
            </div>
        </div>
    </header>

    <main id="content">
        @if (session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-error">
                {{ session('error') }}
            </div>
        @endif

        @yield('content')
    </main>

    <footer class="site-footer">
        <div class="footer-inner">
            <p><strong>Casa Cortina</strong> — Loja Online de Cortinados e Afins &copy; {{ date('Y') }}</p>
            <p class="footer-links">
                <a href="{{ route('curtains.index') }}">Catálogo</a> &middot;
                <a href="{{ route('collections.index') }}">Coleções</a> &middot;
                <a href="{{ route('contact.index') }}">Contactos</a>
            </p>
        </div>
    </footer>
</body>
</html>
