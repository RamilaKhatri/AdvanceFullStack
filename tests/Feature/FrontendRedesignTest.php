<?php

use App\Models\Course;
use App\Models\Student;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->actingAs(User::factory()->create());
});

function makeStudent(array $overrides = []): Student
{
    return Student::create(array_merge([
        'name' => 'Jane Doe',
        'email' => 'jane@example.com',
        'phone' => '+234 800 000 0000',
        'address' => '12 Olive Street, Lagos',
        'date_of_birth' => '2000-05-14',
    ], $overrides));
}

function makeCourse(array $overrides = []): Course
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

test('students index renders with records', function () {
    makeStudent();

    $this->get(route('students.index'))
        ->assertOk()
        ->assertSeeText('Students')
        ->assertSee('student-search', false)
        ->assertSee('student-table-body', false)
        ->assertSee('student-pagination', false);

    $this->getJson(route('students.data'))
        ->assertOk()
        ->assertJsonPath('current_page', 1)
        ->assertJsonPath('last_page', 1)
        ->assertJsonPath('students.0.name', 'Jane Doe')
        ->assertJsonPath('students.0.email', 'jane@example.com');
});

test('students create page renders', function () {
    $this->get(route('students.create'))->assertOk()->assertSeeText('Add New Student');
});

test('student show page renders', function () {
    $student = makeStudent();

    $this->get(route('students.show', $student))
        ->assertOk()
        ->assertSeeText('Student Details')
        ->assertSeeText('Jane Doe')
        ->assertSeeText('12 Olive Street, Lagos')
        ->assertSeeText('May 14, 2000');
});

test('student edit page renders', function () {
    $student = makeStudent();

    $this->get(route('students.edit', $student))
        ->assertOk()
        ->assertSeeText('Edit Student')
        ->assertSeeText('Jane Doe');
});

test('student store creates a record', function () {
    $this->post(route('students.store'), [
        'name' => 'John Smith',
        'email' => 'john@example.com',
        'phone' => '+234 811 111 1111',
        'address' => '5 Palm Avenue',
        'date_of_birth' => '1999-02-03',
    ])->assertRedirect(route('students.index'));

    $this->assertDatabaseHas('students', ['email' => 'john@example.com']);
});

test('student update changes a record', function () {
    $student = makeStudent();

    $this->put(route('students.update', $student), [
        'name' => 'Jane Updated',
        'email' => 'jane@example.com',
        'phone' => '+234 800 000 0000',
        'address' => 'Updated address',
        'date_of_birth' => '2000-05-14',
    ])->assertRedirect(route('students.index'));

    $this->assertDatabaseHas('students', ['id' => $student->id, 'name' => 'Jane Updated']);
});

test('student destroy removes a record', function () {
    $student = makeStudent();

    $this->delete(route('students.destroy', $student))->assertRedirect(route('students.index'));

    $this->assertDatabaseMissing('students', ['id' => $student->id]);
});

test('student nullable fields render gracefully', function () {
    $student = makeStudent(['address' => null, 'date_of_birth' => null]);

    $this->get(route('students.show', $student))
        ->assertOk()
        ->assertSeeText('No address on record')
        ->assertSeeText('Not provided');
});

test('courses index renders with records', function () {
    makeCourse();

    $this->get(route('courses.index'))
        ->assertOk()
        ->assertSeeText('Courses')
        ->assertSeeText('Advanced Web Development')
        ->assertSeeText('12 weeks')
        ->assertSeeText('250.00');
});

test('courses create page renders', function () {
    $this->get(route('courses.create'))->assertOk()->assertSeeText('Add New Course');
});

test('course show page renders', function () {
    $course = makeCourse();

    $this->get(route('courses.show', $course))
        ->assertOk()
        ->assertSeeText('Course Details')
        ->assertSeeText('Advanced Web Development')
        ->assertSeeText('A practical course covering modern full stack development.')
        ->assertSeeText('12 weeks')
        ->assertSeeText('Active');
});

test('course edit page renders', function () {
    $course = makeCourse();

    $this->get(route('courses.edit', $course))
        ->assertOk()
        ->assertSeeText('Edit Course')
        ->assertSeeText('Advanced Web Development');
});

test('course store creates a record', function () {
    $this->post(route('courses.store'), [
        'name' => 'UI Design Fundamentals',
        'description' => 'Design principles for modern interfaces.',
        'duration' => 8,
        'fee' => 150.50,
        'difficulty' => 'Easy',
        'is_active' => 1,
    ])->assertRedirect(route('courses.index'));

    $this->assertDatabaseHas('courses', ['name' => 'UI Design Fundamentals']);
});

test('course update changes a record', function () {
    $course = makeCourse();

    $this->put(route('courses.update', $course), [
        'name' => 'Advanced Web Development v2',
        'description' => 'Updated description.',
        'duration' => 14,
        'fee' => 300.00,
        'difficulty' => 'Hard',
        'is_active' => 0,
    ])->assertRedirect(route('courses.index'));

    $this->assertDatabaseHas('courses', ['id' => $course->id, 'name' => 'Advanced Web Development v2', 'is_active' => false]);
});

test('course destroy removes a record', function () {
    $course = makeCourse();

    $this->delete(route('courses.destroy', $course))->assertRedirect(route('courses.index'));

    $this->assertDatabaseMissing('courses', ['id' => $course->id]);
});
