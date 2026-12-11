# PROJECT: Child's Play GTA

## What it is
Coach Fady Youwakim's Intro to Basketball programs for kids aged 3–5 and 6–8, in Milton, Ontario (near Ontario St. & Steeles Ave.)
and the wider GTA. Instagram: @childsplaygta. Before this site, registration ran through a Google Form
(waiver plus a consent choice). That flow now lives on the website's `/join` page.

## Key decisions
- **Forked from Serlanos.** Same security model, admin shell and lead handling. Facilities, locations, marketing spend,
  reports and pre-launch mode were removed.
- **The owner doesn't code, so all copy is data.** Programs, FAQs and settings are database rows. Every other word on the public site is
  registered in `includes/content.php` with a default and edited in **Admin → Website text** (`site_content` table).
- **Waiver.** The 7-section participation waiver from his Google Form is reproduced (reworded) and editable. Parents must choose
  “consent to everything” or “consent except social media”. The exact wording accepted is stored on each registration
  (`leads.waiver_text`) with a timestamp. The admin flags “No social” and health notes in the registrations list.
- **Child data.** The form collects the child's first name and birth year, an emergency contact, and optional health notes,
  because the program and waiver need them. No full date of birth is collected.
- **Web root = the `/childsplaygta/` FTP folder.** Private code lives in `includes/`, `storage/` and `database/`, blocked by `.htaccess`.
- **Secrets never in Git.** `includes/config.local.php` is generated on deploy from GitHub secrets.

## Status
| Area | Status |
|---|---|
| Public site, editable text, programs, FAQ, registration form + waiver, contact form | Done |
| Admin: registrations, messages, programs, website text, FAQ, settings, users | Done |
| Logo and brand colours | Done: `assets/images/logo.png` (cut from a 150px Instagram image; swap in a high-res file when available). Orange `#EE6A3F` and grey `#B9B3B5` sampled from the logo; buttons use `#D4552C` for readable white text |
| Price, schedule and start date for each program | Pending: entered by the owner in Admin → Programs |
| Online payments | Not built. Registration confirms the spot, and payment is arranged directly. |
| Legal review of waiver, privacy and terms | Recommended. The text is editable in Admin → Website text. |
