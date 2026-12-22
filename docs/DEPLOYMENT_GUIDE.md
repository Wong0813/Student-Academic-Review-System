# Online Deployment Guide — Student Academic Review System

This guide explains how to deploy the **Student Academic Review System** to a standard PHP & MySQL web hosting provider so students and administrators can access it from any internet connection or Wi-Fi network via a public URL.

> **Local Laragon compatibility:** Your local Laragon setup continues to work out of the box with zero changes. The original `database/student_academic_review.sql` file is untouched.

---

## 1. Hosting Requirements

- **PHP:** 8.1 or higher with `pdo_mysql` extension enabled
- **Database:** MySQL 5.7+ / 8.0+ or MariaDB 10.3+
- **Web Server:** Apache (uses included `.htaccess` files) or Nginx (use the Nginx rules in Section 5)
- **SSL/HTTPS:** Recommended (free Let's Encrypt SSL is included with most hosts)

---

## 2. Step 1 — Create the MySQL Database on Your Host

1. Log in to your hosting control panel (e.g., cPanel, DirectAdmin, Hostinger hPanel, or cloud DB dashboard).
2. Open **MySQL Databases** and:
   - Create a new database (e.g., `cpaneluser_academic_review`).
   - Create a new database user with a strong password.
   - Assign the user **ALL PRIVILEGES** to the new database.
3. Record these values (you will enter them manually in Step 4):
   - **Database Host** (often `localhost` or a remote host like `sql123.yourhost.com`)
   - **Database Port** (usually `3306`)
   - **Database Name**
   - **Database Username**
   - **Database Password**

---

## 3. Step 2 — Import the SQL Database

1. Open **phpMyAdmin** from your hosting control panel.
2. In the left sidebar, **click the database you created in Step 1** so it is selected.
3. Click the **Import** tab.
4. Select **`database/student_academic_review_hosting.sql`** and click **Go**.
   - *Why this file?* Shared hosts usually block `CREATE DATABASE` and `USE` statements in phpMyAdmin. `student_academic_review_hosting.sql` creates the exact same `users`, `review_requests`, and `review_decisions` tables, foreign keys, constraints, and seed accounts inside your already-selected database.
5. Verify that `users`, `review_requests`, and `review_decisions` appear in the database.

---

## 4. Step 3 — Upload Project Files

Upload all project files (via **File Manager**, **SFTP/FTP**, or **Git**) to your website's public web root (usually `public_html/` or `htdocs/`), or to a subfolder such as `public_html/review/`.

**Do NOT upload:**
- Any local `.env` file containing local passwords.
- `.git/` directory (if uploading manually).

---

## 5. Step 4 — Configure Settings Manually (`.env` or Host Environment)

Copy `.env.example` to `.env` and fill in your hosting details manually.

> **Recommended placement:** Place `.env` **one directory above `public_html/`** (for example `/home/youruser/.env` while the website files are in `/home/youruser/public_html/`). `config/env.php` automatically checks the parent directory first, so `.env` is completely outside the public web root on both Apache and Nginx.

### Settings You Must Enter Manually

| Variable | Example Value | Description |
|---|---|---|
| `APP_ENV` | `production` | Disables raw PHP error output and hides internal DB details on error. |
| `APP_URL` | `https://review.yourdomain.com` | Your public HTTPS URL (no trailing slash). Leave blank for automatic path detection. |
| `DB_HOST` | `localhost` | MySQL hostname from your hosting control panel. |
| `DB_PORT` | `3306` | MySQL port (usually `3306`). |
| `DB_NAME` | `cpaneluser_academic_review` | Exact database name created in Step 1. |
| `DB_USER` | `cpaneluser_dbuser` | Exact database username created in Step 1. |
| `DB_PASS` | `your-strong-password` | Database user password created in Step 1. |
| `TRUSTED_PROXIES` | *(blank, or proxy IP/CIDR)* | Only set this if your host terminates HTTPS at a reverse proxy/load balancer and passes `X-Forwarded-Proto: https` (e.g., `127.0.0.1,10.0.0.0/8`). Leave blank if unsure. |

If your host supports setting environment variables directly in the control panel (e.g., Render, Railway, Cloudways), you can set those same keys there without creating a `.env` file.

---

## 6. Step 5 — Protect Sensitive Files (Apache & Nginx)

### Apache Hosting
- Included `.htaccess` files in the root, `config/`, `includes/`, `database/`, and `docs/` automatically disable directory listings and block direct HTTP access to `.env`, `.sql`, `.md`, `.log`, and internal PHP files.

### Nginx Hosting
Nginx ignores `.htaccess` files. Add the following rules inside your Nginx `server { ... }` block, and place `.env` outside the web root:

```nginx
# Block hidden files (.env, .gitignore, .git) and SQL/Markdown/log files
location ~* /\.(?!well-known)|(\.(sql|md|log|env)$) {
    deny all;
    return 403;
}

# Block direct access to internal directories
location ~* ^/(config|includes|database|docs)/ {
    deny all;
    return 403;
}
```

In addition, every PHP file in `config/` and `includes/` checks `defined('APP_RUNNING')` and returns `403 Forbidden` if requested directly over HTTP, providing defense-in-depth on any server.

---

## 7. Step 6 — Post-Deployment Security & Multi-Network Testing

1. **Change Seeded Passwords Immediately:**
   - Log in as `admin@university.edu` (`Admin@123`) and `student@university.edu` (`Student@123`), or remove/update their passwords in phpMyAdmin before sharing the public URL.
2. **Verify Sensitive Files Are Blocked:**
   - Visit `https://yourdomain.com/config/database.php`, `https://yourdomain.com/includes/auth.php`, and `https://yourdomain.com/.env` — all must return **403 Forbidden** (never source code or credentials).
3. **Test from a Different Wi-Fi / Mobile Network:**
   - Disconnect from your home/office Wi-Fi (e.g., use mobile 4G/5G data or another Wi-Fi network) and open `https://yourdomain.com/`.
   - Register a new student account, submit a review request, edit/delete a pending request, log in as Administrator, approve/reject a request, and verify the student sees the decision.

---

## 8. InfinityFree-Specific Deployment Steps

If you are deploying to **InfinityFree**, follow these exact steps:

1. **Create Account & Subdomain:**
   - Sign up on InfinityFree and create a free hosting account (e.g., `yourproject.infinityfreeapp.com`).
2. **Create the MySQL Database:**
   - Open **Control Panel (VistaPanel) -> MySQL Databases**.
   - Create a database (for example `review`). InfinityFree will name it something like `if0_12345678_review`.
   - Note the exact values shown in the **Current Databases** table:
     - **MySQL Host Name:** e.g. `sql102.infinityfree.com` *(do NOT use `localhost` or `127.0.0.1`)*
     - **MySQL Port:** `3306`
     - **MySQL DB Name:** e.g. `if0_12345678_review`
     - **MySQL User Name:** e.g. `if0_12345678`
     - **MySQL Password:** your InfinityFree hosting account password (found in **Account Details**)
3. **Import the Database:**
   - Click **phpMyAdmin** next to your new database in Control Panel.
   - Click **Import**, select **`database/student_academic_review_hosting.sql`**, and click **Go**.
4. **Upload Files to `htdocs/`:**
   - Open **Online File Manager** or connect via **FileZilla (FTP)** using the FTP details in your InfinityFree Client Area.
   - Upload all project files **directly inside `htdocs/`** (so `htdocs/index.php`, `htdocs/login.php`, `htdocs/.htaccess`, `htdocs/student/`, `htdocs/admin/`, etc.).
5. **Create `htdocs/config/production.php` (Recommended for InfinityFree):**
   - InfinityFree's Online File Manager often blocks creating or reading dotfiles like `.env` (`Failed to load file: Could not read file`). Instead, create a normal PHP file at **`htdocs/config/production.php`**:
     ```php
     <?php
     if (!defined('APP_RUNNING')) {
         http_response_code(403);
         exit('Access denied.');
     }

     return [
         'APP_ENV'         => 'production',
         'APP_URL'         => 'http://yourproject.infinityfreeapp.com',
         'DB_HOST'         => 'sql102.infinityfree.com',
         'DB_PORT'         => '3306',
         'DB_NAME'         => 'if0_12345678_review',
         'DB_USER'         => 'if0_12345678',
         'DB_PASS'         => 'your-infinityfree-password',
         'TRUSTED_PROXIES' => '',
     ];
     ```
   - *(Alternatively, if uploading via FileZilla FTP, you can upload `htdocs/.env` instead.)*
6. **Verify Security & Test Across Wi-Fi:**
   - Visit `https://yourproject.infinityfreeapp.com/.env` and `https://yourproject.infinityfreeapp.com/config/database.php` — both must show **403 Forbidden**.
   - Open `https://yourproject.infinityfreeapp.com/` on your phone using mobile data (or a different Wi-Fi) and test Student & Administrator login.

