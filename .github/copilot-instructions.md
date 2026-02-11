# GitHub Copilot / AI Agent instructions for this repo

Purpose: Give an AI coding agent just enough, concrete, and actionable context to be productive immediately in this Laravel codebase.

Quick facts
- Framework: Laravel 9 (PHP 8.0+). See `composer.json`.
- Frontend: Blade + Bootstrap (server-rendered) with some client JS that uses `fetch` and jQuery modals. See `resources/views/ADMIN/*.blade.php`.
- Tests: Pest + PHPUnit. Run with `./vendor/bin/pest` or `php artisan test`.

Architecture & conventions (important)
- Database tables use a `t_` prefix and Models often use a `T` prefix (e.g., `TPeserta` -> table `t_peserta`). Primary keys are sometimes nonstandard (e.g., `idanggota`, `id_iuran`) and many models set `public $timestamps = false`.
  - Example: `app/Models/TPeserta.php` (custom primary key `idanggota`, date casts).
- Routes are in `routes/web.php` and grouped by role middleware (e.g., `role:Administrator`, `Operator`). Route names follow `admin.*` conventions.
- Controllers that contain domain logic live under `App\Http\Controllers\Admin`.
  - Example: `IuranController::hitungSimulasi` implements pension business rules (outputs JSON with `tipe` values like `meninggal`, `disabilitas`, `normal`, `cepat`, `tunda`). Frontend expects specific fields (e.g., `mp`, `manfaat`, `100%`, `80%`, `20%`).
- File imports & reports use packages: `maatwebsite/excel` for Excel, and `barryvdh/laravel-dompdf` for PDF generation. See `composer.json`.

Developer workflows / commands
- Setup (fresh):
  1. composer install
  2. copy `.env.example` to `.env`, adjust DB config
  3. php artisan key:generate
  4. php artisan migrate (and optionally `php artisan db:seed` if seeds are provided)
  5. npm install && npm run dev (or `npm run build` for production)
  6. php artisan serve (or use Laragon/httpd setup on Windows)
- Tests: `./vendor/bin/pest` or `php artisan test` (CI not present in repo).

Patterns & gotchas (explicit, concrete)
- Frontend <-> backend JSON contracts: many Blade views (e.g., `simulasipesertaaktif.blade.php`) call named routes with JSON bodies:
  - Request fields to `admin.simulasipesertaaktif.hitung`: `idanggota`, `tmtpensiun`, `dodt`, `batasmanfaatbulanan`, `suratketerangan`, `_token`.
  - Response `tipe` values: `meninggal`, `disabilitas`, `refund`, `normal`, `cepat`, `tunda`. Frontend uses these to render cards and PDF links.
- Domain helpers live in controllers (not separate services) — logic like FNS interpolation, rounding to 500, and age/mk calculations are in `IuranController`. Prefer modifying/adding unit tests adjacent to any change here.
- Blade JS uses `fetch` with `Content-Type: application/json` and includes `X-CSRF-TOKEN` header. Maintain this pattern when adding AJAX endpoints.
- PHP models often set `protected $casts` for date columns. Use Eloquent date casting to ensure consistent date handling in controllers and views.

Files to inspect first for tasks
- `routes/web.php` — where feature routes and named routes live
- `app/Http/Controllers/Admin/IuranController.php` — simulation & import logic
- `resources/views/ADMIN/simulasipesertaaktif.blade.php` — example of frontend <-> backend contract and rendering expectations
- `app/Models/TPeserta.php`, `TFaktorNilai.php`, `TIuranPeserta.php` — model patterns and atypical primary keys
- `composer.json`, `package.json` — install & build steps

How to change behavior safely
- Add unit tests (Pest) that cover controller computation logic (e.g., `hitungSimulasi` branches) before changing formulas.
- Keep JSON response shapes stable: many views rely on specific keys (`mp`, `manfaat`, `100%`, etc.). If shapes must change, update both controller and consuming Blade/JS and add tests.

If you need more context
- Ask for the specific feature or area (routes, controller, model, view) you want to modify. Point to a specific controller method or view and request example inputs or desired outputs and I will: 1) locate all related code, 2) propose minimal edits, and 3) add tests.

---
Would you like me to add an initial test that asserts the main `hitungSimulasi` branches (meninggal, disabilitas, normal, cepat, tunda) so future changes are safe? Please tell me preferred behaviours/formulas if any should be adjusted.
