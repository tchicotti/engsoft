<?php

use App\Models\Book;
use App\Models\Loan;
use App\Models\Student;
use App\Models\User;
use Carbon\CarbonInterface;

beforeEach(function () {
    $this->user = User::factory()->create();
    $this->book = Book::factory()->create();
    $this->student = Student::factory()->create();
});

test('loans page can be rendered', function () {
    $response = $this->actingAs($this->user)->get(route('library.loans'));

    $response->assertOk();
});

test('loan can be created', function () {
    $loan = Loan::create([
        'book_id' => $this->book->id,
        'student_id' => $this->student->id,
        'due_date' => Loan::calculateDefaultDueDate(),
    ]);

    expect($loan)->toBeInstanceOf(Loan::class)
        ->and($loan->book_id)->toBe($this->book->id)
        ->and($loan->student_id)->toBe($this->student->id);
});

test('loan can be returned', function () {
    $loan = Loan::factory()->create(['returned_at' => null]);

    $loan->update(['returned_at' => now()]);

    expect($loan->fresh()->returned_at)->not->toBeNull();
});

test('loan can be deleted', function () {
    $loan = Loan::factory()->create();

    $loan->delete();

    expect(Loan::find($loan->id))->toBeNull();
});

test('loan belongs to book', function () {
    $loan = Loan::factory()->create(['book_id' => $this->book->id]);

    expect($loan->book)->toBeInstanceOf(Book::class)
        ->and($loan->book->id)->toBe($this->book->id);
});

test('loan belongs to student', function () {
    $loan = Loan::factory()->create(['student_id' => $this->student->id]);

    expect($loan->student)->toBeInstanceOf(Student::class)
        ->and($loan->student->id)->toBe($this->student->id);
});

test('loan is active when not returned', function () {
    $loan = Loan::factory()->create(['returned_at' => null]);

    expect($loan->isActive())->toBeTrue();
});

test('loan is not active when returned', function () {
    $loan = Loan::factory()->create(['returned_at' => now()]);

    expect($loan->isActive())->toBeFalse();
});

test('loan is overdue when past due date and not returned', function () {
    $loan = Loan::factory()->create([
        'due_date' => now()->subDays(3),
        'returned_at' => null,
    ]);

    expect($loan->isOverdue())->toBeTrue();
});

test('loan is not overdue when returned', function () {
    $loan = Loan::factory()->create([
        'due_date' => now()->subDays(3),
        'returned_at' => now()->subDay(),
    ]);

    expect($loan->isOverdue())->toBeFalse();
});

test('loan is not overdue when due date is in future', function () {
    $loan = Loan::factory()->create([
        'due_date' => now()->addDays(7),
        'returned_at' => null,
    ]);

    expect($loan->isOverdue())->toBeFalse();
});

test('calculate default due date returns date at least 7 days from now', function () {
    $dueDate = Loan::calculateDefaultDueDate();

    expect($dueDate->startOfDay()->gte(now()->addDays(7)->startOfDay()))->toBeTrue();
});

test('calculate default due date does not return weekend', function () {
    $dueDate = Loan::calculateDefaultDueDate();

    expect($dueDate->isWeekend())->toBeFalse();
});

test('due date validation rejects dates less than 7 days', function () {
    $date = now()->addDays(5);

    expect(Loan::isValidDueDate($date))->toBeFalse();
});

test('due date validation rejects weekends', function () {
    // Find the next Saturday that's at least 7 days away
    $date = now()->addDays(7);
    while (!$date->isSaturday()) {
        $date = $date->addDay();
    }

    expect(Loan::isValidDueDate($date))->toBeFalse();
});

test('due date validation accepts valid weekday at least 7 days away', function () {
    // Find a Monday that's at least 7 days away
    $date = now()->addDays(7);
    while (!$date->isMonday()) {
        $date = $date->addDay();
    }

    expect(Loan::isValidDueDate($date))->toBeTrue();
});

test('due date is cast to date', function () {
    $loan = Loan::factory()->create(['due_date' => '2025-12-15']);

    expect($loan->due_date)->toBeInstanceOf(CarbonInterface::class);
});

test('returned at is cast to datetime', function () {
    $loan = Loan::factory()->create(['returned_at' => now()]);

    expect($loan->returned_at)->toBeInstanceOf(CarbonInterface::class);
});

test('loan filter by active status', function () {
    Loan::factory()->create(['returned_at' => null]);
    Loan::factory()->create(['returned_at' => now()]);

    $activeLoans = Loan::whereNull('returned_at')->get();

    expect($activeLoans)->toHaveCount(1);
});

test('loan filter by returned status', function () {
    Loan::factory()->create(['returned_at' => null]);
    Loan::factory()->create(['returned_at' => now()]);

    $returnedLoans = Loan::whereNotNull('returned_at')->get();

    expect($returnedLoans)->toHaveCount(1);
});

test('loan filter by overdue status', function () {
    Loan::factory()->create([
        'due_date' => now()->subDays(3),
        'returned_at' => null,
    ]);
    Loan::factory()->create([
        'due_date' => now()->addDays(7),
        'returned_at' => null,
    ]);

    $overdueLoans = Loan::whereNull('returned_at')
        ->where('due_date', '<', now())
        ->get();

    expect($overdueLoans)->toHaveCount(1);
});
