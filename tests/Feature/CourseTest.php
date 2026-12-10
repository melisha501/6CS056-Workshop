<?php

use App\Models\Course;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Gate;

uses(RefreshDatabase::class);

function courseData(array $overrides = []): array
{
    return array_merge([
        'name' => 'Web Development',
        'description' => 'Learn HTML, CSS and Laravel.',
        'duration' => '12 weeks',
        'fee' => '1250.50',
        'difficulty' => 'Medium',
        'is_active' => '1',
    ], $overrides);
}

test('the manage-course gate allows owners and admins only', function () {
    $owner = User::factory()->create();
    $other = User::factory()->create();
    $admin = User::factory()->create(['role' => 'admin']);
    $course = $owner->courses()->create(courseData());

    expect(Gate::forUser($owner)->allows('manage-course', $course))->toBeTrue()
        ->and(Gate::forUser($other)->allows('manage-course', $course))->toBeFalse()
        ->and(Gate::forUser($admin)->allows('manage-course', $course))->toBeTrue();
});

test("the course list shows only the authenticated user's courses", function () {
    $user = User::factory()->create();
    $otherUser = User::factory()->create();
    $ownCourse = $user->courses()->create(courseData());
    $otherCourse = $otherUser->courses()->create(courseData(['name' => 'Another Course']));

    $this->actingAs($user)
        ->get(route('courses.index'))
        ->assertOk()
        ->assertSee('Course Management')
        ->assertSee($ownCourse->name)
        ->assertSee($ownCourse->duration)
        ->assertSee('1,250.50')
        ->assertSee('Medium')
        ->assertSee('Active')
        ->assertSee('View')
        ->assertSee('Edit')
        ->assertSee('Delete')
        ->assertDontSee($otherCourse->name);
});

test('the course list shows every course to an admin', function () {
    $admin = User::factory()->create(['role' => 'admin']);
    $firstOwner = User::factory()->create();
    $secondOwner = User::factory()->create();
    $firstCourse = $firstOwner->courses()->create(courseData());
    $secondCourse = $secondOwner->courses()->create(courseData(['name' => 'Another Course']));

    $this->actingAs($admin)
        ->get(route('courses.index'))
        ->assertOk()
        ->assertSee($firstCourse->name)
        ->assertSee($secondCourse->name);
});

test('the course list shows an empty state when there are no courses', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->get(route('courses.index'))
        ->assertOk()
        ->assertSee('No courses available yet');
});

test('the create course form loads with difficulty options', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->get(route('courses.create'))
        ->assertOk()
        ->assertSee('Add New Course')
        ->assertSee('Save Course')
        ->assertSee('Easy')
        ->assertSee('Medium')
        ->assertSee('Hard');
});

test('a course can be created and is owned by the authenticated user', function () {
    $user = User::factory()->create();
    $otherUser = User::factory()->create();

    $response = $this->actingAs($user)->post(route('courses.store'), courseData([
        'user_id' => $otherUser->id,
    ]));

    $response
        ->assertRedirect(route('courses.index'))
        ->assertSessionHas('success');

    $this->assertDatabaseHas('courses', [
        'name' => 'Web Development',
        'duration' => '12 weeks',
        'difficulty' => 'Medium',
        'user_id' => $user->id,
    ]);

    $course = Course::first();

    expect($course->user_id)->toBe($user->id)
        ->and($course->is_active)->toBeTrue()
        ->and($course->fee)->toBe('1250.50');
});

test('creating a course requires valid data', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->post(route('courses.store'), [])
        ->assertSessionHasErrors(['name', 'duration', 'fee', 'difficulty']);

    $this->assertDatabaseCount('courses', 0);
});

test('creating a course rejects an invalid difficulty', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->post(route('courses.store'), courseData(['difficulty' => 'Expert']))
        ->assertSessionHasErrors('difficulty');

    $this->assertDatabaseCount('courses', 0);
});

test('creating a course rejects a non-numeric fee', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->post(route('courses.store'), courseData(['fee' => 'free']))
        ->assertSessionHasErrors('fee');

    $this->assertDatabaseCount('courses', 0);
});

test('the course details page shows the course', function () {
    $user = User::factory()->create();
    $course = $user->courses()->create(courseData([
        'fee' => '99.90',
        'is_active' => '0',
    ]));

    $this->actingAs($user)
        ->get(route('courses.show', $course))
        ->assertOk()
        ->assertSee($course->name)
        ->assertSee($course->description)
        ->assertSee($course->duration)
        ->assertSee('99.90')
        ->assertSee('Medium')
        ->assertSee('Inactive')
        ->assertSee('Back to Courses')
        ->assertSee('Edit Course');
});

