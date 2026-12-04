@if (isset($destaque) && $destaque)
    <section class="destaque-banner" aria-label="Artigo em destaque aleatório">
        <div class="destaque-badge">Destaque do Momento</div>
        <div class="destaque-body">
            <div class="destaque-img">
                <a href="{{ route('curtains.show', $destaque->id) }}">
                    <img src="{{ $destaque->img }}" alt="{{ $destaque->name }}">
                </a>
            </div>
            <div class="destaque-info">
                @if ($destaque->collection)
                    <a href="{{ route('collections.show', $destaque->collection->id) }}" class="destaque-collection">
                        {{ $destaque->collection->name }}
                    </a>
                @endif
                <h2>
                    <a href="{{ route('curtains.show', $destaque->id) }}">{{ $destaque->name }}</a>
                </h2>
                <p class="destaque-desc">{{ \Illuminate\Support\Str::limit($destaque->description, 140) }}</p>
                <div class="destaque-meta">
                    <span><strong>Tecido:</strong> {{ $destaque->fabric }}</span>
                    <span><strong>Cor:</strong> {{ $destaque->color }}</span>
                    <span><strong>Dimensões:</strong> {{ $destaque->dimensions }}</span>
                </div>
            </div>
            <div class="destaque-action">
                <div class="destaque-price">&euro; {{ number_format($destaque->price, 2, ',', ' ') }}</div>
                <a href="{{ route('curtains.show', $destaque->id) }}" class="button">Ver Detalhes</a>
            </div>
        </div>
    </section>
@endif
