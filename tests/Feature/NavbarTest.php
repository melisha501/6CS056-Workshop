<?php

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('guests see register and login links in the navbar', function () {
    $this->get('/')
        ->assertOk()
        ->assertSee('Register')
        ->assertSee('Login')
        ->assertDontSee('Log Out')
        ->assertDontSee(route('logout'), false);
});

test('authenticated users see courses students and a post logout form in the navbar', function () {
    $user = User::factory()->create();

    $response = $this->actingAs($user)
        ->get(route('courses.index'))
        ->assertOk()
        ->assertSee('Courses')
        ->assertSee('Students')
        ->assertSee('Log Out')
        ->assertDontSee('Register')
        ->assertDontSee('Login');

    $response->assertSee('<form method="POST" action="'.route('logout').'"', false);
    $response->assertSee('name="_token"', false);
});
