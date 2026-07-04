# Sift

A calmer way to get things done — a task manager with categories, built with Laravel and a custom Tailwind design system.

![PHP](https://img.shields.io/badge/PHP-8.1%2B-777BB4?logo=php&logoColor=white)
![Laravel](https://img.shields.io/badge/Laravel-10-FF2D20?logo=laravel&logoColor=white)
![Tailwind](https://img.shields.io/badge/Tailwind_CSS-3-38BDF8?logo=tailwindcss&logoColor=white)
![License](https://img.shields.io/badge/license-MIT-informational)

**[Live demo →](#)** &nbsp;•&nbsp; **[Setup instructions →](SETUP.md)**

<!-- Add a screenshot or two once you've deployed it — a dashboard shot and a tasks-list shot work well side by side. -->
<!-- ![Sift dashboard](docs/screenshot-dashboard.png) -->

---

## Why I built this

Most to-do app tutorials stop at "CRUD with auth." I wanted to practice the parts that actually show up in real products: ownership-scoped data access, filtering, a dashboard that summarizes state instead of just listing rows, and a UI that doesn't look like a Bootstrap default. Sift is intentionally small in scope so the code stays readable end to end.

## Features

- **Accounts** — register, log in, log out (session-based auth, no external package)
- **Categories** — create color-tagged categories to group related tasks
- **Tasks** — title, description, due date, priority, and category; one-click completion toggle
- **Dashboard** — due today, overdue, and upcoming tasks at a glance, plus quick counts
- **Filtering** — narrow the task list by category or status
- **Data ownership** — every query and mutation is scoped to the authenticated user; one user can never see or edit another's data
- **Designed, not templated** — a custom palette (moss green / warm clay / paper), a Fraunces + Inter + JetBrains Mono type pairing, and a signature checkbox whose checkmark draws itself in on completion

## Tech stack

| Layer       | Choice                                    |
|-------------|--------------------------------------------|
| Backend     | Laravel 10 (PHP 8.1+)                     |
| Frontend    | Blade templates, Tailwind CSS 3, Vite     |
| Auth        | Laravel's session guard (`Auth` facade)   |
| Database    | SQLite by default (swap in MySQL/Postgres via `.env`) |

## Architecture notes

- **Models**: `User` hasMany `Task` and `Category`; `Task` belongsTo `Category` and `User`.
- **Controllers**: thin resource controllers (`TaskController`, `CategoryController`) plus a small `AuthController` and `DashboardController`. Ownership is enforced with a private `authorizeOwner()` check on every mutating action.
- **Routes**: standard `Route::resource` for tasks and categories, grouped behind `auth`/`guest` middleware.
- **Views**: a single `layouts.app` shell (authenticated pages) and `layouts.guest` shell (login/register), with partials (`_form.blade.php`) shared between create/edit views to avoid duplication.

```
app/
  Http/Controllers/       Auth, Dashboard, Category, Task controllers
  Models/                 User, Category, Task
database/
  migrations/             categories, tasks
  seeders/                DemoSeeder (sample login + data)
resources/
  views/                  layouts, auth, dashboard, tasks, categories
  css/app.css             Tailwind + design tokens
routes/web.php
```

## Getting started

Full step-by-step setup (including the database and demo login) is in **[SETUP.md](SETUP.md)**. Short version:

```bash
composer install
npm install
cp .env.example .env && php artisan key:generate
touch database/database.sqlite
php artisan migrate --seed --seeder=Database\Seeders\DemoSeeder
npm run build
php artisan serve
```

Then visit `http://127.0.0.1:8000` and sign in with `demo@sift.test` / `password`, or register your own account.

## Possible extensions

- Recurring tasks
- Calendar view of upcoming due dates
- Task search
- Swap session auth for Laravel Sanctum and expose a small JSON API
- Deploy behind Laravel Forge, Railway, or Fly.io for a live demo link

## License

MIT — free to use as a starting point for your own projects.
