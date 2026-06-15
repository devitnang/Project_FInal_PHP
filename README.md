# 📚 SETEC Library Management System

A clean, full-featured Library Management System for **SETEC — Excellent Tertiary Education**.
Built with PHP + MySQL (backend API) and vanilla HTML/CSS/JS (frontend).

---

## ✅ Features

### User Side
- 🏠 Home page with animated slideshow
- 🔍 Search books by title or author
- 🗂️ Filter by category (tab + dropdown)
- 📖 Book cards with cover, title, author, year, and views
- 📥 PDF download (logged-in users only)
- 🌐 Language switcher — English / ខ្មែរ (Khmer)
- 🌙 Dark / Light mode
- 👤 Sign In / Register modal

### Admin Panel (`/admin/`)
- 📊 Dashboard with stats (books, users, slides, categories)
- 📚 Books — Add / Edit / Delete + PDF & cover image upload
- 🗂️ Categories — Add / Edit / Delete (bilingual EN/KM)
- 👥 Users — Add / Edit / Delete + role & status management
- 🎠 Slideshow — Add / Edit / Delete slides + image upload
- 🦶 Footer — Edit all footer text (bilingual)

---

## 🚀 Installation

### Requirements
- PHP 7.4+ with PDO, fileinfo, session extensions
- MySQL 5.7+ or MariaDB 10.3+
- Apache / Nginx with `mod_rewrite`
- XAMPP / WAMP / LAMP recommended

### Steps

1. **Copy files** to your web server root, e.g. `htdocs/setec-library/`

2. **Configure database** — open `setup.php` and update credentials at the top:
   ```php
   define('DB_HOST', 'localhost');
   define('DB_USER', 'root');
   define('DB_PASS', '');
   define('DB_NAME', 'setec_library');
   ```

3. **Also update** `api/config.php` with the same credentials.

4. **Run setup** — open in your browser:
   ```
   http://localhost/setec-library/setup.php
   ```
   This will:
   - Create the database and all tables
   - Seed categories, slides, footer, and sample books
   - Create the admin user
   - Create upload directories

5. **Delete `setup.php`** after successful setup (security!)

6. **Open the site:**
   - User side: `http://localhost/setec-library/`
   - Admin panel: `http://localhost/setec-library/admin/`

---

## 🔑 Default Credentials

| Role  | Email                  | Password   |
|-------|------------------------|------------|
| Admin | admin@setec.edu.kh     | Admin@123  |

> Change the admin password immediately after your first login via Admin → Users.

---

## 📁 File Structure

```
setec-library/
├── setup.php               ← Run once, then delete
├── index.php               ← User home page
├── api/
│   ├── config.php          ← DB config + helpers
│   ├── auth.php            ← Login / Register / Logout
│   ├── books.php           ← Books CRUD + search
│   ├── categories.php      ← Categories CRUD
│   ├── users.php           ← Users CRUD (admin only)
│   ├── slides.php          ← Slides CRUD
│   ├── footer.php          ← Footer settings
│   └── download.php        ← Serve PDF + track downloads
├── admin/
│   └── index.php           ← Full admin panel
├── assets/
│   ├── css/style.css
│   ├── js/main.js
│   └── images/logo.png
└── uploads/                ← Created by setup.php
    ├── books/              ← PDF files
    ├── covers/             ← Book cover images
    └── slides/             ← Slideshow images
```

---

## 🔌 API Reference

All endpoints return JSON. Admin endpoints require an active admin session.

### Auth  `/api/auth.php`
| Method | Params           | Description            |
|--------|------------------|------------------------|
| GET    | `?action=me`     | Get current user       |
| GET    | `?action=logout` | Sign out               |
| POST   | `?action=login`  | `{ email, password }`  |
| POST   | `?action=register` | `{ username, email, password }` |

### Books  `/api/books.php`
| Method | Params                       | Description               |
|--------|------------------------------|---------------------------|
| GET    | `?search=&category=&limit=&offset=` | List books (public) |
| GET    | `?id=N`                      | Single book (public)      |
| POST   | multipart form               | Create book (admin)       |
| PUT    | `?id=N` + `_method=PUT`      | Update book (admin)       |
| DELETE | `?id=N`                      | Delete book (admin)       |

### Categories  `/api/categories.php`
| Method | Description               |
|--------|---------------------------|
| GET    | List all (public)         |
| POST   | Create (admin)            |
| PUT    | Update (admin)            |
| DELETE | Delete (admin)            |

### Users  `/api/users.php` *(admin only)*
| Method | Description |
|--------|-------------|
| GET    | List users  |
| POST   | Create user |
| PUT    | Update user |
| DELETE | Delete user |

### Slides  `/api/slides.php`
| Method | Params          | Description         |
|--------|-----------------|---------------------|
| GET    | (none)          | Active slides only  |
| GET    | `?all=1`        | All slides (admin)  |
| POST   | multipart form  | Create (admin)      |
| PUT    | `?id=N`         | Update (admin)      |
| DELETE | `?id=N`         | Delete (admin)      |

### Footer  `/api/footer.php`
| Method | Description            |
|--------|------------------------|
| GET    | Get settings (public)  |
| PUT    | Update (admin)         |

### Download  `/api/download.php`
| Method | Params  | Description                     |
|--------|---------|----------------------------------|
| GET    | `?id=N` | Stream PDF + increment downloads |

---

## 🎨 Design Tokens

| Token      | Value     | Usage           |
|------------|-----------|-----------------|
| `--green`  | `#00A651` | SETEC brand green |
| `--green-d`| `#007A3D` | Hover / dark    |
| `--green-l`| `#E6F7EE` | Tints / badges  |

---

## 🔒 Security Notes

- All SQL uses PDO prepared statements (no SQL injection)
- Passwords hashed with `password_hash()` (bcrypt)
- File uploads validated by MIME type
- Admin routes protected by PHP session check
- **Delete `setup.php` after first run**
- Set `UPLOAD_URL` in `api/config.php` to your actual base path

---

## 📝 License
Internal use — SETEC Institution
