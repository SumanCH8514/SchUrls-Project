# SumanUrl (`SchUrls-Project`)

A full-featured, production-grade URL shortener, dynamic QR code generator, Bio Page builder, and link analytics SaaS platform built with PHP 8+, MySQL, and Cloudflare for SaaS support.

**Live Platform:** [https://url.sumanonline.com](https://url.sumanonline.com)  
**Maintained by:** [SumanOnline.Com](https://sumanonline.com)

---

## Key Features

- **Smart URL Shortening:** Custom aliases, password-protected links, link expiration, geo/device targeting, A/B rotation, and deep linking.
- **Dynamic QR Code Studio:** Real-time live preview, custom matrix/eye/frame styles, brand/favicon embedding, and PNG/SVG/PDF export (`endroid/qr-code`).
- **Bio Pages & Link-in-Bio:** Customizable mobile-ready profile pages with drag-and-drop widgets, themes, and custom domain mapping.
- **Real-Time Analytics:** Click tracking, referrers, countries, cities, devices, browsers, and UTM parameter support.
- **Branded Custom Domains (Cloudflare for SaaS):** Automatic Custom Hostname provisioning and edge SSL via Cloudflare API + optional Cloudflare Worker (`cloudflare-worker/custom-domains-worker.js`) for shared-hosting origin routing, with automated email notifications on domain add/delete.
- **Developer REST API & Docs:** Versioned `v3` REST API with dual-pane interactive documentation (`/developers`), masked API key toggle, and cURL/PHP/Node.js/Python/C# code samples.
- **Authentication & Security:** Email/password auth, Google OAuth 2.0 (with safe existing-account sign-in), 2FA (`sonata-project/google-authenticator`), CSRF protection, VirusTotal/Web Risk checks, and multi-provider CAPTCHA (`reCaptcha v3`, `reCaptcha v2`, `hCaptcha`, `Cloudflare Turnstile`).
- **Admin Control Panel:** Manage users, plans, payments (Stripe, PayPal, Mollie), pages, Help Center FAQs, blog posts, themes, and system settings.

---

## Tech Stack

- **Backend:** PHP 8.1+ (FastRoute, PDO/MySQL, PHPMailer, Monolog, PhpFastCache, Defuse PHP Encryption)
- **Frontend:** Bootstrap, Feather Icons, jQuery, Select2, responsive Light/Dark mode UI
- **Edge & Infrastructure:** Cloudflare for SaaS (Custom Hostnames), Cloudflare Workers, Apache / Nginx (`nginx.conf`, `.htaccess`)

---

## Project Structure

```text
├── app/
│   ├── config/           # App, API, boot, and CDN configuration
│   ├── controllers/      # Public, User, Admin, and REST API controllers
│   ├── helpers/          # Captcha, Cloudflare SaaS, Emails, GoogleAuth, QR, App helpers
│   ├── middleware/       # Auth, CheckDomain, ValidateCaptcha, DemoProtect, etc.
│   └── models/           # Database models
├── cloudflare-worker/    # Cloudflare Worker for custom hostname origin routing
├── core/                 # Framework core (Request, Http, Email, DB, View, Auth)
├── public/               # Web document root (index.php, static assets)
├── storage/
│   └── themes/default/   # Theme views (landing, auth, dashboard, admin, docs)
├── config.example.php    # Safe configuration template (copy to config.php)
├── composer.json         # PHP dependencies
├── nginx.conf            # Nginx rewrite rules
└── .htaccess             # Apache rewrite rules
```

---

## Getting Started

### Prerequisites

- **PHP 8.1+** with `pdo_mysql`, `curl`, `intl`, `gd`, `mbstring`, `openssl`, `json`
- **MySQL 5.7+ / MariaDB 10.3+**
- **Composer**

### Local Installation

1. **Clone the repository**
   ```bash
   git clone https://github.com/SumanCH8514/SchUrls-Project.git
   cd SchUrls-Project
   ```

2. **Install PHP dependencies**
   ```bash
   composer install --no-dev --optimize-autoloader
   ```

3. **Configure environment credentials**
   Copy `config.example.php` to `config.php` and fill in your database credentials and security tokens:
   ```bash
   cp config.example.php config.php
   ```
   > **Security Notice:** Never commit `config.php`, `.env`, API tokens, or database dumps to version control. All runtime secrets are excluded via `.gitignore`.

4. **Import the database & run locally**
   - Import your SQL schema into the MySQL database configured in `config.php`.
   - Start the PHP development server pointing to `public/`:
     ```bash
     php -S localhost:8000 -t public
     ```
   - Open [http://localhost:8000](http://localhost:8000).

---

## Cloudflare for SaaS (Custom Branded Domains)

1. Point a proxied DNS `A` record (e.g., `domains.yourdomain.com`) to your origin server IP and set it as the **Fallback Origin** under **Cloudflare → SSL/TLS → Custom Hostnames**.
2. Deploy `cloudflare-worker/custom-domains-worker.js` as a Cloudflare Worker with:
   - `PRIMARY_DOMAIN` = `yourdomain.com`
   - `FALLBACK_ORIGIN` = `domains.yourdomain.com`
   - `CF_WORKER_SECRET` = strong random secret
3. In **Admin Panel → Settings → Advanced Settings → Cloudflare for SaaS**, enable the integration and enter your **CNAME Target**, **Cloudflare Zone ID**, **Cloudflare API Token** (`Zone:SSL and Certificates:Edit`), and **Cloudflare Worker Secret**.

---

## Security Practices

- All database credentials, encryption keys, and third-party API secrets live exclusively in ignored local config (`config.php`) or backend database settings—never in client-side code or Git history.
- Outbound HTTPS requests use verified TLS with automatic CA bundle fallback (`vendor/composer/ca-bundle/res/cacert.pem`).
- All form submissions are protected with CSRF tokens and configurable CAPTCHA verification.

---

## License

See [LICENSE](LICENSE) for license details.
