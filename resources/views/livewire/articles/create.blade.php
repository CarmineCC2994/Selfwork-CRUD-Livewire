<form wire:submit="store" class="card p-4 shadow-sm">
    <h1 class="h4 mb-3">Nuovo articolo</h1>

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

    <div class="mb-3">
        <label for="img" class="form-label">Immagine</label>
        <input type="file" id="img" class="form-control @error('img') is-invalid @enderror" wire:model="img">
        @error('img')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror

        @if ($img)
            <img src="{{ $img->temporaryUrl() }}" alt="Anteprima" class="img-thumbnail mt-2" style="max-height: 160px;">
        @endif
    </div>

    <button type="submit" class="btn btn-primary">Salva articolo</button>
</form>