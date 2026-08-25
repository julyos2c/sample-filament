# Filament Admin Panel — Actual Audit Results & Implementation Plan

**Project:** `sample` — Laravel 11 API (Teachers & Students)
**Path:** `c:\Users\z0Lo\Desktop\New folder (4)\sample`
**Audit date:** 2026-08-25
**Method:** Read-only inspection of actual source files + live MySQL database
**Status:** ✅ AUDIT COMPLETE — no changes made, awaiting approval

> **No files modified. No packages installed. No migrations run. No data altered.**
> Read-only commands used: `php artisan --version`, `php -v`, `composer --version`, `node -v`, `npm -v`, `php artisan migrate:status`, `php artisan route:list`, `php artisan tinker --execute` (COUNT / `Schema::getColumnListing` / `SHOW TABLES`), `git status`, `grep`, `ls`, `find`, `sed`.

**Progress statuses:** `Not Started` · `In Progress` · `Completed` · `Needs Verification`

---

# 1. ACTUAL PROJECT AUDIT RESULTS

## 1.1 Environment — actual values returned by command

| Area | Actual Finding | Evidence / File Location | Status | Recommended Action |
|---|---|---|---|---|
| Laravel version | **11.41.3** | `php artisan --version` | ✅ `Completed` | None — compatible with Filament v3 and v4 |
| PHP version | **8.2.12** (ZTS, VC++2019 x64) | `php -v` | ✅ `Completed` | None — clears v3 (`^8.1`) and v4 (`^8.2`) floors |
| PHP binary / stack | `C:\xampp\php\php.exe` → **XAMPP** | `composer --version` line 2 | ✅ `Completed` | Start MySQL via XAMPP Control Panel |
| Composer version | **2.10.2** (2026-07-01) | `composer --version` | ✅ `Completed` | None — supports `-W` |
| Node / npm | **v22.17.0** / **10.9.2** | `node -v`, `npm -v` | ✅ `Completed` | None — Filament v3 ships precompiled assets |
| Prod packages | **Only 3:** `laravel/framework ^11.31`, `laravel/sanctum ^4.0`, `laravel/tinker ^2.9` | `composer.json` lines 8–13 | ✅ `Completed` | None — no conflicts expected |
| Dev packages | `fakerphp/faker ^1.23`, `laravel/pail ^1.1`, `laravel/pint ^1.13`, `laravel/sail ^1.26`, `mockery/mockery ^1.6`, `nunomaduro/collision ^8.1`, `phpunit/phpunit ^11.0.1` | `composer.json` lines 14–22 | ✅ `Completed` | None |
| UI / admin packages | **NONE** — no Breeze, Jetstream, Fortify, Livewire, Inertia, Vue, React | `vendor/` listing; `composer.json` | ✅ `Completed` | Zero frontend to protect |
| Permission packages | **NONE** — no Spatie, no Shield | `composer.json`; `vendor/` listing | ✅ `Completed` | Use simple `role` column (§4.4) |
| Filament installed? | ❌ **NO** | `ls vendor/filament` → *No such file or directory* | ✅ `Completed` | Install per §7 |
| Git state | Branch `main`, 1 commit `377b488 first commit`, **20 uncommitted entries** | `git branch --show-current`, `git status --porcelain` | ⚠️ `Completed` | **Commit before installing — see §6 Phase 1** |

**Uncommitted work (all of your actual code is untracked or modified):**
`Modified (6):` `app/Models/User.php`, `bootstrap/app.php`, `composer.json`, `composer.lock`, `0001_01_01_000000_create_users_table.php`, `DatabaseSeeder.php`
`Untracked (12+):` `AuthController.php`, `StudentController.php`, `TeacherController.php`, `app/Http/Middleware/`, `Student.php`, `Teacher.php`, `config/sanctum.php`, `StudentFactory.php`, `TeacherFactory.php`, 3 migrations, `routes/api.php`

## 1.2 Database — live, connected, verified

> The first audit pass hit `SQLSTATE[HY000] [2002]` (MySQL down). XAMPP was started and **all values below are read from the live database**, re-verified three times during this audit.

| Area | Actual Finding | Evidence / File Location | Status | Recommended Action |
|---|---|---|---|---|
| Connection | `mysql` @ `127.0.0.1:3306`, user `root` | `.env` `DB_CONNECTION` / `DB_HOST` | ✅ `Completed` | None |
| Database name | **`laravel_postman`** | `.env` `DB_DATABASE` | ✅ `Completed` | None |
| Migration state | **6 of 6 = `Ran`, all Batch [1]** | `php artisan migrate:status` | ✅ `Completed` | Use `php artisan migrate` **only** |
| Tables present | **12:** `cache`, `cache_locks`, `failed_jobs`, `job_batches`, `jobs`, `migrations`, `password_reset_tokens`, `personal_access_tokens`, `sessions`, `students`, `teachers`, `users` | `SHOW TABLES` | ✅ `Completed` | None |
| **LIVE ROW COUNTS** | **users = 14 · teachers = 28 · students = 227 · personal_access_tokens = 2** | `Model::count()` — verified 3× | ✅ `Completed` | ⚠️ **This is your preservation baseline** |
| `users` columns | `id`, `name`, `email`, `email_verified_at`, `password`, `remember_token`, `created_at`, `updated_at` | `Schema::getColumnListing('users')` | ✅ `Completed` | 🔴 **Add `role` — see §4.4** |
| `teachers` columns | `id`, `name`, `department`, `age`, `created_at`, `updated_at` | `Schema::getColumnListing('teachers')` | ✅ `Completed` | None — `--generate` reads this |
| `students` columns | `id`, `teacher_id`, `name`, `course`, `age`, `created_at`, `updated_at` | `Schema::getColumnListing('students')` | ✅ `Completed` | None |
| `role` column | ❌ **DOES NOT EXIST** — confirmed on the live table, not just the migration | `Schema::getColumnListing('users')` | 🔴 `Completed` — confirmed missing | **Hard blocker.** Add in §6 Phase 5 |
| `is_active` / `status` | ❌ **DOES NOT EXIST** | `Schema::getColumnListing('users')` | ⚠️ `Completed` — confirmed missing | Optional |
| `deleted_at` | ❌ **DOES NOT EXIST on any table** | `grep -rn "SoftDeletes" app/ database/` → **NONE** | 🟠 `Completed` — confirmed missing | Consider before enabling bulk delete |
| Live API tokens | **2 rows** in `personal_access_tokens` | `DB::table('personal_access_tokens')->count()` | ✅ `Completed` | Your Postman sessions — unaffected by Filament |
| The 14th user | Seeder creates 13 (3 named + 10 factory); live count is **14** | `DatabaseSeeder.php` lines 36–48 vs live count | ⚠️ **`Needs Verification`** | `User::latest()->first()` — likely Postman-created |

## 1.3 Environment config relevant to Filament

| Area | Actual Finding | Evidence | Status | Recommended Action |
|---|---|---|---|---|
| `APP_ENV` | `local` | `.env` | ✅ `Completed` | ✅ Confirms production is not in scope |
| `APP_DEBUG` | `true` | `.env` | ✅ `Completed` | Fine locally; `false` in prod |
| `APP_URL` | `http://localhost` | `.env` | ⚠️ **`Needs Verification`** | Match actual serve URL if assets misbehave |
| `SESSION_DRIVER` | **`database`** | `.env` | ✅ `Completed` | ✅ **Required by Filament — already correct** |
| `sessions` table | **Exists** | users migration lines 26–33; `SHOW TABLES` | ✅ `Completed` | ✅ **Required by Filament — already present** |
| `BCRYPT_ROUNDS` | `12` | `.env` | ✅ `Completed` | ✅ Filament uses the same hasher |
| `MAIL_MAILER` | `log` | `.env` | ⚠️ `Completed` | Reset emails go to `storage/logs/laravel.log` |
| `FILESYSTEM_DISK` | `local`, **no `public/storage` symlink** | `ls -la public/` → no storage link | ⚠️ `Completed` | Only matters if you add `FileUpload` |
| `CACHE_STORE` / `QUEUE_CONNECTION` | `database` / `database` | `.env` | ✅ `Completed` | None |

