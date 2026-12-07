# Disiplina — Student Discipline Records

React + Vite frontend, PHP API, and MySQL database for the IT304 project.

## Included features
- Login for Discipline Officer and Adviser
- Server-side role checks on every API endpoint
- Students CRUD (officer only); adviser can view only their assigned section
- Offenses CRUD with Minor/Major classification (officer only)
- Incident report create/read/update/delete (officer only for changes)
- Server-side sanction suggestion based on offense level and prior occurrences
- Dashboard counts, live search, responsive layout, hover states, and mobile navigation

## 1. Database setup
1. Start Apache and MySQL in XAMPP.
2. Open `http://localhost/phpmyadmin`.
3. Import the root `database.sql` file.
4. The script creates and selects `disiplina_db`.

## 2. PHP API setup
Keep the `api/` folder at the project root, alongside `frontend/`.
The default database connection is:
- host: `127.0.0.1`
- database: `disiplina_db`
- username: `root`
- password: blank

If your MySQL credentials differ, edit `api/db.php` or set `DB_HOST`, `DB_NAME`, `DB_USER`, and `DB_PASS` environment variables.

The API URL in `frontend/src/App.jsx` defaults to:
`http://localhost/it304-3e-vallejera-clint-john/api`

If your project folder name is different, create `frontend/.env` from `.env.example` and update `VITE_API_URL`. Restart Vite after changing `.env`.

## 3. Frontend setup
Open a terminal in `frontend/`:
```bash
npm install
npm run dev
```
Open the Local URL printed by Vite, usually `http://localhost:5173`.

## Demo accounts
- Discipline Officer: `officer@disiplina.test` / `password`
- Adviser: `adviser@disiplina.test` / `password` (assigned to `BSIT-3E`)

The SQL file contains sample data only. Change demo credentials before any real deployment.

## Sanction recommendation rule used in this demo
The recommendation is calculated in `api/incidents.php`, not in React:
- Minor: first occurrence = warning; second = community service; third or later = suspension.
- Major: first occurrence = community service; second or later = suspension.

This is a configurable sample rule. Confirm the exact sanction matrix with the official student handbook/instructor before treating it as policy.

## Notes
- The sample passwords are hashed in the database; no plaintext passwords are stored.
- All database queries use PDO prepared statements.
- The adviser sees only records belonging to the adviser's `advisory_class`.
- This is a classroom starter. Before public deployment, use HTTPS, set a strong DB password, add CSRF protection and audit logging, and replace demo accounts/sample data.
