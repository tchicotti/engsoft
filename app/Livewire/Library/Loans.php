<?php

namespace App\Livewire\Library;

use App\Models\Book;
use App\Models\Loan;
use App\Models\Student;
use Carbon\Carbon;
use Livewire\Component;
use Livewire\WithPagination;

class Loans extends Component
{
    use WithPagination;

    public string $search = '';
    public ?int $book_id = null;
    public ?int $student_id = null;
    public ?string $due_date = null;
    public ?int $editingId = null;
    public bool $showModal = false;
    public string $filter = 'active'; // active, returned, overdue, all

    protected function rules(): array
    {
        return [
            'book_id' => ['required', 'exists:books,id'],
            'student_id' => ['required', 'exists:students,id'],
            'due_date' => ['required', 'date', 'after_or_equal:' . now()->addDays(7)->format('Y-m-d')],
        ];
    }

    protected function messages(): array
    {
        return [
            'book_id.required' => 'O livro é obrigatório.',
            'book_id.exists' => 'O livro selecionado não existe.',
            'student_id.required' => 'O aluno é obrigatório.',
            'student_id.exists' => 'O aluno selecionado não existe.',
            'due_date.required' => 'A data de devolução é obrigatória.',
            'due_date.after_or_equal' => 'A data de devolução deve ser pelo menos 7 dias a partir de hoje.',
        ];
    }

    public function create(): void
    {
        $this->reset(['book_id', 'student_id', 'editingId']);
        $this->due_date = Loan::calculateDefaultDueDate()->format('Y-m-d');
        $this->showModal = true;
    }

    public function save(): void
    {
        $this->validate();

        // Validate due date is not on weekend
        $dueDate = Carbon::parse($this->due_date);
        if ($dueDate->isWeekend()) {
            $this->addError('due_date', 'A data de devolução não pode ser em um fim de semana.');
            return;
        }

        // Check if book is already loaned
        $book = Book::find($this->book_id);
        if ($book && $book->isLoaned()) {
            $this->addError('book_id', 'Este livro já está emprestado.');
            return;
        }

        Loan::create([
            'book_id' => $this->book_id,
            'student_id' => $this->student_id,
            'due_date' => $this->due_date,
        ]);

        session()->flash('message', 'Empréstimo registrado com sucesso!');
        $this->reset(['book_id', 'student_id', 'due_date', 'showModal']);
    }

    public function returnBook(Loan $loan): void
    {
        $loan->update(['returned_at' => now()]);
        session()->flash('message', 'Livro devolvido com sucesso!');
    }

    public function delete(Loan $loan): void
    {
        $loan->delete();
        session()->flash('message', 'Empréstimo excluído com sucesso!');
    }

    public function closeModal(): void
    {
        $this->reset(['book_id', 'student_id', 'due_date', 'editingId', 'showModal']);
        $this->resetValidation();
    }

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function updatingFilter(): void
    {
        $this->resetPage();
    }

    public function render()
    {
        $loansQuery = Loan::query()
            ->with(['book', 'student'])
            ->when($this->search, function ($query) {
                $query->whereHas('book', fn ($q) => $q->where('name', 'like', "%{$this->search}%"))
                    ->orWhereHas('student', fn ($q) => $q->where('name', 'like', "%{$this->search}%"));
            });

        // Apply filter
        $loansQuery = match ($this->filter) {
            'active' => $loansQuery->whereNull('returned_at'),
            'returned' => $loansQuery->whereNotNull('returned_at'),
            'overdue' => $loansQuery->whereNull('returned_at')->where('due_date', '<', now()),
            default => $loansQuery,
        };

        $loans = $loansQuery->orderBy('due_date', 'desc')->paginate(10);

        // Get only available books (not currently loaned)
        $availableBooks = Book::query()
            ->whereDoesntHave('loans', fn ($q) => $q->whereNull('returned_at'))
            ->orderBy('name')
            ->get();

        return view('livewire.library.loans', [
            'loans' => $loans,
            'books' => $availableBooks,
            'students' => Student::orderBy('name')->get(),
        ]);
    }
}
