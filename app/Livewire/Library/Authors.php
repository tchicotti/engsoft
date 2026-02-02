<?php

namespace App\Livewire\Library;

use App\Models\Author;
use Livewire\Component;
use Livewire\WithPagination;

class Authors extends Component
{
    use WithPagination;

    public string $search = '';
    public string $name = '';
    public ?int $editingId = null;
    public bool $showModal = false;

    protected function rules(): array
    {
        return [
            'name' => ['required', 'string', 'min:2', 'max:255'],
        ];
    }

    public function create(): void
    {
        $this->reset(['name', 'editingId']);
        $this->showModal = true;
    }

    public function edit(Author $author): void
    {
        $this->editingId = $author->id;
        $this->name = $author->name;
        $this->showModal = true;
    }

    public function save(): void
    {
        $this->validate();

        if ($this->editingId) {
            $author = Author::findOrFail($this->editingId);
            $author->update(['name' => $this->name]);
            session()->flash('message', 'Autor atualizado com sucesso!');
        } else {
            Author::create(['name' => $this->name]);
            session()->flash('message', 'Autor criado com sucesso!');
        }

        $this->reset(['name', 'editingId', 'showModal']);
    }

    public function delete(Author $author): void
    {
        $author->delete();
        session()->flash('message', 'Autor excluído com sucesso!');
    }

    public function closeModal(): void
    {
        $this->reset(['name', 'editingId', 'showModal']);
        $this->resetValidation();
    }

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function render()
    {
        $authors = Author::query()
            ->when($this->search, fn ($query) => $query->where('name', 'like', "%{$this->search}%"))
            ->orderBy('name')
            ->paginate(10);

        return view('livewire.library.authors', [
            'authors' => $authors,
        ]);
    }
}
