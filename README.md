# DIVINGEMS.com — Luxury Haute Jewellery & Sacred Gemstones Ecommerce Platform

> **GEMS · JEWELS · DIVINE**  
> Complete self-hosted PHP & MySQL ecommerce website and administrative portal built to strict visual and functional specifications.

---

## 1. Architectural Overview

DIVINGEMS.com is architected with modern, maintainable **PHP 8.3** and **MySQL 8.0+** using the **Laravel 12** enterprise web framework.

### Technology Stack
- **Backend**: PHP 8.3+ with `pdo_mysql`, `mysqli`, `gd`, `mbstring`, `openssl`.
- **Database**: MySQL 8.0+ (`utf8mb4_unicode_ci`).
- **Frontend**: Clean semantic HTML5, CSS3 design token system, vanilla JavaScript (zero heavy JS framework bloat, instant page rendering).
- **Typography**: Google Fonts — *Cormorant Garamond* (headings/display) and *Plus Jakarta Sans* (body text).
- **Design Tokens**: Charcoal Black (`#141414`), Antique Gold (`#A67C37` / `#D4AF37`), Alabaster Ivory (`#FBF8F3`).
- **No Third-Party Paid Builders**: 100% open-source, vendor-neutral code.

---

## 2. Strict Visual & Design Compliance

Every page and interaction has been reproduced faithfully from the approved visual references in `./DIVIGEMS-References/`:

1. **Homepage (`01-homepage.png`)**:
   - Brand header with gold sun emblem and dropdown menus.
   - Scorpio celestial hero showcase with gold CTA button.
   - 4 Collection cards (*Natural Gemstones*, *Zodiac Bracelets*, *Gold & Silver*, *Sacred Essentials*).
   - 4 Featured product cards with *VIEW DETAILS →*.
   - 12-sign interactive zodiac carousel with symbols.
   - Editorial journal preview cards.
   - 3-column community connect cards (*Instagram*, *YouTube*, *Facebook*).
   - Atelier newsletter subscription bar and 5-column footer.

2. **Product Details (`02-product-details.png` & `07-Product-Description.png`)**:
   - Master layout strictly follows `07-Product-Description.png`.
   - Multi-angle thumbnail gallery with active border highlight.
   - "Price on request" badge and size pill selection (`16 cm`, `18 cm`, `20 cm`).
   - Validated Enquiry modal with automated reference generation (`ENQ-XXXX`).
   - Tabbed specifications table, macro zoom gemstone photograph, and gemstone care guide.
   - "Complete your collection" carousel with manual admin ordering priority.
   - Privacy-isolated "Recently viewed" visitor history.

3. **Journal & Editorial Hub (`03-blog-articles.png`)**:
   - Category filter pills (*All Stories*, *Articles*, *Guides*, *Traditions*, *Jewellery Care*).
   - Instant search bar and featured Capricorn zodiac editorial.
   - 6-story grid with type badges (*GUIDE*, *ARTICLE*, *JOURNAL*) and read times.
   - Clean, numbered pagination.

4. **Single Article & Community (`04-article-social.png`)**:
   - Care guide layout with high-resolution original jewelry photograph.
   - Sticky gold-bordered *"IN THIS STORY"* table of contents with anchor links.
   - Dark `#1C1C1C` Community section with authentic channel links.
   - Related editorial stories.

5. **Admin Portal (`06-admin-dashboard.png`)**:
   - Authenticated `/admin` dashboard matching the dark charcoal sidebar and alabaster cards.
   - Live database-driven counters (Products: 24, Orders: 12+, Articles: 8 published / 2 drafts, Enquiries: 16+).
   - Exact table rows (`#DG-1003`, `#DG-1002`, `#DG-1001`) with live status badges.
   - 6 Quick Actions (*Add Product*, *Add Article*, *Upload Media*, *Edit Slider*, *Social Links*, *Create Coupon*).
   - Content & Publishing overview and Collection overview with thumbnails.
   - Store Setup compliance bar.

---

## 3. Inventory & Authenticity Standard

- **Original Photography**: Extracted from approved design mockups and actual atelier photography in `./Products/`.
- **Authentic Gemstone Laboratory Reports**: Includes genuine certificates issued to Divingems.com by **Cambay Gemmological Lab** (CGL Report G968489 for Natural Rose Quartz 92.09 Cts, and CGL Report G968512 for Mulank 9 Multi Crystal 111.00 Cts).
- **Price on Request Guard**: Products with "Price on request" cannot be added to a shopping cart with zero cost. They strictly route through the validated enquiry engine.
- **Safety Lock on Subscriptions**: Automated reminder daemons remain strictly disabled until live SMTP or SMS gateways are configured by the administrator.

