@extends('layouts.loja_cortinados')

@section('title', 'Coleções de Cortinados — Casa Cortina')

@section('content')
    <div class="page-header-row">
        <div>
            <h1 class="page-title">Coleções</h1>
            <p class="page-subtitle">Explore as nossas linhas de cortinados, estores, sistemas de fixação e têxteis-lar.</p>
        </div>

        @auth
            @if (Auth::user()->isAdmin)
                <a href="{{ route('collections.create') }}" class="button button-primary">+ Nova Coleção</a>
            @endif
        @endauth
    </div>

    {{-- Destaque Aleatório (muda a cada refresh) --}}
    @include('partials.destaque')

    {{-- Barra de Pesquisa e Ordenação --}}
    <div class="toolbar-box">
        <form method="GET" action="{{ route('collections.index') }}" class="search-form">
            <input type="text"
                   name="pesquisa"
                   value="{{ $pesquisa }}"
                   placeholder="Pesquisar coleções..."
                   aria-label="Pesquisar coleções">
            <input type="hidden" name="ordenar" value="{{ $ordenar }}">
            <button type="submit" class="button">Pesquisar</button>
            @if ($pesquisa !== '')
                <a href="{{ route('collections.index', ['ordenar' => $ordenar]) }}" class="button button-secondary">Limpar</a>
            @endif
        </form>

        @php
            $colParams = $pesquisa !== '' ? ['pesquisa' => $pesquisa] : [];
        @endphp

        <div class="sort-buttons" role="group" aria-label="Ordenar coleções">
            <span class="sort-label">Ordenar:</span>
            <a href="{{ route('collections.index', array_merge($colParams, ['ordenar' => 'name_asc'])) }}"
               class="sort-btn {{ $ordenar === 'name_asc' ? 'active' : '' }}">
                Nome A-Z &uarr;
            </a>
            <a href="{{ route('collections.index', array_merge($colParams, ['ordenar' => 'name_desc'])) }}"
               class="sort-btn {{ $ordenar === 'name_desc' ? 'active' : '' }}">
                Nome Z-A &darr;
            </a>
            <a href="{{ route('collections.index', array_merge($colParams, ['ordenar' => 'count_desc'])) }}"
               class="sort-btn {{ $ordenar === 'count_desc' ? 'active' : '' }}">
                Mais Artigos &darr;
            </a>
        </div>
    </div>

    {{-- Listagem de Coleções --}}
    @if ($colecoes->count() > 0)
        <div id="categoryBox">
            @foreach ($colecoes as $colecao)
                <div class="categoryItemBox">
                    @auth
                        @if (Auth::user()->isAdmin)
                            <div class="adminCardActions">
                                <a href="{{ route('collections.edit', $colecao->id) }}"
                                   class="editButton"
                                   title="Editar {{ $colecao->name }}">
                                    <img src="/img/edit.svg" alt="Editar">
                                </a>
                                <div class="deleteButton"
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

                    <div class="categoryImage">
                        <a href="{{ route('collections.show', $colecao->id) }}">
                            <img src="{{ $colecao->img }}" alt="{{ $colecao->name }}">
                        </a>
                    </div>

                    <div class="categoryContent">
                        <div class="categoryName">
                            <h2>
                                <a href="{{ route('collections.show', $colecao->id) }}">{{ $colecao->name }}</a>
                            </h2>
                            <span class="count-badge">
                                {{ $colecao->curtains_count }} {{ $colecao->curtains_count === 1 ? 'artigo' : 'artigos' }}
                            </span>
                        </div>
                        <p class="categoryDescription">{{ \Illuminate\Support\Str::limit($colecao->description, 150) }}</p>
                        <div class="categoryButtons">
                            <a href="{{ route('collections.show', $colecao->id) }}" class="button">Ver Detalhes</a>
                            <a href="{{ route('collections.curtains', $colecao->id) }}" class="button button-secondary">Filtrar no Catálogo</a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        {{ $colecoes->links('partials.pagination') }}
    @else
        <div class="empty-state">
            <h3>Nenhuma coleção encontrada</h3>
            <p>Não foram encontradas coleções com os termos pesquisados.</p>
            <a href="{{ route('collections.index') }}" class="button">Ver todas as coleções</a>
        </div>
    @endif
@endsection
