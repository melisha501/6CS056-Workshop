<?php

use App\Models\Student;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

function studentData(array $overrides = []): array
{
    return array_merge([
        'name' => 'Jane Smith',
        'email' => 'jane@example.com',
        'phone' => '07123 456789',
        'address' => '1 Example Street, Leeds',
        'date_of_birth' => '2000-05-14',
    ], $overrides);
}

test('the student list shows all registered students', function () {
    $student = Student::create(studentData());

    $this->get(route('students.index'))
        ->assertOk()
        ->assertSee('Student Management System')
        ->assertSee($student->name)
        ->assertSee($student->email)
        ->assertSee('View')
        ->assertSee('Edit')
        ->assertSee('Delete');
});

test('the student list shows an empty state when there are no students', function () {
    $this->get(route('students.index'))
        ->assertOk()
        ->assertSee('No students registered yet');
});

test('the create student form loads', function () {
    $this->get(route('students.create'))
        ->assertOk()
        ->assertSee('Add New Student')
        ->assertSee('Save Student');
});

test('a student can be created', function () {
    $response = $this->post(route('students.store'), studentData());

    $response
        ->assertRedirect(route('students.index'))
        ->assertSessionHas('success');

    $this->assertDatabaseHas('students', [
        'name' => 'Jane Smith',
        'email' => 'jane@example.com',
        'phone' => '07123 456789',
        'address' => '1 Example Street, Leeds',
    ]);

    expect(Student::first()->date_of_birth->toDateString())->toBe('2000-05-14');
});

test('creating a student requires valid data', function () {
    $this->post(route('students.store'), [
        'name' => '',
        'email' => 'not-an-email',
        'phone' => '',
        'date_of_birth' => 'not-a-date',
    ])->assertSessionHasErrors(['name', 'email', 'phone', 'date_of_birth']);

    $this->assertDatabaseCount('students', 0);
});

test('creating a student rejects a duplicate email', function () {
    Student::create(studentData());

    $this->post(route('students.store'), studentData(['name' => 'Another Student']))
        ->assertSessionHasErrors('email');

    $this->assertDatabaseCount('students', 1);
});

test('the student details page shows the student', function () {
    $student = Student::create(studentData());

    $this->get(route('students.show', $student))
        ->assertOk()
        ->assertSee($student->name)
        ->assertSee($student->email)
        ->assertSee($student->phone)
        ->assertSee('1 Example Street, Leeds')
        ->assertSee('14 May 2000')
        ->assertSee($student->age.' years old')
        ->assertSee('Back to Students')
        ->assertSee('Edit Student')
        ->assertSee('Courses');
});

test('student age is calculated from the date of birth and handles null', function () {
    $student = Student::create(studentData([
        'date_of_birth' => now()->subYears(21)->toDateString(),
    ]));

    $studentWithoutDateOfBirth = Student::create(studentData([
        'email' => 'no-date@example.com',
        'date_of_birth' => null,
    ]));

    expect($student->age)->toBe(21)
        ->and($studentWithoutDateOfBirth->age)->toBeNull();
});

test('a missing student returns a 404 response', function () {
    $this->get(route('students.show', 999999))->assertNotFound();
});

test('the edit student form is pre-filled with the student details', function () {
    $student = Student::create(studentData());

    $this->get(route('students.edit', $student))
        ->assertOk()
        ->assertSee('Edit Student')
        ->assertSee($student->name)
        ->assertSee($student->email)
        ->assertSee('Update Student');
});

test('a student can be updated while keeping their existing email', function () {
    $student = Student::create(studentData());

    $response = $this->put(route('students.update', $student), studentData([
        'name' => 'Jane Doe',
        'phone' => '07999 111222',
    ]));

    $response
        ->assertRedirect(route('students.show', $student))
        ->assertSessionHas('success');

    $this->assertDatabaseHas('students', [
        'id' => $student->id,
        'name' => 'Jane Doe',
        'email' => 'jane@example.com',
        'phone' => '07999 111222',
    ]);
});

test('updating a student rejects an email used by another student', function () {
    $student = Student::create(studentData());
    Student::create(studentData(['email' => 'taken@example.com']));

    $this->put(route('students.update', $student), studentData([
        'email' => 'taken@example.com',
    ]))->assertSessionHasErrors('email');

    $this->assertDatabaseHas('students', [
        'id' => $student->id,
        'email' => 'jane@example.com',
    ]);
});

test('a student can be deleted', function () {
    $student = Student::create(studentData());

    $this->delete(route('students.destroy', $student))
        ->assertRedirect(route('students.index'))
        ->assertSessionHas('success');

    $this->assertDatabaseMissing('students', ['id' => $student->id]);
});
