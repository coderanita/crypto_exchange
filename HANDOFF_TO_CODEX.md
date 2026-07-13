# Handoff: NEW CRYPTO SCRIPT 2026 — Premium Redesign

You are continuing a UI redesign that a previous AI session (Claude) has been doing over ~40 turns.
Read this whole document before touching any code — it is your only source of context.

## 1. What this project is

A Laravel 11 / PHP 8.2 cryptocurrency investment platform is being given a premium, modern
2026-style UI (dark-first, glassmorphism, Tailwind) while **preserving 100% of the existing
backend logic**. This is a frontend/presentation redesign, not a rewrite. Every route, controller,
model, and database interaction must keep working exactly as before — only the Blade
views/CSS/JS change.

- **Working directory (make all edits here):** `C:\xampp\htdocs\NEW CRYPTO SCRIPT 2026`
  (note the spaces in the folder name — quote paths).
- **Original untouched source app:** `C:\xampp\htdocs\Brics_crypto_2\code` — a full copy of the
  original Laravel app before any redesign work. Use this ONLY as a reference/recovery point if
  you need to see what a page/controller looked like before changes, or to recover something
  accidentally broken. Never edit it.
- The working directory is a robocopy of the original (minus one 89.5MB junk zip). `.env` and
  `vendor/` came along, so it runs standalone.

## 2. Tech stack & how to run it

