# SentraCam – TTTM2113 Web Programming

**Gunalan A/L Moorthy (A218538)**

SentraCam is a back-office web app for a shop that sells smart home security cameras. It manages products, customers, staff, orders, order details and invoices.

| Folder | Deliverable | What it adds |
|---|---|---|
| [`pt1/`](pt1) | Project Tutorial 1 | Static HTML, CSS and Bootstrap 5 pages |
| [`pt2/`](pt2) | Project Tutorial 2 | PHP MVC backend with MySQL (PDO) and full CRUD |
| [`pt3/`](pt3) | Project Tutorial 3 | Bootstrap form validation, product image modal, toast messages |
| [`project/`](project) | Individual Project | Login with Cloudflare Turnstile CAPTCHA, role-based access (Admin / Normal Staff), DataTables with Excel export, product image upload, Gemini AI sales dashboard |

Live: `http://lrgs.ftsm.ukm.my/users/a218538/`

## Running locally

1. Import `pt2/database/pt2_a218538.sql` into MySQL. For the final project, also run the SQL files in `project/database/`.
2. In each of `pt2`, `pt3` and `project`, copy `core/database.example.php` to `core/database.php` and fill in your database details.
3. For the final project, copy `project/core/config.example.php` to `project/core/config.php` and add your Cloudflare Turnstile keys and Gemini API key.
4. Update `RewriteBase` in each `.htaccess` to match where the folder is served.

The real `database.php` and `config.php` files are not in this repo because they contain passwords and API keys.

## AI assistance

Parts of PT3 and the Individual Project were developed with help from an AI coding assistant (Claude).
