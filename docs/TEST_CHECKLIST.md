# TSA4 test checklist

- [ ] Guest can view `/`, `/tasks`, and `/about`.
- [ ] Guest is redirected to login for `/tasks/create`.
- [ ] Logged-in user can create a task.
- [ ] Required title and valid status are validated.
- [ ] Logged-in user can edit/update a task.
- [ ] Logged-in user can archive a task; it is hidden from the active list.
- [ ] `pending` -> `done` generates mail in `storage/logs/laravel.log`.
- [ ] Editing an already-`done` task does not resend mail.
- [ ] Breeze Profile page works.
- [ ] README, migrations/seeders, GitHub repo, and hosted deployment are ready.
