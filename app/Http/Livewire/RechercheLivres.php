<?php

namespace App\Http\Livewire;

use App\Models\Book;
use App\Models\Category;
use App\Models\Tag;
use App\Models\Type;
use Livewire\Component;
use Livewire\WithPagination;
use Livewire\Attributes\Url;

class RechercheLivres extends Component
{
    use WithPagination;

    #[Url(except: '')]
    public string $search = '';

    #[Url(except: '')]
    public string $category = '';

    #[Url(except: '')]
    public string $sort_by = '';

    #[Url(except: [])]
    public array $selectedTypes = [];

    #[Url(except: [])]
    public array $selectedTags = [];

    public function updating(string $name): void
    {
        $this->resetPage();
    }

    public function render()
    {
        $booksQuery = Book::query()->with(['category', 'tags']);

        if ($this->search !== '') {
            $booksQuery->where('designation', 'like', '%' . $this->search . '%');
        }

        if ($this->category !== '') {
            $booksQuery->whereHas('category', function ($query) {
                $query->where('name', $this->category);
            });
        }

        if (!empty($this->selectedTypes)) {
            $booksQuery->whereIn('type', $this->selectedTypes);
        }

        if (!empty($this->selectedTags)) {
            $booksQuery->whereHas('tags', function ($query) {
                $query->whereIn('tags.id', $this->selectedTags);
            });
        }

        $order = match ($this->sort_by) {
            'date' => 'created_at',
            'prix' => 'prix',
            'titre' => 'designation',
            default => null,
        };

        if ($order !== null) {
            $booksQuery->orderBy($order);
        }

        return view('livewire.recherche-livres', [
            'books' => $booksQuery->paginate(5),
            'categories' => Category::all(),
            'tags' => Tag::all(),
            'types' => Type::all(),
        ]);
    }
}
