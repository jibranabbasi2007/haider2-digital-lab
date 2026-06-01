# Haider-2 Digital Lab — Complete Website

**Business:** Haider-2 Digital Lab  
**Location:** Skardu, Gilgit-Baltistan, Pakistan  
**Type:** Wedding Photography Studio & Digital Lab  

---

## 📁 File Structure

```
haider2-digital-lab/
├── index.html          ← Homepage (hero slideshow + 42 wedding photos + filter)
├── gallery.html        ← Full gallery (48 photos, filter tabs, lightbox)
├── services.html       ← Services detail + pricing packages
├── about.html          ← About us, team, values, equipment
├── contact.html        ← Contact form + map + FAQ
├── booking.html        ← Full booking form with services selection
│
├── css/
│   └── style.css       ← Complete stylesheet (Gen Z dark aesthetic)
│
├── js/
│   ├── main.js         ← Loader, cursor, nav, counters, FAQ, scroll reveal
│   ├── home.js         ← Hero slideshow, photo category filter, lightbox
│   ├── gallery.js      ← Gallery filter + lightbox for gallery page
│   ├── contact.js      ← Contact form AJAX submit
│   └── booking.js      ← Booking form AJAX submit + validation
│
├── php/
│   ├── db.php              ← PDO database connection config
│   ├── contact.php         ← Contact form handler (saves to DB)
│   ├── booking.php         ← Booking form handler (saves to DB)
│   ├── admin_bookings.php  ← Admin panel: view/manage bookings
│   └── admin_messages.php  ← Admin panel: view/manage contact messages
│
└── sql/
    └── haider2_lab.sql ← Complete MySQL schema + seed data
```

---

## 🚀 Setup Instructions

### 1. Upload Files
Upload all files to your web hosting (e.g. cPanel public_html or a subdomain).

### 2. Create the Database
- Open **phpMyAdmin** on your hosting panel
- Click **Import** → select `sql/haider2_lab.sql` → click **Go**
- This creates the `haider2_lab` database with all tables and sample data

### 3. Configure Database Credentials
Edit `php/db.php` and update:
```php
define('DB_HOST', 'localhost');   // Usually 'localhost'
define('DB_USER', 'your_db_user');
define('DB_PASS', 'your_db_pass');
define('DB_NAME', 'haider2_lab');
```

### 4. Change Admin Password
Edit `php/admin_bookings.php` and `php/admin_messages.php`:
```php
$ADMIN_PASSWORD = 'YourStrongPassword2025';
```

### 5. Update Contact Info
Search and replace `+92 XXX XXXXXXX` with the real phone number across all HTML files.
Search and replace `92XXXXXXXXXX` with the real WhatsApp number (no + sign, no spaces).
Update the Google Maps embed in `contact.html` with the real embed URL.

### 6. Access Admin Panel
- Visit: `https://yoursite.com/php/admin_bookings.php`
- Enter your admin password

---

## 🎨 Design Features
- **Dark Gen Z aesthetic** — cinematic, mountain-inspired color palette
- **Custom cursor** — gold ring follower cursor
- **Animated loader** — percentage counter on page load
- **Hero slideshow** — 4 slides with auto-rotation
- **42 wedding photos** on homepage with 7 filter categories (Nikah, Baraat, Mehndi, Walima, Couple, Details)
- **48 photos** on gallery page with masonry layout + filter
- **Lightbox** — keyboard navigable (←→ arrow keys, ESC to close)
- **Scroll reveal animations** — elements animate as you scroll
- **Counter animation** — statistics count up when visible
- **Floating WhatsApp button** on all pages
- **Fully responsive** — mobile, tablet, desktop

---

## 📋 Pages

| Page | Description |
|------|-------------|
| `index.html` | Homepage: hero, 42 photos, services, about teaser, testimonials, CTA |
| `gallery.html` | Full portfolio with 48 photos, filter tabs, lightbox |
| `services.html` | Detailed services + 3-tier pricing packages |
| `about.html` | Studio story, team, values, equipment |
| `contact.html` | Contact form, map, FAQ accordion |
| `booking.html` | Full booking form with package selection |

---

## 🛠️ Tech Stack
- **Frontend:** Pure HTML5, CSS3 (CSS Variables, Grid, Flexbox), Vanilla JavaScript (ES6+)
- **Fonts:** Bebas Neue (headings), DM Sans (body), Cormorant Garamond (accents) — Google Fonts
- **Backend:** PHP 8.0+ with PDO (prepared statements, no SQL injection)
- **Database:** MySQL / MariaDB
- **No frameworks** — zero dependencies, pure code, fast loading

---

## 📞 Support
Replace all placeholder content (phone numbers, email, WhatsApp link, map embed) with the real business information before going live.

© 2025 Haider-2 Digital Lab, Skardu. All rights reserved.
