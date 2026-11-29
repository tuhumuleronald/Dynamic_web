# Mother Mary High School Kagadi – WordPress Website

A custom WordPress website for **Mother Mary High School Kagadi** (Uganda): red, white and silver, simple and modern.
Built for BIT 2103 – Internet Technologies & Advanced Website Development, Mountains of the Moon University.

**Live site:** https://mothermaryhs.skurgetech.org/
**Repository:** https://github.com/tuhumuleronald/Dynamic_web
**Developer:** Tuhumule Ronald (2025.U.MMU.BCS.00933) · 0704774218 · tuhumuleronald08@gmail.com

## What is in this repository
| Folder | Purpose |
|---|---|
| `mmhs-theme/` | Custom theme: templates, styles, Customizer settings, custom post types, feature pages, gallery, news |
| `mmhs-admissions/` | Plugin: admissions form, MySQL tables, INNER JOIN list, full CRUD, report upload, email to the school |
| `docs/` | Project documentation, security report, deployment and backup notes |

## Technology stack
WordPress · PHP 8 · MySQL/MariaDB (`$wpdb` + prepared statements) · HTML5 · CSS3 · vanilla JavaScript · WampServer (local) · cPanel (live) · Git/GitHub · VS Code · Let's Encrypt SSL

## Main features
- Home page with auto-playing photo slider (photos added from **Slider Photos** in the admin)
- Four feature pages: O-Level & A-Level, Boarding & Day, Library, Professional Staff
- News page (magazine layout, categories, search, TikTok video on a post)
- Gallery page with lightbox
- Online admissions (Senior One to Six) with compulsory report upload; every application is emailed to the official school email
- Contact form, developer credit in the footer, "School Details" Customizer panel

## Admissions module (custom MySQL)
Tables: `wp_mmhs_applications`, `wp_mmhs_classes`, `wp_mmhs_messages`.
- **Create** – public form and admin "Add application"
- **Read** – admin list using `INNER JOIN` between applications and classes
- **Update** – admin Edit (including status)
- **Delete** – admin Delete (nonce protected)

Security: prepared statements, nonces, capability checks, honeypot, escaped output, uploads limited to pdf/jpg/png/doc/docx (max 3 files, 2 MB each) in a locked folder.

## Install
1. Install WordPress (local WampServer or cPanel). Create a MySQL database.
2. Upload and activate `mmhs-theme` (Appearance → Themes → Add New → Upload).
3. Upload and activate `mmhs-admissions` (Plugins → Add New → Upload). Tables are created automatically.
4. Settings → Reading: choose "A static page" for Home; Settings → Permalinks: "Post name".
5. Appearance → Customize → **School Details**: phone, email, address, social links, developer details.
6. Add photos under **Slider Photos**; set the "Show this photo on" box to Home.
7. Add `define('DISALLOW_FILE_EDIT', true);` to `wp-config.php` on the live site.

## Email
Admissions emails go to the official school email. A local server cannot send mail; on the live site create a cPanel email account, enable SPF/DKIM and install **WP Mail SMTP**.

## Not in this repository (never commit)
`wp-config.php`, `*.sql` database exports, `wp-content/uploads/`, passwords, backups.

## Licence
Built for Mother Mary High School Kagadi. All rights reserved by the developer and the school unless agreed otherwise.
