<?php

use App\Models\Course;
use App\Models\Student;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

function apiStudent(array $overrides = []): Student
{
    return Student::create(array_merge([
        'name' => 'Jane Doe',
        'email' => 'jane@example.com',
        'phone' => '+234 800 000 0000',
        'address' => '12 Olive Street, Lagos',
        'date_of_birth' => '2000-05-14',
    ], $overrides));
}

function apiCourse(array $overrides = []): Course
{
    return Course::create(array_merge([
        'name' => 'Advanced Web Development',
        'description' => 'A practical full stack course.',
        'duration' => 12,
        'fee' => 250.00,
        'difficulty' => 'Medium',
        'is_active' => true,
    ], $overrides));
}

test('api lists all students', function () {
    apiStudent();
    apiStudent(['email' => 'john@example.com']);

    $this->getJson('/api/students')
        ->assertOk()
        ->assertJsonCount(2, 'data')
        ->assertJsonPath('data.0.email', 'jane@example.com');
});

test('api creates a student with 201', function () {
    $this->postJson('/api/students', [
        'name' => 'New Student',
        'email' => 'new@example.com',
        'phone' => '08012345678',
        'address' => '1 New Road',
        'date_of_birth' => '1998-03-21',
    ])->assertCreated()
        ->assertJsonPath('data.email', 'new@example.com')
        ->assertJsonPath('data.date_of_birth', '1998-03-21');

    $this->assertDatabaseHas('students', ['email' => 'new@example.com']);
});

test('api shows a single student', function () {
    $student = apiStudent();

    $this->getJson("/api/students/{$student->id}")
        ->assertOk()
        ->assertJsonPath('data.id', $student->id)
        ->assertJsonPath('data.name', 'Jane Doe');
});

test('api updates a student and allows keeping the same email', function () {
    $student = apiStudent();

    $this->putJson("/api/students/{$student->id}", [
        'name' => 'Jane Updated',
        'email' => 'jane@example.com',
        'phone' => '+234 800 000 0000',
        'address' => 'Updated address',
        'date_of_birth' => '2000-05-14',
    ])->assertOk()
        ->assertJsonPath('data.name', 'Jane Updated');

    $this->assertDatabaseHas('students', ['id' => $student->id, 'name' => 'Jane Updated']);
});

test('api deletes a student with 204', function () {
    $student = apiStudent();

    $this->deleteJson("/api/students/{$student->id}")->assertNoContent();

    $this->assertDatabaseMissing('students', ['id' => $student->id]);
});

test('api returns 422 for invalid student data', function () {
    $this->postJson('/api/students', [
        'name' => '',
        'email' => 'not-an-email',
        'phone' => '',
    ])->assertStatus(422)
        ->assertJsonValidationErrors(['name', 'email', 'phone']);
});

test('api returns 422 for a duplicate student email', function () {
    apiStudent();

    $this->postJson('/api/students', [
        'name' => 'Duplicate Student',
        'email' => 'jane@example.com',
        'phone' => '08012345678',
    ])->assertStatus(422)
        ->assertJsonValidationErrors('email');
});

test('api returns 404 for a missing student', function () {
    $this->getJson('/api/students/999999')->assertNotFound();
});

test('api lists all courses', function () {
    apiCourse();
    apiCourse(['name' => 'UI Design Fundamentals']);

    $this->getJson('/api/courses')
        ->assertOk()
        ->assertJsonCount(2, 'data')
        ->assertJsonPath('data.0.name', 'Advanced Web Development');
});

test('api creates a course with 201', function () {
    $this->postJson('/api/courses', [
        'name' => 'REST API Basics',
        'description' => 'Learn to build APIs.',
        'duration' => 6,
        'fee' => 120.50,
        'difficulty' => 'Easy',
        'is_active' => true,
    ])->assertCreated()
        ->assertJsonPath('data.name', 'REST API Basics')
        ->assertJsonPath('data.is_active', true);

    $this->assertDatabaseHas('courses', ['name' => 'REST API Basics']);
});

test('api shows a single course', function () {
    $course = apiCourse();

    $this->getJson("/api/courses/{$course->id}")
        ->assertOk()
        ->assertJsonPath('data.id', $course->id)
        ->assertJsonPath('data.name', 'Advanced Web Development');
});

test('api updates a course', function () {
    $course = apiCourse();

    $this->putJson("/api/courses/{$course->id}", [
        'name' => 'Advanced Web Development v2',
        'description' => 'Updated description.',
        'duration' => 14,
        'fee' => 300.00,
        'difficulty' => 'Hard',
        'is_active' => false,
    ])->assertOk()
        ->assertJsonPath('data.name', 'Advanced Web Development v2')
        ->assertJsonPath('data.is_active', false);

    $this->assertDatabaseHas('courses', ['id' => $course->id, 'name' => 'Advanced Web Development v2']);
});

test('api deletes a course with 204', function () {
    $course = apiCourse();

    $this->deleteJson("/api/courses/{$course->id}")->assertNoContent();

    $this->assertDatabaseMissing('courses', ['id' => $course->id]);
});

test('api returns 422 for invalid course data', function () {
    $this->postJson('/api/courses', [
        'name' => '',
        'duration' => 0,
        'fee' => -5,
        'difficulty' => 'Expert',
        'is_active' => 'not-a-boolean',
    ])->assertStatus(422)
        ->assertJsonValidationErrors(['name', 'duration', 'fee', 'difficulty', 'is_active']);
});

test('api returns 404 for a missing course', function () {
    $this->getJson('/api/courses/999999')->assertNotFound();
});
