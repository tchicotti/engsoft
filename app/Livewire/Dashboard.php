<?php

namespace App\Livewire;

use App\Models\Author;
use App\Models\Book;
use App\Models\Loan;
use App\Models\Publisher;
use App\Models\Student;
use Livewire\Component;

class Dashboard extends Component
{
    public int $authorsCount = 0;
    public int $publishersCount = 0;
    public int $booksCount = 0;
    public int $studentsCount = 0;
    public int $loansCount = 0;
    public int $activeLoansCount = 0;
    public int $overdueLoansCount = 0;

    public function mount(): void
    {
        $this->authorsCount = Author::count();
        $this->publishersCount = Publisher::count();
        $this->booksCount = Book::count();
        $this->studentsCount = Student::count();
        $this->loansCount = Loan::count();
        $this->activeLoansCount = Loan::whereNull('returned_at')->count();
        $this->overdueLoansCount = Loan::whereNull('returned_at')
            ->where('due_date', '<', now())
            ->count();
    }

    public function render()
    {
        return view('livewire.dashboard');
    }
}
