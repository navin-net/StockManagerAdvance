# Admin Data Pages Audit Findings

**Review date:** 2026-12-16  
**Scope:** Static review of route declarations in `routes/admin.php`, admin-related entry points in `routes/web.php`, and selected data controllers. Focused checks covered sales and POS payment flows.  
**Status:** One confirmed finding and one role-policy item to confirm. No application files were changed as part of the review.

## Finding 1: Payment methods exceed the requested options

**Severity:** Medium (business-rule inconsistency)

The requested payment methods are **Cash** and **QR payment**. The current admin payment screens and server-side validation also support **Card** and **Bank Transfer**. The server accepts these options, so hiding them in the interface alone would not enforce the intended rule.

### Affected locations

- POS payment options show Cash, Card, and QR in `resources/views/admin/pos/index.blade.php` (around line 137).
- POS submission accepts `cash`, `card`, `qr`, and `bank` in `app/Http/Controllers/Admin/PosController.php` (around line 184).
- The sales add-payment form offers Cash, Card, and Bank Transfer in `resources/views/admin/sales/index.blade.php` (around line 295).
- Sale payment submission accepts `cash`, `card`, `qr`, and `bank` in `app/Http/Controllers/Admin/SalesController.php` (around line 185).

### Impact

Staff can record payments with methods outside the requested Cash and QR choices. This can make payment records and reports inconsistent with the business process.

### Recommended correction

Use only `cash` and `qr` in each relevant payment form and enforce the same two values in both server-side validators. Review any legacy POS screen or payment entry form before considering the correction complete.

## Route review

The admin route declarations are grouped under `auth` and `admin` middleware in `routes/admin.php`. This covers the dashboard, profile, products, sales, purchases, customers, suppliers, settings, reports, shop settings, and POS routes.

Some routes add `can:manage-users`: user and biller management, customer account management, and group management. The POS page and sale submission also require `register.open`; opening and closing a register are available without that middleware.

### Role policy to confirm

Customer create/edit/delete routes and most system settings and shop settings routes do not add `can:manage-users`. They are available to any active user admitted by the `admin` middleware (group IDs 1, 2, or 3). If only group 1 should change these records, those routes need a stricter permission. The code reviewed does not define whether groups 2 and 3 are meant to have those powers, so this is a policy question rather than a confirmed defect.

The user import routes are declared in `routes/web.php` outside the `/admin` URL prefix, but they still require `auth`, `admin`, and `can:manage-users` middleware.

## Review limitations

This was a source-code review. The application was not exercised in a browser, and automated tests were not run. `php artisan route:list` could not be run because PHP is not installed in the review environment. The audit did not confirm runtime behavior against live data.
