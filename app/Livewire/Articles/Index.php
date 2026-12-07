<?php

namespace App\Livewire\Articles;

use App\Models\Article;
use Illuminate\Support\Facades\Storage;
use Livewire\Component;

class Index extends Component
{
    public function destroy(Article $article): void
    {
        if ($article->img) {
            Storage::disk('public')->delete($article->img);
        }

        $article->delete();

        session()->flash('success', 'Articolo eliminato con successo.');
    }

    public function render()
    {
        return view('livewire.articles.index', [
            'articles' => Article::latest()->get(),
        ]);
    }
}