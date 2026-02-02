<?php

use App\Models\Author;
use App\Models\Book;
use App\Models\User;

beforeEach(function () {
    $this->user = User::factory()->create();
});

test('authors page can be rendered', function () {
    $response = $this->actingAs($this->user)->get(route('library.authors'));

    $response->assertOk();
});

test('author can be created', function () {
    $this->actingAs($this->user);

    $author = Author::create(['name' => 'Test Author']);

    expect($author)->toBeInstanceOf(Author::class)
        ->and($author->name)->toBe('Test Author');
});//teste

test('author can be updated', function () {
    $author = Author::factory()->create(['name' => 'Original Name']);

    $author->update(['name' => 'Updated Name']);

    expect($author->fresh()->name)->toBe('Updated Name');
});

test('author can be deleted', function () {
    $author = Author::factory()->create();

    $author->delete();

    expect(Author::find($author->id))->toBeNull();
});

test('author has many books relationship', function () {
    $author = Author::factory()->create();
    Book::factory()->count(3)->create(['author_id' => $author->id]);

    expect($author->books)->toHaveCount(3);
});

test('author name is required', function () {
    $this->expectException(\Illuminate\Database\QueryException::class);

    Author::create(['name' => null]);
});

test('author can be searched by name', function () {
    Author::factory()->create(['name' => 'John Doe']);
    Author::factory()->create(['name' => 'Jane Smith']);

    $results = Author::where('name', 'like', '%John%')->get();

    expect($results)->toHaveCount(1)
        ->and($results->first()->name)->toBe('John Doe');
});
