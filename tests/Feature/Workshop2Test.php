<?php

use App\Models\Course;
use App\Models\Student;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->actingAs(User::factory()->create());
});

function workshop2Student(array $overrides = []): Student
{
    return Student::create(array_merge([
        'name' => 'Jane Doe',
        'email' => 'jane@example.com',
        'phone' => '+234 800 000 0000',
        'address' => '12 Olive Street, Lagos',
        'date_of_birth' => '2000-05-14',
    ], $overrides));
}

function workshop2Course(array $overrides = []): Course
{
    return auth()->user()->courses()->create(array_merge([
        'name' => 'Advanced Web Development',
        'description' => 'A practical course covering modern full stack development.',
        'duration' => 12,
        'fee' => 250.00,
        'difficulty' => 'Medium',
        'is_active' => true,
    ], $overrides));
}

test('student date of birth is cast to a date and age is calculated', function () {
    $this->travelTo(Carbon::parse('2026-12-03'));

    $student = workshop2Student();
    $student = $student->fresh();

    expect($student->date_of_birth)->toBeInstanceOf(Carbon::class)
        ->and($student->date_of_birth->format('Y-m-d'))->toBe('2000-05-14')
        ->and($student->age)->toBe(26);
});

test('student age is null when date of birth is missing', function () {
    $student = workshop2Student(['date_of_birth' => null])->fresh();

    expect($student->age)->toBeNull();
});

test('student store rejects a duplicate email', function () {
    workshop2Student();

    $this->post(route('students.store'), [
        'name' => 'Duplicate Jane',
        'email' => 'jane@example.com',
        'phone' => '+234 800 000 0000',
    ])->assertSessionHasErrors('email');

    expect(Student::count())->toBe(1);
});

test('student update allows keeping the current email', function () {
    $student = workshop2Student();

    $this->put(route('students.update', $student), [
        'name' => 'Jane Updated',
        'email' => 'jane@example.com',
        'phone' => '+234 800 000 0000',
    ])->assertRedirect(route('students.index'))
        ->assertSessionHasNoErrors();

    expect($student->fresh()->name)->toBe('Jane Updated');
});

test('student store validates required fields', function () {
    $this->post(route('students.store'), [])
        ->assertSessionHasErrors(['name', 'email', 'phone']);
});

test('validation errors are shown through the shared partial', function () {
    $this->from(route('students.create'))
        ->post(route('students.store'), [])
        ->assertRedirect(route('students.create'));

    $this->get(route('students.create'))
        ->assertOk()
        ->assertSee('Please fix the following');
});

test('student show returns 404 for a missing record', function () {
    $this->get(route('students.show', 999999))->assertNotFound();
});

test('course fee and active status are cast correctly', function () {
    $course = workshop2Course()->fresh();

    expect($course->is_active)->toBeTrue()
        ->and($course->fee)->toBe('250.00');
});

test('course difficulty must be a valid level', function () {
    $this->post(route('courses.store'), [
        'name' => 'Bad Difficulty Course',
        'duration' => 8,
        'fee' => 100,
        'difficulty' => 'Expert',
        'is_active' => 1,
    ])->assertSessionHasErrors('difficulty');

    expect(Course::count())->toBe(0);
});

test('unchecked course active status stores false', function () {
    $this->post(route('courses.store'), [
        'name' => 'Inactive Course',
        'duration' => 8,
        'fee' => 100,
        'difficulty' => 'Easy',
        'is_active' => '0',
    ])->assertRedirect(route('courses.index'));

    expect(Course::first()->is_active)->toBeFalse();
});

test('course show returns 404 for a missing record', function () {
    $this->get(route('courses.show', 999999))->assertNotFound();
});
