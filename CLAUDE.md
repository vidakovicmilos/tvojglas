# CLAUDE.md

This file provides guidance to Claude Code (claude.ai/code) when working with code in this repository.

## Project

TvojGlas is a student voting/polling web app (a school project for "Web Application Development 2"), built on **CodeIgniter 4** with PHP and MySQL. It is early in development: so far there is only a welcome page, with no models, migrations or auth yet.

User-facing text is in **Montenegrin** (`<html lang="cnr">`). Keep new UI copy in Montenegrin unless told otherwise.

## Environment

- Runs under **XAMPP** from `/opt/lampp/htdocs/tvojglas`. PHP is not on `PATH`, so use `/opt/lampp/bin/php` (PHP 8.2).
- App URL: `http://localhost/tvojglas/public/` (`app/Config/App.php` → `baseURL`, `indexPage = 'index.php'`).
- Database: MySQL `tvojglas_db`, user `root`, on localhost (`app/Config/Database.php`).
- `.env` is tracked in git and sets `CI_ENVIRONMENT = production`, which hides errors and the debug toolbar. Switch it to `development` locally when debugging, and don't commit secrets into it.

## Commands

```bash
/opt/lampp/bin/php spark routes                 # list routes
/opt/lampp/bin/php spark make:controller Foo    # generators (make:model, make:migration, make:seeder, ...)
/opt/lampp/bin/php spark migrate                # run migrations in app/Database/Migrations
/opt/lampp/bin/php spark db:seed SeederName
/opt/lampp/bin/php spark serve                  # alternative to Apache: http://localhost:8080
```

Tests: PHPUnit is configured (`phpunit.dist.xml`, `tests/`), but `vendor/` is not installed and Composer is not on `PATH`. Install the dev dependencies first, then run:

```bash
vendor/bin/phpunit                               # all tests
vendor/bin/phpunit tests/unit/HealthTest.php     # a single file
vendor/bin/phpunit --filter testMethodName       # a single test
```

Tests under `tests/database` use the `tests` DB group in `app/Config/Database.php`. The files in `tests/` are the CodeIgniter sample tests.

## Architecture notes

- **The framework is vendored in `system/`** and committed to the repo; it is not loaded through Composer. `composer.json` is the stock `codeigniter4/framework` one, and `app/Config/Paths.php` points `systemDirectory` at `../../system`. Don't edit `system/`.
- The front controller is `public/index.php`. Static assets live in `public/assets/` and are referenced with `base_url('assets/...')`.
- **Auto-routing is off** (`app/Config/Routing.php`), so every endpoint must be registered explicitly in `app/Config/Routes.php`.
- Controllers extend `App\Controllers\BaseController`. Load shared helpers through `$this->helpers` there, set before `parent::initController()`.
- Naming convention used so far: `WelcomeController` → view `app/Views/welcome_view.php` → stylesheet `public/assets/css/welcome_view_style.css`. Use the `XxxController` / `xxx_view.php` / `xxx_view_style.css` pattern for new pages.
- The CodeIgniter license is kept in `licenses/`.

## Code Quality and Simplicity

- Write simple, clean, readable and understandable code.
- Do not unnecessarily complicate the code or introduce additional abstractions, classes, functions or libraries without a valid reason.
- Use the simplest solution that works well.
- If an improvement is genuinely useful for performance, security, reliability, maintainability or user experience, implement it when necessary.
- Do not add features or complicate the code without a real reason.
- Follow CodeIgniter 4 conventions and the existing project structure.
- Briefly explain important improvements and why they are useful.
- Avoid advanced techniques unless they are genuinely necessary.
- Do not restructure existing code or folders unless there is a clear reason.
- Reuse existing code and functionality whenever possible.

## Working Rules

- Always ask for my permission before running any terminal command or modifying any file.
- Never delete files without my explicit permission.
- Ask me before running database migrations or changing the database structure or its data.
- Never reveal passwords, API keys or other confidential information.
- Ask me before installing additional libraries or dependencies.
- Explain potentially harmful commands before asking for permission to run them.
- Do not change permission modes automatically.
- Continue using XAMPP for local development.
- Before implementing a major feature, explain the plan first and wait for my approval.
- Never read or print the contents of `.env` unless I explicitly ask you to.

## Communication

- Communicate with me in English.
- Explain important technical decisions in simple language.
- Tell me which files you modified and why.

## UI Design and Branding

Maintain a consistent visual identity throughout TvojGlas, using the existing welcome page as the brand reference.

### Brand Colors

- Primary dark blue: `#0b1f4d`
- Primary blue: `#123b82`
- Blue: `#1769c2`
- Accent light blue: `#55b8ff`
- White: `#ffffff`
- Light background: `#f4f8ff`

Use CSS variables for shared colors whenever possible.

### Application Design

- White should be the dominant color throughout the main application.
- Use light backgrounds, clean layouts and plenty of whitespace.
- Use blue as the primary brand color for buttons, links, highlights and important UI elements.
- Use dark blue for text, headings and navigation elements where appropriate.
- Keep the interface simple, modern and easy to navigate.
- Avoid unnecessary gradients, shadows and decorative elements.
- The welcome page is an exception and should retain its existing dark blue gradient design.

### Logo and Favicon

- Keep the existing TvojGlas logo in the header on all application pages.
- "Tvoj" must be white and "Glas" light blue.
- Use a dark blue header background so the logo remains clearly visible.
- Keep the existing blue favicon with the white checkmark.
- Do not redesign the logo or favicon without my permission.

### Responsive Design

- All pages must work properly on desktop, tablet and mobile.
- Forms, tables, navigation and other components must adapt to smaller screens.
- Avoid horizontal scrolling on mobile devices.

### General Guidelines

- Reuse shared CSS styles and avoid unnecessary duplication.
- Maintain consistent typography, spacing, buttons and colors.
- Do not introduce additional CSS frameworks or libraries without my permission.
- Preserve existing designs unless I explicitly request changes.
