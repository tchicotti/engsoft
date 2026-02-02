<?php

use App\Models\Book;
use App\Models\Publisher;
use App\Models\User;

beforeEach(function () {
    $this->user = User::factory()->create();
});

test('publishers page can be rendered', function () {
    $response = $this->actingAs($this->user)->get(route('library.publishers'));

    $response->assertOk();
});

test('publisher can be created', function () {
    $this->actingAs($this->user);

    $publisher = Publisher::create(['name' => 'Test Publisher']);

    expect($publisher)->toBeInstanceOf(Publisher::class)
        ->and($publisher->name)->toBe('Test Publisher');
});

test('publisher can be updated', function () {
    $publisher = Publisher::factory()->create(['name' => 'Original Publisher']);

    $publisher->update(['name' => 'Updated Publisher']);

    expect($publisher->fresh()->name)->toBe('Updated Publisher');
});

test('publisher can be deleted', function () {
    $publisher = Publisher::factory()->create();

    $publisher->delete();

    expect(Publisher::find($publisher->id))->toBeNull();
});

test('publisher has many books relationship', function () {
    $publisher = Publisher::factory()->create();
    Book::factory()->count(3)->create(['publisher_id' => $publisher->id]);

    expect($publisher->books)->toHaveCount(3);
});

test('publisher name is required', function () {
    $this->expectException(\Illuminate\Database\QueryException::class);

    Publisher::create(['name' => null]);
});

test('publisher can be searched by name', function () {
    Publisher::factory()->create(['name' => 'Editora ABC']);
    Publisher::factory()->create(['name' => 'Editora XYZ']);

    $results = Publisher::where('name', 'like', '%ABC%')->get();

    expect($results)->toHaveCount(1)
        ->and($results->first()->name)->toBe('Editora ABC');
});
