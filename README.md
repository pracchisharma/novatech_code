# NovaTech Solutions — WordPress Website

A corporate/IT-services WordPress website (**Prachi website / NovaTech Solutions**) built with **Astra**, **Elementor**, **Ultimate Addons for Elementor (UAE)**, and **Formidable Forms**.

> **Live Preview:**  
> For live preview of this website, visit https://pracchisharma.github.io/novatech_preview/ (and `https://pracchisharma.github.io/novatech_preview/` if GitHub Pages is enabled, or open `github-pages/index.html` locally without PHP/MySQL).

---

## Tech Stack & Project Structure

| Component | Version / Details |
| :--- | :--- |
| **WordPress** | `7.2` (requires PHP `7.4+`) |
| **Active Theme** | **Astra** (`4.14.4`) |
| **Active Plugins** | **Elementor** (`4.4.3`), **Ultimate Addons for Elementor** (`2.9.9`), **Formidable Forms** (`7.2`) |
| **Database** | MySQL / MariaDB (`prachidb`, prefix `wp_`) |

```text
├── wordpress/                  # Full WordPress application
│   ├── wp-config.php           # Database & dynamic URL configuration
│   ├── .htaccess               # Apache rewrite rules (RewriteBase /wordpress/)
│   └── wp-content/
│       ├── mu-plugins/
│       │   ├── site-enhancements.php   # Fixed header offset, smooth scroll & copyright year
│       │   └── tunnel-url-adapter.php  # Dynamic host URL rewriting for tunnel previews
│       ├── plugins/            # Elementor, UAE, Formidable Forms, Contact Form 7, etc.
│       ├── themes/             # Astra + default WordPress themes
│       └── uploads/            # Site media & Elementor generated CSS
├── database/
│   └── prachidb.sql            # Full MySQL database dump
└── README.md                   # This setup guide
```

> **Note:** All WordPress pages, Elementor layouts, menus, and custom CSS are included in `database/prachidb.sql`.

---

## Local WordPress Setup (XAMPP)

### 1. Install Prerequisites
- Install **XAMPP** (Apache + PHP `7.4+` + MySQL/MariaDB): https://www.apachefriends.org/

### 2. Place the WordPress Files
1. Copy the `wordpress/` folder into your XAMPP web root:
   - **Windows:** `C:\xampp\htdocs\wordpress`
   - **macOS / Linux:** `/Applications/XAMPP/htdocs/wordpress` or `/opt/lampp/htdocs/wordpress`
2. Open **XAMPP Control Panel** and start **Apache** and **MySQL**.

### 3. Import the Database (`prachidb`)
1. Open **phpMyAdmin** at `http://localhost/phpmyadmin/`.
2. Create a new database named **`prachidb`** (collation: `utf8mb4_unicode_ci`).
3. Select `prachidb` → click **Import** → choose `database/prachidb.sql` → click **Go**.
   *(Alternatively, from the MySQL CLI: `mysql -u root prachidb < database/prachidb.sql`)*

### 4. Configure the Database User
`wordpress/wp-config.php` is configured with:

- `DB_NAME`: `prachidb`
- `DB_USER`: `prachidb 1`
- `DB_PASSWORD`: `rootal`
- `DB_HOST`: `localhost`

You can use **either** option below:

- **Option A — Create the matching MySQL user** *(no file edits needed)*:
  Run this SQL in phpMyAdmin (**SQL** tab) or MySQL CLI:
  ```sql
  CREATE USER IF NOT EXISTS 'prachidb 1'@'localhost' IDENTIFIED BY 'rootal';
  GRANT ALL PRIVILEGES ON prachidb.* TO 'prachidb 1'@'localhost';
  FLUSH PRIVILEGES;
  ```
- **Option B — Use XAMPP's default `root` user**:
  Edit `wordpress/wp-config.php` and set:
  ```php
  define( 'DB_USER', 'root' );
  define( 'DB_PASSWORD', '' );
  ```

### 5. View the Site & WordPress Admin
- **Website:** http://localhost/wordpress/
- **WordPress Admin:** http://localhost/wordpress/wp-admin/
  - **Admin username:** `prachi_admin`
  - If you need to reset the admin password locally, open **phpMyAdmin → `prachidb` → `wp_users`**, edit `prachi_admin`, enter a new password in `user_pass`, choose **`MD5`** in the Function dropdown, and save.

---

## Troubleshooting

- **Different folder name or port (e.g., `http://localhost:8080/my-site`):**
  1. Update `siteurl` and `home` in the `wp_options` table inside `prachidb` to match your URL.
  2. Update `RewriteBase` and `RewriteRule` in `wordpress/.htaccess` to match your subpath.
- **Images or styles show old/broken URLs after changing domains:**
  In WordPress Admin, go to **Elementor → Tools → Replace URL** (or clear `_elementor_element_cache` in `wp_postmeta` and regenerate CSS under **Elementor → Tools → Regenerate Files & Data**).
- **XAMPP MySQL fails with Aria checksum error (`Got error 176 ... from storage engine Aria`):**
  Run `REPAIR TABLE mysql.global_priv, mysql.db, mysql.tables_priv;` as `root` in MySQL.