- Laravel 11, PHP 8.2 (XAMPP's PHP at `C:\xampp\php\php.exe`).
- Frontend: Tailwind CSS v3.4 + PostCSS + autoprefixer, built via Vite (`laravel-vite-plugin`).
  **No React/Vue/Alpine** — plain Blade + vanilla JS.
- Fonts self-hosted via `@fontsource-variable/inter` + `@fontsource-variable/plus-jakarta-sans`
  (bundled by Vite, no runtime CDN calls).
- Start the dev server: `php artisan serve --port=8817` (run in background).
- Build CSS/JS after any change to `resources/css/app.css`, `resources/js/*.js`, or any Blade file
  that adds new Tailwind classes: `npm run build` (or `npm run dev` for a watcher). **Always
  rebuild before testing — Tailwind is not JIT-in-browser.**
- Current build size: CSS ~45-48KB (~8.5-9KB gz), JS ~4.5KB (~1.3KB gz). Keep it lean — no heavy
  libraries.

## 3. Hard rules (read before every edit)

1. **Contract-first.** Before touching ANY view tied to a form or AJAX call: grep the current
   Blade file for `<form`, `action=`, `name="..."`, `@csrf`/`csrf_field()`, and read the
   controller method it posts to. Preserve the exact `action`, `method`, every field `name=`, and
   CSRF handling. The redesign changes only the visual/markup layer around these contracts, never
   the contracts themselves.
2. **Do not break functionality.** Reuse existing controller logic and data bindings as-is. Only
   touch a controller if a view genuinely cannot render without a missing/broken piece of backend
   (see "views that were missing" below — creating those views is fine and expected).
3. **Admin panel is IN SCOPE** (this rule changed partway through the project — originally admin
   was off-limits, the user later explicitly asked for it to be redesigned too, matching the
   client area's Tailwind design system). Same rule applies: preserve every admin form
   action/field/CSRF/session-auth contract exactly; only redesign presentation.
4. **One task at a time.** Don't try to do the whole remaining scope in one giant edit. Pick one
   page/feature, build it, verify it (rebuild assets, hit the route, check for console errors and
   correct HTTP status), report back, then move to the next. This has been the working rhythm for
   the whole project and the user expects it to continue.
5. **Design language:** dark theme is default (with a working light theme + toggle), glassmorphism
   accents, gradients, generous spacing, rounded corners (not a copy of any reference screenshots
   — those were only used early on for nav/structure ideas, not visuals).
6. **Verify before declaring done.** After any change: `npm run build`, then hit the affected
   route(s) with curl or the browser tool and confirm HTTP 200 + no console errors. If a page
   needs an authenticated session, use the `/dev/*` helper routes described below (local-only,
   already wired up).

## 4. Design system reference (already built — reuse, don't recreate)

### Files
- `tailwind.config.js`, `postcss.config.js` — config.
- `resources/css/app.css` — all design tokens + component classes (see below).
- `resources/js/app.js` — entry point, imports `theme.js` + `ui.js`.
- `resources/js/theme.js` — dark/light toggle logic, persists to `localStorage['ncs-theme']`,
  exposes `window.NCSTheme.{setTheme,toggleTheme}`.
- `resources/js/ui.js` — vanilla interaction library (see "UI primitives" below).
- `resources/views/components/icon.blade.php` — `<x-icon name="..." class="h-5 w-5"/>` — a big set
  of named inline stroke SVG icons (home, shield, chart, wallet, transfer, book, bell, users,
  support, logout, chevron, menu, sun, moon, user, lock, pie, plus, arrow-up-right, search,
  settings, circle, ...). Check the file for the full list before adding a new SVG inline — it's
  probably already there.

### Theme model
Exactly one of `.dark` / `.light` class sits on `<html>`. Dark is the default. Every page's
`<head>` has a tiny inline script (copy from any existing view) that reads `localStorage` and sets
the class **before paint** to avoid a flash-of-wrong-theme. Never skip that inline script on a new
top-level Blade file (layouts already have it; if you ever create a fully standalone page — like
the public landing page — copy it in manually).

### Design tokens (CSS vars, consumed via Tailwind semantic utility classes)
Colors: `bg`, `bg-elev`, `surface`, `surface-solid`, `line` (borders), `content` (text), `muted`,
`faint`, `primary` (+ `.hover`/`.soft`/`.contrast`), `accent`, `positive`, `negative`, `warning`,
`info`. Brand primary is iris/violet (`#6d5ef6` dark / `#5b4be6` light), accent is cyan. Gradient:
`bg-brand-gradient` (135° primary→accent). Shadows: `shadow-soft/card/glow/glow-lg`. Radii: `xl`
.875rem / `2xl` 1.125rem / `3xl` 1.5rem. Always use `.tnum` class on financial/numeric figures
(tabular-nums).

**Known gotcha:** do NOT use Tailwind opacity modifiers on these semantic colors (e.g.
`ring-primary/25`, `bg-primary-soft/40`) — they're CSS custom properties, not real Tailwind colors,
so `/opacity` syntax fails at build time. Use the dedicated `--c-*-ring` tokens, `color-mix()`, or
just a different pre-defined utility.

### Reusable component classes (`@layer components` in app.css)
`.card`, `.glass` (backdrop-blur surface), `.btn` + `.btn-primary` / `.btn-gradient` / `.btn-outline`
/ `.btn-ghost`, `.input`, `.select`, `.field-label`, `.badge` + `.badge-positive` /
`.badge-negative` / `.badge-warning` / `.badge-muted`, `.eyebrow`, `.skeleton` (loading shimmer),
`.text-gradient`, `.seg` + `.seg-tab` + `.seg-tab.tab-active` (segmented tab control).

### Layouts
- `resources/views/layouts/app.blade.php` — the main authenticated client shell. Sections:
  `title`, `page-title`, `page-subtitle`, `content`; stacks: `head`, `scripts`. Includes
  `layouts/partials/{sidebar,topbar,footer}.blade.php`.
- `resources/views/layouts/auth.blade.php` — split-screen layout for login/register/etc (brand
  panel left, form right). Supports `@section('form-width', 'max-w-2xl')` to widen the form column
  for bigger forms (defaults to `max-w-md`).
- `resources/views/layouts/admin.blade.php` — mirrors `layouts/app` for the admin panel. Includes
  `layouts/partials/admin-sidebar.blade.php` + `admin-topbar.blade.php`. Admin session var
  `$adminSession = session('admin')` is set inside the layout for the topbar to read.

**Layout gotcha:** any PHP variable defined in a layout's top-level `@php` block (e.g. `$brandName`
in `layouts/auth.blade.php`) is NOT visible inside a child view's `@section('content')` — Blade
sections compile to separate closures. If a child view needs something like the company name,
recompute it locally: `@php $appName = optional(\App\Models\Config::first())->name ?? 'X'; @endphp`.

### UI primitives in `ui.js` (data-attribute driven, no JS needed per-page beyond wiring markup)
- **Dropdowns:** `<div data-dropdown><button data-dropdown-trigger>...</button><div
  data-dropdown-menu class="hidden">...</div></div>` — click-outside-to-close handled globally.
- **Off-canvas sidebar:** `data-sidebar-toggle` (hamburger) / `data-sidebar-close` (overlay/X
  button), toggles `#app-sidebar` (`-translate-x-full` class) + `#app-overlay` (`hidden` class).
  Fixed 272px on desktop (`lg:translate-x-0`), off-canvas below `lg`.
- **Accordions:** `<button data-accordion-trigger aria-expanded="false">...</button><div
  data-accordion-panel class="grid grid-rows-[0fr] ...">...</div>` (grid-rows height-animation
  trick).
- **Modals:** `<div id="X" data-modal class="fixed inset-0 z-[100] hidden ...">` + backdrop
  `<div data-modal-close>` + panel. Open via `[data-modal-open="X"]` attribute on a trigger, or
  `window.NCSUI.openModal('X')`. Close via `[data-modal-close]` click or Escape key.
- **Tabs:** `<div data-tabs><button data-tab-btn="key" data-tab-active>...</button>...<div
  data-tab-panel="key">...</div></div>`. Style with `.seg`/`.seg-tab` classes.

## 5. Dev/preview tooling (local-only, already wired, safe to keep using)

All of the below live inside a single `if (app()->environment('local')) { ... }` block near the
bottom of `routes/web.php` — meaning **they do not exist at all when `APP_ENV=production`**, so
they're safe to keep using during continued development. Do not remove this gate; add new dev
routes inside it if you need more.

- `GET /dev/login/{user_id?}` — sets `session('s_user')` to a real User row (defaults to the
  first user if no id given) so you can preview authenticated client pages without a real
  password. Mirrors real login minus the password check.
- `GET /dev/logout` — clears the client dev session.
- `GET /dev/admin-login` — sets `session('admin')` to the first Admin row (only 1 admin exists:
  `admin@anchortrade.io`), redirects to `/admin_dashboard`. Use this to preview admin pages.
- `GET /dev/admin-logout` — clears the admin dev session.
- `GET /dev/email/{template}` — renders any `resources/views/emails/{template}.blade.php` with
  representative sample data so you can eyeball emails in a browser without sending real mail.
- `GET /styleguide` — a living style guide page showing every design token/component
  (`resources/views/user/_styleguide.blade.php`).
- `GET /preview/shell` — renders the app shell with mock data (no real session needed).

Known test users in the DB (useful for previewing pages with real data):
- `user_id=371370` ("Aniefiok Ntuk") — has `usdt_fund` balance (~$850M in a test scenario used
  earlier), useful for dashboard/deposit/withdraw previews.
- `user_id=154682` ("Aayush Vermaa") — has 5 real Transaction rows, useful for history/transaction
  list previews.
- `user_id=992365` (id 40) — all KYC statuses at 0 (unverified), useful for previewing the
  Verification hub's "not started" states.
- 64 users total in the `users` table.
- 1 admin: `admin@anchortrade.io` (password unknown/plaintext in DB — use `/dev/admin-login`
  instead of trying to log in manually).

## 6. Full progress log — what has already been migrated/built (DO NOT redo this work)

### Phase 0 — Foundation (done)
Tailwind/Vite build pipeline, design tokens, theme system, `<x-icon>` component, `ui.js`
primitives, `layouts/app.blade.php` + `layouts/auth.blade.php` + partials, `/styleguide` preview
page.

### Auth cluster (done, all verified end-to-end against real controllers)
- `user/login.blade.php` — `POST /login` (`email`+`password`+`@csrf`; client-only fake captcha,
  no `name` attr so it's never submitted; failure re-renders via `session('error')`).
- `user/register.blade.php` — `POST /signup` (`username`+`email`+`password`+`@csrf`; confirm-
  password + 2 agreement checkboxes are client-only, no `name` attr).
- `user/signup_continue.blade.php` — `POST /signup_continue/{user_id}` multipart
  (`first_name,last_name,country,phone,dob,id_type,address` + file `photo`).
- `user/email_verify.blade.php` — static "check your inbox" confirmation, shows `?email=` query
  param, no backend POST.

### KYC (done)
- `user/authentication.blade.php` — the KYC hub (3 status cards: Email OTP / Identity / Address).
  `#send-otp-button` → `fetch('/api_send_otp')`, OTP modal → `POST /validate_email_otp`
  (field `otp`+`@csrf`). Links to `/identity_form` and `/address_form`.
- `user/identity_form.blade.php` — `POST /id_verification` multipart
  (`fname,id_type,id_no,nationality` + file `id_image` + hidden `image_data` = base64 selfie via
  `<input type=file accept=image/* capture=user>` → FileReader, NOT `getUserMedia` — more
  reliable cross-device).
- `user/address_form.blade.php` — `POST /add_verify` multipart
  (`address,city,state,pincode,country,nationality` + file `address_proof`).

### Dashboard & History (done)
- `user/dashboard.blade.php` — server-rendered from `$u_info` (User), `$trans_data` (last 10
  Transaction), `$totalFundsInUsd`. Balance hero, portfolio allocation donut (honest BTC-vs-USDT
  split), 4 stat cards, 3 asset cards, recent-tx table. **NOTE: the client later asked to hide
  Markets/Investment-Plans/Referrals from the nav (see section 8) — the dashboard's old "Invest"
  quick-action button was removed as part of that; only Deposit/Withdraw/Transfer buttons remain
  now.**
- `user/history.blade.php` — full transaction ledger with live client-side search + status filter
  pills, Export-PDF link (`/export_history` — note: this 500s in this sandbox because it needs the
  `wkhtmltopdf` binary which isn't installed here; it's a pre-existing environment issue, not a
  code bug — leave the button, it'll work in a properly provisioned server).
- `user/view_all_transaction.blade.php` — same style, different data source (`$trans_data` from a
  different controller method).

### Funds cluster (done)
- `user/deposite_funds.blade.php` — crypto/bank-wire tabs. Crypto tab preserves an **external
  BTCPay form verbatim** (`POST https://coinpayme.de/api/v1/invoices`, exact hidden fields
  `storeId`/`jsonResponse`/`serverIpn`/`browserRedirect`/`currency`, `.btcpay-form` class + the
  `coinpayme.de/modal/btcpay.js` XHR script). Bank tab → `POST /wire_deposite` multipart
  (`acc_no,amount,notes,depo_proof`).
- `user/all_deposite.blade.php` — Deposite history table (view was MISSING before, route 500'd).
- `user/withraw.blade.php` — `POST /add_withrawal` (`name`+`amount` ONLY — the backend ignores any
  method-specific fields, so the segmented Crypto/Bank/Card tabs are UI-only labels that just
  relabel the single destination field; view was MISSING before).
- `user/all_withrawal.blade.php` — Withrawal history table (was MISSING before).
- `user/bank_wire.blade.php` — standalone bank-wire deposit page (was MISSING before; `bank_wire()`
  passes `$bank`).
- `user/crypto_pay.blade.php` — a SEPARATE external BTCPay **demo-server** form (different
  storeId/URL than the main deposit page — `mainnet.demo.btcpayserver.org`, preserved verbatim,
  do not confuse with the coinpayme.de one above).
- `user/deposite_req.blade.php` — simple manual deposit request stub (`POST /deposite_funds`,
  `name`+`amount`).

### Investments (done, though later partially hidden from nav — see section 8)
- `user/explore_plans.blade.php` — plan cards grid (`$data` = Plan where `dlt_status=0`).
- `user/invest_form.blade.php` — `POST /trade_in` hidden fields EXACT:
  `user_id`+`plan_id`(Plan's string `plan_id`, NOT the DB `id`)+`user_name`+`duration`+`amount`.
- `user/my_investments.blade.php` — Investment history cards with time-progress bar (was MISSING
  before). **Gotcha:** `Investment.name` stores the investor's name, NOT the plan name — resolve
  plan names via `Plan::pluck('name','plan_id')`.
- `user/view_plan.blade.php` — plan detail page with an SVG performance chart fed by
  `fetch('/api_graphpoints/'+plan_id)` (was MISSING before). Pre-existing backend bug (not fixed,
  out of scope): `v_plan()` controller does `$stock->base_value` with no null check → 500s for any
  plan lacking a Stock row.

### Transfers (done)
- `user/transfer.blade.php` (step 1) → `POST /transfer` (`avl_balance`+`receiver`+`amount`) →
  controller returns (not redirects) `user/receiver_details.blade.php` (step 2 confirm, was
  MISSING before) → `POST /transfer_now` hidden `user_id,name,email,amount`.
- `user/all_transfer.blade.php` — Transfer history (was MISSING before).

### Account cluster (done)
- `user/profile.blade.php` — `POST /update_profile` (`name,phone,dob,country,address`; email is
  read-only) + `POST /update_password` (`old_pass,n_pass,c_pass`) as two forms on one page.
- `user/manage_password.blade.php` — standalone version of the same `POST /update_password` form.
- `user/notifications.blade.php` — Notification feed (was MISSING before).
- `user/my_referrals.blade.php` — referral link/code + referred-users list (was MISSING before).
  Referral link = `url('/signup').'?ref='.$user->user_id`; referred users =
  `User::where('parent_id', $user->user_id)` (confirmed `parent_id` stores the REFERRER's id by
  reading admin/StockController usage).

### Misc pages (done)
- `user/contact_us.blade.php` — `POST /contact_Send` (`name,email,phone,subject,message`; was
  MISSING before).
- `user/success_transfer.blade.php`, `success_transfer_confirm.blade.php`, `invest_success.blade.php`
  — confirmation pages reading session-stashed data (`transfer_success_data` /
  `invest_success_data`), all defensive against null session data.
- `user/home.blade.php` — the public marketing landing page (fully self-contained, own `<head>` +
  theme init, no sidebar). Was a 517-line old template, rebuilt from scratch.
- `user/news.blade.php`, `user/explore.blade.php` — TradingView widget embeds (news timeline /
  ticker-tape + crypto screener), preserved verbatim, restyled to fit the dark theme.

### Password reset feature (NEW — added, did not exist before)
Full forgot/reset-password flow added to `UserController`
(`showForgotPassword`,`sendResetLink`,`showResetPassword`,`resetPassword`), routes
`GET/POST /forgot-password`, `GET /reset-password/{token}`, `POST /reset-password`. Uses the
standard `password_reset_tokens` table, token stored hashed, 60-min expiry, single-use. **New
password is written PLAINTEXT** to stay compatible with the existing login's plaintext comparison
— do not "fix" this by hashing it, that would break login. Views:
`user/forgot_password.blade.php`, `user/reset_password.blade.php`. Verified end-to-end over real
HTTP with CSRF.

### Email templates (all 15 redesigned)
`resources/views/emails/*.blade.php` (verify, login, register, auth, deposite, btc_deposite,
sending, tradein, sell, bonus, penalty, depo_reject, notification, suspend, text, reset_password)
all rebuilt on a shared premium dark theme: `emails/layout.blade.php` (table-based HTML + inline
styles — required for email client compatibility, NOT Tailwind classes) +
`emails/_button.blade.php` (CTA button partial) + `emails/_row.blade.php` (label/value row
partial). Company name/logo/URL are dynamic from `Config::first()`. **Gotcha hit:** an inline
`@if(...)...@endif` inside a prose `<p>` sentence causes a Blade compile error ("unexpected endif,
expecting end of file") — precompute the conditional string in a `@php` block and echo it instead.

### Cleanup done so far (project was 307MB, now 269.5MB)
Deleted (verified zero real references anywhere, and recoverable from `Brics_crypto_2\code` if
ever needed): 3 junk `*.blade copy.php` backup files, an unrouted `test.blade.php`, the entire old
client layout `resources/views/user/layout/` (retired once its last user, `deposite_req`, was
migrated to the new layout), and 4 legacy asset packs: `public/u_assets` (13.8MB),
`public/enotbit` (10.4MB), `public/src` (7.8MB), `public/u2_assets` (5.8MB).

**Still present, NOT yet safe to delete:**
- `public/app-assets` (87.5MB) — used by the (not-yet-redesigned) admin panel. Delete once admin
  is fully migrated off it.
- `public/user_assets` (60.9MB) — the new client topbar still uses one file from it
  (`user_assets/man.png`, the default avatar) and admin/some pages reference it too. Needs a
  careful per-file usage check before any deletion — do NOT bulk-delete this folder.
- Do not touch `vendor/` or `node_modules/` — both are needed (runtime / build tooling).

### Admin panel redesign (STARTED — this is the main remaining work, see section 7)

## 7. Admin panel — where it stands, what's left (YOUR MAIN TASK)

The admin panel redesign was just getting started when this handoff was written. Same
contract-first, one-page-at-a-time approach as the client area.

**Done:**
- `resources/views/admin/login.blade.php` — rebuilt as a premium self-contained page on the
  design system (dark, theme toggle, "Admin Portal" badge, password show/hide). Contract
  preserved exactly: `POST /admin_login` (`email`+`password`+`csrf_field()`), failure →
  `session('error')`, success → `session('admin')` set + redirect to `/admin_dashboard`. Uses a
  separate `Admin` Eloquent model (plaintext password comparison, same pattern as the client's
  `User` model — do not hash it). No longer loads `app-assets`.
- `resources/views/layouts/admin.blade.php` — admin shell layout mirroring `layouts/app.blade.php`
  (same `@vite`, theme-init script, design tokens). Sets `$adminSession = session('admin')` for
  the topbar.
- `resources/views/layouts/partials/admin-sidebar.blade.php` — full nav structure already mapped
  to real admin routes: Dashboard; Users (All Users `/users`, Add User `/add_user`, Blacklisted
  `/blacklisted_user`); Finance → Funds (Deposits `/deposits`, Withdrawals `/withrawals`, Crypto
  Deposits `/crypto_deposit`, Transfer Funds `/user_transfer`, Sent Transactions
  `/all_send_tranx`, Wallet Finder `/wallet_finder`) + Investments (All Plans `/plans`, Add Plan
  `/add_plan`, All Investments `/all_investment`); Transaction History `/trs_history`; System →
  Tools (System Config `/system_config`, Bank Info `/bank_info`, Access Control
  `/access_control`, Referral Settings `/referral`, IP Logs `/ip_logs`, Newsletter `/newsletter`,
  Add Bonus `/add_bonus`, Add Penalty `/add_penalty`); footer: Change Password `/c_password`,
  Logout `/admin_logout`.
- `resources/views/layouts/partials/admin-topbar.blade.php` — theme toggle + admin
  name/dropdown (reads `$adminSession`).
- `resources/views/admin/dashboard.blade.php` — rebuilt: 4 stat cards (Total Users, Total
  Deposits, Today's Deposits, Total Withdrawals — start as loading skeletons, filled by
  client-side `fetch('/api_dashboard')`) + Recent Deposits table + Recent Withdrawals table + Top
  Depositors table (all populated from the same AJAX call). **The `/api_dashboard` endpoint
  itself was NOT touched** — it's an existing, working `Api_admin@api_dashboard` method returning
  `{totalUsers, totalDeposite, todayDeposite, withdrawalTotal, usersWithTopDeposits,
  top_depsoite, top_withraw}` as JSON. Verified via real network request log: the page fires
  `GET /api_dashboard` and gets `200 OK` with real data (64 users in DB).

**Remaining admin views to migrate (all still on the old Bootstrap/jQuery template, ~28 files),
roughly in suggested priority order:**

1. `all_users.blade.php` — user list/table (likely paginated, `$users` from
   `AdminController@users`).
2. `add_user.blade.php` — new-user form.
3. `veiw_user.blade.php` — single-user detail/edit page (note the typo "veiw" is intentional,
   matches the existing route `/veiw_user/{id}` — do not "fix" the typo, it'll break the route
   unless you also update `routes/web.php` and confirm nothing else references the old name).
4. `blacklisted_user.blade.php` — blacklisted users list.
5. `all_deposite.blade.php`, `crypto_deposit.blade.php`, `bw_view.blade.php` — deposit
   review/approval pages (admin approves/rejects deposits here — check `AdminController` for the
   approve/reject routes like `/app_depo/{id}`, `/bw_reject/{id}`).
6. `all_withdrawal.blade.php` — withdrawal review/approval (similar to deposits, check
   `/app_withdrawal/{id}`).
7. `funds.blade.php` — per-user fund management (`/funds/{id}`, `/add_balance/{id}`,
   `/update_funds/{id}`).
8. `user_transfer.blade.php` — admin-initiated transfer form.
9. `all_send_transx.blade.php` — sent-transaction log.
10. `wallet_finder.blade.php` — wallet lookup tool.
11. `all_plans.blade.php`, `add_plan.blade.php`, `view_plan.blade.php` (admin's own version,
    separate from the client's `user/view_plan.blade.php`), `plan_investment.blade.php`,
    `all_investment.blade.php` — investment plan management cluster.
12. `add_bonus.blade.php`, `add_penalty.blade.php` — the forms behind the bonus/penalty emails
    already redesigned in `emails/bonus.blade.php` / `emails/penalty.blade.php`.
13. `bank_info.blade.php` — bank details editor (feeds the client's `$bank` used on
    deposit/bank_wire pages — do not change the data shape).
14. `access_control.blade.php` — feature-flag toggles. **Relevant gotcha from the client
    migration:** the `access_control` DB table's actual columns are
    `m_email,m_instant_payment,m_deposite,m_transfer,extra1,extra2,extra3,extra4,referral,
    created_at,updated_at` — some old templates reference non-existent columns like `$a_c->crypto`
    /`$a_c->bank_wire` which are always null. Check this admin form against the REAL columns
    before rebuilding it, don't perpetuate references to phantom columns.
15. `system_config.blade.php` — site-wide config editor (feeds `Config::first()` used everywhere
    for brand name/logo/URL — be careful, this is load-bearing for both client and admin themes).
16. `referral.blade.php` — referral program settings.
17. `newsletter.blade.php` — newsletter composer (feeds `Notification` rows shown in the client's
    `user/notifications.blade.php`).
18. `iplogs.blade.php` — IP log viewer.
19. `change_password.blade.php` — admin's own password change (`/c_password`, `POST /c_password`
    → `u_password` handler). Should look similar to the client's `manage_password.blade.php`.
20. `history.blade.php` — admin-side transaction history (`/trs_history`).
21. `xx.blade.php` — investigate what this is before deciding whether to migrate or delete; the
    name suggests it might be leftover junk (check if any route actually points to it in
    `routes/web.php` — if not, it's likely safe to delete after confirming with the user, same as
    the client-side junk files that were removed).

**After all admin views are migrated:**
- Delete `public/app-assets` (87.5MB) — but first grep the entire `resources/views/admin/**`
  tree to confirm zero remaining references, same verification method used for the client cleanup
  (`grep -rl "app-assets" resources/views/admin`).
- Do a final pass on `public/user_assets` — grep for every remaining reference across BOTH admin
  and client views, and delete only the unreferenced files/subfolders inside it (not the whole
  folder, since `man.png` is still needed).

## 8. A recent, still-open scope question from the user

Partway through, the user asked (via a reference screenshot of a different competitor app) to
**hide Markets, Investment Plans, and My Referrals from the client-side navigation**, while
explicitly keeping Transfer. This was done as the **least destructive interpretation**: the
sidebar links to `/explore` (Markets), `/explore_plans` + `/my_investments` + `/v_plan` +
`/trade_now` (Investment Plans), and `/my_referrals` (Referrals) were removed from
`layouts/partials/sidebar.blade.php`, and the dashboard's "Invest" quick-action button was
removed. **The routes, controllers, and views for all of these still exist and work if visited
directly** — nothing was deleted.

If the user asks again to "remove" these, clarify whether they mean:
(a) already done (hidden from nav), or
(b) they want the routes/views actually deleted.
If (b), grep for any other internal links to those routes first (at the time of writing, only
`sidebar.blade.php` and `dashboard.blade.php` referenced them from already-migrated pages) before
deleting anything.

## 9. General Blade/PHP gotchas discovered during this project (avoid repeating them)

1. Never write `use SomeNamespace\Class;` inside an `@php ... @endphp` block within a Blade
   section — it compiles into a method body where `use` is a parse error. Use the fully-qualified
   class name inline instead, e.g. `\Carbon\Carbon::parse(...)`.
2. An inline `@if(...)...@endif` embedded inside a prose sentence in a `<p>` tag can produce a
   "unexpected endif, expecting end of file" compile error in some cases. If you hit this,
   precompute the conditional output as a PHP variable in an `@php` block above and just echo the
   variable.
3. Variables defined in a layout's own `@php` block are NOT visible inside a child view's
   `@section(...)` (separate compiled closures). Recompute locally in the child if needed.
4. Carbon's `diffInSeconds($other, false)` sign behavior is easy to get backwards for progress-bar
   percentage math — use raw `->timestamp` subtraction instead for predictable results.
5. Tailwind opacity-modifier syntax (`bg-primary/25`) does not work on the CSS-custom-property
   based semantic color tokens used in this project — it's a build-time failure, not a runtime
   one. Use a dedicated token or `color-mix()`.
6. A surprising number of routes in this codebase point to Blade views that were simply never
   created (they 500 in the original app). When you hit one, creating the well-designed view IS
   the fix — always `test -f` (or equivalent) the view path before assuming a page's content, and
   don't be surprised if it doesn't exist yet.

## 10. How to work

Follow the same rhythm as the rest of this project:
1. Pick ONE admin page (or ask the user which one they want next).
2. Read its current Blade file + the controller method(s) it interacts with. Note every form
   action, field name, CSRF token, and any AJAX endpoint it calls.
3. Rebuild the view using the design system (layout, tokens, component classes, `<x-icon>`,
   `ui.js` primitives) — preserve the contract exactly.
4. `npm run build`.
5. Verify: hit the route (use `/dev/admin-login` first to get a session), confirm HTTP 200,
   confirm no console errors, and if it's a form, verify the field names still match with
   browser dev tools or a quick DOM check.
6. Report what changed and what's next, then wait for the go-ahead before starting the next page
   (unless the user has told you to proceed through several in a row).

Good luck — the client-side redesign (60+ pages) went smoothly with this exact process. The admin
panel should go the same way.
