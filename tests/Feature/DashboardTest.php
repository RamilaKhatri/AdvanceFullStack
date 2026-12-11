<?php

use App\Models\Course;
use App\Models\Student;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

function dashboardTestCourse(User $owner, array $overrides = []): Course
{
    return $owner->courses()->create(array_merge([
        'name' => 'Dashboard Test Course',
        'description' => 'A course used by the dashboard test suite.',
        'duration' => 8,
        'fee' => 199.99,
        'difficulty' => 'Medium',
        'is_active' => true,
    ], $overrides));
}

function dashboardTestStudent(array $overrides = []): Student
{
    return Student::create(array_merge([
        'name' => 'Jane Doe',
        'email' => 'jane@example.com',
        'phone' => '+234 800 000 0000',
        'address' => '12 Olive Street, Lagos',
        'date_of_birth' => '2000-05-14',
    ], $overrides));
}

test('guests are redirected from the dashboard to login', function () {
    $this->get(route('dashboard'))->assertRedirect(route('login'));
});

test('authenticated users are redirected from the home page to the dashboard', function () {
    $this->actingAs(User::factory()->create())
        ->get('/')
        ->assertRedirect(route('dashboard'));
});

test('the dashboard renders for an authenticated user', function () {
    $user = User::factory()->create(['name' => 'Dashboard User']);

    $this->actingAs($user)
        ->get(route('dashboard'))
        ->assertOk()
        ->assertSeeText('Welcome back, Dashboard User')
        ->assertSeeText('Total Students')
        ->assertSeeText('Quick Actions')
        ->assertSeeText('Account Overview');
});

test('regular users only see their own courses and statistics', function () {
    $owner = User::factory()->create(['name' => 'Owner One']);
    $other = User::factory()->create(['name' => 'Other Two']);

    dashboardTestCourse($owner, ['name' => 'Owner Active Course', 'is_active' => true]);
    dashboardTestCourse($owner, ['name' => 'Owner Inactive Course', 'is_active' => false]);
    dashboardTestCourse($other, ['name' => 'Foreign Course', 'is_active' => true]);
    dashboardTestStudent();

    $this->actingAs($owner)
        ->get(route('dashboard'))
        ->assertOk()
        ->assertSeeText('My Courses')
        ->assertSeeText('Owner Active Course')
        ->assertSeeText('Owner Inactive Course')
        ->assertDontSeeText('Foreign Course')
        ->assertDontSeeText('Registered Users')
        ->assertDontSeeText('Course owner:')
        ->assertViewHas('stats', fn (array $stats) => $stats['students'] === 1
            && $stats['courses'] === 2
            && $stats['activeCourses'] === 1
            && $stats['users'] === null);
});

test('administrators see all courses, owners, students and users', function () {
    $admin = User::factory()->create(['name' => 'Institute Admin', 'role' => 'admin']);
    $owner = User::factory()->create(['name' => 'Course Owner Alpha']);
    $other = User::factory()->create(['name' => 'Course Owner Beta']);

    dashboardTestCourse($owner, ['name' => 'Alpha Active Course', 'is_active' => true]);
    dashboardTestCourse($other, ['name' => 'Beta Inactive Course', 'is_active' => false]);
    dashboardTestStudent();
    dashboardTestStudent(['email' => 'second@example.com']);

    $this->actingAs($admin)
        ->get(route('dashboard'))
        ->assertOk()
        ->assertSeeText('Total Courses')
        ->assertSeeText('Registered Users')
        ->assertSeeText('Alpha Active Course')
        ->assertSeeText('Beta Inactive Course')
        ->assertSeeText('Course owner: Course Owner Alpha')
        ->assertSeeText('Course owner: Course Owner Beta')
        ->assertViewHas('stats', fn (array $stats) => $stats['students'] === 2
            && $stats['courses'] === 2
            && $stats['activeCourses'] === 1
            && $stats['users'] === 3);
});

test('recent courses are limited to the five newest', function () {
    $user = User::factory()->create();

    foreach (range(1, 6) as $index) {
        dashboardTestCourse($user, ['name' => 'Recent Course '.$index]);
    }

    $this->actingAs($user)
        ->get(route('dashboard'))
        ->assertOk()
        ->assertViewHas('recentCourses', fn ($courses) => $courses->count() === 5);
});

test('logging out blocks dashboard access', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->post(route('logout'))
        ->assertRedirect(route('login'));

    $this->get(route('dashboard'))->assertRedirect(route('login'));
});
