<?php

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('the guest homepage shows login and register options', function () {
    $this->get('/')
        ->assertOk()
        ->assertSee('Login')
        ->assertSee('Register')
        ->assertSee(route('login'), false)
        ->assertSee(route('register'), false)
        ->assertDontSee("Let's get started")
        ->assertDontSee('Documentation')
        ->assertDontSee('Deploy now');
});

test('guests can access the login and register pages', function () {
    $this->get(route('login'))
        ->assertOk()
        ->assertSee('Email')
        ->assertSee('Password')
        ->assertSee(route('login.attempt'), false);

    $this->get(route('register'))
        ->assertOk()
        ->assertSee('Confirm password')
        ->assertSee(route('register.store'), false);
});

test('authenticated users are redirected from the homepage to the dashboard', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->get('/')
        ->assertRedirect(route('courses.index'));
});

test('the dashboard is accessible after logging in', function () {
    $user = User::factory()->create([
        'email' => 'dashboard@example.com',
        'password' => 'Password@123',
    ]);

    $this->post(route('login.attempt'), [
        'email' => 'dashboard@example.com',
        'password' => 'Password@123',
    ])->assertRedirect(route('courses.index'));

    $this->assertAuthenticatedAs($user);

    $this->get(route('courses.index'))
        ->assertOk()
        ->assertSee('Course Management');
});
