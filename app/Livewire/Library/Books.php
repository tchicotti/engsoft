<?php

namespace App\Livewire\Library;

use App\Models\Author;
use App\Models\Book;
use App\Models\Publisher;
use Livewire\Component;
use Livewire\WithPagination;

class Books extends Component
{
    use WithPagination;

    public string $search = '';
    public string $name = '';
    public ?int $author_id = null;
    public ?int $published_year = null;
    public ?int $publisher_id = null;
    public ?int $editingId = null;
    public bool $showModal = false;

    protected function rules(): array
    {
        return [
            'name' => ['required', 'string', 'min:2', 'max:255'],
            'author_id' => ['required', 'exists:authors,id'],
            'published_year' => ['required', 'integer', 'min:1000', 'max:' . date('Y')],
            'publisher_id' => ['required', 'exists:publishers,id'],
        ];
    }

    protected function messages(): array
    {
        return [
            'author_id.required' => 'O autor é obrigatório.',
            'author_id.exists' => 'O autor selecionado não existe.',
            'publisher_id.required' => 'A editora é obrigatória.',
            'publisher_id.exists' => 'A editora selecionada não existe.',
            'published_year.min' => 'O ano de publicação deve ser maior que 1000.',
            'published_year.max' => 'O ano de publicação não pode ser maior que o ano atual.',
        ];
    }

    public function create(): void
    {
        $this->reset(['name', 'author_id', 'published_year', 'publisher_id', 'editingId']);
        $this->showModal = true;
    }

    public function edit(Book $book): void
    {
        $this->editingId = $book->id;
        $this->name = $book->name;
        $this->author_id = $book->author_id;
        $this->published_year = $book->published_year;
        $this->publisher_id = $book->publisher_id;
        $this->showModal = true;
    }

    public function save(): void
    {
        $this->validate();

        $data = [
            'name' => $this->name,
            'author_id' => $this->author_id,
            'published_year' => $this->published_year,
            'publisher_id' => $this->publisher_id,
        ];

        if ($this->editingId) {
            $book = Book::findOrFail($this->editingId);
            $book->update($data);
            session()->flash('message', 'Livro atualizado com sucesso!');
        } else {
            Book::create($data);
            session()->flash('message', 'Livro criado com sucesso!');
        }

        $this->reset(['name', 'author_id', 'published_year', 'publisher_id', 'editingId', 'showModal']);
    }

    public function delete(Book $book): void
    {
        $book->delete();
        session()->flash('message', 'Livro excluído com sucesso!');
    }

    public function closeModal(): void
    {
        $this->reset(['name', 'author_id', 'published_year', 'publisher_id', 'editingId', 'showModal']);
        $this->resetValidation();
    }

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function render()
    {
        $books = Book::query()
            ->with(['author', 'publisher'])
            ->when($this->search, fn ($query) => $query->where('name', 'like', "%{$this->search}%"))
            ->orderBy('name')
            ->paginate(10);

        return view('livewire.library.books', [
            'books' => $books,
            'authors' => Author::orderBy('name')->get(),
            'publishers' => Publisher::orderBy('name')->get(),
        ]);
    }
}
