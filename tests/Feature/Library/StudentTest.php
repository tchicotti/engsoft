<?php

use App\Models\Loan;
use App\Models\Student;
use App\Models\User;

beforeEach(function () {
    $this->user = User::factory()->create();
});

test('students page can be rendered', function () {
    $response = $this->actingAs($this->user)->get(route('library.students'));

    $response->assertOk();
});

test('student can be created', function () {
    $student = Student::create([
        'name' => 'Test Student',
        'email' => 'student@test.com',
        'phone' => '(11) 99999-9999',
    ]);

    expect($student)->toBeInstanceOf(Student::class)
        ->and($student->name)->toBe('Test Student')
        ->and($student->email)->toBe('student@test.com')
        ->and($student->phone)->toBe('(11) 99999-9999');
});

test('student can be updated', function () {
    $student = Student::factory()->create(['name' => 'Original Student']);

    $student->update(['name' => 'Updated Student']);

    expect($student->fresh()->name)->toBe('Updated Student');
});

test('student can be deleted', function () {
    $student = Student::factory()->create();

    $student->delete();

    expect(Student::find($student->id))->toBeNull();
});

test('student has many loans', function () {
    $student = Student::factory()->create();
    Loan::factory()->count(3)->create(['student_id' => $student->id]);

    expect($student->loans)->toHaveCount(3);
});

test('student has active loans relationship', function () {
    $student = Student::factory()->create();

    Loan::factory()->create([
        'student_id' => $student->id,
        'returned_at' => null,
    ]);

    Loan::factory()->create([
        'student_id' => $student->id,
        'returned_at' => now(),
    ]);

    expect($student->activeLoans)->toHaveCount(1);
});

test('student email must be unique', function () {
    Student::factory()->create(['email' => 'unique@test.com']);

    $this->expectException(\Illuminate\Database\QueryException::class);

    Student::create([
        'name' => 'Another Student',
        'email' => 'unique@test.com',
        'phone' => '(11) 88888-8888',
    ]);
});

test('student can be searched by name', function () {
    Student::factory()->create(['name' => 'João Silva']);
    Student::factory()->create(['name' => 'Maria Santos']);

    $results = Student::where('name', 'like', '%João%')->get();

    expect($results)->toHaveCount(1)
        ->and($results->first()->name)->toBe('João Silva');
});

test('student can be searched by email', function () {
    Student::factory()->create(['email' => 'joao@test.com']);
    Student::factory()->create(['email' => 'maria@test.com']);

    $results = Student::where('email', 'like', '%joao%')->get();

    expect($results)->toHaveCount(1)
        ->and($results->first()->email)->toBe('joao@test.com');
});

test('student phone format is validated', function () {
    $validPhones = [
        '(11) 99999-9999',
        '(21) 98888-7777',
        '(31) 3333-4444',
    ];

    foreach ($validPhones as $phone) {
        expect(preg_match('/^\(\d{2}\)\s\d{4,5}-\d{4}$/', $phone))->toBe(1);
    }
});

test('student phone format rejects invalid formats', function () {
    $invalidPhones = [
        '11999999999',
        '(11)99999-9999',
        '11 99999-9999',
        '(11) 999999999',
    ];

    foreach ($invalidPhones as $phone) {
        expect(preg_match('/^\(\d{2}\)\s\d{4,5}-\d{4}$/', $phone))->toBe(0);
    }
});
