# Estidama Training Center (استدامة للتدريب والتطوير)

Training-center management system. Arabic only, RTL. Laravel (MVC, Blade) + MySQL 8. **No Filament, no Vite/npm needed** (plain CSS/JS in `public/`).

## Stack & conventions
- Controllers / FormRequests / Policies / Blade views per module; routes in `routes/web.php`, resource-style named routes (`courses.index`, ...).
- Auth: login by `username` (column `password`), roles & permissions via spatie/laravel-permission. Permission codes are UPPER_SNAKE (`CHANGE_HALL`, `APPROVE_NOMINATION`). `super_admin` bypasses via `Gate::before`.
  Protect routes with `->middleware('can:CODE')` and views with `@can('CODE')`.
- DB: schema comes from `training_center_erd.dbml` through `tools/dbml_to_laravel.py` (migrations, Enums in `app/Enums`, Models with relations). Do not hand-edit generated migrations: add new migrations instead.
  FKs live in `2026_01_01_009999_add_foreign_keys.php`. Enum columns are cast to PHP Enums.
- MySQL has no exclusion constraints: hall double-booking (`session_days`) must be validated in a Service.
- Seeders are idempotent; `DemoUsersSeeder` creates demo staff users in `local` only. Factories: add one per module with its tests.
- UI text is Arabic; code, routes, class names are English.

## Design system (tokens in `public/css/app.css`, derived from the logo)
- Primary blue `--brand #1d5a9c` / `--brand-deep #14406f`; accent orange `--accent #e8802f`, gold `--accent-gold #e8a030` (accent = borders, focus ring, active marker; never as text color on white).
- Light first, calm and official: radius 6/10/14px, soft blue shadows, no gradients/glass/neon, zebra tables with blue header.
- Fonts: Tajawal (headings), IBM Plex Sans Arabic (body), Inter (numbers/latin). Icons: Font Awesome 6.5.2.
- Use logical CSS properties (`margin-inline-start`, ...). Logo: `public/images/logo.png` (PNG only for now; replace with SVG when available, do not recolor).
- Accessibility: visible focus, font resize buttons in the topbar, reduced-motion support.

## UI building blocks
Layouts: `layouts.app` (sidebar + topbar + flash alerts), `layouts.guest`.
Components: `x-page-header`, `x-card` (slot `actions`), `x-stat`, `x-badge`, `x-alert`, `x-empty`, `x-table`,
`x-form.input|select|textarea|checkbox` (handle `old()`, errors, required mark).
Sidebar is driven by `config/menu.php`: an item appears when the user has ANY listed permission and renders as "قريبًا" until its named route exists, so a new module only needs to register its routes.
Delete buttons: `<form method="POST" data-confirm="...">` (confirmed in `public/js/app.js`).

## Module pattern (repeat per module)
Routes -> `XController` (index/create/store/show/edit/update/destroy) -> `StoreXRequest`/`UpdateXRequest` -> `XPolicy` if row-level rules -> views `resources/views/x/{index,create,edit,show}.blade.php` -> factory + feature test.
Finish one module completely before the next. Return only changed files.

===

<laravel-boost-guidelines>
=== foundation rules ===

# Laravel Boost Guidelines

## Foundational Context

This application is a Laravel application running on PHP 8.4. Always use the APIs that match the installed major version of each package — do not assume a version.

Before relying on a package's API, confirm its installed version:
- PHP packages: run `composer show --direct` to list direct dependencies with versions, or `composer show <vendor/package>` for a single package.
- JS packages: check `package.json` for the installed versions.

## Skills Activation

This project has domain-specific skills available in `**/skills/**`. You MUST activate the relevant skill whenever you work in that domain — don't wait until you're stuck.

## Conventions

- You must follow all existing code conventions used in this application. When creating or editing a file, check sibling files for the correct structure, approach, and naming.
- Use descriptive names for variables and methods. For example, `isRegisteredForDiscounts`, not `discount()`.
- Check for existing components to reuse before writing a new one.

## Verification Scripts

- Do not create verification scripts or tinker when tests cover that functionality and prove they work. Unit and feature tests are more important.

## Application Structure & Architecture

- Stick to existing directory structure; don't create new base folders without approval.
- Do not change the application's dependencies without approval.

## Frontend Bundling

- If a frontend change doesn't show in the UI or you get a "Unable to locate file in Vite manifest" error, run `npm run build` or ask the user to run `npm run dev` or `composer run dev`.

## Documentation Files

- You must only create documentation files if explicitly requested by the user.

=== boost rules ===

# Laravel Boost

## Project Rules