**Verdict:** ✅ **Filament-ready with zero `.env` changes.** The `database` session driver + existing `sessions` table is the config that most often blocks a Filament install — yours is already correct.

## 1.4 Actual files found in `app/`

Complete inventory via `find app -type f`:

```
app/Http/Controllers/AuthController.php       ← 76 lines, 4 methods
app/Http/Controllers/Controller.php           ← EMPTY abstract class
app/Http/Controllers/StudentController.php    ← 93 lines, 5 methods
app/Http/Controllers/TeacherController.php    ← 84 lines, 5 methods
app/Http/Middleware/ForceJsonResponse.php     ← 22 lines
app/Models/Student.php                        ← belongsTo(Teacher)
app/Models/Teacher.php                        ← hasMany(Student)
app/Models/User.php                           ← HasApiTokens, HasFactory, Notifiable
app/Providers/AppServiceProvider.php          ← BOTH methods EMPTY
```

**Directories confirmed ABSENT:** `app/Policies/` · `app/Http/Requests/` · `app/Http/Resources/` · `app/Filament/` · `app/Providers/Filament/`

## 1.5 Actual routes registered

Verified by `php artisan route:list`:

| Method | URI | Middleware | Protected? |
|---|---|---|---|
| POST | `api/register` | `api` | 🔴 **PUBLIC** |
| POST | `api/login` | `api` | 🔴 **PUBLIC** |
| POST | `api/logout` | `api`, `Authenticate:sanctum` | ✅ |
| GET | `api/user` | `api`, `Authenticate:sanctum` | ✅ |
| GET/POST | `api/students` | `api`, `Authenticate:sanctum` | ✅ |
| GET/PUT/PATCH/DELETE | `api/students/{student}` | `api`, `Authenticate:sanctum` | ✅ |
| GET/POST | `api/teachers` | `api`, `Authenticate:sanctum` | ✅ |
| GET/PUT/PATCH/DELETE | `api/teachers/{teacher}` | `api`, `Authenticate:sanctum` | ✅ |
| GET | `/` | `web` | returns `welcome.blade.php` |
| GET | `sanctum/csrf-cookie` | `web` | — |
| GET | `up` | — | health check |

> 🔴 **No `throttle:` appears on ANY route.** `bootstrap/app.php` lines 14–18 register only `ForceJsonResponse` and never call `->throttleApi()`. Laravel 11 does **not** add `throttle:api` by default (changed from Laravel 10).

## 1.6 Actual authentication status

| Area | Actual Finding | Evidence / File Location | Status | Recommended Action |
|---|---|---|---|---|
| User Model | ✅ `App\Models\User extends Authenticatable`, uses `HasApiTokens, HasFactory, Notifiable` | `app/Models/User.php` lines 11–14 | ✅ Working | Add `FilamentUser` contract only |
| `users` table | ✅ Exists — 14 live rows | migration `0001_01_01_000000_create_users_table.php` lines 16–23 | ✅ Working | Reuse as-is |
| Login | ✅ Issues Sanctum token | `AuthController::login()` lines 37–59 | ✅ Working | Keep — Filament adds a separate web login |
| Logout | ✅ Revokes **current token only** | `AuthController::logout()` lines 62–69 | ⚠️ Partial | Optional "revoke all devices" |
| Password hashing | ✅ `Hash::make()` + `'password' => 'hashed'` cast | `AuthController.php` line 24; `User.php` line 46 | ✅ Working | ✅ Filament uses same `Hash::check` |
| Password reset | ⚠️ **Table exists, ZERO code** | `password_reset_tokens` in `SHOW TABLES`; grep for `Password::` / `sendResetLink` → **no matches** | ⚠️ Partial | Optional `->passwordReset()` |
| Email verification | ⚠️ **Column + cast exist, feature OFF** — `MustVerifyEmail` is commented out | `User.php` line 5; cast line 45 | ⚠️ Partial | Skip — mail only logs |
| Auth middleware | ✅ `auth:sanctum` on protected group | `routes/api.php` line 13; `route:list` | ✅ Working | Keep |
| Configured guards | **Only `web`** (session). `sanctum` guard injected at runtime by `SanctumServiceProvider` | `config/auth.php` lines 38–40; default guard line 17 | ✅ Working | Normal — no change |
| **Roles** | ❌ **NONE** — no column, no table, no package | `Schema::getColumnListing('users')`; `composer.json` | 🔴 Missing | **Add `role` — hard blocker** |
| **Permissions** | ❌ **NONE** — `app/Policies/` absent; `AppServiceProvider::boot()` empty | `ls app/Policies` → *No such file*; `AppServiceProvider.php` lines 19–22 | 🔴 Missing | Create policies (§6 Phase 6) |
| **Account status** | ❌ **NONE** | `Schema::getColumnListing('users')` | ⚠️ Missing | Optional |
| **Admin / staff users** | ⚠️ **NAME ONLY.** Seeder creates `admin@example.com` + `registrar@example.com` with **no elevated privileges** — identical in capability to the 10 anonymous factory users | `DatabaseSeeder.php` lines 36–48 | 🔴 Partial | Promote one via `role` |
| Existing authorization methods | ❌ **NONE.** Base `Controller` is an **empty abstract class with no `AuthorizesRequests` trait** — `$this->authorize()` is unavailable in every controller | `app/Http/Controllers/Controller.php` — entire file is `abstract class Controller { }` | 🔴 Missing | Add trait (§6 Phase 6) |

## 1.7 Actual relationships

| Relationship | Actual Finding | Evidence | Status |
|---|---|---|---|
| `Teacher hasMany Student` | ✅ Correct | `Teacher.php` lines 18–21 | ✅ Working |
| `Student belongsTo Teacher` | ✅ Correct | `Student.php` lines 19–22 | ✅ Working |
| DB foreign key | ✅ `foreignId('teacher_id')->constrained()` | students migration lines 15–17 | ✅ Working |
| **Cascade behaviour** | 🟠 `->onDelete('cascade')` | students migration line 17 | 🟠 **Dangerous — see §5** |
| `User` → anything | ❌ **User is an orphan model — no relationships defined** | `User.php` — no relation methods | ⚠️ Acceptable if users are pure admins |
| `created_by` / audit columns | ❌ Absent on all tables | `Schema::getColumnListing()` | ⚠️ Missing |

## 1.8 Actual validation found

| Controller | Actual Rules | Evidence | Issue |
|---|---|---|---|
| `TeacherController::store` | `name` required\|string\|max:255 · `department` required\|string\|max:255 · `age` required\|integer\|min:1 | lines 17–21 | Inline, not FormRequest |
| `TeacherController::update` | **Identical — all `required`** | lines 54–58 | 🟡 Breaks PATCH |
| `StudentController::store` | `teacher_id` required\|exists:teachers,id · `name` · `course` · `age` | lines 21–26 | Inline, not FormRequest |
| `StudentController::update` | **Identical — all `required`** | lines 61–66 | 🟡 Breaks PATCH |
| `AuthController::register` | `name` · `email` required\|email\|unique:users · `password` required\|min:8\|confirmed | lines 15–19 | No complexity rule |
| `AuthController::login` | `email` · `password` required | lines 39–42 | No throttle |

**No FormRequest classes exist** — `app/Http/Requests/` confirmed absent.

## 1.9 Actual tests found

