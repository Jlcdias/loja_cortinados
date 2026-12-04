@extends('layouts.loja_cortinados')

@section('title', $cortinado->name . ' — Casa Cortina')

@section('content')
    <h1 class="page-title">Detalhes do Artigo</h1>

    <div id="detailsBox">
        @auth
            @if (Auth::user()->isAdmin)
                <div class="adminDetailActions">
                    <a href="{{ route('curtains.edit', $cortinado->id) }}"
                       class="editButton2"
                       title="Editar {{ $cortinado->name }}">
                        <img src="/img/edit.svg" alt="Editar">
                    </a>
                    <div class="deleteButton2"
                         onclick="confirmDelete('destroy_{{ $cortinado->id }}', '{{ addslashes($cortinado->name) }}')"
                         title="Eliminar {{ $cortinado->name }}">
                        <img src="/img/delete.svg" alt="Eliminar">
                        <form id="destroy_{{ $cortinado->id }}"
                              action="{{ route('curtains.destroy', $cortinado->id) }}"
                              method="POST">
                            @csrf
                            @method('DELETE')
                        </form>
                    </div>
                </div>
            @endif
        @endauth

        <div class="productDetailsImage">
            <img src="{{ $cortinado->img }}" alt="{{ $cortinado->name }}">
        </div>

        <div class="productDetailsInfo">
            <div class="productDetailsCategory">
                @if ($colecao)
                    <p>
                        Coleção:
                        <a href="{{ route('collections.show', $colecao->id) }}" class="collection-pill">
                            {{ $colecao->name }}
                        </a>
                    </p>
                @endif
            </div>

            <div class="productDetailsName">
                <h2>{{ $cortinado->name }}</h2>
            </div>

            <div class="productDetailsDescription">
                <p>{{ $cortinado->description }}</p>
            </div>

            <div class="specs-grid">
                <div class="spec-item">
                    <span class="spec-label">Tecido / Material</span>
                    <span class="spec-value">{{ $cortinado->fabric }}</span>
                </div>
                <div class="spec-item">
                    <span class="spec-label">Dimensões</span>
                    <span class="spec-value">{{ $cortinado->dimensions }}</span>
                </div>
                <div class="spec-item">
                    <span class="spec-label">Cor</span>
                    <span class="spec-value">{{ $cortinado->color }}</span>
                </div>
            </div>

            <div class="productDetailsCost">
                <h2>&euro; {{ number_format($cortinado->price, 2, ',', ' ') }}</h2>
            </div>

            <div class="productDetailsButtons">
                <a href="{{ route('curtains.index') }}">
                    <div class="button button-secondary">Voltar ao Catálogo</div>
                </a>

                @guest
                    <a href="{{ route('login') }}">
                        <div class="button">Entrar para Comprar</div>
                    </a>
                @endguest

                @auth
                    @if (!Auth::user()->isAdmin)
                        <form id="buy_{{ $cortinado->id }}"
                              action="{{ route('orders.store', $cortinado->id) }}"
                              method="POST">
                            @csrf
                        </form>
                        <div class="button" onclick="submitForm('buy_{{ $cortinado->id }}')">
                            Comprar Agora
                        </div>
                    @endif
                @endauth
            </div>
        </div>
    </div>

    {{-- Destaque Aleatório (muda a cada refresh) --}}
    @include('partials.destaque')
@endsection
