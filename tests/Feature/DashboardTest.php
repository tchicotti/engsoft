<?php

use App\Models\Author;
use App\Models\Book;
use App\Models\Loan;
use App\Models\Publisher;
use App\Models\Student;
use App\Models\User;
use Livewire\Livewire;

test('guests are redirected to the login page', function () {
    $response = $this->get(route('dashboard'));
    $response->assertRedirect(route('login'));
});

test('authenticated users can visit the dashboard', function () {
    $user = User::factory()->create();
    $this->actingAs($user);

    $response = $this->get(route('dashboard'));
    $response->assertOk();
});

test('dashboard displays correct counts', function () {
    $user = User::factory()->create();

    Author::factory()->count(3)->create();
    Publisher::factory()->count(2)->create();
    $author = Author::first();
    $publisher = Publisher::first();
    Book::factory()->count(5)->create([
        'author_id' => $author->id,
        'publisher_id' => $publisher->id,
    ]);
    Student::factory()->count(4)->create();

    Livewire::actingAs($user)
        ->test(\App\Livewire\Dashboard::class)
        ->assertSet('authorsCount', 3)
        ->assertSet('publishersCount', 2)
        ->assertSet('booksCount', 5)
        ->assertSet('studentsCount', 4);
});

test('dashboard displays active loans count', function () {
    $user = User::factory()->create();

    $author = Author::factory()->create();
    $publisher = Publisher::factory()->create();
    $book = Book::factory()->create([
        'author_id' => $author->id,
        'publisher_id' => $publisher->id,
    ]);
    $student = Student::factory()->create();

    // Empréstimo ativo (não devolvido)
    Loan::factory()->create([
        'book_id' => $book->id,
        'student_id' => $student->id,
        'returned_at' => null,
    ]);

    // Empréstimo devolvido
    Loan::factory()->create([
        'book_id' => $book->id,
        'student_id' => $student->id,
        'returned_at' => now(),
    ]);

    Livewire::actingAs($user)
        ->test(\App\Livewire\Dashboard::class)
        ->assertSet('loansCount', 2)
        ->assertSet('activeLoansCount', 1);
});

test('dashboard displays overdue loans count', function () {
    $user = User::factory()->create();

    $author = Author::factory()->create();
    $publisher = Publisher::factory()->create();
    $book = Book::factory()->create([
        'author_id' => $author->id,
        'publisher_id' => $publisher->id,
    ]);
    $student = Student::factory()->create();

    // Empréstimo atrasado (não devolvido e vencido)
    Loan::factory()->create([
        'book_id' => $book->id,
        'student_id' => $student->id,
        'due_date' => now()->subDays(1),
        'returned_at' => null,
    ]);

    // Empréstimo ativo mas no prazo
    Loan::factory()->create([
        'book_id' => $book->id,
        'student_id' => $student->id,
        'due_date' => now()->addDays(7),
        'returned_at' => null,
    ]);

    Livewire::actingAs($user)
        ->test(\App\Livewire\Dashboard::class)
        ->assertSet('overdueLoansCount', 1);
});