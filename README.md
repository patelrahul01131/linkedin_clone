# LinkedIn Clone — PHP + MySQL (public folder)

## Quick Start

1. Import `sql/create_tables.sql` into your MySQL server.
2. Update DB credentials in `public/db.php`.
3. Serve the `public/` folder as your web root (Apache/Nginx) or run PHP built-in server:
   ```
   cd public
   php -S 0.0.0.0:8000
   ```
4. Open http://localhost:8000

## Notes
- Ensure `public/uploads/` is writable if you use image uploads.
- This sample is for learning/demo purposes. For production, add CSRF protection, stricter validation,
  HTTPS, and session security.
