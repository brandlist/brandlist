# BrandList — All Brands. One List.

> **Asaan tareeqa:** `GUIDE.txt` parho aur `START.bat` chalao.
> Composer chalane ki zaroorat nahi (vendor/ pehle se shamil hai),
> .env tayyar hai, aur database browser mein `install.php` khol kar
> ek click se ban jata hai — mongosh ki commands nahi chalani.
> Neeche wali purani installation sirf maloomat ke liye hai.

BrandList brings together the brands you love and the offers worth your time — all in one beautiful list. Visitors explore local labels and global icons side by side, search any brand in the world (found live through the API and added to the list), discover the latest deals, save favourites to a wishlist and compare up to three deals side by side.

Built with **PHP + MongoDB** — MongoDB is the only database. No MySQL anywhere.

> **Honest data note:** deals flagged `is_demo: true` in the database are unverified records with no real coupon codes. The admin verifies every real offer on the brand's official website before publishing it as a live deal.

---

## Features

- **Home page** — hero, circle menu of all categories, category sale banners, latest deals, featured brands (including Muntaha Jewellery), why-choose-us, browse categories, newsletter subscribe.
- **Circle menu** — a swipeable row of circular category tiles (icon + name) directly under the hero; each tile opens that category's brand list. CSS scroll-snap, no JavaScript, with a "Swipe for more →" hint on small screens.
- **Category sale banners** — a horizontal strip of wide banner cards, one per category with an active sale; the % shown is always the highest active discount in that category. Clicking a banner opens the category page.
- **Check Sale button** — on a brand card (and on brand details) when the brand has an active deal AND a verified official sale page (`sale_url`); it opens the brand's real sale page, not the homepage.
- **Featured brands** — brands flagged `is_featured` in the seed data (Muntaha Jewellery first, then 7 more); the admin can toggle the flag in the brand form.
- **All Brands** — search box + category filter, brand cards with real brand logos (monogram fallback).
- **Categories** — 9 categories from MongoDB; clicking one lists ALL its brands.
- **Latest Deals** — active deals + a separate expired-deals section; filters for category, highest discount and expiring soon.
- **Brand Details** — description, official website link, "Check Sale" button when applicable, active/expired deals, user reviews (logged-in users can add one).
- **Search** — brand names, categories and deal titles; min/max discount, active-only, sort by highest discount or A–Z; pagination; "No Results Found" message.
- **Worldwide Brand Search (API)** — search any brand in the world (Nike, Zara, Apple...). If it is not in MongoDB yet, the site fetches it from free keyless APIs (Wikidata + Wikipedia, logo via the brand's official domain), saves it into MongoDB with `source: 'api'`, and shows it as a normal brand card with an "International" badge. Next time it loads straight from the database. No paid server and no API key required; an optional free Brandfetch key (`BRANDFETCH_CLIENT_ID` in `.env`) improves name matching. Live discount percentages are not provided by any API — deals are still verified by the admin, and the brand card links to the official website.
- **Auth** — signup/login/logout, `password_hash` / `password_verify`, secure sessions, role-based access (admin / user).
- **User Dashboard** — profile info, wishlist count, saved brands, recently viewed brands.
- **Wishlist** — stored in MongoDB, no duplicates (unique index on user + brand).
- **Compare Deals** — up to 3 deals in a table; the highest discount is highlighted.
- **Admin Panel** — dashboard stats (via aggregation), full CRUD for brands, categories and discounts, activate/deactivate deals, user list + role management with safety guards (never demote/delete the last admin or yourself). The brand form also manages the featured flag and the brand's sale-page URL.
- **First-admin setup** — `admin/setup.php` works only while no admin exists. **No hardcoded admin password anywhere.**
- **Security** — CSRF tokens on all state-changing forms, output escaping (`htmlspecialchars`), server-side validation, URL validation, `.env` for configuration.

## Tech Stack

| Layer | Technology |
|---|---|
| Language | PHP 8.1+ |
| Database | MongoDB Community Server (database `brandlist_db`) |
| PHP driver | Official MongoDB PHP extension + Composer package `mongodb/mongodb` ^1.16 |
| Frontend | HTML5, CSS3, JavaScript (no framework), Playfair Display + Poppins |
| Server | XAMPP (Apache) on Windows, `localhost/BrandList` |

## Website Structure

```
BrandList/
├── index.php, brands.php, categories.php, deals.php, brand-details.php
├── search.php, login.php, signup.php, logout.php, wishlist.php
├── compare.php, dashboard.php, about.php, contact.php, newsletter.php
├── config/db.php                 # MongoDB connection (reads .env)
├── includes/                     # header, footer, auth, functions, card partials
├── admin/                        # login, setup, dashboard, brands, categories, discounts, users
├── api/                          # wishlist + compare JSON endpoints
├── assets/css/style.css          # one shared stylesheet
├── assets/js/main.js             # mobile menu, wishlist/compare toggles, toasts
├── assets/images/                # local SVG only (no hotlinked images)
├── database/                     # setup.js, sample-data.js, indexes.js, validation.js,
│                                 # advanced-queries.js, aggregation.js, performance-tests.js
├── docs/                         # ACADEMIC_DOCUMENTATION.md, VIVA_QA.md
├── composer.json, .env.example, .gitignore, README.md
└── vendor/                       # created by Composer (not in Git)
```

## Installation (Windows / XAMPP) — in order

### 1. Prerequisites
- **XAMPP** installed (Apache + PHP 8.1 or newer). Start **Apache** from the XAMPP Control Panel.
- **MongoDB Community Server** installed and running (Windows Service, or run `mongod`).
- **Composer** installed.
- **PHP MongoDB extension**: download the matching `php_mongodb.dll` from https://pecl.php.net/package/mongodb, copy it to `C:\xampp\php\ext\`, and add `extension=mongodb` to `C:\xampp\php\php.ini`. Restart Apache. Verify with `php -m` (should list `mongodb`).

### 2. Copy the website
Copy the `BrandList` folder to `C:\xampp\htdocs\BrandList`.

### 3. Install PHP dependencies
```bat
cd C:\xampp\htdocs\BrandList
composer install
```
This creates the `vendor/` folder with the `mongodb/mongodb` library.

### 4. Configure
```bat
copy .env.example .env
```
Defaults (`mongodb://127.0.0.1:27017`, database `brandlist_db`) work on a standard local setup — no change needed.

### 5. Create the database + load the starting data (run in this order)
```bat
mongosh < database\setup.js
mongosh < database\sample-data.js
mongosh < database\indexes.js
mongosh < database\validation.js
```
This creates the categories, brands, deals, reviews and newsletter data the site starts with.

### 6. Create the first admin
Open `http://localhost/BrandList/admin/setup.php`, fill in name/email/password, submit. The page refuses to run again once an admin exists.

### 7. Run the site
Open `http://localhost/BrandList` in the browser.

Optional database scripts (after seeding):
```bat
mongosh < database\advanced-queries.js
mongosh < database\aggregation.js
mongosh < database\performance-tests.js
```

## Database Collections

| Collection | Purpose |
|---|---|
| `users` | name, email, hashed password, role (admin/user) |
| `brands` | name, slug, description, category reference, logo (real favicon logo + monogram fallback), official website, sale-page URL (`sale_url`), featured flag (`is_featured`), location |
| `categories` | name, slug, description, icon key |
| `discounts` | brand reference, title, discount %, coupon, start/end dates, source URL, status, `is_demo` |
| `reviews` | user + brand references, rating 1–5, comment |
| `wishlists` | user + brand references (unique pair) |
| `newsletter_subscribers` | email |
| `contact_messages` | name, email, message |

Relationships use **ObjectId references** (brands → categories, discounts → brands, reviews/wishlists → users + brands). See `docs/ACADEMIC_DOCUMENTATION.md` for the full embedding-vs-referencing discussion.

## Testing Checklist

- [ ] Home page loads: hero, circle menu, category sale banners, featured brands, deals, categories, newsletter.
- [ ] Circle menu: all 9 categories show; clicking a tile lists that category's brands.
- [ ] Category sale banners: % matches the highest active deal in that category; clicking opens the category.
- [ ] "Check Sale" button: shows only on brands with an active deal + a sale_url (e.g. Muntaha Jewellery); opens the brand's sale page.
- [ ] Brands page: search + category filter work.
- [ ] Categories page: clicking a category lists only its brands.
- [ ] Deals page: filters work; expired deals appear in their own section.
- [ ] Search: brand/category/deal search, min-max discount, active-only, sorting, pagination, "No Results Found".
- [ ] Signup: duplicate email rejected; login works; wrong password rejected.
- [ ] Wishlist: add/remove, no duplicates, login required.
- [ ] Compare: max 3 deals, highest discount highlighted.
- [ ] Dashboard: saved brands + recently viewed brands show.
- [ ] Admin: login, stats, brand/category/deal CRUD, activate/deactivate, user roles.
- [ ] `mongosh < database/advanced-queries.js` and `aggregation.js` run cleanly.
- [ ] `mongosh < database/performance-tests.js` shows COLLSCAN → IXSCAN improvement.

## Going Live

The same code runs on any PHP + MongoDB host — copy the folder, set `MONGO_URI` in `.env` to the hosted database, and point the domain at it. Deals are then verified by the admin (search current sales, confirm on the brand's official site, update the deal in the admin panel). Monetisation options: Google AdSense (needs a live domain, real traffic and a privacy policy) or a subscription model (e.g. premium deal alerts) later.
