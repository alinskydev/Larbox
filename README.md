# Larbox

**Stop rebuilding the same B2B backend. Start with one that already works.**

[![Tests](https://github.com/alinskydev/Larbox/actions/workflows/tests.yml/badge.svg)](https://github.com/alinskydev/Larbox/actions/workflows/tests.yml)
![PHP](https://img.shields.io/badge/PHP-8.3%2B-777BB4?logo=php&logoColor=white)
![Laravel](https://img.shields.io/badge/Laravel-13-FF2D20?logo=laravel&logoColor=white)
![PostgreSQL](https://img.shields.io/badge/PostgreSQL-only-4169E1?logo=postgresql&logoColor=white)

Larbox is an API-only Laravel 13 starter kit for multi-tenant B2B SaaS. Every B2B project needs the same things before the first real feature: companies and holdings, roles, audit, imports, notifications, limits, integrations. Larbox ships all of it already written, tested and in production-grade shape. You keep your time for the part that makes your product different.

## Why Larbox

- **Multi-tenancy that you can't forget to apply.** Company isolation lives in the models, not in every query. Holdings and subsidiaries are supported out of the box. In dev and tests a query guard throws if a company user touches a partitioned table without the company key.
- **A real domain, not a todo app.** Products with variations, brands, category trees, warehouses with FIFO stock batches, purchases, sales with payments and returns. Use it as is or as a reference for your own domain.
- **Built for high load.** PostgreSQL partitioning per company, Redis locks released on commit instead of `lockForUpdate()`, protection from parallel writes, idempotent POST requests, optimistic locking (409 on stale data), remote API calls moved out of DB transactions.
- **One standard for every layer.** Models, requests, controllers, searches, services, observers, jobs and tests each follow one template. The code reads the same everywhere.
- **AI-native.** Each layer has its rules in [`.claude/skills`](.claude/skills) and the project map in [CLAUDE.md](CLAUDE.md). A coding agent writes new code in the same style as the existing code, not in its own.
- **Tested end to end.** 400+ API, domain and unit tests run on every push in GitHub Actions against real PostgreSQL. No mocks: external services have built-in emulators.

## What's inside

| Area | What you get |
|---|---|
| Tenancy | Companies, holdings and subsidiaries, per-company data isolation, subscriptions with record limits, daily limits per entity |
| Access | Sanctum tokens, roles where the route name is the permission, superadmin area, password reset by code |
| Catalog | Products and variations, brands, nested-set categories, specifications and options, prices, SEO meta |
| Warehouse and trade | Stocks, FIFO batches, purchases, sales, payments, returns, price recalculation |
| Audit | Change history of records, error log, HTTP log of external calls |
| Files | Local or external storage, image resizing and thumbnails, HTML sanitizing |
| Excel and PDF | Queued Excel import with row validation, Excel export (sync or queued above a limit), PDF from PHP views |
| Notifications | Queued mail with per-locale views, Telegram messages and files, in-app notifications |
| Integrations | Base client with relogin, stored tokens and request history; integration calls queued with retries |
| Localization | `en`, `ru`, `uz` from `Accept-Language`; enums and their labels published to the frontend |

**In numbers:** 10 domain modules, 120+ API endpoints, 400+ tests, 22 layer skills.

## A taste of the code

A full CRUD with search, company scoping, validation, soft delete and restore is one constructor:

```php
class BrandController extends ResourceController
{
    public function __construct()
    {
        parent::__construct(
            model: new Brand(),
            search: new BrandSearch(),
            filter: new BrandFilter(),
            formRequestClass: BrandRequest::class,
        );
    }
}
```

Every list endpoint gets the same query language: relations, filters, sorting, computed columns and pagination, all whitelisted per entity:

```http
GET /company/product/product?with[]=brand&with[]=category.ancestors&filter[search]=phone&filter[price.price][]=100&filter[price.price][]=500&sort[]=-id&show[]=stock_quantity&page_size=10
```

## Stack

| | |
|---|---|
| PHP | `^8.3`; extensions `pdo_pgsql`, `redis` (phpredis), `gd`, `zip`, `intl`, `mbstring`, `fileinfo` |
| Framework | Laravel `^13.7` + Larbox core in `app/` |
| Database | PostgreSQL only: connections `main`, `history`, `telescope`; `main` needs the `pg_trgm` extension |
| Cache | Redis, required (cache tags, locks) |
| Auth | Laravel Sanctum (Bearer tokens) |

## Quick start

##### Do not use `composer setup`.

1. Clone the repository and run `composer install`.
2. Create `.env` from [.env.example](.env.example), set the required parameters and run `php artisan key:generate`.
3. Create 3 databases: `main`, `history`, `telescope`. In `main` run `CREATE EXTENSION IF NOT EXISTS pg_trgm;`.
4. Run `php artisan larbox:migrate` (tables, seed data, foreign keys).
5. Run `php artisan larbox:test` to see everything green.

Locally `STORE_*`, `STORAGE_*` and `TELEGRAM_BOT_URL` point to the emulators at `${APP_URL}/emulator/*`, so no external accounts are needed. Seeded users have the password `User_1234`: `admin@local.host` (superadmin), `director_1@local.host` (company director), `employee_1@local.host` (employee).

Do not change `APP_NAME` or `APP_KEY` on a live server: deploy script tracking depends on the first, field encryption and queued job signing on the second.

## Commands

| Command | Purpose |
|---|---|
| `php artisan larbox:migrate` | Use instead of `migrate:fresh`: module migrations → seeders → foreign keys. **Wipes the database** |
| `php artisan larbox:test` | Use instead of `php artisan test`: `optimize:clear` + `larbox:migrate` + tests. **Wipes the database** |
| `php artisan larbox:export_postman_collection` | Runs the tests and builds a ready Postman collection from their requests |
| `php artisan larbox:collect_translations` | Collects `__('...')` strings into `lang/*.json` and field names into `lang/*/fields.php` without overwriting existing entries |
| `php artisan larbox:create_file_for_deploy` | Creates a one-time script in `app/Console/Commands/Deploy/` for a schema change or a data fix |
| `php artisan larbox:deploy` | Pending deploy scripts → cache flush → `optimize` → `queue:restart` → Telegram notice. Run it from your CI/CD on every release |
| `vendor/bin/infection` | Mutation testing of `modules/` |

- `migrate*`, `db:seed`, `db:wipe`, `larbox:migrate` and `larbox:test` are blocked outside `local`. Production schema and data change only through deploy scripts.
- Source strings are in Russian, e.g. `__('Запись не найдена')` ("Record not found"). Business exception messages are not collected automatically, add them to `lang/*.json` by hand.

## Architecture

| Namespace | Directory | Contents |
|---|---|---|
| `App\` | `app/` | Larbox core: base classes, generic CRUD, search engine, casts, helpers |
| `Modules\<Module>\` | `modules/` | Domain: Audit, Company, History, Integration, Product, Seo, Stock, System, Trade, User |
| `Http\<Area>\<Module>\` | `http/` | HTTP layer by area: routes, controllers, requests, filters, tests |
| `Integrations\<Name>\` | `integrations/` | External service clients: a sample Store API and a real Telegram client |

| API prefix | Audience |
|---|---|
| `admin/` | Administrators; History, System, User and company credentials are superadmin only |
| `company/` | Company directors and employees |
| `common/` | Login, profile, notifications, system data |
| `emulator/` | Fake Storage, Store and Telegram APIs (not in production) |

- A new HTTP module registers itself: create `http/<Area>/<Module>/routes.php`.
- The full route name is the permission (`company.trade.purchase.add-products`), so every route is named.

## Learn more

- [CLAUDE.md](CLAUDE.md) — project reference and coding rules.
- [`.claude/skills/<name>/SKILL.md`](.claude/skills) — the standard for each layer: models, requests, controllers, tests and more.

If Larbox saves you a few weeks, give it a ⭐ — it helps other developers find it.
