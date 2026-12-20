# Workshop 4 – Manual Screenshot Checklist

The PDF requires genuine screenshots of the running application. Browser automation is **not**
installed on this machine, so the screenshots below must be captured manually. Do **not** use
placeholder or edited images.

## Existing evidence (do not overwrite)

There are two sources of existing evidence:

| Source | Contents |
| --- | --- |
| `evidence .docx` (project root) | 20 genuine screenshots: Homepage, Register, Register error, Login, Login error, Courses CRUD, Students CRUD, and Logout. This is the original report. |
| `testing-evidence-workshop4/screenshots/01_login_page.png` | Login page |
| `testing-evidence-workshop4/screenshots/02_register_page.png` | Register page |

A revised report has been prepared at
`testing-evidence-workshop4/Workshop4-Testing-Report-REVISED.docx`. It preserves all 20 screenshots
from `evidence .docx` and clearly marks the evidence that is still missing. The original
`evidence .docx` must not be overwritten.

New screenshots start at number **03** so the existing files are preserved.

The original report's **Login error** screenshot may be reused for the invalid-login case, and its
**Logout from login** screenshot may be reused for the logout-success case. Its **Register error**
screenshot may be reused for one registration-validation case if it clearly shows that specific
error. The remaining cases still need new screenshots.

## Before you start

1. Make sure the database is intact. Do **not** run `migrate:fresh`, `db:wipe`, or any command that
   deletes records.
2. Confirm the migrations are current:

   ```bash
   cd /home/student/6CS056/6CS056-Workshop
   php artisan migrate:status
   ```

   Every migration, including `2026_12_10_140056_make_user_id_required_on_courses`, should show
   `Ran`.

3. Start the application:

   ```bash
   php artisan serve
   ```

   Open `http://127.0.0.1:8000`.

4. Use a desktop browser at a consistent window size (the existing screenshots are 1366 x 900).
   Capture the whole browser window, including the address bar, so the URL is visible.

5. Owner-isolation testing needs **two normal users**. Use existing accounts only if you know their
   passwords. Otherwise register two temporary accounts through `/register` (for example
   `owner.test@example.com` and `other.test@example.com`). Adding test users does not modify or
   delete any existing record.

6. The seeded administrator is:

   - Email: `admin@example.com`
   - Password: `Admin@123`

   If that login does not work, re-run the safe idempotent seeder:
   `php artisan db:seed --class=AdminSeeder`. It uses `updateOrCreate`, so it does not delete data.

## Screenshot list

### 1. Registration

| # | Filename | PDF test case | Exact actions | What the screenshot must show |
| --- | --- | --- | --- | --- |
| 03 | `03_register_success.png` | Register successfully | Log out. Open `/register`. Enter a new name, a unique email, and a matching password of at least 8 characters. Submit. | The page you land on after registration, the logged-in navbar (Courses, Students, Log Out), and the URL bar. |
| 04 | `04_registration_duplicate_email.png` | Registration validation – duplicate email | Log out. Open `/register`. Submit the form using an email that already exists. | The Register form with the duplicate-email validation message. |
| 05 | `05_registration_invalid_email.png` | Registration validation – invalid email | Submit `/register` with an invalid email such as `not-an-email`. | The Register form with the email validation message. |
| 06 | `06_registration_missing_fields.png` | Registration validation – missing fields | Submit `/register` with all fields empty. | The Register form with the required-field messages. |
| 07 | `07_registration_password_mismatch.png` | Registration validation – mismatched passwords | Submit `/register` with two different passwords. | The Register form with the password-confirmation error. |
| 08 | `08_default_role_user.png` | Default role | Open the `users` table in phpMyAdmin/MySQL Workbench (or run `php artisan tinker` and print the new user's `role`). | The newly registered user's row with `role = user`. Include the email so the row is identifiable. |

### 2. Login, logout, session and password security

| # | Filename | PDF test case | Exact actions | What the screenshot must show |
| --- | --- | --- | --- | --- |
| 09 | `09_login_success.png` | Login successfully | Log out. Open `/login`, enter valid credentials, submit. | The redirected logged-in page plus the navbar showing Courses, Students and Log Out. |
| 10 | `10_invalid_login.png` | Invalid login | Open `/login`, enter a valid email with the wrong password, submit. | The login form and the generic "credentials do not match" error. It must not reveal whether the email exists. |
| 11 | `11_protected_courses_guest.png` | Protected routes – Courses | While logged out, open `/courses` directly. | The login page and a URL showing the guest was redirected from `/courses` (the address bar should show `/login`). |
| 12 | `12_protected_students_guest.png` | Protected routes – Students | While logged out, open `/students` directly. | The login page and the redirected `/login` URL. |
| 13 | `13_logout_success.png` | Logout successfully | Log in, then click **Log Out** in the navbar (it submits a POST form). | The login page after logout, with the logged-out navbar (Register / Login). |
| 14 | `14_after_logout_protected.png` | Logout – protected pages no longer accessible | Immediately after step 13, open `/courses` directly. | The login page again, proving the session no longer grants access. |
| 15 | `15_session_before_login.png` | Session is regenerated – before | While logged out, open browser DevTools → **Application/Storage → Cookies** for the site. | The `laravel_session` cookie value **before** login. |
| 16 | `16_session_after_login.png` | Session is regenerated – after | Log in, open the same DevTools cookie view. | The same cookie with a **different** value after login. |
| 17 | `17_password_hashed.png` | Password security | Open the `users` table in phpMyAdmin/MySQL Workbench for one of the accounts you created. | The stored `password` value as a hash (starts with `$2y$`), not the plain password. |

### 3. Course ownership and authorization

| # | Filename | PDF test case | Exact actions | What the screenshot must show |
| --- | --- | --- | --- | --- |
| 18 | `18_correct_owner_id.png` | Correct owner ID set | Log in as **User A**. Create a course. Open the `courses` table in phpMyAdmin/MySQL Workbench. | The new course row with `user_id` equal to User A's `users.id`, and the matching users row if possible. |
| 19 | `19_owner_isolation_view.png` | Owner isolation – view | Copy the URL of User A's course (`/courses/{id}`). Log in as **User B** (a different normal user) and open that URL. | A **403 Forbidden** page for User B. |
| 20 | `20_owner_isolation_edit.png` | Owner isolation – edit | As User B, open `/courses/{id}/edit` for User A's course. | A **403 Forbidden** page. |
| 21 | `21_owner_isolation_delete.png` | Owner isolation – delete | As User B, attempt to delete User A's course. If no Delete button is shown, use the browser DevTools console on the course page to submit a genuine request with the page's CSRF token, then capture the response. | The **403 Forbidden** response/result; the course must still exist afterwards. |
| 22 | `22_admin_all_courses.png` | Admin has all access – list | Log in as `admin@example.com`. Open `/courses`. | The course list containing courses owned by more than one user (including User A's course). |
| 23 | `23_admin_edit_other_course.png` | Admin has all access – manage | As the admin, open the edit page for a course owned by User A and change a field, then submit. | The successful update/flash message on the course page (or the pre-filled edit form plus the successful result). |

## After capturing

1. Put every new PNG in `testing-evidence-workshop4/screenshots/`.
2. Do not rename or overwrite `01_login_page.png` and `02_register_page.png`.
3. Insert the screenshots into `testing-evidence-workshop4/Workshop4-Testing-Report-REVISED.docx`
   under the matching headings in Section 6. The Markdown file is only a source draft.
4. Save the final Word document as `testing-evidence-workshop4/Workshop4-Testing-Report.docx`.
5. Submit the Word document and the GitHub URL in MST as required by the PDF.