```
tests/Feature/ExampleTest.php   ← asserts GET / returns 200; RefreshDatabase COMMENTED OUT (line 5)
tests/Unit/ExampleTest.php      ← framework stub
```
**Zero domain tests.** No Teacher, Student, or Auth coverage.

---

# 2. EXISTING WORKING FEATURES

*Confirmed working from code inspection and consistent with your Postman testing.*

| Model/Module | Actual Files Found | Working Features | Missing Features | Filament Resource Needed | Priority |
|---|---|---|---|---|---|
| **Teacher** | `app/Models/Teacher.php`<br>`app/Http/Controllers/TeacherController.php`<br>`database/migrations/2026_07_28_013638_create_teachers_table.php`<br>`database/factories/TeacherFactory.php`<br>`routes/api.php:19` | Full CRUD (index/store/show/update/destroy) · inline validation on `name`,`department`,`age` · 404 handling · `hasMany(Student)` · `$fillable` set · factory with 3 states (`department()`, `veteran()`, `newHire()`) · **28 live rows** | Authorization (**none**) · FormRequest · Policy · pagination · search · filter · sort · soft delete · API Resource · unique rule · `students_count` · tests | ✅ **YES — FIRST** | 🔴 **High** |
| **Student** | `app/Models/Student.php`<br>`app/Http/Controllers/StudentController.php`<br>`database/migrations/2026_07_29_011652_create_students_table.php`<br>`database/factories/StudentFactory.php`<br>`routes/api.php:16` | Full CRUD · eager loading `Student::with('teacher')` (line 14) · FK validation `exists:teachers,id` · 404 handling · `belongsTo(Teacher)` · `$fillable` set · factory with 3 states (`freshman()`, `senior()`, `course()`) · **227 live rows** | Authorization (**none**) · FormRequest · Policy · **pagination (returns all 227 rows)** · search · filter · soft delete · API Resource · PATCH support · tests | ✅ **YES — SECOND** | 🔴 **High** |
| **User / Auth** | `app/Models/User.php`<br>`app/Http/Controllers/AuthController.php`<br>`database/migrations/0001_01_01_000000_create_users_table.php`<br>`database/factories/UserFactory.php`<br>`routes/api.php:9,10,22,23` | Register · login · logout · `/user` · token issuance · bcrypt hashing · `$hidden` protects `password`+`remember_token` (lines 32–35) · **14 live rows** | **Roles** · account status · list/update/delete users · password reset code · email verification · **rate limiting** · authorization · **no relationships at all** | ✅ **YES — THIRD** | 🔴 **Critical** |
| **Middleware** | `app/Http/Middleware/ForceJsonResponse.php` | Forces `Accept: application/json` so 401/422/404 return JSON instead of redirecting to a nonexistent `login` route — a genuinely good touch | Nothing missing | ❌ No | ✅ Fine |
| **Seeders / Factories** | `database/seeders/DatabaseSeeder.php`<br>`StudentFactory.php`, `TeacherFactory.php`, `UserFactory.php` | 6 well-named private methods producing realistic data: department heads (5×12 students), faculty with classes (15), teachers with empty classes (3), freshman batch (4×8), graduating class (1×20) · prints totals | Nothing missing — **do not re-run** | ❌ No | ✅ Fine |
| **Roles & Permissions** | ❌ **NO FILES EXIST** | — | **Entire module** | ⚠️ Via `role` column | 🔴 **Critical (blocker)** |
| **Admin UI** | ❌ **NO FILES EXIST** — only `resources/views/welcome.blade.php` | — | **Entire layer** | ✅ **YES** | 🔴 **High** |
| **Tests** | `tests/Feature/ExampleTest.php`<br>`tests/Unit/ExampleTest.php` | Framework boots; `GET /` returns 200 | **Zero domain coverage** | ❌ No | 🟡 Medium |

**Summary of what actually works:** Sanctum token auth (register/login/logout/`/user`) · bcrypt hashing with `hashed` cast · **full 5-method CRUD on Teacher and Student** · correct `hasMany`/`belongsTo` with a real DB foreign key · eager loading in `Student::index()` · JSON error handling via `ForceJsonResponse` · well-structured factories and seeder · **14 users, 28 teachers, 227 students live in `laravel_postman`**

---

# 3. INCOMPLETE OR MISSING FEATURES

## 3.1 Partially working

| Feature | Actual State | Evidence |
|---|---|---|
| Validation | Exists but **inline in controllers**, not FormRequests | `TeacherController.php` 17–21, 54–58; `StudentController.php` 21–26, 61–66 |
| PATCH support | **Broken** — `update()` marks every field `required`, so `PATCH {"name":"X"}` returns 422 | `StudentController.php` 61–66; `TeacherController.php` 54–58 |
| Logout | Current token only; no "revoke all devices" | `AuthController.php` line 64 |
| Password reset | **Table exists, zero code** | `password_reset_tokens` table; no matching grep hits |
| Email verification | **Column + cast exist, `MustVerifyEmail` commented out** | `User.php` line 5 |
| Admin users | **Exist by name only, no privileges** | `DatabaseSeeder.php` 36–48 |
| Error handling | Manual `find()` + 404 rather than route-model binding | `StudentController.php` 37–45, 51–59, 77–85 |

## 3.2 Completely missing — confirmed by filesystem/DB check

| Missing Item | How Confirmed |
|---|---|
| `role` column | `Schema::getColumnListing('users')` — absent on live table |
| Authorization layer | `ls app/Policies` → *No such file*; `AppServiceProvider::boot()` empty (lines 19–22) |
| `AuthorizesRequests` trait | `app/Http/Controllers/Controller.php` is an empty abstract class |
| Admin UI | `app/Filament/` absent; only `welcome.blade.php` in `resources/views/` |
| Filament panel provider | `bootstrap/providers.php` contains **only** `App\Providers\AppServiceProvider::class` |
| Rate limiting | `bootstrap/app.php` 14–18 — `->throttleApi()` never called; no `throttle:` in `route:list` |
| Soft deletes | `grep -rn "SoftDeletes" app/ database/` → **NONE** |
| FormRequests | `app/Http/Requests/` absent |
| API Resources | `app/Http/Resources/` absent |
| Account status | No `is_active`/`status`/`approved_at` column |
| User management | No list/update/delete user endpoints in `routes/api.php` |
| Audit logging | No `created_by`/`updated_by` on any table |
| Domain tests | Only 2 framework stubs |
| `User` relationships | `User.php` defines no relation methods |
| Unique constraints | None on `teachers` or `students` |
| `public/storage` symlink | `ls -la public/` — not created |

## 3.3 Needs Verification — NOT confirmed, do not treat as fact

| Item | Why Unresolved | How To Resolve |
|---|---|---|
| Exact Filament version constraints | **Packagist lookup was declined during this audit.** Version floors below are from general knowledge, **not confirmed from your machine** | `composer show --available filament/filament` |
| Whether `^3.2` resolves cleanly | Depends on live dependency graph | `composer why-not filament/filament ^3.2` |
| ~~Identity of the 14th user~~ | ✅ **RESOLVED 2026-08-25** — user id 14 is `estosejuliusjess@gmail.com`, created `2026-08-13 01:15:17`, 34 min after the seed run at `00:41:33`. A Postman `/api/register` account, not a seeded one. Password unknown (bcrypt); the 13 seeded accounts all use `password`. | — |
| `APP_URL` correctness | `.env` says `http://localhost`; actual serve port unknown | Compare against `php artisan serve` output |
| Production environment | **Never inspected — intentionally out of scope** | N/A |

---

# 4. FILAMENT AND AUTHENTICATION READINESS

## 4.1 Readiness assessment

