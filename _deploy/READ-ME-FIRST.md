# Hearts and Mind — cPanel upload package

Built from `Documents/heartsandmind-laravel`. Your original folder was **not modified**;
everything here is a prepared copy.

Two zips. Both get uploaded to your **home directory** (`/home/USERNAME`), *not* into
`public_html`. Extracting them there creates the correct layout automatically:

```
/home/USERNAME/
├── laravel/        ← from 01-laravel.zip   (app + vendor + your SQLite database)
└── public_html/    ← from 02-public_html.zip (index.php, .htaccess, css, images)
```

---

## Before you upload

**1. Set the PHP version to 8.4.**
cPanel → *Select PHP Version* (or MultiPHP Manager) → **8.4**.

This must be 8.4, not 8.2 or 8.3. Five Symfony packages in your `composer.lock`
resolved to v8.1 (`symfony/string`, `translation`, `event-dispatcher`, `clock`,
`css-selector`), and those require PHP ≥ 8.4.1. On anything lower the site dies
before Laravel even starts, with:

> Composer detected issues in your platform: Your Composer dependencies require
> a PHP version ">= 8.4.1".

If your host doesn't offer 8.4, rebuild `vendor/` pinned to the version it does
offer — on your Mac, in the project folder:

```
composer config platform.php 8.2.0
composer update --no-dev --optimize-autoloader
```

That pulls Symfony back to the 7.4 line, which runs on 8.2+. Then delete
`laravel/vendor` on the server and re-upload the rebuilt one.

**2. Enable these extensions** on that same screen:

`pdo_sqlite` · `sqlite3` · `mbstring` · `openssl` · `tokenizer` · `xml` · `ctype`
`json` · `bcmath` · `fileinfo` · `curl` · `zip` · `gd`

The first two are the ones that matter most — without them every page dies with
*"could not find driver"*, and many hosts ship with them off.

Extensions in cPanel are configured **per PHP version**, so if you change the
version later you have to tick them again on the new one.

**3. Turn on hidden files.**
File Manager → *Settings* (top right) → tick **Show Hidden Files (dotfiles)**.
Without this you can't see `.env` or `.htaccess` for the rest of the process.

**4. Delete cPanel's placeholder page.**
If `public_html/index.html` or `default.html` exists, delete it. Apache serves
`index.html` before `index.php`, so leaving it means you'll see the parking page
instead of your site.

---

## Upload

**5.** Upload `01-laravel.zip` to `/home/USERNAME` → right-click → **Extract**.
Creates `/home/USERNAME/laravel`.

**6.** Upload `02-public_html.zip` to `/home/USERNAME` → **Extract**.
Merges into your existing `public_html`.

Nothing needs renaming and no paths need editing — `index.php` is already
rewired to look for the app in `../laravel/`.

---

## Permissions

Right-click → *Change Permissions* in File Manager:

| Path | Mode |
|---|---|
| `laravel/storage` (recursive) | **755** directories, 644 files |
| `laravel/bootstrap/cache` | **755** |
| `laravel/database` | **755** ← the *folder*, not just the file |
| `laravel/database/database.sqlite` | **644** |

The `database` folder must be writable because SQLite creates `-wal` and `-shm`
sidecar files next to the database. If only the file is writable you get
*"attempt to write a readonly database"*.

Do not use 777. On shared hosting it makes your files readable by every other
account on the server, and some hosts refuse to run PHP from 777 directories.

---

## Create the storage symlink

Event flier images are served through a symlink that has to be created on the
server. You don't need SSH — cPanel's cron runner works as a one-line terminal.

cPanel → *Advanced* → **Cron Jobs**. Set it a couple of minutes ahead, put your
email in the notification field, and run:

```
/usr/local/bin/php /home/USERNAME/laravel/artisan storage:link
```

Delete the cron job once it's run. If `/usr/local/bin/php` is the wrong version,
use the explicit path instead:

```
/opt/cpanel/ea-php83/root/usr/bin/php
```

Use this same trick later for any one-off command — `optimize`, `cache:clear`,
`down`, `up`.

---

## Then

Visit **https://heartsandmind.org**. If something's wrong, the full error is in
`laravel/storage/logs/laravel.log`, readable in File Manager. Temporarily set
`APP_DEBUG=true` in `laravel/.env` to see it in the browser — then set it back
to `false`.

Once the site loads correctly, run this once via cron for a solid speed-up:

```
/usr/local/bin/php /home/USERNAME/laravel/artisan optimize
```

Re-run it after any future code change, otherwise the old cached version keeps
serving.

---

## Four things to fix before you go live

**1. Your Stripe keys don't match — donations will fail.**

```
STRIPE_KEY     = pk_test_…   ← test mode
STRIPE_SECRET  = sk_live_…   ← live mode
```

Stripe rejects a test publishable key paired with a live secret key. Go to
dashboard.stripe.com/apikeys, make sure the **Test mode** toggle is OFF, and copy
*both* keys from that same view into `laravel/.env`. Then create the webhook at
`https://heartsandmind.org/stripe/webhook` in live mode and paste that signing
secret into `STRIPE_WEBHOOK_SECRET`.

**2. Contact form emails are not being sent.**
`MAIL_MAILER=log` writes them to the log file instead. Create the mailbox in
cPanel → *Email Accounts*, then set `MAIL_MAILER=smtp` and put the real password
in `MAIL_PASSWORD`. I left it on `log` so a wrong password can't break form
submissions before you've tested it.

**3. There's a test admin account in the live database.**
`admin@test.com` ("Test Admin"). Delete it from your admin panel after the first
successful login. The other three accounts look real (you, Danny, Abigail).

**4. `images/hero.jpg` is 17.9 MB.**
That single file is a third of the whole upload and it's on your homepage — on a
phone connection the page will take the better part of a minute. Several others
are 2–2.6 MB. Say the word and I'll produce optimised versions.

---

## What's in the database

Shipped as-is from your local file: **11 events**, **4 users**, 0 donations,
0 submissions. `journal_mode` gets switched to WAL automatically on first request.

**After the first upload, never upload `database.sqlite` again** — it's your live
data, and re-uploading replaces it with this snapshot. Download a copy from File
Manager before any future deploy.

One caution: `database/migrations` holds 5 files but 11 migrations are recorded as
run, so some migration files were removed at some point. Never run `migrate:fresh`
or `migrate:refresh` on the server — it would drop tables it can't rebuild.

---

## What I changed, and what I left out

Changed in this copy only:

- `public_html/index.php` — the three `__DIR__.'/../'` paths now point at `../laravel/`
- `laravel/config/database.php` — added (you didn't have one); it's Laravel's default
  file with SQLite set to `journal_mode=WAL`, `busy_timeout=5000`,
  `synchronous=NORMAL`, so concurrent visitors don't trigger "database is locked"
- `laravel/.env` — appended `SESSION_SECURE_COOKIE=true`
- Cleared `bootstrap/cache/` — those files contain absolute paths from your Mac
- Dropped `public/storage`, which was a symlink pointing into `/Users/mac/…`; the
  cron step above recreates it correctly on the server

Left out of the upload (not needed at runtime): `assets/` (46 MB of source images
already copied into `public/images`), `.git/` (62 MB), the Word document, `.DS_Store`,
`.claude/`, `README.md`, `DEPLOYMENT.md`, old log files, and the
`database.sqlite.backup-…` file.

No `npm run build` step exists for this project — it uses plain CSS at
`public/css/site.css`, no Vite. And `composer.json` has no dev dependencies, so
`vendor/` was already production-clean and shipped as-is.
