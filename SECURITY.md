# Security

## Threat model
Demo data is fictional. The public-facing form accepts an employee record identifier; abuse can create false attendance for any seeded employee. No identity proof, authentication, or role-based authorization exists. Do not deploy as a real attendance system.

## Implemented controls
- Validate employee ID against database; ignore client-provided dates, timestamps, and site IDs.
- Generate all timestamps using Laravel server clock configured to `Asia/Jakarta`.
- Eloquent/parameter bindings, escaped Blade output, Laravel CSRF protection.
- Unique `(employee_id, attendance_date)` constraint resists duplicate check-in races.
- Checkout is a conditional atomic update for today's record only when checkout is null.
- Restrict site/employee deletion when historical attendance references exist.
- `.env` excluded from Git; `.env.example` has blank APP_KEY.

## Production gaps
Authentication and identity checks, admin RBAC, rate limiting, immutable audit trail, retention policy, backups, HTTPS, secure cookie deployment, monitoring, and abuse response are not implemented or verified. Location assignment does not prove physical presence. Do not enter actual personal data.

## Verification
`php artisan test` currently covers validation, duplicates, timestamps, filters, and seed data. Playwright, dependency audit, concurrency stress testing, and production environment checks remain not run. Foreign keys are enforced by migration definitions; engine/runtime configuration should be revalidated on the target DB.

## Reporting
For assessment defects, open a private report to the repository maintainer. Do not include real employee personal data or secrets in an issue.