| Area | Actual Finding | Evidence | Status | Recommended Action |
|---|---|---|---|---|
| Filament installed? | ❌ **NO** | `ls vendor/filament` → *No such file*; absent from `composer.lock` | ✅ Confirmed | Install per §7 |
| Panel Provider exists? | ❌ **NO** — `bootstrap/providers.php` contains **only** `App\Providers\AppServiceProvider::class` | Full file contents read | ✅ Confirmed | Created by `filament:install --panels` |
| `app/Filament/` | ❌ Does not exist | `find app -type f` | ✅ Confirmed | Created by installer |
| Project compatible? | ✅ **YES** — Laravel 11.41.3 + PHP 8.2.12 | `artisan --version`, `php -v` | ✅ Confirmed | — |
| Which version? | **v3.x recommended** (`^3.2`). Both v3 and v4 are technically satisfiable by your versions | Version comparison | ⚠️ **`Needs Verification`** | **Run `composer show --available` first** |
| Session config OK? | ✅ **YES** — `SESSION_DRIVER=database` + `sessions` table both present | `.env`; `SHOW TABLES` | ✅ Confirmed | None |
| Auth available? | ✅ **YES** — `web` guard + `users` provider + bcrypt | `config/auth.php` 38–44 | ✅ Confirmed | Add `FilamentUser` contract |
| Models usable directly? | ✅ **YES** — `$fillable` set, relationships correct, integer PKs, `timestamps` on all tables | All 3 models + migrations | ✅ Confirmed | **No backend rewrite needed** |
| Package conflicts? | ✅ **None expected** — only Sanctum 4 + Tinker; nothing uses Livewire | `composer.json` | ⚠️ **`Needs Verification`** | `composer why-not filament/filament ^3.2` |
| Models needing Resources | `Teacher`, `Student`, `User` | §2 table | ✅ Confirmed | §6 Phases 7–8 |
| Custom Pages needed | **None required.** Optional dashboard widgets (28/227/14) | — | ✅ Confirmed | Optional |
| Controllers reusable? | ❌ **NO — see §4.3** | Filament architecture | ✅ Confirmed | Controllers stay for the API |

## 4.2 Can Filament reuse your existing authentication? — **YES**

| Question | Answer | Evidence |
|---|---|---|
| Reuse `users` table? | ✅ **Yes, as-is** | Standard `id`/`email`/`password` confirmed live |
| Reuse `App\Models\User`? | ✅ **Yes** — add `FilamentUser` contract only | `User.php` extends `Authenticatable` |
| Existing passwords work? | ✅ **Yes** — bcrypt via `hashed` cast; Filament calls the same `Hash::check` | `User.php` line 46 |
| Duplicate accounts created? | ✅ **No** — both guards read the same 14 rows | Single `users` provider |
| Existing accounts modified? | ✅ **No** — only an additive `role` column with a default | §6 Phase 5 design |
| Existing roles preserved? | ⚠️ **N/A — none exist to preserve** | Confirmed missing |
| Sanctum tokens affected? | ✅ **No** — Filament uses `web` guard; your 2 tokens keep working | Independent guards |

**Resulting architecture:**
```
EXISTING  →  API (Postman)     →  sanctum guard  →  users table  ─┐
                                                                  ├─ SAME 14 ROWS
NEW       →  Filament /admin   →  web guard      →  users table  ─┘
```

## 4.3 ⚠️ Your Controllers will NOT be reused

Filament Resources talk **directly to Eloquent Models**. `TeacherResource` calls `Teacher::create()` itself — it will **never** invoke `TeacherController::store()`.

| Layer | Reused? | Outcome |
|---|---|---|
| **Models** (`Teacher`, `Student`, `User`) | ✅ **Yes — 100% as-is** | `$fillable` + relationships used directly. **Zero backend rewrite.** |
| **Relationships** | ✅ **Yes** | `hasMany`/`belongsTo` power Select fields + Relation Managers |
| **Migrations / schema** | ✅ **Yes** | `--generate` reads your tables to scaffold fields |
| **Controllers** | ❌ **No** | Untouched — keep serving your Postman API exactly as today |
| **Routes (`api.php`)** | ❌ **No** | Untouched — Filament registers its own `/admin/*` routes |
| **Validation rules** | ❌ **No** | **Must be re-declared** in Filament form schemas |
| **Sanctum tokens** | ❌ **No** | Filament uses `web` guard; your 2 live tokens unaffected |

**Trade-off to accept consciously:** validation lives in **two places** — controller inline rules (API) and Filament form schemas (panel) — synced manually.
**Upside:** because Filament bypasses your controllers entirely, **installing it cannot break your working API.**

## 4.4 Authentication decision

| Feature | Recommendation | Reason from your actual code |
|---|---|---|
| **Filament admin login** | ✅ **ENABLE** | `->login()`. Only way to protect the panel |
| **Admin registration (panel)** | ❌ **DISABLE** | Off by default — never call `->registration()` |
| **Public API registration** | ⚠️ **RESTRICT** | Currently your worst vulnerability (§5) |
| **Reuse `users` table** | ✅ **YES** | Standard schema, bcrypt — fully compatible |
| **Reuse `User` model** | ✅ **YES** | Add contract only |
| **Password reset** | 🟡 **Optional** | Table exists; `->passwordReset()` is one line. ⚠️ `MAIL_MAILER=log` |
| **Email verification** | ❌ **SKIP** | Mail only logs; all 14 users already have `email_verified_at` set |
| **User management** | ✅ **YES** — `UserResource` | Replaces open registration |
| **Role & permission mgmt** | ✅ **YES** — simple `role` column | **Hard prerequisite** |
| **Account approval** | 🟡 **Optional** | A `role` check covers your need |

**The one required schema change:**
```php
$table->string('role')->default('user')->after('email');
```
**Why safe:** `default('user')` auto-populates all **14 existing rows** — no NULLs, no backfill. Only **adds** a column; nothing dropped, renamed, or truncated. Reversible via `dropColumn('role')`.

**Why required:** without it, `canAccessPanel()` can only `return true`, granting **all 14 users — including 10 anonymous factory accounts** — full admin access.

## 4.5 Authorization decision

**Use a simple `role` column + Laravel Policies. Do NOT install Filament Shield or Spatie Permission.**

| Approach | Verdict | Reason from your actual code |
|---|---|---|
| Existing roles/permissions | ❌ Impossible | **None exist** (§1.6) |
| Existing Gates/Policies | ❌ Impossible | `app/Policies/` absent; `AppServiceProvider::boot()` empty |
| **`role` column + Policies** | ✅ **RECOMMENDED** | Additive, no new dependency, native, auto-honoured by Filament, **and it finally lets you authorize your API** |
| Filament Shield | ❌ Unnecessary now | Generates a permission record per resource × action. Worth it at 10+ resources — **you have 3 models and one role** |
| Spatie laravel-permission | ❌ Unnecessary now | Adds 5 tables for a single distinction |

**Risks of adding a permission package prematurely:** new tables against a live DB you must protect · `shield:generate` writes many files at once (hard to review/roll back) · couples authorization to a third-party schema before requirements are known.
**You can adopt Shield later with no wasted work — your Policies stay valid.**

---

# 5. SECURITY FINDINGS

