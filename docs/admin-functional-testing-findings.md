# Admin System Functional Testing Findings

**Review date:** 2026-12-17  
**Scope:** Live testing of the running application at `http://127.0.0.1:8000/admin` with the supplied credentials, followed by source-code confirmation of each failure.  
**Status:** Four confirmed defects, two lower-priority observations, and a credential mismatch. No application files or database records were left changed by the test (all temporary test records were deleted).

## Test method

1. Enumerated all 154 registered admin routes with `php artisan route:list --json` inside the app container.
2. Exercised every GET route with an authenticated session, substituting real record IDs from the database for route parameters.
3. Exercised every POST/PUT/DELETE endpoint with empty payloads to check validation and error handling without changing data.
4. Ran full create → update → delete cycles against brands, units, qualities and warehouses using uniquely named test records, then removed them.
5. Checked authentication, CSRF protection, login throttling, exports, PDF reports and DataTables AJAX endpoints.
6. Correlated each failure with `storage/logs/laravel.log` and the relevant controller/view source.

## Credential note (not a code defect)

The supplied username `admin` with password `boykhmer` fails. The password is correct, but the username is not: `sma_users` contains exactly one account, `owner` (id 2, `group_id = 1`, status `active`). `owner` / `boykhmer` logs in successfully and redirects to `/admin`. Login resolves usernames through the `name` column (`app/Http/Controllers/Admin/AuthController.php`, line 28). If an `admin` account is required, it must be created or `owner` must be renamed.

## Finding 1: Brands page fails with HTTP 500

**Severity:** High — the entire Brands module is unusable through the UI.

`GET /admin/system_settings/brands` returns HTTP 500 with:

```
Missing required parameter for [Route: brands.update] [URI: admin/system_settings/brands/{brand}] [Missing parameter: brand].
```

### Affected location

- `resources/views/admin/settings/brands/index.blade.php`, line 329: `route('brands.update', '')` is evaluated while rendering the page, but the route requires a `{brand}` parameter.

### Impact

The listing page cannot render, so adding, editing and deleting brands is impossible from the interface, even though the underlying `BrandController` actions work when called directly.

### Recommended correction

Build the update URL without invoking the named route with an empty parameter, for example `{{ route('brands.index') }}/` concatenated with the record ID in JavaScript, or pass a dummy ID to `route()` and replace it client-side.

## Finding 2: Five settings "Add" pages fail with HTTP 500

**Severity:** High — direct navigation to these URLs crashes.

| URL | Error |
| --- | --- |
| `/admin/system_settings/brands/create` | `Method App\Http\Controllers\Admin\BrandController::create does not exist.` |
| `/admin/system_settings/categories/create` | `Method ...CategoriesController::create does not exist.` |
| `/admin/system_settings/groups/create` | `Method ...GroupsController::create does not exist.` |
| `/admin/system_settings/sub_category/create` | `Method ...SubCategoryController::create does not exist.` |
| `/admin/system_settings/units/create` | `Method ...UnitController::create does not exist.` |

### Affected locations

- `routes/admin.php`, lines 100–105 — `Route::resource(...)` registers `create` routes for these controllers.
- `app/Http/Controllers/Admin/{BrandController,CategoriesController,GroupsController,SubCategoryController,UnitController}.php` — none defines a `create()` method. These modules use in-page modals on their index pages instead.

### Impact

Any bookmark, link or browser navigation to the create URLs produces a full error page. The index pages' modal workflows are unaffected, except for Brands (see Finding 1).

### Recommended correction

Either add `->except(['create'])` to those five resource declarations, or implement `create()` methods that redirect to the corresponding index page. The same treatment should be considered for Warehouse and Qualitys (Finding 3).

## Finding 3: Two settings "Add" pages return a blank response

**Severity:** Low — confusing empty page rather than a crash.

- `GET /admin/system_settings/qualitys/create` → HTTP 200, 0-byte body.
- `GET /admin/system_settings/warehouse/create` → HTTP 200, 0-byte body.

### Affected locations

- `app/Http/Controllers/Admin/QualitysController.php`, lines 58–61 — `create()` contains only `//`.
- `app/Http/Controllers/Admin/WarehouseController.php`, lines 52–55 — `create()` contains only `//`.

### Impact

Users who reach these URLs see an empty white page with no navigation or explanation.

### Recommended correction

Redirect from both methods to their index pages, or remove the unused `create` routes from the resource declarations.

## Finding 4: User import page fails with HTTP 500

**Severity:** High — the `/users/import` feature is unusable.

`GET /users/import` returns HTTP 500:

```
Undefined variable $products (View: /var/www/resources/views/import.blade.php)
```

### Affected locations

- `routes/web.php`, lines 36–39 — `GET /users/import` maps to `BaseController@showImportForm` and is guarded by `auth`, `admin` and `can:manage-users`.
- `app/Http/Controllers/Admin/BaseController.php`, lines 63–66 — `showImportForm()` returns `view('import')` with no data.
- `resources/views/import.blade.php`, line 14 — `@foreach($products as $product)` requires a `$products` variable.
- The same view is a product listing/cart page that calls `/api/cart`; it is not a user import form. Only `BaseController@testing()` (line 82) passes `$products` to it.

### Impact

The documented user-import entry point cannot be opened. The POST endpoint (`BaseController@import`, using `UsersImport`) is separate and can still accept a file if called directly.

### Recommended correction

Create a dedicated user-import form view (file input posting to `users.import`) and return it from `showImportForm()`. Do not reuse the product/cart template.

## Finding 5: Delete reports success for missing products

**Severity:** Low.

`DELETE /admin/products/99999` returns HTTP 200 with `product_deleted_successfully` even though no product was removed. `ProductController@destroy` (line 304) calls `deleteProducts([$id])`, which uses `whereIn()` and silently ignores missing IDs.

**Recommended correction:** check that the record exists and return 404 if it does not, or make the response report how many records were actually deleted.

## Finding 6: Empty seed data produces 404s on detail routes

**Severity:** Informational.

These tables contain no rows, so edit/detail routes that hard-code ID `1` return 404 during testing: `sma_purchases`, `sma_sub_categories`, `sma_warehouses`, and biller records (`sma_companies` has only `Walk In Customer` and `suppliers`). This is a data-state observation, not a code defect. The corresponding list pages load correctly.

## Areas that passed

- Login/logout, session handling, CSRF rejection (419 without a token), auth redirects for all admin routes, and login throttling (429 on the fourth attempt).
- Dashboard, profile, notifications, products, sales, purchases, customers, suppliers, users, POS, shop settings and all report pages, including PDF generation.
- DataTables JSON endpoints for products, sales and purchases.
- CSV exports for products, sales and purchases — header and row content verified against the database.
- Validation responses (422 with field errors) on all tested POST/PUT endpoints.
- Full create/update/delete cycles for brands, qualities and warehouses through their JSON endpoints.

## Review limitations

Testing was performed with HTTP requests rather than a graphical browser because no browser is installed in the environment. JavaScript-only interactions (modals, client-side validation, DataTables rendering) were verified indirectly by checking the generated page source and the AJAX endpoints they call. Test records created during CRUD checks were deleted, and `git status` is clean.
