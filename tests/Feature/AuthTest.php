<?php

use App\Models\User;
use Database\Seeders\AdminSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;

uses(RefreshDatabase::class);

function registrationData(array $overrides = []): array
{
    return array_merge([
        'name' => 'New Student',
        'email' => 'new.student@example.com',
        'password' => 'Password@123',
        'password_confirmation' => 'Password@123',
    ], $overrides);
}

test('the login page is displayed to guests', function () {
    $this->get(route('login'))
        ->assertOk()
        ->assertSee('Log in')
        ->assertSee('Email')
        ->assertSee('Password');
});

test('the registration page is displayed to guests', function () {
    $this->get(route('register'))
        ->assertOk()
        ->assertSee('Register')
        ->assertSee('Confirm password');
});

test('a guest can register and is logged in with the default user role', function () {
    $response = $this->post(route('register.store'), registrationData());

    $response
        ->assertRedirect(route('courses.index'))
        ->assertSessionHasNoErrors();

    $user = User::where('email', 'new.student@example.com')->firstOrFail();

    expect($user->name)->toBe('New Student')
        ->and($user->role)->toBe('user')
        ->and($user->password)->not->toBe('Password@123')
        ->and(Hash::check('Password@123', $user->password))->toBeTrue();

    $this->assertAuthenticatedAs($user);
});

test('registration rejects a duplicate email address', function () {
    User::factory()->create(['email' => 'existing@example.com']);

    $this->post(route('register.store'), registrationData([
        'email' => 'existing@example.com',
    ]))->assertSessionHasErrors('email');

    expect(User::where('email', 'existing@example.com')->count())->toBe(1);
    $this->assertGuest();
});

test('registration rejects an invalid email address', function () {
    $this->post(route('register.store'), registrationData([
        'email' => 'not-an-email',
    ]))->assertSessionHasErrors('email');

    $this->assertGuest();
});

test('registration requires all fields', function () {
    $this->post(route('register.store'), [])
        ->assertSessionHasErrors(['name', 'email', 'password']);

    $this->assertGuest();
});

test('registration requires a confirmed password', function () {
    $this->post(route('register.store'), registrationData([
        'password_confirmation' => 'Different@123',
    ]))->assertSessionHasErrors('password');

    $this->assertGuest();
});

test('registration requires a password of at least eight characters', function () {
    $this->post(route('register.store'), registrationData([
        'password' => 'short',
        'password_confirmation' => 'short',
    ]))->assertSessionHasErrors('password');

    $this->assertGuest();
});

test('a user cannot self-register as an administrator', function () {
    $this->post(route('register.store'), registrationData([
        'role' => 'admin',
    ]))->assertRedirect(route('courses.index'));

    $user = User::where('email', 'new.student@example.com')->firstOrFail();

    expect($user->role)->toBe('user');
});

test('a user can log in with valid credentials', function () {
    $user = User::factory()->create([
        'email' => 'login@example.com',
        'password' => 'Password@123',
    ]);

    $response = $this->post(route('login.attempt'), [
        'email' => 'login@example.com',
        'password' => 'Password@123',
    ]);

    $response->assertRedirect(route('courses.index'));
    $this->assertAuthenticatedAs($user);
});

test('login regenerates the session identifier', function () {
    User::factory()->create([
        'email' => 'login@example.com',
        'password' => 'Password@123',
    ]);

    $this->get(route('login'));
    $previousSessionId = session()->getId();

    $this->post(route('login.attempt'), [
        'email' => 'login@example.com',
        'password' => 'Password@123',
    ])->assertRedirect(route('courses.index'));

    expect(session()->getId())->not->toBe($previousSessionId);
});

test('login redirects back to the intended page', function () {
    $user = User::factory()->create([
        'email' => 'login@example.com',
        'password' => 'Password@123',
    ]);

    $this->get(route('courses.index'));

    $this->post(route('login.attempt'), [
        'email' => 'login@example.com',
        'password' => 'Password@123',
    ])->assertRedirect(route('courses.index'));

    $this->assertAuthenticatedAs($user);
});

test('login fails with invalid credentials and shows a generic error', function () {
    User::factory()->create([
        'email' => 'login@example.com',
        'password' => 'Password@123',
    ]);

    $this->from(route('login'))
        ->post(route('login.attempt'), [
            'email' => 'login@example.com',
            'password' => 'wrong-password',
        ])
        ->assertRedirect(route('login'))
        ->assertSessionHasErrors([
            'email' => 'The provided credentials do not match our records.',
        ]);

    $this->assertGuest();
});

test('login validates the email and password fields', function () {
    $this->post(route('login.attempt'), [
        'email' => 'not-an-email',
        'password' => '',
    ])->assertSessionHasErrors(['email', 'password']);

    $this->assertGuest();
});

test('an authenticated user can log out', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->post(route('logout'))
        ->assertRedirect(route('login'));

    $this->assertGuest();

    $this->get(route('courses.index'))->assertRedirect(route('login'));
});

test('guests are redirected from protected course routes', function () {
    $this->get(route('courses.index'))->assertRedirect(route('login'));
    $this->get(route('courses.create'))->assertRedirect(route('login'));
});

test('guests are redirected from protected student routes', function () {
    $this->get(route('students.index'))->assertRedirect(route('login'));
    $this->get(route('students.create'))->assertRedirect(route('login'));
});

test('authenticated users are redirected away from guest pages', function () {
    $user = User::factory()->create();

    $this->actingAs($user)->get(route('login'))->assertRedirect('/');
    $this->actingAs($user)->get(route('register'))->assertRedirect('/');
});

test('the admin seeder creates an administrator with a hashed password', function () {
    $this->seed(AdminSeeder::class);

    $admin = User::where('email', 'admin@example.com')->firstOrFail();

    expect($admin->role)->toBe('admin')
        ->and($admin->name)->toBe('Admin')
        ->and($admin->password)->not->toBe('Admin@123')
        ->and(Hash::check('Admin@123', $admin->password))->toBeTrue();
});