| Area | Actual Finding | Evidence / File Location | Status | Recommended Action |
|---|---|---|---|---|
| **Unprotected routes** | 🔴 `POST /api/register` and `POST /api/login` are public. Register issues a working token **immediately** | `routes/api.php` lines 9–10; `AuthController.php` lines 21–32 | 🔴 **CRITICAL** | Move register behind `auth:sanctum` or throttle |
| **Missing authorization** | 🔴 **ZERO authorization anywhere.** No policies, gates, or role checks. `auth:sanctum` proves *"a user"*, never *"the right user."* Any registered account can create/read/update/**delete all 28 teachers and 227 students** | No `app/Policies/`; empty `AppServiceProvider::boot()`; no checks in any controller | 🔴 **CRITICAL** | Policies (§6 Phase 6) |
| **IDOR** | 🔴 Present in effect. No ownership model, so any ID is addressable by any user. `GET/PUT/DELETE /api/students/{id}` unrestricted for all 14 accounts | `StudentController.php` lines 37, 51, 77 — `find($id)` with no owner check | 🔴 **CRITICAL** | Policies + ownership decision |
| **Missing rate limiting** | 🔴 **No `throttle` on any route.** `->throttleApi()` never called; Laravel 11 omits it by default | `bootstrap/app.php` lines 14–18; `route:list` shows no `throttle:` | 🔴 **CRITICAL** | Add `$middleware->throttleApi();` |
| **Tests destroy live data** | 🔴 `DB_CONNECTION`/`DB_DATABASE` are **commented out**, so `APP_ENV=testing` still resolves to MySQL `laravel_postman`. The first `RefreshDatabase` test **truncates all 227 students** | `phpunit.xml` **lines 25–26**: `<!-- <env name="DB_CONNECTION" value="sqlite"/> -->` | 🔴 **CRITICAL** | Uncomment both lines |
| **Unsafe delete operations** | 🟠 `onDelete('cascade')` + **no soft deletes**. `DELETE /api/teachers/{id}` permanently destroys every student under it. Seeder places **20 students under one adviser** and 12 under each of 5 department heads | students migration line 17; `grep SoftDeletes` → **NONE** | 🟠 **HIGH** | Remove Filament bulk delete + `deleteAny()` → `false` |
| **Mass assignment** | ✅ **Safe today** — all 3 models define `$fillable`, none use `$guarded = []`.<br>⚠️ **But** `register()` feeds `$validated` into `User::create()`. Adding `role` to `$fillable` would turn `/api/register` into a privilege-escalation endpoint | `User.php` 21–25; `Teacher.php` 12–16; `Student.php` 12–17; `AuthController.php` 21–25 | ⚠️ **MEDIUM** | **Never add `role` to `$fillable`** |
| **Missing validation** | ⚠️ Present but inline, not FormRequests. `update()` marks every field `required` → partial update impossible | `StudentController.php` 61–66; `TeacherController.php` 54–58 | ⚠️ **MEDIUM** | Use `sometimes\|required`; extract FormRequests |
| **Exposed sensitive data** | ⚠️ Controllers return **raw models**. `User` protected by `$hidden`, but `Teacher`/`Student` have no `$hidden` and no Resource layer — any column added later leaks automatically | `User.php` 32–35; `StudentController.php` line 47; no `app/Http/Resources/` | ⚠️ **MEDIUM** | Add API Resources |
| **Weak password handling** | ✅ Bcrypt rounds 12 + `hashed` cast. ⚠️ Only `min:8`, no complexity rule, no `Password::defaults()` | `AuthController.php` line 18; `.env` `BCRYPT_ROUNDS=12` | 🟢 **LOW** | Optional hardening |
| **Missing CSRF protection** | ✅ **Not a vulnerability.** API is stateless token auth (CSRF N/A by design). Filament runs on the `web` group which applies `ValidateCsrfToken` automatically | `routes/api.php`; Laravel 11 default web group | ✅ **OK** | No action |
| **Unsafe file uploads** | ✅ **Not applicable.** Zero upload code — grep for `UploadedFile`, `->file(`, `Storage::`, `mimes:`, `image:` returned **no matches** (only unrelated `store()` controller methods) | `grep -rniE` over `app/` and `routes/` | ✅ **OK** | Relevant only if you add `FileUpload` |
| **Missing audit logs** | ❌ No `created_by`/`updated_by`, no activity log. Cannot answer "who deleted this student?" | `Schema::getColumnListing()` on all tables | 🟢 **LOW** | Optional later |
| **Unauthorized Filament access** | 🔴 **Will be the #1 risk the instant Filament is installed.** With no `role` column, `canAccessPanel()` can only `return true` — granting **all 14 users, including 10 anonymous factory accounts**, full admin access | `Schema::getColumnListing('users')` — no `role` | 🔴 **CRITICAL** | Exactly why Phase 5 precedes Phase 7 |
| **Logout scope** | ⚠️ Current token only; no "revoke all devices". 2 live tokens exist | `AuthController.php` line 64 | 🟢 **LOW** | Optional |
| **Unique constraints** | ❌ None on `teachers`/`students` — duplicate names accepted silently | Both migrations | 🟢 **LOW** | Optional |

---

# 6. RECOMMENDED IMPLEMENTATION ORDER

```
PHASE 1  Backup & verification          ← DO NOT SKIP
PHASE 2  Security fixes (pre-Filament)  ← protects your 227 students during everything after
PHASE 3  Filament installation
PHASE 4  Panel setup
PHASE 5  Authentication (role column + panel gate)
PHASE 6  Authorization (policies)
PHASE 7  First Resource: Teacher
PHASE 8  Remaining Resources
PHASE 9  Testing & regression
```

**Why security fixes precede installation:** the phpunit fix protects your data from the first test you write; the throttle fix closes an open brute-force door. Both are ~2-line changes.

## Phase 5 detail — the safe order that prevents lockout

1. Create migration `add_role_to_users_table` (`default('user')`)
2. `php artisan migrate` — **plain migrate only**
3. Verify counts still **14 / 28 / 227**
4. **Promote `admin@example.com` via tinker FIRST**
5. **Only then** add `FilamentUser` + `canAccessPanel()` to `User.php`
6. Verify admin logs in ✅ and non-admin gets **403** ✅

> ⚠️ Reversing steps 4 and 5 locks you out of the panel entirely.

## Phase 7 — why Teacher is the first Resource

| Criterion | Assessment from your actual code |
|---|---|
| **Importance** | High — parent entity; 227 students depend on it |
| **Relationship simplicity** | Best — `hasMany` only, **no FK to satisfy on its own form** |
| **Risk** | Lowest — 3 scalar fields (`name`, `department`, `age`), no nullables |
| **CRUD completeness** | 100% working, Postman-verified |
| **Effect on data** | Read-only until you deliberately save |
| **Ease of testing** | 28 rows — enough for pagination/search, small enough to eyeball |

**Student cannot go first:** its form needs a `Select` populated from teachers, which only makes sense once teachers are manageable.

## Phase 8 — remaining order and sizing

| # | Model | Size | Key requirement | Risk |
|---|---|---|---|---|
| 1 | **Teacher** | **Small** | 3 scalar fields | Bulk delete + cascade |
| 2 | **Student** | **Medium** | `Select::make('teacher_id')->relationship('teacher','name')->searchable()->preload()` | **227 rows — add `->modifyQueryUsing(fn ($q) => $q->with('teacher'))` to avoid N+1** |
| 3 | **User** | **Medium** | `password` → `->dehydrated(fn($s) => filled($s))->required(fn($ctx) => $ctx === 'create')` | 🔴 **Highest risk.** Editing your own role locks you out; mishandled password field blanks real credentials. Add `->hidden(fn ($record) => $record->id === auth()->id())` on delete |
| 4 | Dashboard widgets | **Small** | `Teacher::count()` 28, `Student::count()` 227, `User::count()` 14 | None |
| 5 | Students Relation Manager | **Medium** | `make:filament-relation-manager TeacherResource students name` | Same cascade caution |
| 6 | Soft deletes | **Large** | Migration + model + resource across both models | Schema change |
| 7 | Audit log | **Large** | New package or custom table | New dependency |

---

# 7. EXACT MANUAL INSTALLATION COMMANDS

*Nothing below has been executed. Run these yourself after approval.*

## PHASE 1 — Backup and verification `Not Started`

| # | Command | Expected Result | Verification |
|---|---|---|---|
| 1.1 | `php artisan env` | `Current application environment: local` | 🛑 If not `local`, **STOP** |
| 1.2 | `php artisan migrate:status` | 6 migrations, all `Ran`, all `[1]` | If `SQLSTATE[HY000] [2002]` → start MySQL in XAMPP |
| 1.3 | `php artisan tinker --execute="echo 'users='.App\Models\User::count().' teachers='.App\Models\Teacher::count().' students='.App\Models\Student::count();"` | **`users=14 teachers=28 students=227`** | ✅ **Write down — safety check for every later phase** |
| 1.4 | `C:\xampp\mysql\bin\mysqldump.exe -u root -p laravel_postman > backup_2026-08-25.sql` | Prompts for password (Enter if none) | `ls -lh backup_2026-08-25.sql` → 🛑 **0 bytes = FAILED, do not proceed** |
| 1.5 | `git add -A`<br>`git commit -m "checkpoint: working API before Filament"`<br>`git rev-parse --short HEAD` | New commit hash | **Record the hash — your rollback target** |
| 1.6 | Run your Postman collection | login 200 + token · teachers 200/28 · students 200/227 | Baseline "before" snapshot |

> ⚠️ **20 uncommitted entries exist.** Without step 1.5 you have **no code rollback whatsoever.**
> ⚠️ `mysqldump` only **reads** — it cannot alter your database.

## PHASE 2 — Security fixes `Not Started`

| # | File | Change | Expected Result | Verification |
|---|---|---|---|---|
| 2.1 | `phpunit.xml` **lines 25–26** | Uncomment `<env name="DB_CONNECTION" value="sqlite"/>` and `<env name="DB_DATABASE" value=":memory:"/>` | Tests isolated from live DB | `php artisan test` → 2 stubs pass; counts still 14/28/227 |
| 2.2 | `bootstrap/app.php` (after line 17) | Add `$middleware->throttleApi();` | Rate limiting active | `php artisan route:list` shows `throttle:api` |
| 2.3 | `routes/api.php` **line 9** | Move register into the `auth:sanctum` group (line 13), **or** add `->middleware('throttle:5,1')` | Registration restricted | Unauthenticated register → 401 or 429 |

> ⚠️ Your **2 live Postman tokens are not revoked** by any of these options.

**Commit:** `git commit -m "security: throttle, test isolation, registration"`

## PHASE 3 — Filament installation `Not Started`

### 3.1 Verify compatibility FIRST (read-only, installs nothing)
```bash
composer show --available filament/filament
composer why-not filament/filament ^3.2
```
**Expected:** version list printed; no blocking conflict.
> Status: **`Needs Verification`** until you run these. **Composer is the final authority, not this document.**

### 3.2 Install (one package — no optional extras)

> ⚠️ **WINDOWS QUOTING — CONFIRMED FAILURE 2026-08-25.** Quote the **entire** argument. `composer` resolves to `composer.bat`, which runs through `cmd.exe` where `^` is the escape character. Writing `filament/filament:"^3.2"` (quotes after the colon) lets cmd eat the caret, Composer receives the exact pin `3.2` = **v3.2.0** — the first 3.2 release, published before Laravel 11 — and fails with `requires illuminate/console ^10.0`. That is a quoting bug, **not** a compatibility problem.

```powershell
composer require "filament/filament:^3.2" -W
```

**Caret-free fallback** if the above still strips it:
```powershell
composer require filament/filament:3.* -W
```

**Verify the constraint survived:** the warning `The "3.2" constraint ... appears too strict` must be **ABSENT**. If you see it, the caret was eaten again — stop and re-quote.
| Aspect | Detail |
|---|---|
| `-W` | `--with-all-dependencies` |
| Optional packages | **None.** Do **not** add Shield/Spatie/plugins now |
| Duration | 1–3 min; pulls Livewire 3 + support packages |
| Files changed | `composer.json`, `composer.lock`, `vendor/` |
| **Verify** | `composer show filament/filament` prints a 3.x version; `vendor/filament/` exists |

### 3.3 Install the panel
```bash
php artisan filament:install --panels
```
**Prompt:** panel ID → answer **`admin`**

| Path | Change |
|---|---|
| `app/Providers/Filament/AdminPanelProvider.php` | **Created** |
| `bootstrap/providers.php` | **Modified** — `AdminPanelProvider::class` appended (currently holds only `AppServiceProvider`) |
| `app/Filament/{Pages,Resources,Widgets}/` | **Created** (empty) |

**Verify:**
```bash
php artisan route:list | findstr admin
php artisan about | findstr -i filament
```
**Expected:** `filament.admin.*` routes including `filament.admin.auth.login`.

> ✅ **Filament runs no migration and touches no data in this phase.**

### 3.4 Troubleshooting
| Error | Cause | Fix |
|---|---|---|
| **`The "3.2" constraint appears too strict`** + `v3.2.0 requires illuminate/console ^10.0` | 🔴 **CONFIRMED HIT 2026-08-25.** cmd.exe ate the `^`; constraint became an exact pin on v3.2.0, which predates Laravel 11 | Quote the **whole** argument: `composer require "filament/filament:^3.2" -W`, or use `filament/filament:3.*` |
| `Your requirements could not be resolved` | Version incompatibility | `composer why-not filament/filament ^3.2`; try `^3.0` |
| SSL / `allow_url_fopen` errors | XAMPP cert config | Valid `curl.cainfo` in `php.ini` |
| `Class "Livewire\..." not found` | Stale autoloader | `composer dump-autoload` |
| Panel unstyled | Cached views/assets | `php artisan optimize:clear && php artisan filament:assets` |
| 404 on `/admin` | Provider not registered | Confirm `AdminPanelProvider::class` in `bootstrap/providers.php` |
| Memory exhausted | Composer limit | `COMPOSER_MEMORY_LIMIT=-1 composer require ...` |

## PHASE 4 — Panel setup `Not Started`

**File:** `app/Providers/Filament/AdminPanelProvider.php`

| Setting | Expected | Meaning |
|---|---|---|
| `->path('admin')` | present | Panel at `/admin` — cannot collide with `/api/*` or `/` |
| `->login()` | **present** | Login enabled ✅ |
| `->registration()` | **ABSENT** | Its absence *is* how public admin registration stays disabled ✅ **Do not add it** |

Optional: `->brandName('Sample Admin')`, `->colors(['primary' => Color::Blue])`

```bash
php artisan serve
```
Open **http://127.0.0.1:8000/admin** → **Expected:** styled Filament login page.

> ⚠️ **Do not log in yet.** Anyone with a valid password currently gets in — the gate arrives in Phase 5.

## PHASE 5 — Filament authentication `Not Started`

```bash
php artisan make:migration add_role_to_users_table --table=users
```
```php
public function up(): void {
    Schema::table('users', function (Blueprint $table) {
        $table->string('role')->default('user')->after('email');
    });
}
public function down(): void {
    Schema::table('users', function (Blueprint $table) {
        $table->dropColumn('role');
    });
}
```

```bash
php artisan migrate
```
**Expected:** `1 migration ran`.

🛑 **NEVER** `migrate:fresh` / `migrate:refresh` / `migrate:reset` / `db:wipe` — any of these destroys all 227 students.

**Verify immediately:**
```bash
php artisan tinker --execute="echo App\Models\User::count().' / '.App\Models\Teacher::count().' / '.App\Models\Student::count();"
```
**Expected:** `14 / 28 / 227` — unchanged. All 14 users now have `role = 'user'` automatically.

**Promote ONE existing account — create no new user:**
```bash
php artisan tinker
```
```php
$u = App\Models\User::where('email', 'admin@example.com')->first();
$u->role = 'admin';
$u->save();
App\Models\User::count();   // must still print 14
exit
```
**Expected:** `14`. ✅ No account created, no password changed, no other row touched.

**Then** edit `app/Models/User.php`:
```php
use Filament\Models\Contracts\FilamentUser;
use Filament\Panel;

class User extends Authenticatable implements FilamentUser
{
    protected $fillable = [
        'name', 'email', 'password',
        // ⚠️ DO NOT ADD 'role' — see §5 mass-assignment finding
    ];

    public function canAccessPanel(Panel $panel): bool
    {
        return $this->role === 'admin';
    }
}
```

**Verify the gate both ways:**
| Test | Account | Expected |
|---|---|---|
| Admin enters | `admin@example.com` / `password` | ✅ Dashboard |
| Non-admin blocked | `test@example.com` / `password` | ✅ **403 Forbidden** |

🛑 **If the non-admin test does NOT return 403, stop** — your panel is open to all 14 users.

**Optional:** `->passwordReset()` (⚠️ `MAIL_MAILER=log` → links in `storage/logs/laravel.log`). **Skip email verification.**
**Optional suspension:** `$table->boolean('is_active')->default(true);` then `return $this->role === 'admin' && $this->is_active;`

## PHASE 6 — Authorization `Not Started`

```bash
php artisan make:policy TeacherPolicy --model=Teacher
php artisan make:policy StudentPolicy --model=Student
php artisan make:policy UserPolicy --model=User
```
Creates `app/Policies/` (does not currently exist).

```php
public function viewAny(User $user): bool { return $user->role === 'admin'; }
public function view(User $user, Teacher $t): bool { return $user->role === 'admin'; }
public function create(User $user): bool { return $user->role === 'admin'; }
public function update(User $user, Teacher $t): bool { return $user->role === 'admin'; }
public function delete(User $user, Teacher $t): bool { return $user->role === 'admin'; }

// 🔴 Defuses the cascade risk — hides Filament's bulk delete entirely
public function deleteAny(User $user): bool { return false; }
```

| Policy method | Filament effect |
|---|---|
| `viewAny` | Shows/hides resource in nav + list page |
| `view` / `create` / `update` / `delete` | Gates the matching page/button |
| `deleteAny` | Shows/hides **bulk delete** ← use to defuse cascade |

**Also fix the API side** — `app/Http/Controllers/Controller.php` is currently an **empty abstract class**:
```php
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
abstract class Controller { use AuthorizesRequests; }
```
**Verify:** Filament auto-discovers policies — no registration needed. Buttons vanish when a method returns `false`.

## PHASE 7 — First Resource: Teacher `Not Started`

```bash
php artisan make:filament-resource Teacher --generate
```
`--generate` reads your `teachers` table and scaffolds fields automatically.

**Expected files:**
```
app/Filament/Resources/TeacherResource.php
app/Filament/Resources/TeacherResource/Pages/ListTeachers.php
app/Filament/Resources/TeacherResource/Pages/CreateTeacher.php
app/Filament/Resources/TeacherResource/Pages/EditTeacher.php
```

**Form** — mirror `TeacherController::store` lines 17–21 exactly:
| Field | API Rule | Filament |
|---|---|---|
| `name` | required, max 255 | `TextInput::make('name')->required()->maxLength(255)` |
| `department` | required, max 255 | `Select` with your 5 seeded departments, or `TextInput` |
| `age` | required, integer, min 1 | `TextInput::make('age')->required()->numeric()->minValue(1)` |

**Table:** `id`, `name` (searchable, sortable), `department` (searchable, filterable), `age` (sortable), `students_count` via `->counts('students')`, `created_at` (toggleable)
**Filters:** `SelectFilter::make('department')` — your 5 seeded values
**Authorization:** `TeacherPolicy` applies automatically

### 🔴 Mandatory safety edit — do immediately
The generated resource includes **bulk delete**. Combined with `onDelete('cascade')` (students migration line 17), selecting several teachers can destroy **60+ students in one click**. **Remove the bulk-action block AND rely on `deleteAny() === false`. Do both.**

## PHASE 8 — Remaining Resources `Not Started`

```bash
php artisan make:filament-resource Student --generate
php artisan make:filament-resource User --generate
php artisan make:filament-widget StatsOverview --stats-overview          # optional
php artisan make:filament-relation-manager TeacherResource students name # optional
```
See §6 Phase 8 table for per-resource requirements and risks.

---

# 8. FILES TO CREATE OR MODIFY

| File | Action | Phase | Notes |
|---|---|---|---|
| `backup_2026-08-25.sql` | **Create** | 1 | Database backup |
| `phpunit.xml` | **Modify** lines 25–26 | 2 | Uncomment sqlite lines |
| `bootstrap/app.php` | **Modify** | 2 | Add `$middleware->throttleApi();` |
| `routes/api.php` | **Modify** line 9 | 2 | Restrict register |
| `composer.json` / `composer.lock` | **Modified by Composer** | 3 | Automatic |
| `app/Providers/Filament/AdminPanelProvider.php` | **Created by installer** | 3–5 | Then edited for auth |
| `bootstrap/providers.php` | **Modified by installer** | 3 | Adds `AdminPanelProvider::class` |
| `database/migrations/*_add_role_to_users_table.php` | **Create** | 5 | Additive only |
| `app/Models/User.php` | **Modify** | 5 | `FilamentUser` + `canAccessPanel()`; **`role` NOT in `$fillable`** |
| `app/Policies/TeacherPolicy.php` | **Create** | 6 | `deleteAny()` → `false` |
| `app/Policies/StudentPolicy.php` | **Create** | 6 | |
| `app/Policies/UserPolicy.php` | **Create** | 6 | |
| `app/Http/Controllers/Controller.php` | **Modify** | 6 | Add `AuthorizesRequests` trait |
| `app/Filament/Resources/TeacherResource.php` + `Pages/` | **Create** | 7 | |
| `app/Filament/Resources/StudentResource.php` + `Pages/` | **Create** | 8 | |
| `app/Filament/Resources/UserResource.php` + `Pages/` | **Create** | 8 | |

**Never modified:** `AuthController.php` · `StudentController.php` · `TeacherController.php` · `Teacher.php` · `Student.php` · `ForceJsonResponse.php` · all existing migrations · `DatabaseSeeder.php` · all factories

---

# 9. TESTING PLAN

## 9.1 Authentication
| # | Test | Steps | Expected | Status |
|---|---|---|---|---|
| 1 | Admin login | `admin@example.com` / `password` at `/admin/login` | ✅ Dashboard loads | `Not Started` |
| 2 | Logout | User menu → Sign out | ✅ Back to login; protected URL redirects | `Not Started` |
| 3 | Existing authorized user | Log in with **original** password | ✅ Works — proves reuse, no duplicate | `Not Started` |
| 4 | Unauthorized user | `test@example.com` (role `user`) | ✅ **403 Forbidden** | `Not Started` |
| 5 | Wrong password | Any account, bad password | ✅ Validation error | `Not Started` |
| 6 | Public registration blocked | Visit `/admin/register` | ✅ **404** | `Not Started` |
| 7 | Inactive/suspended | Only if `is_active` adopted | ✅ Denied | `Needs Verification` |

## 9.2 Resources (run per resource)
| # | Test | Expected | Status |
|---|---|---|---|
| 8 | List | Teachers **28** · Students **227** · Users **14** | `Not Started` |
| 9 | Pagination | Students paginate; page 2 works | `Not Started` |
| 10 | Search | Known name returns match | `Not Started` |
| 11 | Filter | Department / course / teacher narrow correctly | `Not Started` |
| 12 | Sort | Asc/desc on name and age | `Not Started` |
| 13 | Create | **Test** record saves; count +1 | `Not Started` |
| 14 | View | Detail page correct | `Not Started` |
| 15 | Edit | Persists after reload | `Not Started` |
| 16 | Delete | **Test record only**; back to baseline | `Not Started` |
| 17 | Validation | Empty form → errors; `age = 0` rejected | `Not Started` |
| 18 | Authorization | Policy `false` → button hidden | `Not Started` |
| 19 | Relationship display | Student list shows teacher name; Select lists 28 | `Not Started` |
| 20 | Bulk delete absent | No checkbox column on Teachers | `Not Started` |

## 9.3 🔴 Regression & data preservation (most important)
| # | Test | Command / Steps | Expected | Status |
|---|---|---|---|---|
| 21 | **Data preserved** | `Model::count()` ×3 | **14 / 28 / 227** | `Not Started` |
| 22 | API login | Postman `POST /api/login` | 200 + token | `Not Started` |
| 23 | API teachers | `GET /api/teachers` | 200 + **28** | `Not Started` |
| 24 | API students | `GET /api/students` | 200 + **227** with nested teacher | `Not Started` |
| 25 | API CRUD | Create → update → delete a test record | All succeed | `Not Started` |
| 26 | **Pre-Filament token still valid** | Reuse an existing Postman token | ✅ Still authenticates (guards independent) | `Not Started` |
| 27 | Rate limiting active | ~70 rapid requests | 429 after ~60 | `Not Started` |
| 28 | Passwords unchanged | Same account logs into **both** API and panel | ✅ Same password works in both | `Not Started` |
| 29 | **No duplicate users** | `User::count()` after panel logins | **Still 14** | `Not Started` |
| 30 | Test isolation | `php artisan test` then recount | Counts unchanged | `Not Started` |

---

# 10. PROGRESS CHECKLIST

## Phase 1 — Backup & verification
- [ ] `php artisan env` → `local` · `Not Started`
- [ ] `migrate:status` → 6/6 `Ran` · `Not Started`
- [ ] Baseline recorded **14 / 28 / 227** · `Not Started`
- [ ] `backup_2026-08-25.sql` created and **non-empty** · `Not Started`
- [ ] Git commit created, hash recorded · `Not Started`
- [ ] Postman baseline captured · `Not Started`

## Phase 2 — Security fixes
- [ ] `phpunit.xml` lines 25–26 uncommented · `Not Started`
- [ ] `throttleApi()` added to `bootstrap/app.php` · `Not Started`
- [ ] `POST /api/register` restricted · `Not Started`
- [ ] Counts unchanged + Postman passing · `Not Started`

## Phase 3 — Installation
- [ ] `composer show --available filament/filament` run · **`Needs Verification`**
- [ ] `composer why-not filament/filament ^3.2` run · **`Needs Verification`**
- [ ] `composer require filament/filament:"^3.2" -W` · `Not Started`
- [ ] `php artisan filament:install --panels` (id `admin`) · `Not Started`
- [ ] `filament.admin.*` routes present · `Not Started`
- [ ] Counts unchanged + Postman passing · `Not Started`

## Phase 4 — Panel setup
- [ ] `/admin/login` renders styled · `Not Started`
- [ ] `->login()` present · `Not Started`
- [ ] `->registration()` **absent** · `Not Started`
- [ ] `/` and `/api/*` still work · `Not Started`

## Phase 5 — Authentication
- [ ] `add_role_to_users_table` migration created · `Not Started`
- [ ] `php artisan migrate` (**never fresh**) · `Not Started`
- [ ] Counts still **14 / 28 / 227** · `Not Started`
- [ ] `admin@example.com` promoted via tinker · `Not Started`
- [ ] `User::count()` still **14** · `Not Started`
- [ ] `FilamentUser` + `canAccessPanel()` added · `Not Started`
- [ ] `role` **NOT** in `$fillable` · `Not Started`
- [ ] Admin logs in ✅ · `Not Started`
- [ ] Non-admin gets **403** ✅ · `Not Started`

## Phase 6 — Authorization
- [ ] 3 policies created · `Not Started`
- [ ] `deleteAny()` → `false` on `TeacherPolicy` · `Not Started`
- [ ] `AuthorizesRequests` added to base Controller · `Not Started`

## Phase 7 — First Resource (Teacher)
- [ ] `make:filament-resource Teacher --generate` · `Not Started`
- [ ] **Bulk delete removed** · `Not Started`
- [ ] 28 teachers listed · `Not Started`
- [ ] Search / filter / sort verified · `Not Started`
- [ ] CRUD verified with **test record only** · `Not Started`
- [ ] Counts back to baseline · `Not Started`

## Phase 8 — Remaining Resources
- [ ] `StudentResource` + eager loading · `Not Started`
- [ ] `UserResource` + password `dehydrated()` pattern · `Not Started`
- [ ] Self-delete prevented on `UserResource` · `Not Started`
- [ ] Dashboard widgets *(optional)* · `Not Started`
- [ ] Relation manager *(optional)* · `Not Started`

## Phase 9 — Testing
- [ ] Tests 1–7 authentication · `Not Started`
- [ ] Tests 8–20 resources · `Not Started`
- [ ] Tests 21–30 regression & preservation · `Not Started`
- [ ] **FINAL: 14 / 28 / 227 confirmed** · `Not Started`

---

## Rollback & safety

### ⛔ Commands that must NEVER be run
```
php artisan migrate:fresh      ⛔ DESTROYS ALL DATA
php artisan migrate:refresh    ⛔ DESTROYS ALL DATA
php artisan migrate:reset      ⛔ DESTROYS ALL DATA
php artisan db:wipe            ⛔ DESTROYS ALL DATA
php artisan db:seed            ⛔ DUPLICATES DATA
```
**The only safe migration command in this plan is `php artisan migrate`.**

### Rollback procedures
| Scenario | Rollback |
|---|---|
| Filament broke something | `git reset --hard <phase-1-hash>` then `composer install` |
| Role migration wrong | `php artisan migrate:rollback --step=1` |
| Locked out of panel | `php artisan tinker` → set another user's `role = 'admin'` |
| Data changed unexpectedly | `C:\xampp\mysql\bin\mysql.exe -u root -p laravel_postman < backup_2026-08-25.sql` |
| API broke | Filament cannot touch it — check `routes/api.php` / `bootstrap/app.php` |
| Panel unstyled | `php artisan optimize:clear && php artisan filament:assets` |

### Golden rules
1. Commit before every phase
2. Re-run the count check after every migration — **14 / 28 / 227**
3. Test CRUD with records **you** create, never the 227 seeded students
4. **Never add `role` to `$fillable`**
5. Verify the **403 for non-admins** before calling the panel secure
6. Re-run Postman after every phase
7. `APP_ENV` must read `local` at all times

---

## Bottom line

**Completion: ~45%.** The domain layer is genuinely solid — two models with correct relationships and a real foreign key, complete Postman-verified CRUD, working validation, proper 404 handling, eager loading, and a well-structured factory/seeder suite producing 227 realistic student records.

What is missing is everything *around* it: the entire authorization layer, the entire presentation layer, rate limiting, and tests.

**Filament is strongly recommended** — zero frontend to protect, clean `$fillable` models, correct relationships, and a session driver already configured. Your **Models** plug into Filament Resources with no backend rewrite; your **Controllers are not reused** (§4.3) and your API keeps running independently.

**The single hard blocker is the missing `role` column.** Until it exists, `canAccessPanel()` cannot distinguish an administrator from any of the 10 anonymous factory accounts.

**Two fixes worth doing regardless of the Filament decision:** phpunit database isolation (`phpunit.xml` lines 25–26) and the missing rate limiting (`bootstrap/app.php`). Together they are ~3 lines and they protect a live database holding 227 records.

---

*End of document. No project files were modified to produce this audit. Awaiting approval before Phase 1.*