- This project contains committed, area-grouped rules in `.ai/rules` when that directory exists, including path-scoped framework guidelines under `.ai/rules/boost`. Before you enter plan mode or create/edit any file, you MUST first: open @.ai/rules/index.md (it maps file globs to rule files), read every rule file whose globs cover the path(s) in scope, and run `grep -rin 'keyword' .ai/rules` to catch what a path match alone misses. Do not write code until you have read and are following every matching rule. If `.ai/rules` does not exist, continue without it.

## Artisan

- Run Artisan commands directly via the command line (e.g., `php artisan route:list`). Use `php artisan list` to discover available commands and `php artisan [command] --help` to check parameters.
- Inspect routes with `php artisan route:list`. Filter with: `--method=GET`, `--name=users`, `--path=api`, `--except-vendor`, `--only-vendor`.
- Read configuration values using dot notation: `php artisan config:show app.name`, `php artisan config:show database.default`. Or read config files directly from the `config/` directory.

## Tinker

- Execute PHP in app context for debugging and testing code. Do not create models without user approval, prefer tests with factories instead. Prefer existing Artisan commands over custom tinker code.
- Always use single quotes to prevent shell expansion: `php artisan tinker --execute 'Your::code();'`
  - Double quotes for PHP strings inside: `php artisan tinker --execute 'User::where("active", true)->count();'`

=== php rules ===

# PHP

- Always use curly braces for control structures, even for single-line bodies.
- Use PHP 8 constructor property promotion: `public function __construct(public GitHub $github) { }`. Do not leave empty zero-parameter `__construct()` methods unless the constructor is private.
- Use explicit return type declarations and type hints for all method parameters: `function isAccessible(User $user, ?string $path = null): bool`
- Use TitleCase for Enum keys: `FavoritePerson`, `BestLake`, `Monthly`.
- Prefer PHPDoc blocks over inline comments. Only add inline comments for exceptionally complex logic.
- Use array shape type definitions in PHPDoc blocks.

=== deployments rules ===

# Deployment

- Laravel can be deployed using [Laravel Cloud](https://cloud.laravel.com/), which is the fastest way to deploy and scale production Laravel applications.
- Activate the `deploying-to-cloud` skill whenever deploying to Laravel Cloud, configuring Cloud environments or resources, using the Cloud CLI, or troubleshooting Cloud deployments.

=== tests rules ===

# Test Enforcement

- Add or update tests for behavior and logic changes when a test provides meaningful regression coverage.
- Pure copy, styling, and layout-only changes do not require new or updated tests.
- When test coverage applies, run the affected tests and ensure they pass.
- Test the changed behavior and its important failure modes, but do not add tests beyond them.
- Read the `testing-best-practices` skill before writing tests.

=== laravel/core rules ===

# Do Things the Laravel Way

- Use `php artisan make:` commands to create new files (i.e. migrations, controllers, models, etc.). You can list available Artisan commands using `php artisan list` and check their parameters with `php artisan [command] --help`.
- If you're creating a generic PHP class, use `php artisan make:class`.
- Pass `--no-interaction` to all Artisan commands to ensure they work without user input. You should also pass the correct `--options` to ensure correct behavior.

### Model Creation

- When creating new models, create useful factories and seeders for them too. Ask the user if they need any other things, using `php artisan make:model --help` to check the available options.

## APIs & Eloquent Resources

- For APIs, default to using Eloquent API Resources and API versioning unless existing API routes do not, then you should follow existing application convention.

## URL Generation

- When generating links to other pages, prefer named routes and the `route()` function.

## Testing

- When creating models for tests, use the factories for the models. Check if the factory has custom states that can be used before manually setting up the model.
- Faker: Use methods such as `$this->faker->word()` or `fake()->randomDigit()`. Follow existing conventions whether to use `$this->faker` or `fake()`.
- When creating tests, make use of `php artisan make:test [options] {name}` to create a feature test, and pass `--unit` to create a unit test. Most tests should be feature tests.

=== pint/core rules ===

# Laravel Pint Code Formatter

- If you have modified any PHP files, you must run `vendor/bin/pint --dirty --format agent` before finalizing changes to ensure your code matches the project's expected style.
- Do not run `vendor/bin/pint --test --format agent`, simply run `vendor/bin/pint --format agent` to fix any formatting issues.

=== phpunit/core rules ===

# PHPUnit

- This project uses PHPUnit. Create tests with `php artisan make:test --phpunit {name}`.
- Do not include the test suite directory in `{name}`. Use `SomeFeatureTest`, not `Feature/SomeFeatureTest`.
- Read the `testing-best-practices` skill for guidance on coverage, naming, structure, dependency isolation, and review.

## Running Tests

- Run the narrowest set of tests that covers the change. Pass a file path or `--filter=testName` to `php artisan test --compact`.
- Rerun a test after each change to it.
- Run `vendor/bin/phpunit` to call the test runner directly. It accepts the same file path and `--filter=testName` arguments.

</laravel-boost-guidelines>
