# Workshop 4 – Authentication and Authorization

**Module:** 6CS056
**Student name:** _[add your name]_
**Student ID:** _[add your student ID]_
**Date:** _[add submission date]_

> **Status:** This is a prepared Markdown draft. An existing report, `evidence .docx`, was found
> after this draft was written; it contains 20 genuine screenshots of the homepage, registration,
> login, course CRUD, student CRUD, and logout. The revised Word report
> `testing-evidence-workshop4/Workshop4-Testing-Report-REVISED.docx` preserves those screenshots and
> marks the remaining evidence. Use `testing-evidence-workshop4/SCREENSHOT-CHECKLIST.md` to capture
> the genuine screenshots that are still missing. No screenshot in this draft is invented or edited.

## 1. Introduction

Workshop 2 produced a Laravel MVC application for managing courses and students. Workshop 4 extends
that application with authentication and authorization. Users can now register, log in, and log out.
Courses belong to the user who created them, students remain shared across the institute, and an
administrator can manage every course and student.

## 2. Workshop 4 objectives

- Add user registration, login, and logout.
- Protect the course and student endpoints with Laravel's `auth` middleware.
- Give every new user the `user` role by default and prevent self-registration as an administrator.
- Seed an administrator account with a hashed password.
- Associate courses with their owner through a `user_id` foreign key and Eloquent relationships.
- List only the authenticated user's courses for normal users, while administrators see every course.
- Define one reusable `manage-course` Gate and authorise the course `show`, `edit`, `update`, and
  `destroy` operations with it.
- Provide a reusable navbar component that shows the correct links for guests and authenticated users.
- Test the application and document the results with genuine screenshots.

## 3. Implementation

### 3.1 Authentication

`app/Http/Controllers/AuthController.php` implements `showLogin`, `login`, `showRegister`, `register`,
and `logout`.

- Registration validates the name, a unique email address, and a confirmed password of at least
  eight characters. The user is created through the `User` model, authenticated with
  `Auth::login($user)`, and redirected to the course list.
- Login validates the credentials, calls `Auth::attempt()`, regenerates the session, and redirects
  to the intended page. Invalid credentials return the generic message
  "The provided credentials do not match our records."
- Logout is a POST route. It calls `Auth::logout()`, invalidates the session, regenerates the CSRF
  token, and redirects to the login page.

`routes/web.php` places the login and registration routes inside the `guest` middleware group and
logout, courses, and students inside the `auth` middleware group.

### 3.2 Roles and the administrator

`2026_12_08_084553_add_role_to_user.php` adds a `role` column to `users` with a default of `user`.
The `role` attribute is not mass assignable on the `User` model, so a `role=admin` field posted to
`/register` is ignored and the database default applies.

`AdminSeeder` uses `updateOrCreate` for `admin@example.com`, hashes `Admin@123` with the `Hash`
facade, and assigns the `admin` role with `forceFill`. It is registered in `DatabaseSeeder`.

### 3.3 Course ownership

`2026_12_08_084642_add_user_id_foreign_key_in_course.php` adds the `user_id` foreign key to
`courses`. A follow-up migration, `2026_12_10_140056_make_user_id_required_on_courses.php`, makes
the column non-nullable so every course must have an owner. It refuses to run if any course without
an owner exists, and it recreates the foreign key with a restrict action because MySQL cannot keep a
`SET NULL` foreign key on a `NOT NULL` column.

`User::courses()` is a `hasMany` relationship and `Course::user()` is the matching `belongsTo`
relationship. `CourseController@store` uses `$request->user()->courses()->create($request->validated())`,
so the owner always comes from the authenticated session and is never taken from the browser.

### 3.4 Authorization

`AppServiceProvider` defines the `manage-course` Gate:

```php
Gate::define('manage-course', function (User $user, Course $course) {
    return $user->role === 'admin'
        || $user->id === $course->user_id;
});
```

`CourseController@index` returns every course for an administrator and only the authenticated user's
courses for a normal user. `show`, `edit`, `update`, and `destroy` call
`Gate::authorize('manage-course', $course)` before doing any work.

### 3.5 Navbar component

`resources/views/components/navbar.blade.php` uses `@auth` and `@guest`:

- Guests see **Register** and **Login**.
- Authenticated users see **Courses**, **Students**, and a **Log Out** button inside a POST form with
  a CSRF token.

`resources/views/layouts/app.blade.php` renders the component with `<x-navbar />`.

## 4. Testing procedure

### 4.1 Automated tests

The feature tests use Pest with `RefreshDatabase` against the SQLite `:memory:` database configured
in `phpunit.xml`, so running them does not change the real MySQL database.

Command:

```bash
php artisan test --compact
```

Result at the time of writing:

```text
Tests:    57 passed (231 assertions)
Duration: 2.63s
```

