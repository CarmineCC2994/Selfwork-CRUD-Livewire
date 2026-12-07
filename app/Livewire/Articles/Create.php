<?php

namespace App\Livewire\Articles;

use App\Models\Article;
use Livewire\Attributes\Validate;
use Livewire\Component;
use Livewire\WithFileUploads;

class Create extends Component
{
    use WithFileUploads;

    #[Validate('required|string|min:3|max:255')]
    public string $title = '';

    #[Validate('required|string|min:3|max:255')]
    public string $subtitle = '';

    #[Validate('required|string|min:10')]
    public string $body = '';

    #[Validate('nullable|image|max:2048')]
    public $img;

    public function store()
    {
        $this->validate();

        $imgPath = $this->img ? $this->img->store('articles', 'public') : null;

        Article::create([
            'title' => $this->title,
            'subtitle' => $this->subtitle,
            'body' => $this->body,
            'img' => $imgPath,
        ]);

        session()->flash('success', 'Articolo creato con successo.');

        return $this->redirectRoute('articles.index');
    }

    public function render()
    {
        return view('livewire.articles.create');
    }
}