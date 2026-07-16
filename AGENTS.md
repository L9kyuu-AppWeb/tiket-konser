# Tiket Konser — Agent Guide

Laravel 13 skeleton. No custom code yet. Fresh project.

## Commands

| Action | Command |
|--------|---------|
| Dev servers | `composer run dev` — runs `php artisan serve`, `queue:listen`, `pail`, `vite` concurrently |
| Tests | `composer run test` — runs `config:clear` then `php artisan test` |
| Unit tests | `php artisan test --testsuite=Unit` |
| Feature tests | `php artisan test --testsuite=Feature` |
| Single test | `php artisan test tests/Path/To/Test.php` |
| Build assets | `npm run build` |
| Lint | `./vendor/bin/pint` (Laravel Pint) |

## Architecture

- **PHP 8.3+**, Laravel 13
- **SQLite** for dev (`DB_CONNECTION=sqlite`). SQLite file at `database/database.sqlite`
- **Testing**: SQLite `:memory:`, no external DB needed
- Session, cache, queue all default to `database` driver (SQLite)
- Tailwind CSS 4, Vite, `@tailwindcss/vite` plugin
- No custom controllers, models, or migrations beyond defaults
- Entrypoints: `routes/web.php` (single `/` route), `routes/console.php`

## Conventions

- PSR-4: `App\` → `app/`, `Database\Factories\` → `database/factories/`, `Database\Seeders\` → `database/seeders/`
- PHP attributes for Eloquent casts (`#[Fillable]`, `#[Hidden]`)
- `abstract class Controller` base at `app/Http/Controllers/Controller.php`
- No IDE helpers or codegen config present

## Setup (fresh clone)

```
composer run setup
```
Runs `composer install`, copies `.env`, generates key, runs migrations, builds assets.
