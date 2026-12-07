# Gilbert Gridworks

Fictional logo and graphic design studio by Colwyn Gilbert. Built with HTML, CSS, JavaScript (jQuery), PHP and MySQL, using Bootstrap 5.

## Run it (XAMPP)
1. Start Apache and MySQL in the XAMPP Control Panel.
2. Import `schema.sql` in phpMyAdmin (Import tab).
3. Put this folder in `C:\xampp\htdocs`, then open it in the browser.
4. Register an account. The first account becomes the admin.

## Files
- `index.php`, `services.php`, `portfolio.php`, `about.php`, `contact.php`: the five main pages
- `login.php`, `register.php`, `logout.php`: the login system (every page sends you to login first)
- `admin.php`, `edit_project.php`: the admin area (add, view, edit, delete projects; read and delete messages)
- `includes/db.php`: database connection and helper functions
- `includes/header.php`, `includes/footer.php`: the menu and footer shared by every page
- `css/style.css`, `js/main.js`, `images/logo.svg`

## Security
Prepared statements (SQL injection), `password_hash()` / `password_verify()`, `htmlspecialchars()` on all output (XSS), server-side form checks, `session_regenerate_id()` on login, admin-only pages.