| Test file | Coverage |
| --- | --- |
| `tests/Feature/AuthTest.php` | Registration success and validation, default role, rejection of `role=admin`, login success, invalid login, session regeneration, logout, guest redirects, authenticated-user redirects, hashed passwords, and the admin seeder. |
| `tests/Feature/CourseTest.php` | Owner/admin Gate matrix, owner-scoped course list, admin full list, course CRUD, validation, 404s, owner isolation for view/edit/update/delete, and administrator access to another user's course. |
| `tests/Feature/StudentTest.php` | Student CRUD, validation, duplicate emails, age calculation, 404s, and shared access between authenticated users. |

### 4.2 Manual browser tests

The PDF requires screenshots of each test case. The exact manual actions are listed in
`testing-evidence-workshop4/SCREENSHOT-CHECKLIST.md`. The table below records where each screenshot
must be inserted.

| PDF test case | Automated coverage | Screenshot to insert |
| --- | --- | --- |
| Register successfully | `AuthTest` – a guest can register and is logged in with the default user role | `03_register_success.png` |
| Registration validation – duplicate email | `AuthTest` – registration rejects a duplicate email address | `04_registration_duplicate_email.png` |
| Registration validation – invalid email | `AuthTest` – registration rejects an invalid email address | `05_registration_invalid_email.png` |
| Registration validation – missing fields | `AuthTest` – registration requires all fields | `06_registration_missing_fields.png` |
| Registration validation – mismatched passwords | `AuthTest` – registration requires a confirmed password | `07_registration_password_mismatch.png` |
| Default role | `AuthTest` – a guest can register and is logged in with the default user role | `08_default_role_user.png` |
| Login successfully | `AuthTest` – a user can log in with valid credentials | `09_login_success.png` |
| Invalid login | `AuthTest` – login fails with invalid credentials and shows a generic error | `10_invalid_login.png` |
| Protected routes – Courses | `AuthTest` – guests are redirected from protected course routes | `11_protected_courses_guest.png` |
| Protected routes – Students | `AuthTest` – guests are redirected from protected student routes | `12_protected_students_guest.png` |
| Logout successfully | `AuthTest` – an authenticated user can log out | `13_logout_success.png` |
| Logout – protected pages no longer accessible | `AuthTest` – an authenticated user can log out | `14_after_logout_protected.png` |
| Session is regenerated | `AuthTest` – login regenerates the session identifier | `15_session_before_login.png` and `16_session_after_login.png` |
| Password security | `AuthTest` – registration and seed tests verify hashed passwords | `17_password_hashed.png` |
| Correct owner ID set | `CourseTest` – a course can be created and is owned by the authenticated user | `18_correct_owner_id.png` |
| Owner isolation – view | `CourseTest` – a user cannot view another user's course | `19_owner_isolation_view.png` |
| Owner isolation – edit | `CourseTest` – a user cannot edit another user's course | `20_owner_isolation_edit.png` |
| Owner isolation – delete | `CourseTest` – a user cannot delete another user's course | `21_owner_isolation_delete.png` |
| Admin has all access – list | `CourseTest` – the course list shows every course to an admin | `22_admin_all_courses.png` |
| Admin has all access – manage | `CourseTest` – an admin can view, edit, update, and delete another user's course | `23_admin_edit_other_course.png` |

## 5. Screenshot evidence

Insert each genuine screenshot below its heading. Keep the address bar visible.

### 5.1 Register successfully

_[Insert `03_register_success.png`]_

### 5.2 Registration validation

_[Insert `04_registration_duplicate_email.png`]_

_[Insert `05_registration_invalid_email.png`]_

_[Insert `06_registration_missing_fields.png`]_

_[Insert `07_registration_password_mismatch.png`]_

### 5.3 Default role

_[Insert `08_default_role_user.png`]_

### 5.4 Login successfully

_[Insert `09_login_success.png`]_

### 5.5 Invalid login

_[Insert `10_invalid_login.png`]_

### 5.6 Protected routes

_[Insert `11_protected_courses_guest.png`]_

_[Insert `12_protected_students_guest.png`]_

### 5.7 Logout

_[Insert `13_logout_success.png`]_

_[Insert `14_after_logout_protected.png`]_

### 5.8 Session is regenerated

_[Insert `15_session_before_login.png`]_

_[Insert `16_session_after_login.png`]_

### 5.9 Password security

_[Insert `17_password_hashed.png`]_

### 5.10 Course ownership and correct owner ID

_[Insert `18_correct_owner_id.png`]_

### 5.11 Owner isolation

_[Insert `19_owner_isolation_view.png`]_

_[Insert `20_owner_isolation_edit.png`]_

_[Insert `21_owner_isolation_delete.png`]_

### 5.12 Administrator access

_[Insert `22_admin_all_courses.png`]_

_[Insert `23_admin_edit_other_course.png`]_

## 6. Conclusion

The Workshop 4 requirements are implemented: registration, login, logout, roles, the seeded
administrator, course ownership, the `manage-course` Gate, owner-scoped course lists, shared
students, and the reusable navbar component. The automated feature suite passes with 57 tests and
231 assertions. The remaining submission step is to capture the genuine browser screenshots listed
above, insert them into this report, save it as a Word document, and submit it with the GitHub URL in
MST.
