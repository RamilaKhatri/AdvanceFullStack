<?php

use App\Models\Course;
use App\Models\User;
use Database\Seeders\AdminSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;

uses(RefreshDatabase::class);

function workshop4Course(User $owner, array $overrides = []): Course
{
    return $owner->courses()->create(array_merge([
        'name' => 'Owned Course',
        'description' => 'A course used for authorization tests.',
        'duration' => 8,
        'fee' => 199.99,
        'difficulty' => 'Medium',
        'is_active' => true,
    ], $overrides));
}

test('guests cannot access protected student and course routes', function () {
    $this->get(route('students.index'))->assertRedirect(route('login'));
    $this->get(route('courses.index'))->assertRedirect(route('login'));
});

test('the home page redirects guests to the login page', function () {
    $this->get('/')->assertRedirect(route('login'));
});

test('a new user can register and receives the user role', function () {
    $this->post(route('register'), [
        'name' => 'New User',
        'email' => 'new@example.com',
        'password' => 'Password123',
        'password_confirmation' => 'Password123',
    ])->assertRedirect(route('dashboard'));

    $this->assertAuthenticated();

    $user = User::where('email', 'new@example.com')->first();

    expect($user)->not->toBeNull()
        ->and($user->role)->toBe('user')
        ->and(Hash::check('Password123', $user->password))->toBeTrue();
});

test('registration cannot assign the admin role', function () {
    $this->post(route('register'), [
        'name' => 'Sneaky User',
        'email' => 'sneaky@example.com',
        'password' => 'Password123',
        'password_confirmation' => 'Password123',
        'role' => 'admin',
    ]);

    expect(User::where('email', 'sneaky@example.com')->first()->role)->toBe('user');
});

test('registration rejects a duplicate email', function () {
    User::factory()->create(['email' => 'taken@example.com']);

    $this->post(route('register'), [
        'name' => 'Duplicate',
        'email' => 'taken@example.com',
        'password' => 'Password123',
        'password_confirmation' => 'Password123',
    ])->assertSessionHasErrors('email');
});

test('registration requires a matching password confirmation', function () {
    $this->post(route('register'), [
        'name' => 'Mismatch',
        'email' => 'mismatch@example.com',
        'password' => 'Password123',
        'password_confirmation' => 'Different123',
    ])->assertSessionHasErrors('password');
});

test('a user can log in with valid credentials', function () {
    $user = User::factory()->create(['password' => 'Password123']);

    $this->post(route('login'), [
        'email' => $user->email,
        'password' => 'Password123',
    ])->assertRedirect(route('dashboard'));

    $this->assertAuthenticatedAs($user);
});

test('a user cannot log in with invalid credentials', function () {
    $user = User::factory()->create();

    $this->post(route('login'), [
        'email' => $user->email,
        'password' => 'wrong-password',
    ])->assertSessionHasErrors('email');

    $this->assertGuest();
});

test('a user can log out', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->post(route('logout'))
        ->assertRedirect(route('login'));

    $this->assertGuest();
});

test('a normal user only sees their own courses', function () {
    $owner = User::factory()->create();
    $other = User::factory()->create();

    workshop4Course($owner, ['name' => 'Owned Course']);
    workshop4Course($other, ['name' => 'Other Course']);

    $this->actingAs($owner)
        ->get(route('courses.index'))
        ->assertOk()
        ->assertSeeText('Owned Course')
        ->assertDontSeeText('Other Course');
});

test('an admin sees all courses', function () {
    $admin = User::factory()->create(['role' => 'admin']);
    $owner = User::factory()->create();

    workshop4Course($owner, ['name' => 'Someone Else Course']);

    $this->actingAs($admin)
        ->get(route('courses.index'))
        ->assertOk()
        ->assertSeeText('Someone Else Course');
});

test('a user cannot view another users course', function () {
    $owner = User::factory()->create();
    $intruder = User::factory()->create();
    $course = workshop4Course($owner);

    $this->actingAs($intruder)
        ->get(route('courses.show', $course))
        ->assertForbidden();
});

