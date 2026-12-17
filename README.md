# TechNest PHP (Minimalist Editorial Theme — Bootstrap 5 + Neon PostgreSQL)

## Requirements Met
- Single-page Landing Page (`api/index.php`) styled in a clean, minimalist editorial storefront theme using **Bootstrap 5 CDN only** (zero custom CSS).
- Admin Login (`api/login.php`) with session authentication.
- Admin Dashboard (`api/dashboard.php`) for Adding, Editing, Deleting products and uploading images from device (saved as Base64 in PostgreSQL for Vercel compatibility) OR keeping existing image URLs.
- Pre-loaded with 6 Tech products in `schema-neon.sql`.
- Direct PHP backend (no `api.php` / REST API).
- Vercel deployment configured via `vercel.json`.

## Setup Steps
1. Open your Neon SQL Editor and run `schema-neon.sql` to create the tables and seed the 6 tech products.
2. Upload/replace the files inside `api/` and `schema-neon.sql` in your GitHub repository.
3. Vercel will automatically redeploy.
4. Login at `/login` with:
   - **Username:** `admin`
   - **Password:** `password`
