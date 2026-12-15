# Project Memory — Wajbati

Last updated: 2026-12-15. Re-verify source before implementing.

## Root app facts
- Path: `C:\Users\LENOVO\Desktop\AI\ONLINE FOOD DELIVERY\wajbati`.
- Laravel 12, PHP 8.3 (XAMPP at `C:\xampp\php\php.exe`), Blade + Tailwind CSS 4 + Bootstrap 5, Vite. SQLite DB at `database/database.sqlite` (tracked in Git).
- Public routes include `/`, `/meals`, `/chefs`, `/cart`, `/orders`, `/contact`, `/lang/{locale}`, `/up` (health). Admin panel under `/admin`; chef panel under `/chef`.
- Auth: Laravel Breeze. Roles on `users.role`: `admin`, `chef`, `user`.
- Local run: `php artisan serve --host=127.0.0.1 --port=8000` (use `run.bat`). Assets are pre-built in `public/build`; `npm run build` only if `resources/css` or `resources/js` change.

## Localization model (changed 2026-12-15)
- Primary locale is **Hindi (`hi`, LTR)**; English (`en`, LTR) is secondary. Arabic was removed entirely.
- `config/app.php` owns `locales` (`['hi','en']`), `rtl_locales` (currently empty — Hindi and English are both LTR) and `locale_names`.
- `app/Http/Middleware/SetLocale.php`, `routes/web.php` (`/lang/{locale}`) and both language switchers read `config('app.locales')`. **Never hardcode a locale list in a view or controller.**
- Use the `is_rtl()` helper (in `app/helpers.php`) for direction decisions — `dir` attribute, Bootstrap bundle, arrow/chevron direction. Do not compare `app()->getLocale()` to a literal.
- Translation files: `lang/hi.json` (717 keys), `lang/en.json` (717 keys), `lang/hi/validation.php`. Keys are the **English source string** — e.g. `__('Welcome')`, not a translated key. Legacy Arabic-keyed entries were removed.
- `I18nCoverageTest` fails if any `__()`/`trans()`/`@lang()` key used in `resources/views` or `app` is missing from `lang/hi.json` or `lang/en.json`. Adding a string means adding it to **both** files.
- Notifications resolve locale via `$notifiable->locale ?? app()->getLocale()`.

## Currency
- Shop currency is the **Indian Rupee (`INR`, `₹`)** since 2026-12-15 (previously ILS/₪). It is configured in `config/shop.php` through `SHOP_CURRENCY_CODE` and `SHOP_CURRENCY_SYMBOL` in `.env`.
- Format every price with the `money()` helper (`₹ 15.50`) — never hardcode a currency symbol in a view. The three layouts expose `data-currency="{{ config('shop.currency.symbol') }}"` on `<html>` so `resources/js/motion.js` reads the symbol from the DOM instead of hardcoding it.
- Only the display symbol and ISO code changed; the numeric price values in the database were left as they are.

## Data
- Demo content is Hindi: `DemoSeeder` (4 chefs, 7 meals, reviews), `CategorySeeder` (पूर्वी / पश्चिमी / मिठाई / फास्ट फूड / पारंपरिक), `MealSeeder`.
- The live SQLite DB was migrated to Hindi in place. `database/database.sqlite` is tracked, so a Hindi-content change shows up in the diff.

## Git state
- Branch `main`. `origin` = `Momen-ai/wajbati` (read-only for the current GitHub account `technicalanalystanurag-netizen`).
- `fork` = `technicalanalystanurag-netizen/wajbati` (GitHub fork of origin, created 2026-12-15).
- `publish` = `technicalanalystanurag-netizen/food-delivery-project` — the app is published here on `main` (2026-12-15). The unrelated TastyIgniter clone stays on its `4.x` branch in the same repository.
- Conventional Commits. `vendor/bin/pint --dirty --format agent` is required for PHP edits.
- Local demo logins live in the gitignored `credentials.txt` at the project root. Never paste their contents into a tracked file, a commit, or chat.
- `php artisan serve --port=8081` is the local server (`APP_URL` matches). Port 8000 can be stale or another app.
- `SeederSecurityTest` is green after the fix that sets `$_ENV`/`$_SERVER` alongside `putenv()` — `env()` reads `$_SERVER` before `$_ENV` and `getenv()`.

## Gotchas learned
- **Two different apps exist in this workspace.** `food-delivery-project` started as an unrelated TastyIgniter clone (still on branch `4.x`); as of 2026-12-15 its `main` branch publishes the `wajbati` app. `wajbati` is the app served on `127.0.0.1:8000`.
- **Hindi has no bundled webfont.** `Inter`/`Cairo` are bundled but carry no Devanagari glyphs, so Devanagari falls back to the system UI font. Adding a bundled Devanagari webfont needs a dependency change, which requires approval.
- **`/public/build` is git-ignored, so a fresh clone has no Vite manifest** and every page answers with `ViteManifestNotFoundException` (HTTP 500). `run.bat` now builds the assets automatically when `public/build/manifest.json` is missing — use it instead of `artisan serve` on a fresh clone.
- **Catalog content is single-language.** The UI chrome follows the selected locale, but meal/chef/category names and descriptions live in the database in Hindi only; an English UI still renders Hindi catalog copy. Per-locale catalog content would need a translations table or JSON column.
- **Stale `php artisan serve` processes on port 8000 silently serve old code.** Before verifying UI changes, kill every `php -S` process and start exactly one. Multiple servers can also make a different app answer on the same port.
- Laravel cookies are encrypted by `EncryptCookies`, which runs **before** `SetLocale` (appended to the `web` group). A hand-crafted plaintext `Cookie: locale=en` request will therefore be ignored — test locale switching by hitting `/lang/en` and reusing the cookie jar.
- `env()` reads `$_SERVER` before `$_ENV` and `getenv()`, so `putenv()` alone does **not** override `.env` values inside tests. Set `$_ENV` and `$_SERVER` as well (see `SeederSecurityTest`).
- `docs/plans/*` and `docs/REFACTOR_REPORT.md` are historical records and still mention the old `ar` locale. Active docs (`README.md`, `docs/CONVENTIONS.md`, `DESIGN.md`) are the current source of truth.

## Never assume
- No production deployment has been performed or verified for any of this work. No production migrations were run. No destructive SQL, `migrate:fresh`, `db:wipe`, or Git history rewrites.
