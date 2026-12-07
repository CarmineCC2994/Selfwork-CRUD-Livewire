<?php

namespace App\Livewire\Articles;

use App\Models\Article;
use Illuminate\Support\Facades\Storage;
use Livewire\Attributes\Validate;
use Livewire\Component;
use Livewire\WithFileUploads;

class Edit extends Component
{
    use WithFileUploads;

    public Article $article;

    #[Validate('required|string|min:3|max:255')]
    public string $title = '';

    #[Validate('required|string|min:3|max:255')]
    public string $subtitle = '';

    #[Validate('required|string|min:10')]
    public string $body = '';

    #[Validate('nullable|image|max:2048')]
    /** @var \Livewire\Features\SupportFileUploads\TemporaryUploadedFile|null */
    public $newImg;

    public function mount(Article $article): void
    {
        $this->article = $article;
        $this->title = $article->title;
        $this->subtitle = $article->subtitle;
        $this->body = $article->body;
    }

    public function deleteImage(): void
    {
        if ($this->article->img) {
            Storage::disk('public')->delete($this->article->img);
            $this->article->update(['img' => null]);
        }
    }

    public function update()
    {
        $this->validate();

        $imgPath = $this->article->img;

        if ($this->newImg) {
            if ($imgPath) {
                Storage::disk('public')->delete($imgPath);
            }
            $imgPath = $this->newImg->store('articles', 'public');
        }

        $this->article->update([
            'title' => $this->title,
            'subtitle' => $this->subtitle,
            'body' => $this->body,
            'img' => $imgPath,
        ]);

        session()->flash('success', 'Articolo aggiornato con successo.');

        return $this->redirectRoute('articles.index');
    }

    public function render()
    {
        return view('livewire.articles.edit');
    }
}