test('a user cannot edit another users course', function () {
    $owner = User::factory()->create();
    $intruder = User::factory()->create();
    $course = workshop4Course($owner);

    $this->actingAs($intruder)
        ->get(route('courses.edit', $course))
        ->assertForbidden();
});

test('a user cannot update another users course', function () {
    $owner = User::factory()->create();
    $intruder = User::factory()->create();
    $course = workshop4Course($owner);

    $this->actingAs($intruder)->put(route('courses.update', $course), [
        'name' => 'Hijacked Course',
        'description' => 'Changed by an intruder.',
        'duration' => 4,
        'fee' => 10,
        'difficulty' => 'Easy',
        'is_active' => 1,
    ])->assertForbidden();

    expect($course->fresh()->name)->toBe('Owned Course');
});

test('a user cannot delete another users course', function () {
    $owner = User::factory()->create();
    $intruder = User::factory()->create();
    $course = workshop4Course($owner);

    $this->actingAs($intruder)
        ->delete(route('courses.destroy', $course))
        ->assertForbidden();

    $this->assertDatabaseHas('courses', ['id' => $course->id]);
});

test('course creation associates the course with the authenticated user', function () {
    $user = User::factory()->create();

    $this->actingAs($user)->post(route('courses.store'), [
        'name' => 'Brand New Course',
        'description' => 'Created through the form.',
        'duration' => 6,
        'fee' => 99,
        'difficulty' => 'Easy',
        'is_active' => 1,
    ])->assertRedirect(route('courses.index'));

    $course = Course::where('name', 'Brand New Course')->first();

    expect($course)->not->toBeNull()
        ->and($course->user_id)->toBe($user->id);
});

test('an admin can manage any course', function () {
    $admin = User::factory()->create(['role' => 'admin']);
    $owner = User::factory()->create();
    $course = workshop4Course($owner);

    $this->actingAs($admin)->get(route('courses.edit', $course))->assertOk();

    $this->actingAs($admin)->put(route('courses.update', $course), [
        'name' => 'Admin Updated Course',
        'description' => 'Updated by the administrator.',
        'duration' => 10,
        'fee' => 250,
        'difficulty' => 'Hard',
        'is_active' => 1,
    ])->assertRedirect(route('courses.index'));

    expect($course->fresh()->name)->toBe('Admin Updated Course');
});

test('authenticated users share the students CRUD', function () {
    $user = User::factory()->create();

    $this->actingAs($user)->get(route('students.index'))->assertOk();

    $this->actingAs($user)->post(route('students.store'), [
        'name' => 'Shared Student',
        'email' => 'shared@example.com',
        'phone' => '+234 800 111 2222',
    ])->assertRedirect(route('students.index'));

    $this->assertDatabaseHas('students', ['email' => 'shared@example.com']);
});

test('the login and register pages render for guests', function () {
    $this->get(route('login'))
        ->assertOk()
        ->assertSeeText('Welcome back')
        ->assertSee('data-password-toggle', false)
        ->assertSee('aria-label="Show password"', false);

    $this->get(route('register'))
        ->assertOk()
        ->assertSeeText('Create your account')
        ->assertSee('data-password-toggle', false);
});

test('authenticated users are redirected away from the auth pages', function () {
    $this->actingAs(User::factory()->create());

    $this->get(route('login'))->assertRedirect(route('dashboard'));
    $this->get(route('register'))->assertRedirect(route('dashboard'));
});

test('the navbar shows the authenticated user and a logout control', function () {
    $user = User::factory()->create(['name' => 'Visible User']);

    $this->actingAs($user)
        ->get(route('students.index'))
        ->assertOk()
        ->assertSeeText('Visible User')
        ->assertSeeText('Logout');
});

test('the admin seeder creates a single administrator', function () {
    $this->seed(AdminSeeder::class);
    $this->seed(AdminSeeder::class);

    $admins = User::where('email', 'admin@example.com')->get();

    expect($admins)->toHaveCount(1)
        ->and($admins->first()->role)->toBe('admin')
        ->and(Hash::check('Admin@123', $admins->first()->password))->toBeTrue();
});
