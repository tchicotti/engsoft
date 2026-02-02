<?php

namespace App\Livewire\Library;

use App\Models\Publisher;
use Livewire\Component;
use Livewire\WithPagination;

class Publishers extends Component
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

    public function edit(Publisher $publisher): void
    {
        $this->editingId = $publisher->id;
        $this->name = $publisher->name;
        $this->showModal = true;
    }

    public function save(): void
    {
        $this->validate();

        if ($this->editingId) {
            $publisher = Publisher::findOrFail($this->editingId);
            $publisher->update(['name' => $this->name]);
            session()->flash('message', 'Editora atualizada com sucesso!');
        } else {
            Publisher::create(['name' => $this->name]);
            session()->flash('message', 'Editora criada com sucesso!');
        }

        $this->reset(['name', 'editingId', 'showModal']);
    }

    public function delete(Publisher $publisher): void
    {
        $publisher->delete();
        session()->flash('message', 'Editora excluída com sucesso!');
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
        $publishers = Publisher::query()
            ->when($this->search, fn ($query) => $query->where('name', 'like', "%{$this->search}%"))
            ->orderBy('name')
            ->paginate(10);

        return view('livewire.library.publishers', [
            'publishers' => $publishers,
        ]);
    }
}
