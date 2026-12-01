# IT0049 TSA4 — Tasks for Today

Integration pack for the uploaded TSA4 assessment. Merge these files into your existing TSA3 Laravel project; do not replace the whole project.

## Requirements covered
- Task list is public; create/edit/archive actions require login.
- Full CRUD with soft archive using `is_archived`.
- Breeze authentication and its Profile page.
- Completion email when status changes from a value other than `done` to `done`.
- Editing an already-done task does not resend the email.
- Log mail driver for safe testing.

## Setup
1. In your Laravel project root, install Breeze if it is not already installed:
   ```powershell
   composer require laravel/breeze --dev
   php artisan breeze:install blade
   npm install
   npm run build
   php artisan migrate
   ```
2. Copy/merge the `app`, `config`, `database`, `resources`, and `routes` files from this pack. Merge `routes/web.php`; preserve your existing TSA3 routes and code.
3. The code expects a `tasks` table with `title`, `description` (nullable), `due_date` (nullable), and `status` (`pending`/`done`). For an existing table, use `add_is_archived_to_tasks_table.php`. For a brand-new database only, use the optional create-table migration instead. Do not run both.
4. Generate timestamped migrations using `php artisan make:migration ...` and paste the appropriate migration body into them.
5. Add to `.env`:
   ```env
   MAIL_MAILER=log
   MAIL_FROM_ADDRESS="tasks@example.test"
   MAIL_FROM_NAME="${APP_NAME}"
   TASKS_NOTIFICATION_RECIPIENT="your-test-address@example.test"
   ```
6. Copy `config/tasks.php`, then run:
   ```powershell
   php artisan config:clear
   php artisan migrate
   php artisan db:seed --class=TaskSeeder
   php artisan serve
   ```

## Verify
- Guests can visit `/`, `/tasks`, `/about`.
- Guests are redirected to login for `/tasks/create`.
- Log in, create a pending task, then edit it to `done`.
- Check `storage/logs/laravel.log` for `Task completed: ...`.
- Edit the same task while it is already done: no second email should be generated.
- Archive a task: it disappears from the active list but remains in the database with `is_archived = 1`.

Breeze supplies login/register and Profile routes/views. Keep those generated files. The email recipient is configured through `.env`. This pack does not include your `.env`, database credentials, vendor directory, or complete TSA3 project. Before submission, include your database export or migrations/seeders and deploy/test the hosted application.
