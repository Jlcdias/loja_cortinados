@extends('layouts.loja_cortinados')

@section('title', 'As Minhas Encomendas — Casa Cortina')

@section('content')
    <div class="page-header-row">
        <div>
            <h1 class="page-title">As Minhas Encomendas</h1>
            <p class="page-subtitle">Histórico de compras efetuadas na Casa Cortina.</p>
        </div>
        <a href="{{ route('curtains.index') }}" class="button button-secondary">Continuar a Comprar</a>
    </div>

    <div id="salesBox">
        @if ($encomendas->count() > 0)
            <div class="sales-summary">
                <span><strong>Total de encomendas:</strong> {{ $encomendas->total() }}</span>
                <span><strong>Valor acumulado:</strong> &euro; {{ number_format($totalGasto, 2, ',', ' ') }}</span>
            </div>

            @foreach ($encomendas as $encomenda)
                <div class="userSale">
                    <div class="userSaleDate">
                        <span class="sale-label">Data</span>
                        <h3>{{ $encomenda->date->format('d/m/Y H:i') }}</h3>
                    </div>

                    <div class="userSaleProductImg">
                        @if ($encomenda->curtain)
                            <a href="{{ route('curtains.show', $encomenda->curtain->id) }}">
                                <img src="{{ $encomenda->curtain->img }}" alt="{{ $encomenda->curtain->name }}">
                            </a>
                        @endif
                    </div>

                    <div class="userSaleProductName">
                        @if ($encomenda->curtain)
                            <h3>
                                <a href="{{ route('curtains.show', $encomenda->curtain->id) }}">
                                    {{ $encomenda->curtain->name }}
                                </a>
                            </h3>
                            <p class="sale-meta">
                                @if ($encomenda->curtain->collection)
                                    {{ $encomenda->curtain->collection->name }} &middot;
                                @endif
                                {{ $encomenda->curtain->color }} &middot; {{ $encomenda->curtain->dimensions }}
                            </p>
                        @else
                            <h3>Artigo indisponível</h3>
                        @endif
                    </div>

                    <div class="userSaleProductCost">
                        @if ($encomenda->curtain)
                            <h3>&euro; {{ number_format($encomenda->curtain->price, 2, ',', ' ') }}</h3>
                        @endif
                    </div>
                </div>
            @endforeach

            {{ $encomendas->links('partials.pagination') }}
        @else
            <div class="empty-state">
                <h3>Ainda não efetuou nenhuma encomenda</h3>
                <p>Explore o nosso catálogo de cortinados, estores e acessórios têxteis.</p>
                <a href="{{ route('curtains.index') }}" class="button">Explorar Catálogo</a>
            </div>
        @endif
    </div>
@endsection
