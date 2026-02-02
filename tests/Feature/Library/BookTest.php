<?php

use App\Models\Author;
use App\Models\Book;
use App\Models\Loan;
use App\Models\Publisher;
use App\Models\Student;
use App\Models\User;

beforeEach(function () {
    $this->user = User::factory()->create();
    $this->author = Author::factory()->create();
    $this->publisher = Publisher::factory()->create();
});

test('books page can be rendered', function () {
    $response = $this->actingAs($this->user)->get(route('library.books'));

    $response->assertOk();
});

test('book can be created', function () {
    $book = Book::create([
        'name' => 'Test Book',
        'author_id' => $this->author->id,
        'published_year' => 2024,
        'publisher_id' => $this->publisher->id,
    ]);

    expect($book)->toBeInstanceOf(Book::class)
        ->and($book->name)->toBe('Test Book')
        ->and($book->published_year)->toBe(2024);
});

test('book can be updated', function () {
    $book = Book::factory()->create(['name' => 'Original Book']);

    $book->update(['name' => 'Updated Book']);

    expect($book->fresh()->name)->toBe('Updated Book');
});

test('book can be deleted', function () {
    $book = Book::factory()->create();

    $book->delete();

    expect(Book::find($book->id))->toBeNull();
});

test('book belongs to author', function () {
    $book = Book::factory()->create(['author_id' => $this->author->id]);

    expect($book->author)->toBeInstanceOf(Author::class)
        ->and($book->author->id)->toBe($this->author->id);
});

test('book belongs to publisher', function () {
    $book = Book::factory()->create(['publisher_id' => $this->publisher->id]);

    expect($book->publisher)->toBeInstanceOf(Publisher::class)
        ->and($book->publisher->id)->toBe($this->publisher->id);
});

test('book has many loans', function () {
    $book = Book::factory()->create();
    $student = Student::factory()->create();

    Loan::factory()->count(2)->create([
        'book_id' => $book->id,
        'student_id' => $student->id,
    ]);

    expect($book->loans)->toHaveCount(2);
});

test('book is loaned returns true when has active loan', function () {
    $book = Book::factory()->create();
    Loan::factory()->create([
        'book_id' => $book->id,
        'returned_at' => null,
    ]);

    expect($book->isLoaned())->toBeTrue();
});

test('book is loaned returns false when no active loan', function () {
    $book = Book::factory()->create();
    Loan::factory()->create([
        'book_id' => $book->id,
        'returned_at' => now(),
    ]);

    expect($book->isLoaned())->toBeFalse();
});

test('book published year is cast to integer', function () {
    $book = Book::factory()->create(['published_year' => '2024']);

    expect($book->published_year)->toBeInt();
});

test('book can be searched by name', function () {
    Book::factory()->create(['name' => 'Laravel Guide']);
    Book::factory()->create(['name' => 'PHP Basics']);

    $results = Book::where('name', 'like', '%Laravel%')->get();

    expect($results)->toHaveCount(1)
        ->and($results->first()->name)->toBe('Laravel Guide');
});
