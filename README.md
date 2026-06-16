#  Sophie Marchand  French Tutor Website

A complete, modern PHP/MySQL website for a French tutor, featuring a public-facing site with 4 pages and a full admin dashboard.

---

##  Requirements

- **XAMPP** (or any LAMP/WAMP stack)
  - PHP 7.4 or higher
  - MySQL 5.7 or higher
- A web browser

---

##  Quick Setup (XAMPP)

### Step 1  Copy the Project

Place the entire `french-tutor/` folder inside:

```
C:\xampp\htdocs\       (Windows)
/Applications/XAMPP/htdocs/   (macOS)
```

So the path becomes: `htdocs/french-tutor/`

---

### Step 2  Create the Database

1. Start **Apache** and **MySQL** in the XAMPP Control Panel.
2. Open your browser and go to: `http://localhost/phpmyadmin`
3. Click **"New"** in the left sidebar.
4. Create a database named `french_tutor`.
5. Select the `french_tutor` database.
6. Click the **"Import"** tab.
7. Click **"Choose File"** and select `database.sql` from this folder.
8. Click **"Go"** to import.

---

### Step 3  Configure Database Credentials

Open `includes/config.php` and update if necessary:

```php
define('DB_HOST', 'localhost');
define('DB_NAME', 'french_tutor');
define('DB_USER', 'root');       // Your MySQL username (XAMPP default: root)
define('DB_PASS', '');           // Your MySQL password (XAMPP default: empty)
define('SITE_URL', 'http://localhost/french-tutor');
```

---

### Step 4  Create Upload Directories

Make sure these directories exist and are writable:

```
french-tutor/uploads/
french-tutor/uploads/hero/
french-tutor/uploads/general/
```

On Linux/macOS, set permissions:
```bash
chmod -R 755 uploads/
```

---

### Step 5  Visit the Website

Open your browser:

| Page       | URL                                          |
|------------|----------------------------------------------|
| Home       | http://localhost/french-tutor/               |
| About      | http://localhost/french-tutor/about.php      |
| Services   | http://localhost/french-tutor/services.php   |
| Contact    | http://localhost/french-tutor/contact.php    |
| **Admin**  | http://localhost/french-tutor/admin/         |

---

##  Admin Panel

**Default Login Credentials:**
- **Username:** `admin`
- **Password:** `Admin@1234`

 **Change these immediately** after first login via Admin  Settings.

### Admin Features:
-  **Dashboard**  stats overview and quick links
-  **Hero Slides**  add/edit/delete slideshow slides + image upload
-  **About Content**  edit the tutor story, philosophy, and qualifications
-  **Services**  full CRUD: add/edit/delete services with pricing
-  **Testimonials**  manage student reviews
-  **Messages**  view contact form submissions, mark read/unread
-  **Settings**  site title, contact info, social links, password change

---

##  Color Palette

| Color  | Hex       | Usage                    |
|--------|-----------|--------------------------|
| Mint   | `#C1EBE9` | Accents, backgrounds     |
| Cream  | `#FFF7C5` | Section backgrounds      |
| Amber  | `#F4AE52` | CTAs, highlights, icons  |
| Plum   | `#4F252E` | Text, headers, dark bgs  |

---

##  Project Structure

```
french-tutor/
 index.php              # Home page
 about.php              # About page
 services.php           # Services page
 contact.php            # Contact page
 database.sql           # Database setup (import this!)

 includes/
    config.php         # DB config & PDO connection
    functions.php      # Helper functions
    header.php         # Shared header
    footer.php         # Shared footer

 assets/
    css/
       style.css      # All styles
    js/
        main.js        # All JavaScript

 uploads/
    hero/              # Hero slide images
    general/           # General uploads

 admin/
     index.php          # Login page
     dashboard.php      # Admin dashboard
     logout.php         # Session logout
     includes/
        auth.php       # Authentication
        admin-header.php
        admin-footer.php
     pages/
         hero.php       # Hero slides CRUD
         about.php      # About content editor
         services.php   # Services CRUD
         testimonials.php
         messages.php   # Contact submissions
         settings.php   # Site settings
```

---

##  Fonts Used

- **Cormorant Garamond**  elegant serif for headings (loaded via Google Fonts)
- **Jost**  clean, modern sans-serif for body text (loaded via Google Fonts)

---

##  Security Features

- PDO prepared statements (SQL injection prevention)
- `htmlspecialchars()` on all output (XSS prevention)
- PHP sessions with `session_regenerate_id()` on login
- Honeypot field on contact form (basic bot protection)
- Input sanitization via `strip_tags()` + `trim()`
- File upload type and size validation

---

##  Notes

- To use the email notification feature in `contact.php`, your server must have `mail()` configured (e.g., via Sendmail or SMTP). This is optional  form submissions are always saved to the database.
- For production deployment, set `DEV_MODE` to `false` in `includes/config.php`.
- Replace the placeholder tutor initials ("SM") with a real photo by uploading via the admin panel.
