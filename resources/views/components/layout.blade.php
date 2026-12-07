<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Selfwork CRUD Livewire' }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>
<body class="bg-light">
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4">
        <div class="container">
            <a class="navbar-brand" href="{{ route('articles.index') }}">CRUD Livewire</a>
            <div class="navbar-nav">
                <a class="nav-link" href="{{ route('articles.index') }}">Articoli</a>
                <a class="nav-link" href="{{ route('articles.create') }}">Nuovo Articolo</a>
            </div>
        </div>
    </nav>

    {{ $slot }}

    @livewireScripts
</body>
</html>