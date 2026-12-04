@extends('layouts.loja_cortinados')

@section('title', isset($colecaoAtual) && $colecaoAtual ? $colecaoAtual->name . ' — Casa Cortina' : 'Catálogo de Cortinados e Afins — Casa Cortina')

@section('content')
    <div class="page-header-row">
        <div>
            <h1 class="page-title">
                @if ($colecaoAtual)
                    {{ $colecaoAtual->name }}
                @else
                    Catálogo de Cortinados e Afins
                @endif
            </h1>
            @if ($colecaoAtual)
                <p class="page-subtitle">
                    {{ $colecaoAtual->description }}
                    <a href="{{ route('collections.show', $colecaoAtual->id) }}" class="inline-link">Ver página da coleção &rarr;</a>
                </p>
            @else
                <p class="page-subtitle">Cortinados por medida, linho natural, blackouts, estores, varões e têxteis-lar.</p>
            @endif
        </div>

        @auth
            @if (Auth::user()->isAdmin)
                <a href="{{ route('curtains.create') }}" class="button button-primary">+ Novo Artigo</a>
            @endif
        @endauth
    </div>

    {{-- Destaque Aleatório (muda a cada refresh) --}}
    @include('partials.destaque')

    {{-- Filtro por Coleção (mantendo a estrutura do 06.3) --}}
    <div class="category-filter-bar">
        <h3>
            <a href="{{ route('curtains.index', array_filter(['pesquisa' => $pesquisa, 'ordenar' => $ordenar])) }}"
               @if ($idColecaoAtiva == 0) class="selected" @endif>
                Todos os artigos
            </a>
            @foreach ($colecoes as $colecao)
                <a href="{{ route('collections.curtains', array_merge(['id' => $colecao->id], array_filter(['pesquisa' => $pesquisa, 'ordenar' => $ordenar]))) }}"
                   @if ($colecao->id == $idColecaoAtiva) class="selected" @endif>
                    {{ $colecao->name }}
                </a>
            @endforeach
        </h3>
    </div>

    {{-- Barra de Pesquisa e Botões de Ordenação (Ascendente / Descendente) --}}
    <div class="toolbar-box">
        <form method="GET"
              action="{{ $idColecaoAtiva == 0 ? route('curtains.index') : route('collections.curtains', $idColecaoAtiva) }}"
              class="search-form">
            <input type="text"
                   name="pesquisa"
                   value="{{ $pesquisa }}"
                   placeholder="Pesquisar por nome, tecido, cor..."
                   aria-label="Pesquisar artigos">
            <input type="hidden" name="ordenar" value="{{ $ordenar }}">
            <button type="submit" class="button">Pesquisar</button>
            @if ($pesquisa !== '')
                <a href="{{ $idColecaoAtiva == 0 ? route('curtains.index', ['ordenar' => $ordenar]) : route('collections.curtains', ['id' => $idColecaoAtiva, 'ordenar' => $ordenar]) }}"
                   class="button button-secondary">
                    Limpar
                </a>
            @endif
        </form>

        @php
            $baseRoute = $idColecaoAtiva == 0 ? 'curtains.index' : 'collections.curtains';
            $baseParams = $idColecaoAtiva == 0 ? [] : ['id' => $idColecaoAtiva];
            if ($pesquisa !== '') {
                $baseParams['pesquisa'] = $pesquisa;
            }
        @endphp

        <div class="sort-buttons" role="group" aria-label="Ordenar artigos">
            <span class="sort-label">Ordenar:</span>
            <a href="{{ route($baseRoute, array_merge($baseParams, ['ordenar' => 'price_asc'])) }}"
               class="sort-btn {{ $ordenar === 'price_asc' ? 'active' : '' }}">
                Preço &uarr;
            </a>
            <a href="{{ route($baseRoute, array_merge($baseParams, ['ordenar' => 'price_desc'])) }}"
               class="sort-btn {{ $ordenar === 'price_desc' ? 'active' : '' }}">
                Preço &darr;
            </a>
            <a href="{{ route($baseRoute, array_merge($baseParams, ['ordenar' => 'name_asc'])) }}"
               class="sort-btn {{ $ordenar === 'name_asc' ? 'active' : '' }}">
                Nome A-Z &uarr;
            </a>
            <a href="{{ route($baseRoute, array_merge($baseParams, ['ordenar' => 'name_desc'])) }}"
               class="sort-btn {{ $ordenar === 'name_desc' ? 'active' : '' }}">
                Nome Z-A &darr;
            </a>
            <a href="{{ route($baseRoute, array_merge($baseParams, ['ordenar' => 'recent'])) }}"
               class="sort-btn {{ $ordenar === 'recent' ? 'active' : '' }}">
                Recentes
            </a>
        </div>
    </div>

    {{-- Grelha de Cortinados / Artigos --}}
    @if ($cortinados->count() > 0)
        <div id="contentBox">
            @foreach ($cortinados as $cortinado)
                <div class="productBox">
                    @auth
                        @if (Auth::user()->isAdmin)
                            <div class="adminCardActions">
                                <a href="{{ route('curtains.edit', $cortinado->id) }}"
                                   class="editButton"
                                   title="Editar {{ $cortinado->name }}">
                                    <img src="/img/edit.svg" alt="Editar">
                                </a>
                                <div class="deleteButton"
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

                    <div class="productImage">
                        <a href="{{ route('curtains.show', $cortinado->id) }}">
                            <img src="{{ $cortinado->img }}" alt="{{ $cortinado->name }}">
                        </a>
                    </div>

                    <div class="productCollectionTag">
                        @if ($cortinado->collection)
                            <a href="{{ route('collections.show', $cortinado->collection->id) }}">
                                {{ $cortinado->collection->name }}
                            </a>
                        @endif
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
                                <form id="buy_{{ $cortinado->id }}"
                                      action="{{ route('orders.store', $cortinado->id) }}"
                                      method="POST">
                                    @csrf
                                </form>
                                <div class="button" onclick="submitForm('buy_{{ $cortinado->id }}')">
                                    Comprar
                                </div>
                            @endif
                        @endauth
                    </div>
                </div>
            @endforeach
        </div>

        {{-- Paginação --}}
        {{ $cortinados->links('partials.pagination') }}
    @else
        <div class="empty-state">
            <h3>Nenhum artigo encontrado</h3>
            <p>Não foram encontrados cortinados ou artigos com os critérios selecionados.</p>
            <a href="{{ route('curtains.index') }}" class="button">Ver todo o catálogo</a>
        </div>
    @endif
@endsection
