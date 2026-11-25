@if(isset($destaque) && $destaque)
    <a class="spotlight" href="{{ route('veiculos.show', $destaque) }}">
        <div class="spotlight-media">
            <img src="{{ $destaque->imagem_url ?: asset('images/vehicle-placeholder.svg') }}" alt="{{ $destaque->marca }} {{ $destaque->modelo }}" loading="lazy">
        </div>
        <div class="spotlight-copy">
            <span class="badge">Destaque do momento</span>
            <h2>{{ $destaque->marca }} {{ $destaque->modelo }}</h2>
            <p class="muted">{{ $destaque->categoria->nome }} · {{ $destaque->ano }} · {{ number_format($destaque->quilometragem, 0, ',', '.') }} km</p>
        </div>
        <strong class="price">{{ number_format((float) $destaque->preco, 2, ',', '.') }} €</strong>
    </a>
@endif
