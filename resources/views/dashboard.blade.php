@extends('layouts.loja_cortinados')

@section('title', 'Painel de Controlo — Casa Cortina')

@section('content')
    <h1 class="page-title">Painel de Controlo</h1>
    <p class="page-subtitle center-text">
        Bem-vindo(a), <strong>{{ Auth::user()->name }}</strong>
        ({{ Auth::user()->isAdmin ? 'Administrador da Loja' : 'Cliente Registado' }}).
    </p>

    <div id="dashboardBox">
        <div class="dashboard-stats">
            <div class="stat-card">
                <span class="stat-number">{{ $totalCortinados }}</span>
                <span class="stat-label">Artigos no Catálogo</span>
            </div>
            <div class="stat-card">
                <span class="stat-number">{{ $totalColecoes }}</span>
                <span class="stat-label">Coleções Disponíveis</span>
            </div>
            @if (!Auth::user()->isAdmin)
                <div class="stat-card">
                    <span class="stat-number">{{ $minhasEncomendas }}</span>
                    <span class="stat-label">As Minhas Encomendas</span>
                </div>
            @endif
        </div>

        <div class="dashboard-links">
            <a href="{{ route('curtains.index') }}" class="dashboard-link-card">
                <h3>Ver Catálogo</h3>
                <p>Explorar todos os cortinados, estores e acessórios.</p>
            </a>

            <a href="{{ route('collections.index') }}" class="dashboard-link-card">
                <h3>Ver Coleções</h3>
                <p>Consultar e gerir as coleções disponíveis na loja.</p>
            </a>

            @if (Auth::user()->isAdmin)
                <a href="{{ route('curtains.create') }}" class="dashboard-link-card admin-highlight">
                    <h3>+ Criar Artigo</h3>
                    <p>Adicionar um novo cortinado, estore, varão ou acessório.</p>
                </a>

                <a href="{{ route('collections.create') }}" class="dashboard-link-card admin-highlight">
                    <h3>+ Criar Coleção</h3>
                    <p>Criar uma nova coleção/categoria de artigos.</p>
                </a>
            @else
                <a href="{{ route('orders.index') }}" class="dashboard-link-card">
                    <h3>As Minhas Encomendas</h3>
                    <p>Consultar o histórico completo das suas compras.</p>
                </a>
            @endif

            <a href="{{ route('profile.edit') }}" class="dashboard-link-card">
                <h3>O Meu Perfil</h3>
                <p>Atualizar o seu nome, endereço de email ou palavra-passe.</p>
            </a>
        </div>
    </div>
@endsection
