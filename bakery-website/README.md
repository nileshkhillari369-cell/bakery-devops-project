# Little Oven Bakery Website

A simple three-part bakery website project:
- `frontend/index.html` — responsive bakery website and order form
- `backend/api.php` — PHP API for listing products and receiving order requests
- `database/bakery.sql` — MySQL database, tables and sample products

This project intentionally contains **no Dockerfile, docker-compose.yml or Jenkinsfile**.

## Requirements
- PHP 8.0 or newer with PDO MySQL enabled
- MySQL 8.x (or compatible)
- A web server such as Apache or Nginx with PHP support

## Database setup
Import the SQL file:

```bash
mysql -u root -p < database/bakery.sql
```

## Backend configuration
Set these environment variables for PHP/Apache, or update the fallback settings in `backend/api.php`:
- `DB_HOST` (default `127.0.0.1`)
- `DB_NAME` (default `bakery`)
- `DB_USER` (default `root`)
- `DB_PASSWORD` (default empty)

For a real server, create a dedicated MySQL user and password rather than using root.

## Running locally
1. Put the `frontend` and `backend` folders under a web-server document root so both paths are served by the same host.
2. Enable PHP and the PDO MySQL extension.
3. Import `database/bakery.sql`.
4. Open `frontend/index.html` through your web server, not as a `file://` page.
5. If your URL layout differs, edit `API_URL` near the bottom of `frontend/index.html` so it points to `backend/api.php`.

The order form saves an order request to MySQL. It does not process payments or send email.