test('the edit course form is pre-filled with the course details', function () {
    $user = User::factory()->create();
    $course = $user->courses()->create(courseData());

    $this->actingAs($user)
        ->get(route('courses.edit', $course))
        ->assertOk()
        ->assertSee('Edit Course')
        ->assertSee($course->name)
        ->assertSee($course->duration)
        ->assertSee('1250.50')
        ->assertSee('Update Course');
});

test('a course can be updated', function () {
    $user = User::factory()->create();
    $course = $user->courses()->create(courseData());

    $response = $this->actingAs($user)->put(route('courses.update', $course), courseData([
        'name' => 'Advanced Web Development',
        'fee' => '1499.99',
        'difficulty' => 'Hard',
        'is_active' => '0',
    ]));

    $response
        ->assertRedirect(route('courses.show', $course))
        ->assertSessionHas('success');

    $this->assertDatabaseHas('courses', [
        'id' => $course->id,
        'name' => 'Advanced Web Development',
        'difficulty' => 'Hard',
    ]);

    $updatedCourse = $course->fresh();

    expect($updatedCourse->is_active)->toBeFalse()
        ->and($updatedCourse->fee)->toBe('1499.99');
});

test('a course can be deleted', function () {
    $user = User::factory()->create();
    $course = $user->courses()->create(courseData());

    $this->actingAs($user)
        ->delete(route('courses.destroy', $course))
        ->assertRedirect(route('courses.index'))
        ->assertSessionHas('success');

    $this->assertDatabaseMissing('courses', ['id' => $course->id]);
});

test('a missing course returns a 404 response', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->get(route('courses.show', 999999))
        ->assertNotFound();
});

test("a user cannot view another user's course", function () {
    $owner = User::factory()->create();
    $other = User::factory()->create();
    $course = $owner->courses()->create(courseData());

    $this->actingAs($other)
        ->get(route('courses.show', $course))
        ->assertForbidden();
});

test("a user cannot edit another user's course", function () {
    $owner = User::factory()->create();
    $other = User::factory()->create();
    $course = $owner->courses()->create(courseData());

    $this->actingAs($other)
        ->get(route('courses.edit', $course))
        ->assertForbidden();
});

test("a user cannot update another user's course", function () {
    $owner = User::factory()->create();
    $other = User::factory()->create();
    $course = $owner->courses()->create(courseData());

    $this->actingAs($other)
        ->put(route('courses.update', $course), courseData(['name' => 'Hijacked Course']))
        ->assertForbidden();

    $this->assertDatabaseHas('courses', [
        'id' => $course->id,
        'name' => 'Web Development',
    ]);
});

test("a user cannot delete another user's course", function () {
    $owner = User::factory()->create();
    $other = User::factory()->create();
    $course = $owner->courses()->create(courseData());

    $this->actingAs($other)
        ->delete(route('courses.destroy', $course))
        ->assertForbidden();

    $this->assertModelExists($course);
});

test("an admin can view another user's course", function () {
    $admin = User::factory()->create(['role' => 'admin']);
    $owner = User::factory()->create();
    $course = $owner->courses()->create(courseData());

    $this->actingAs($admin)
        ->get(route('courses.show', $course))
        ->assertOk()
        ->assertSee($course->name);
});

test("an admin can edit another user's course", function () {
    $admin = User::factory()->create(['role' => 'admin']);
    $owner = User::factory()->create();
    $course = $owner->courses()->create(courseData());

    $this->actingAs($admin)
        ->get(route('courses.edit', $course))
        ->assertOk()
        ->assertSee('Edit Course');
});

test("an admin can update another user's course", function () {
    $admin = User::factory()->create(['role' => 'admin']);
    $owner = User::factory()->create();
    $course = $owner->courses()->create(courseData());

    $this->actingAs($admin)
        ->put(route('courses.update', $course), courseData(['name' => 'Admin Updated Course']))
        ->assertRedirect(route('courses.show', $course));

    $this->assertDatabaseHas('courses', [
        'id' => $course->id,
        'name' => 'Admin Updated Course',
    ]);
});

test("an admin can delete another user's course", function () {
    $admin = User::factory()->create(['role' => 'admin']);
    $owner = User::factory()->create();
    $course = $owner->courses()->create(courseData());

    $this->actingAs($admin)
        ->delete(route('courses.destroy', $course))
        ->assertRedirect(route('courses.index'));

    $this->assertDatabaseMissing('courses', ['id' => $course->id]);
});
