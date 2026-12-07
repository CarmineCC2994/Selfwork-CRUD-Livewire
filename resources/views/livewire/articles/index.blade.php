<div>
    @if (session()->has('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0">Elenco Articoli</h1>
        <a href="{{ route('articles.create') }}" class="btn btn-success">Crea articolo</a>
    </div>

    <div class="row g-3">
        @forelse ($articles as $article)
            <div class="col-md-4" wire:key="article-{{ $article->id }}">
                <div class="card h-100">
                    @if ($article->img)
                        <img src="{{ Storage::url($article->img) }}" class="card-img-top" alt="{{ $article->title }}" style="height: 180px; object-fit: cover;">
                    @endif
                    <div class="card-body">
                        <h5 class="card-title">{{ $article->title }}</h5>
                        <h6 class="card-subtitle mb-2 text-muted">{{ $article->subtitle }}</h6>
                        <p class="card-text">{{ $article->body }}</p>
                    </div>
                    <div class="card-footer d-flex gap-2">
                        <a href="{{ route('articles.edit', $article) }}" class="btn btn-sm btn-warning">Modifica</a>
                        <button type="button" class="btn btn-sm btn-danger"
                            wire:click="destroy({{ $article->id }})"
                            wire:confirm="Vuoi eliminare questo articolo?">
                            Elimina
                        </button>
                    </div>
                </div>
            </div>
        @empty
            <p class="text-muted">Nessun articolo presente.</p>
        @endforelse
    </div>
</div>