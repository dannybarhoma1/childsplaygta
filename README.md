# Child's Play GTA: website + admin

Website and registration admin for **Child's Play GTA**, Coach Fady Youwakim's Intro to Basketball programs
(ages 3–5 and 6–8) in Milton and the Greater Toronto Area.
PHP 8 · MySQL · Bootstrap 5 · jQuery · no framework, no build step. Forked from the Serlanos codebase.

## What the owner can change in the admin (no code)
| Admin page | What it controls |
|---|---|
| **Programs** | Every program: name, ages, description, “what kids do” list, price, schedule, start date, location, status, optional outside sign-up link |
| **Website text** | Every word on the public site: headlines, paragraphs, buttons, menu labels, About page, form questions, the participation waiver, confirmation email, privacy and terms |
| **FAQ** | Questions and answers |
| **Settings** | Business name, slogan, email, phone, social links, announcement banner, form age groups, analytics |
| **Registrations / Messages** | Parent registrations (child, emergency contact, health notes, waiver choice) and contact-form messages, with notes, statuses, follow-ups and CSV export |

Website text works like this: every piece of copy has a default in `includes/content.php`. Edits are saved in the `site_content`
table and override the default. Blanking an optional item (a stat, a “why us” box) hides it, and **Reset** restores the original.
To add new editable text, add a key to `content_registry()` and print it with `t('key')`. It shows up in the admin automatically.

## Deployment
Every push to `main` runs `.github/workflows/deploy-to-netfirms.yml`, which:
1. writes `includes/config.local.php` from GitHub secrets (never committed),
2. lints all PHP,
3. uploads changed files by FTP to the folder in `.deploy/server-dir` (`/childsplay/`).

Until the FTP secrets are added, the workflow lints and then skips the upload.

### GitHub secrets (Settings → Secrets and variables → Actions)
| Secret | Purpose |
|---|---|
| `FTP_SERVER`, `FTP_USERNAME`, `FTP_PASSWORD` | Netfirms FTP login |
| `DB_HOST`, `DB_NAME`, `DB_USER`, `DB_PASS` | MySQL connection |
| `SETUP_KEY` | One-time key to create the first admin at `/admin/setup` |

Live address: `https://childsplaysports.com`, the default in `includes/config.php` and the deploy workflow. A repository **variable** `BASE_URL` overrides it if set (used for canonical links, sitemap and emails).

## First-time setup
1. In Netfirms, create a MySQL database and user, then import `database/schema.sql` in phpMyAdmin.
2. Point the domain at the `/childsplay/` folder (or change `.deploy/server-dir`).
3. Add the secrets and `BASE_URL` above, then push or re-run the deploy workflow.
4. Visit `/admin/setup`, enter the setup key, and create the owner account (Coach Fady). Add more users under **Users**.
5. In **Settings**, set the registration-alert email and a “From” address on the domain.
6. Optional: replace `assets/images/logo.png` with a higher-resolution copy of the logo (it's used in the header, homepage, admin and footer).
7. Once SSL is active, uncomment the HTTPS redirect in `.htaccess`.

## Local development
```
cp includes/config.local.example.php includes/config.local.php   # edit DB details
php -S localhost:8000          # Apache rewrites aren't emulated; use /page.php URLs
```

## Structure
```
/                 public pages (index, programs, about, faq, contact, join, privacy, terms, 404, sitemap, robots)
/admin            admin (dashboard, leads = registrations, messages, programs, content = website text,
                  faqs, settings, users, account, setup, login)
/api              form endpoints (leads/submit.php, contact/submit.php)
/includes         bootstrap, config, db, functions, content (editable text), auth, layout partials  [web-blocked]
/assets           css, js, images, vendor (self-hosted Bootstrap, jQuery, Inter + Fredoka fonts)
/database         schema.sql                                                                        [not deployed]
/storage          logs, private uploads                                                             [web-blocked]
```
