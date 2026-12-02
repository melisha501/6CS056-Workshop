<?php

use App\Models\Course;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

function courseData(array $overrides = []): array
{
    return array_merge([
        'name' => 'Web Development',
        'description' => 'Learn HTML, CSS and Laravel.',
        'duration' => 12,
        'fee' => '1250.50',
        'difficulty' => 'Medium',
        'is_active' => '1',
    ], $overrides);
}

test('the course list shows all courses', function () {
    $course = Course::create(courseData());

    $this->get(route('courses.index'))
        ->assertOk()
        ->assertSee('Course Management')
        ->assertSee($course->name)
        ->assertSee('12 weeks')
        ->assertSee('1,250.50')
        ->assertSee('Medium')
        ->assertSee('Active')
        ->assertSee('View')
        ->assertSee('Edit')
        ->assertSee('Delete');
});

test('the course list shows an empty state when there are no courses', function () {
    $this->get(route('courses.index'))
        ->assertOk()
        ->assertSee('No courses available yet');
});

test('the create course form loads with difficulty options', function () {
    $this->get(route('courses.create'))
        ->assertOk()
        ->assertSee('Add New Course')
        ->assertSee('Save Course')
        ->assertSee('Easy')
        ->assertSee('Medium')
        ->assertSee('Hard');
});

test('a course can be created', function () {
    $response = $this->post(route('courses.store'), courseData());

    $response
        ->assertRedirect(route('courses.index'))
        ->assertSessionHas('success');

    $this->assertDatabaseHas('courses', [
        'name' => 'Web Development',
        'duration' => 12,
        'difficulty' => 'Medium',
    ]);

    $course = Course::first();

    expect($course->is_active)->toBeTrue()
        ->and($course->fee)->toBe('1250.50')
        ->and($course->duration)->toBe(12);
});

test('creating a course requires valid data', function () {
    $this->post(route('courses.store'), [])
        ->assertSessionHasErrors(['name', 'duration', 'fee', 'difficulty']);

    $this->assertDatabaseCount('courses', 0);
});

test('creating a course rejects an invalid difficulty', function () {
    $this->post(route('courses.store'), courseData(['difficulty' => 'Expert']))
        ->assertSessionHasErrors('difficulty');

    $this->assertDatabaseCount('courses', 0);
});

test('creating a course rejects a non-numeric fee', function () {
    $this->post(route('courses.store'), courseData(['fee' => 'free']))
        ->assertSessionHasErrors('fee');

    $this->assertDatabaseCount('courses', 0);
});

test('creating a course rejects a non-integer duration', function () {
    $this->post(route('courses.store'), courseData(['duration' => '12 weeks']))
        ->assertSessionHasErrors('duration');

    $this->assertDatabaseCount('courses', 0);
});

test('the course details page shows the course', function () {
    $course = Course::create(courseData([
        'fee' => '99.90',
        'is_active' => '0',
    ]));

    $this->get(route('courses.show', $course))
        ->assertOk()
        ->assertSee($course->name)
        ->assertSee($course->description)
        ->assertSee('12 weeks')
        ->assertSee('99.90')
        ->assertSee('Medium')
        ->assertSee('Inactive')
        ->assertSee('Back to Courses')
        ->assertSee('Edit Course');
});

test('the edit course form is pre-filled with the course details', function () {
    $course = Course::create(courseData());

    $this->get(route('courses.edit', $course))
        ->assertOk()
        ->assertSee('Edit Course')
        ->assertSee($course->name)
        ->assertSee('value="12"', false)
        ->assertSee('1250.50')
        ->assertSee('Update Course');
});

test('a course can be updated', function () {
    $course = Course::create(courseData());

    $response = $this->put(route('courses.update', $course), courseData([
        'name' => 'Advanced Web Development',
        'duration' => 16,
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
        'duration' => 16,
        'difficulty' => 'Hard',
    ]);

    $updatedCourse = $course->fresh();

    expect($updatedCourse->is_active)->toBeFalse()
        ->and($updatedCourse->fee)->toBe('1499.99')
        ->and($updatedCourse->duration)->toBe(16);
});

test('a course can be deleted', function () {
    $course = Course::create(courseData());

    $this->delete(route('courses.destroy', $course))
        ->assertRedirect(route('courses.index'))
        ->assertSessionHas('success');

    $this->assertDatabaseMissing('courses', ['id' => $course->id]);
});

test('a missing course returns a 404 response', function () {
    $this->get(route('courses.show', 999999))->assertNotFound();
});
