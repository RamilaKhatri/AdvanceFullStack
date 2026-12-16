<?php

use App\Models\Student;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function (): void {
    $this->actingAs(User::factory()->create());
});

function workshop5Student(array $overrides = []): Student
{
    return Student::create(array_merge([
        'name' => 'Jane Doe',
        'email' => 'jane@example.com',
        'phone' => '+234 800 000 0000',
        'address' => '12 Olive Street, Lagos',
        'date_of_birth' => '2000-05-14',
    ], $overrides));
}

test('students data endpoint returns paginated json structure', function (): void {
    workshop5Student();

    $this->getJson(route('students.data', ['page' => 1]))
        ->assertOk()
        ->assertJsonStructure(['students', 'current_page', 'last_page'])
        ->assertJsonPath('current_page', 1)
        ->assertJsonPath('last_page', 1)
        ->assertJsonPath('students.0.name', 'Jane Doe')
        ->assertJsonPath('students.0.email', 'jane@example.com')
        ->assertJsonPath('students.0.id', Student::first()->id);
});

test('students data endpoint searches by name and email and paginates', function (): void {
    foreach (range(1, 12) as $i) {
        workshop5Student([
            'name' => "Student {$i}",
            'email' => "student{$i}@example.com",
            'phone' => '08000000000',
        ]);
    }

    workshop5Student(['name' => 'Alice Special', 'email' => 'alice@example.com', 'phone' => '111']);
    workshop5Student(['name' => 'Bob', 'email' => 'bob-special@example.com', 'phone' => '222']);

    $firstPage = $this->getJson(route('students.data', ['page' => 1]))
        ->assertOk()
        ->assertJsonPath('current_page', 1)
        ->assertJsonPath('last_page', 2);

    expect($firstPage->json('students'))->toHaveCount(10);

    $secondPage = $this->getJson(route('students.data', ['page' => 2]))
        ->assertOk()
        ->assertJsonPath('current_page', 2)
        ->assertJsonPath('last_page', 2);

    expect($secondPage->json('students'))->toHaveCount(4);

    $byName = $this->getJson(route('students.data', ['search' => 'Alice', 'page' => 1]))
        ->assertOk()
        ->assertJsonPath('current_page', 1)
        ->assertJsonPath('last_page', 1);

    expect($byName->json('students'))->toHaveCount(1)
        ->and($byName->json('students.0.name'))->toBe('Alice Special');

    $byEmail = $this->getJson(route('students.data', ['search' => 'bob-special', 'page' => 1]))
        ->assertOk()
        ->assertJsonPath('last_page', 1);

    expect($byEmail->json('students'))->toHaveCount(1)
        ->and($byEmail->json('students.0.email'))->toBe('bob-special@example.com');
});

test('students data endpoint returns empty result with valid last page', function (): void {
    $this->getJson(route('students.data', ['search' => 'missing', 'page' => 3]))
        ->assertOk()
        ->assertJsonPath('current_page', 1)
        ->assertJsonPath('last_page', 1)
        ->assertJsonCount(0, 'students');
});