---

## 4. Installation & Setup Instructions

### Prerequisites
- PHP 8.2 or 8.3 (with `pdo_mysql`, `gd`, `mbstring`, `fileinfo`)
- MySQL 8.0+ or MariaDB 10.4+
- Composer 2.x

### Step-by-Step Setup

1. **Clone or Extract Repository**:
   ```bash
   cd "d:\AI WEBSITES\DIVIGEMS"
   ```

2. **Install PHP Dependencies**:
   ```bash
   composer install
   ```

3. **Configure Environment File**:
   Copy `.env.example` to `.env`:
   ```bash
   cp .env.example .env
   ```
   Generate application encryption key:
   ```bash
   php artisan key:generate
   ```

4. **Configure MySQL Database in `.env`**:
   ```ini
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=divigems_db
   DB_USERNAME=root
   DB_PASSWORD=
   ```

5. **Run Migrations & Seed Reference Catalogue**:
   ```bash
   php artisan migrate:fresh --seed
   ```
   *This seeds 24 initial catalog pieces, 16 categories, 12 zodiac signs, 10 editorial articles, 12 verified demo orders, 16 client enquiries, store settings, and active vouchers.*

6. **Launch Local Development Server**:
   ```bash
   php artisan serve --port=8000
   ```
   Visit the public boutique: [http://localhost:8000](http://localhost:8000)

---

## 5. Administrative Access & Credentials

- **Admin Login URL**: [http://localhost:8000/admin/login](http://localhost:8000/admin/login)
- **Email**: `admin@divingems.com`
- **Password**: `AdminPassword123!`

---

## 6. Public & Admin Sitemap

| Scope | URL | Description |
|---|---|---|
| Public | `/` | Homepage matching `01-homepage.png` |
| Public | `/collections` | Complete product catalogue with category & zodiac filters |
| Public | `/collection/{slug}` | Filtered collection view |
| Public | `/product/{slug}` | Product details matching `07-Product-Description.png` |
| Public | `/journal` | Editorial magazine matching `03-blog-articles.png` |
| Public | `/journal/{slug}` | Article story matching `04-article-social.png` |
| Public | `/cart` | Client shopping bag & voucher application |
| Public | `/checkout` | Order placement with insured shipping calculation |
| Public | `/order/track` | Customer order status verification |
| Admin | `/admin` | Administrative dashboard matching `06-admin-dashboard.png` |
| Admin | `/admin/products` | Catalog inventory, variants, specifications & photos |
| Admin | `/admin/related-products` | Manual related piece ordering priority engine |
| Admin | `/admin/products/import` | Structured CSV product importer |
| Admin | `/admin/orders` | Order management & status progression |
| Admin | `/admin/orders/{id}/invoice` | Print-ready A4 Tax Invoice / Receipt |
| Admin | `/admin/enquiries` | Bespoke gemstone quotation enquiries |
| Admin | `/admin/articles` | Editorial story and care guide CMS |
| Admin | `/admin/slider` | Homepage hero banners & showcases |
| Admin | `/admin/social` | Official social hub cards & URLs |
| Admin | `/admin/media` | Media library with alt text metadata |
| Admin | `/admin/settings` | Store profile, currency, GSTIN & sandbox gateways |
| Admin | `/admin/coupons` | Promotion codes & usage caps |
| Admin | `/admin/subscriptions` | Scheduled ritual reminders & channel safety lock |
| Admin | `/admin/activity` | Immutable administrator audit log |

---

## 7. Verification Artifacts & Visual Proof

High-resolution Chrome full-page screenshots are preserved in `public/screenshots/`:
- `public/screenshots/live_homepage_v2.png` (Matches `01-homepage.png` at 1024px)
- `public/screenshots/live_product_detail.png` (Matches `07-Product-Description.png` at 1058px)
- `public/screenshots/live_journal.png` (Matches `03-blog-articles.png` at 1058px)
- `public/screenshots/live_article_social.png` (Matches `04-article-social.png` at 897px)
- `public/screenshots/live_admin_dashboard.png` (Matches `06-admin-dashboard.png` at 1568px)
- `public/screenshots/live_invoice.png` (Print-ready Tax Invoice)

---

## 8. License

Open-source under the [MIT License](LICENSE). Built for DIVINGEMS.com.
