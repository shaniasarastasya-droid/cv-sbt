# AGENTS.md — CV SBT App

## Quick start
```bash
cp env .env              # edit baseURL & DB credentials
composer install
php spark migrate        # 7 migrations (3 create + 4 alter) → 11 tables
php spark db:seed AppSeeder   # admin + sample products
php spark serve          # http://localhost:8080
```

## Routes (`app/Config/Routes.php`, no auto-routing)

| Group | Filter | Role |
|---|---|---|
| `/`, `/login`, `/register`, `/products` | none | Public |
| `/orders` | `role:individual,corporate` | Any logged-in user |
| `/cart/*` | `role:individual` | Individual customer |
| `/po/*` | `role:corporate` | Corporate customer |
| `/admin/*` | `role:admin` | Admin |

## Key commands
| Command | Purpose |
|---|---|
| `composer test` | Run all PHPUnit tests |
| `vendor/bin/phpunit --filter testMethod` | Single test |
| `php spark migrate` | Run pending migrations |
| `php spark db:seed AppSeeder` | Seed DB |
| `php spark routes` | List registered routes |

## Architecture
- **CI4** (PHP 8.1+), session-based auth with bcrypt
- **PSR-4**: `App\` → `app/`, `Config\` → `app/Config/`, `Tests\Support\` → `tests/_support/`
- **DB**: MySQLi by default; tests auto-switch to SQLite3 in-memory via `Database.php` constructor when `ENVIRONMENT === 'testing'`
- **Entrypoint**: `public/index.php`
- **Required PHP extensions**: `intl`, `mbstring`, `sqlite3` (for tests)
- **Entities**: `OrderEntity`, `ProductEntity`, `UserEntity` in `app/Entities/`
- **Admin controllers**: `Admin\Dashboard`, `Admin\Orders`, `Admin\Payments`, `Admin\Products`, `Admin\Customers`, `Admin\Trash` in `app/Controllers/Admin/`
- **Session**: file-based, 7200s TTL, saved in `writable/session/`
- **Static HTML pages**: raw HTML in `public/assets/` — login (`qwerty.html`, `qwerty-admin.html`, `qwerty2.html`), about/tentang (`qwerty-tentang.html`), landing (`qwerty1.html`, `qwerty5.html`). CSRF field injected at runtime. These are NOT CI4 views; edit HTML directly.

## What's built
- **3 user types**: individual, corporate, admin with RBAC filters (`AuthFilter`, `RoleFilter`)
- **Auth**: manual session-based register/login/logout
- **Public catalog**: product listing, search, category filter, stock display
- **Cart (individual)**: session-based cart, checkout, order placement with stock decrement
- **Purchase Orders (corporate)**: multi-item PO form, submission tracking
- **Admin panel**: dashboard stats, order status transitions, payment verification, product CRUD, customer management
- **Audit trail**: `order_status_logs` records every status change
- **UI language**: Indonesian (Bahasa)

## Database (7 migrations)
1. `CreateAuthTables` → `users`, `individual_customers`, `corporate_customers`
2. `CreateProductsTable` → `products`
3. `CreateOrderTables` → `orders`, `order_items`, `payments`, `purchase_orders`, `order_status_logs`, `notifications`
4. `AddDueDateToOrders` → adds `due_date` column to `orders`
5. `AddSoftDeleteToOrders` → adds `deleted_at` column to `orders`
6. `FixStatusLogTimestamps` → backfills `created_at` in `order_status_logs`
7. `CreateUserSettingsTable` → `user_settings` (notification & security preferences)

Default admin: `admin@cvsbt.com` / `admin123`

## Testing
- Tests extend `CIUnitTestCase`, not PHPUnit's base class
- Controller tests use `DatabaseTestTrait` + `FeatureTestTrait`; model tests use `DatabaseTestTrait` only
- DB test convention: `$migrate = true; $namespace = 'App'; $seed = \App\Database\Seeds\AppSeeder::class`
- Tests live in `tests/unit/` (other subdirs empty)
- `phpunit.xml.dist` → copy to `phpunit.xml` for local overrides (gitignored)
- Coverage: `composer test -- --coverage-text` (requires `xdebug` or `pcov`)

## Notes
- No linter, formatter, or static analysis configured
- No CI workflow
- `builds` script toggles CI4 framework version (unrelated to app code)
- Email notifications queue in `notifications` table but no worker processes them (Phase 2)
- Feature context: `PRD_CV_SBT.md` in project root
