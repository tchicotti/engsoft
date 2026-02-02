<?php

namespace App\Livewire\Library;

use App\Models\Student;
use Livewire\Component;
use Livewire\WithPagination;

class Students extends Component
{
    use WithPagination;

    public string $search = '';
    public string $name = '';
    public string $email = '';
    public string $phone = '';
    public ?int $editingId = null;
    public bool $showModal = false;

    protected function rules(): array
    {
        $uniqueEmailRule = $this->editingId
            ? 'unique:students,email,' . $this->editingId
            : 'unique:students,email';

        return [
            'name' => ['required', 'string', 'min:2', 'max:255'],
            'email' => ['required', 'email', $uniqueEmailRule],
            'phone' => ['required', 'string', 'regex:/^\(\d{2}\)\s\d{4,5}-\d{4}$/'],
        ];
    }

    protected function messages(): array
    {
        return [
            'email.email' => 'O e-mail deve ser um endereço válido.',
            'email.unique' => 'Este e-mail já está cadastrado.',
            'phone.regex' => 'O telefone deve estar no formato (XX) XXXXX-XXXX ou (XX) XXXX-XXXX.',
        ];
    }

    public function create(): void
    {
        $this->reset(['name', 'email', 'phone', 'editingId']);
        $this->showModal = true;
    }

    public function edit(Student $student): void
    {
        $this->editingId = $student->id;
        $this->name = $student->name;
        $this->email = $student->email;
        $this->phone = $student->phone;
        $this->showModal = true;
    }

    public function save(): void
    {
        $this->validate();

        $data = [
            'name' => $this->name,
            'email' => $this->email,
            'phone' => $this->phone,
        ];

        if ($this->editingId) {
            $student = Student::findOrFail($this->editingId);
            $student->update($data);
            session()->flash('message', 'Aluno atualizado com sucesso!');
        } else {
            Student::create($data);
            session()->flash('message', 'Aluno criado com sucesso!');
        }

        $this->reset(['name', 'email', 'phone', 'editingId', 'showModal']);
    }

    public function delete(Student $student): void
    {
        $student->delete();
        session()->flash('message', 'Aluno excluído com sucesso!');
    }

    public function closeModal(): void
    {
        $this->reset(['name', 'email', 'phone', 'editingId', 'showModal']);
        $this->resetValidation();
    }

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function render()
    {
        $students = Student::query()
            ->when($this->search, fn ($query) => $query->where('name', 'like', "%{$this->search}%")
                ->orWhere('email', 'like', "%{$this->search}%"))
            ->orderBy('name')
            ->paginate(10);

        return view('livewire.library.students', [
            'students' => $students,
        ]);
    }
}
