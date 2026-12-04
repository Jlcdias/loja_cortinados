@extends('layouts.loja_cortinados')

@section('title', $colecao->name . ' — Coleção — Casa Cortina')

@section('content')
    <h1 class="page-title">Detalhes da Coleção</h1>

    <div id="detailsBox" class="collectionDetailsBox">
        @auth
            @if (Auth::user()->isAdmin)
                <div class="adminDetailActions">
                    <a href="{{ route('collections.edit', $colecao->id) }}"
                       class="editButton2"
                       title="Editar {{ $colecao->name }}">
                        <img src="/img/edit.svg" alt="Editar">
                    </a>
                    <div class="deleteButton2"
                         onclick="confirmDelete('destroy_col_{{ $colecao->id }}', '{{ addslashes($colecao->name) }}')"
                         title="Eliminar {{ $colecao->name }}">
                        <img src="/img/delete.svg" alt="Eliminar">
                        <form id="destroy_col_{{ $colecao->id }}"
                              action="{{ route('collections.destroy', $colecao->id) }}"
                              method="POST">
                            @csrf
                            @method('DELETE')
                        </form>
                    </div>
                </div>
            @endif
        @endauth

        <div class="productDetailsImage">
            <img src="{{ $colecao->img }}" alt="{{ $colecao->name }}">
        </div>

        <div class="productDetailsInfo">
            <div class="productDetailsCategory">
                <span class="collection-pill">Coleção Casa Cortina</span>
            </div>

            <div class="productDetailsName">
                <h2>{{ $colecao->name }}</h2>
            </div>

            <div class="productDetailsDescription">
                <p>{{ $colecao->description }}</p>
            </div>

            <div class="specs-grid">
                <div class="spec-item">
                    <span class="spec-label">Total de Artigos nesta Coleção</span>
                    <span class="spec-value">{{ $cortinados->total() }}</span>
                </div>
            </div>

            <div class="productDetailsButtons">
                <a href="{{ route('collections.index') }}">
                    <div class="button button-secondary">Voltar às Coleções</div>
                </a>
                <a href="{{ route('collections.curtains', $colecao->id) }}">
                    <div class="button">Filtrar no Catálogo</div>
                </a>
            </div>
        </div>
    </div>

    {{-- Relação 1 para muitos: Lista de Cortinados pertencentes a esta Coleção --}}
    <section class="related-section">
        <div class="section-heading-row">
            <h2>Artigos da Coleção "{{ $colecao->name }}"</h2>
            @auth
                @if (Auth::user()->isAdmin)
                    <a href="{{ route('curtains.create') }}" class="button button-secondary">+ Adicionar Artigo</a>
                @endif
            @endauth
        </div>

        @if ($cortinados->count() > 0)
            <div id="contentBox">
                @foreach ($cortinados as $cortinado)
                    <div class="productBox">
                        <div class="productImage">
                            <a href="{{ route('curtains.show', $cortinado->id) }}">
                                <img src="{{ $cortinado->img }}" alt="{{ $cortinado->name }}">
                            </a>
                        </div>

                        <div class="productName">
                            <h2>
                                <a href="{{ route('curtains.show', $cortinado->id) }}">{{ $cortinado->name }}</a>
                            </h2>
                        </div>

                        <div class="productSpecs">
                            <span>{{ $cortinado->color }}</span> &middot; <span>{{ $cortinado->dimensions }}</span>
                        </div>

                        <div class="productCost">
                            <h2>&euro; {{ number_format($cortinado->price, 2, ',', ' ') }}</h2>
                        </div>

                        <div class="productButtons">
                            <a href="{{ route('curtains.show', $cortinado->id) }}">
                                <div class="button button-secondary">Detalhes</div>
                            </a>

                            @guest
                                <a href="{{ route('login') }}">
                                    <div class="button">Comprar</div>
                                </a>
                            @endguest

                            @auth
                                @if (!Auth::user()->isAdmin)
                                    <form id="buy_rel_{{ $cortinado->id }}"
                                          action="{{ route('orders.store', $cortinado->id) }}"
                                          method="POST">
                                        @csrf
                                    </form>
                                    <div class="button" onclick="submitForm('buy_rel_{{ $cortinado->id }}')">
                                        Comprar
                                    </div>
                                @endif
                            @endauth
                        </div>
                    </div>
                @endforeach
            </div>

            {{ $cortinados->links('partials.pagination') }}
        @else
            <div class="empty-state">
                <p>Ainda não existem artigos associados a esta coleção.</p>
            </div>
        @endif
    </section>

    {{-- Destaque Aleatório (muda a cada refresh) --}}
    @include('partials.destaque')
@endsection
