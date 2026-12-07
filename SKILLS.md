# Implementation notes

- Business constraints live in SQLite migration as well as controller behavior.
- Check-in takes only employee ID; get site from employee relationship, clock/date from Laravel clock.
- Keep check-out as a conditional update so simultaneous requests cannot both succeed.
- Do not enable real employees or production operation without authentication/RBAC and security review.
- Run `php artisan test` after behavior changes; verify mobile layout in a real browser before claiming viewport support.