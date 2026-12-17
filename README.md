# TechNest PHP (Vercel + Neon PostgreSQL)

## Requirements Met
- Single-page Landing Page (`api/index.php`) displaying products live from Neon PostgreSQL.
- Admin Login (`api/login.php`) with session authentication.
- Admin Dashboard (`api/dashboard.php`) for Adding, Editing, Deleting products and uploading images from device (saved as Base64 in PostgreSQL for Vercel compatibility).
- Styling strictly with **Bootstrap 5 CDN** (no custom CSS).
- Direct PHP backend (no `api.php` / REST API).
- Vercel deployment configured via `vercel.json`.

## Setup Steps
1. Create a database on [Neon.tech](https://neon.tech).
2. Run `schema-neon.sql` in the Neon SQL Editor.
3. Push this folder to GitHub.
4. Import the repo into Vercel and add the `DATABASE_URL` environment variable from Neon.
5. Deploy!
6. Login at `/login` with:
   - **Username:** `admin`
   - **Password:** `password`
