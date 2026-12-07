<form wire:submit="update" class="card p-4 shadow-sm">
    <h1 class="h4 mb-3">Modifica articolo</h1>

    <div class="mb-3">
        <label for="title" class="form-label">Titolo</label>
        <input type="text" id="title" class="form-control @error('title') is-invalid @enderror" wire:model="title">
        @error('title')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="mb-3">
        <label for="subtitle" class="form-label">Sottotitolo</label>
        <input type="text" id="subtitle" class="form-control @error('subtitle') is-invalid @enderror" wire:model="subtitle">
        @error('subtitle')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="mb-3">
        <label for="body" class="form-label">Contenuto</label>
        <textarea id="body" rows="4" class="form-control @error('body') is-invalid @enderror" wire:model="body"></textarea>
        @error('body')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    @if ($article->img)
        <div class="mb-3">
            <label class="form-label d-block">Immagine attuale</label>
            <img src="{{ Storage::url($article->img) }}" alt="Immagine attuale" class="img-thumbnail mb-2" style="max-height: 160px;">
            <div>
                <button type="button" class="btn btn-sm btn-outline-danger" wire:click="deleteImage">
                    Elimina immagine
                </button>
            </div>
        </div>
    @endif

    <div class="mb-3">
        <label for="newImg" class="form-label">Sostituisci o aggiungi immagine</label>
        <input type="file" id="newImg" class="form-control @error('newImg') is-invalid @enderror" wire:model="newImg">
        @error('newImg')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror

        @if ($newImg)
            <img src="{{ $newImg->temporaryUrl() }}" alt="Anteprima nuova immagine" class="img-thumbnail mt-2" style="max-height: 160px;">
        @endif
    </div>

    <div class="d-flex gap-2">
        <button type="submit" class="btn btn-warning">Salva modifiche</button>
        <a href="{{ route('articles.index') }}" class="btn btn-secondary">Annulla</a>
    </div>
</form>