# BrandList — Academic Documentation

**Project:** BrandList – "All Brands. One List."
**Course:** BSCS / Advanced Database Management Systems (ADBMS)
**Stack:** PHP 8.1+ · MongoDB Community Server · XAMPP (Apache) · Composer (`mongodb/mongodb`)
**Demo:** `http://localhost/BrandList` (no live hosting needed for the demonstration)

---

## 1. Problem Statement

Shoppers who want to find a sale must open many different brand websites one by one — Sapphire, Khaadi, Bata, food chains and others each have their own site, and there is no single place to compare their discounts. There is also no easy way to save favourite brands, compare offers side by side, or filter deals by category, discount size and expiry.

**BrandList solves this** by keeping a single MongoDB database of brands from all over the world and their deals, and presenting them in one searchable, filterable list — with a link to each brand's official website for the actual purchase.

## 2. Functional Requirements

| ID | Requirement |
|---|---|
| FR1 | Browse all brands with logo, name, category and description. |
| FR2 | Search brands by name and filter by category. |
| FR3 | View 9 categories; clicking one lists ALL its brands. The homepage circle menu shows every category as a circular tile. |
| FR3a | Category sale banners: a horizontal strip of banner cards, one per category with an active sale; the % shown is the highest active demo discount in that category, and clicking a banner opens the category page. |
| FR3b | "Check Sale" button: on a brand card and on brand details when the brand has an active deal AND a verified official sale page (`sale_url`); it opens the brand's sale page, not the homepage. |
| FR3c | Featured brands: brands flagged `is_featured` (Muntaha Jewellery first, then 7 more) shown in the homepage Featured Brands section; the flag is managed in the admin brand form. |
| FR4 | View active deals with discount %, title, dates and deal link; expired deals in a separate section. |
| FR5 | Filter deals by category, highest discount and expiring soon. |
| FR6 | Search brands, categories and deal titles; filter by min/max discount and active-only; sort A–Z / highest discount; pagination. |
| FR7 | User signup/login/logout with hashed passwords and role-based access. |
| FR8 | Wishlist: add/remove/view saved brands (login required, no duplicates). |
| FR9 | Compare up to 3 deals in a table; highest discount highlighted. |
| FR10 | User dashboard: profile, wishlist count, saved brands, recently viewed brands. |
| FR11 | Brand details: deals, reviews; logged-in users can add a review (rating 1–5). |
| FR12 | Newsletter subscribe; contact form saved to the database. |
| FR13 | Admin panel: dashboard statistics, CRUD for brands/categories/discounts, activate/deactivate deals, user + role management. |
| FR14 | First admin created only via a one-time setup page (no hardcoded password). |
| FR15 | All demo deals clearly labelled as demo/sample data. |

## 3. Non-Functional Requirements

- **Performance:** indexed queries for the hot paths (brands by category, active deals); measured with `explain("executionStats")` (see §9).
- **Security:** CSRF tokens, output escaping, server-side validation, password hashing, session regeneration on login, admin-only routes checked on the server.
- **Usability:** responsive design (desktop / tablet / mobile), consistent visual identity, no dead buttons.
- **Honesty:** no invented live discounts; demo data is labelled; official website URLs verified before seeding.
- **Maintainability:** simple, readable PHP with comments, one shared stylesheet, reusable includes.

## 4. Database Design

Database: **`brandlist_db`** (MongoDB). Collections: `users`, `brands`, `categories`, `discounts`, `reviews`, `wishlists`, `newsletter_subscribers`, `contact_messages`.

Seed data: **9 categories, 50 brands, 28 demo deals (25 active + 3 expired)**. Brand documents also carry `is_featured` (boolean — the homepage Featured Brands section shows Muntaha Jewellery first, then the other flagged brands) and `sale_url` (the brand's verified official sale page; the "Check Sale" button shows only when a `sale_url` exists AND the brand has an active deal).

### 4.1 Collections, documents, ObjectId

MongoDB stores data as **documents** (JSON-like BSON objects) grouped into **collections** — the NoSQL equivalent of tables + rows, but schema-flexible. Every document has a unique **`_id`** of type **ObjectId** (a 12-byte value: timestamp + machine + process + counter), generated automatically when a document is inserted.

### 4.2 References vs embedding

| Decision | Choice | Why |
|---|---|---|
| `brands.category_id` → `categories._id` | **Reference** | Categories are shared by many brands and change independently; embedding a copy in every brand would duplicate data and go stale. |
| `discounts.brand_id` → `brands._id` | **Reference** | A brand has many deals over time; deals are queried, sorted and filtered on their own. |
| `reviews` as a separate collection (user_id + brand_id) | **Reference** | Reviews grow without bound; embedding them inside the brand document would make it huge and slow to update. |
| `wishlists` as a separate collection (user_id + brand_id) | **Reference** | Many-to-many relationship (users ↔ brands); a separate collection with a unique compound index enforces "no duplicates". |
| Brand `logo` (initial + colour) | **Embedded** | Small, fixed, always needed together with the brand — embedding avoids an extra lookup. |
| `newsletter_subscribers`, `contact_messages` | Standalone | No relationship to other collections. |

Rule of thumb used here: **embed** small data that belongs to one parent and is always read together; **reference** data that is shared, large, or queried on its own.

### 4.3 Relationships (summary)

- One **category** → many **brands** (1:N).
- One **brand** → many **discounts** (1:N) and many **reviews** (1:N).
- One **user** → many **wishlists** / **reviews** (1:N); wishlist is M:N between users and brands via the `wishlists` collection.

## 5. CRUD Operations

All CRUD is done through the official `mongodb/mongodb` PHP library (and the admin panel UI):

| Operation | Example (PHP) | Where |
|---|---|---|
| **Insert** | `$db->brands->insertOne([...])` | admin/brands.php, signup.php, reviews, newsletter |
| **Find** | `$db->brands->find(['category_id' => $id])` | every listing page |
| **Update** | `$db->discounts->updateOne(['_id' => $id], ['$set' => [...]])` | admin edit forms, activate/deactivate |
| **Delete** | `$db->brands->deleteOne(['_id' => $id])` (+ cascade: its deals/wishlists/reviews) | admin delete buttons |

Equivalent mongosh commands are in `database/sample-data.js` and `database/advanced-queries.js`.

## 6. Advanced Queries

Implemented and runnable in `database/advanced-queries.js`:

1. All clothing brands (find category id, then brands by `category_id`).
2. Discounts above 30% (`discount_percentage: { $gt: 30 }`).
3. Active discounts (`status: active` + `start_date <= now <= end_date`).
4. Deals expiring soon (`end_date` within the next 7 days).
5. Highest discount (`sort({ discount_percentage: -1 }).limit(1)`).
6. Brands by name (case-insensitive `$regex`).
7. Brands without active discounts (`distinct` brand ids with active deals, then `$nin`).
8. Reviews for a brand (`$match` + `$lookup` users + `$unwind` + `$project`).

## 7. Aggregation Pipelines

Implemented and runnable in `database/aggregation.js`, using `$match`, `$group`, `$sort`, `$lookup`, `$project`, `$unwind`:

1. Total brands in each category.
2. Average discount per category.
3. Highest discount per category.
4. Total active discounts.
5. Most popular categories by brand count (top 3).
6. Number of reviews per brand (with average rating).

The admin dashboard uses pipeline 1 live (`$lookup` + `$project` + `$sort`).

## 8. Schema Validation

`database/validation.js` applies **JSON Schema validators** (`$jsonSchema` via `collMod`) to `users`, `brands`, `categories`, `discounts` and `reviews`:

- `brand_name` required; `website` must match `^https?://`.
- `email` must match a valid email pattern.
- `discount_percentage` must be an integer 0–100.
- `rating` must be an integer 1–5.
- Required fields and correct BSON types enforced at the database level — a bad document is rejected even if a form bug tries to insert it.

Try it: inserting a discount with `discount_percentage: 150` fails with a validation error.

## 9. Indexing & Performance Comparison

Indexes (`database/indexes.js`): unique `users.email`, unique `brands.slug`, unique `categories.slug`, unique compound `wishlists(user_id, brand_id)`, `brands.category_id`, `discounts.brand_id`, compound `discounts(status, end_date)`, `discounts.discount_percentage` (desc), `reviews(brand_id, created_at)`, unique `newsletter_subscribers.email`.

**Method** (`database/performance-tests.js`): run the "all brands in Clothing & Fashion" query with `explain("executionStats")` first with the `brands_category_id` index dropped, then with it created. Record:

| Metric | Before indexing | After indexing |
|---|---|---|
| executionTimeMillis | (record from your run) | (record from your run) |
| totalDocsExamined | all brands (COLLSCAN) | only matching brands (IXSCAN) |
| totalKeysExamined | 0 | = nReturned |
| nReturned | same in both runs | same in both runs |
| Winning stage | COLLSCAN | IXSCAN on `brands_category_id` |

Expected result: after indexing, `totalDocsExamined` drops to (almost) `nReturned` and the winning stage changes from `COLLSCAN` to `IXSCAN`. Fill the table with your own measured numbers — do not copy numbers from anywhere else.

## 10. Test Cases

| # | Test | Expected result |
|---|---|---|
| T1 | Signup with an existing email | Rejected: "already exists". |
| T2 | Signup with password ≠ confirm password | Rejected: "Passwords do not match". |
| T3 | Signup with invalid email | Rejected: "valid email address". |
| T4 | Login with wrong password | Rejected: "Incorrect email or password". |
| T5 | Add a brand with an empty name | Rejected by server-side validation. |
| T6 | Add a deal with discount 150 | Rejected (0–100) by PHP and by the DB validator. |
| T7 | Add a deal with end date before start date | Rejected: "end date after start date". |
| T8 | Add a deal with an invalid URL | Rejected by `filter_var` URL validation. |
| T9 | Add the same brand to the wishlist twice | Second add removes it (toggle); DB unique index also blocks duplicates. |
| T10 | Compare a 4th deal | Rejected: "up to 3 deals". |
| T11 | Open `/admin/dashboard.php` while logged out | Redirected to admin login. |
| T12 | Open `/wishlist.php` while logged out | Redirected to login. |
| T13 | Demote the last admin / delete own account | Blocked with an error message. |
| T14 | Open `admin/setup.php` after an admin exists | Refused: "already exists". |
| T15 | Submit a form with a missing/expired CSRF token | Rejected: "Security check failed". |
| T16 | MongoDB stopped, open any page | Friendly "Database connection failed" page (no stack trace). |
| T17 | Search for a nonsense keyword | "No Results Found" message shown. |
| T18 | Insert a review with rating 6 via mongosh | Rejected by the reviews JSON Schema validator. |

## 11. Conclusion

BrandList delivers a complete, working worldwide brands-and-deals platform on PHP + MongoDB: real CRUD, real search/filter/compare/wishlist flows, a real admin panel, and the full ADBMS syllabus implemented practically — data modelling, advanced queries, aggregation, schema validation, indexing and measured performance comparison. The demo runs entirely on localhost, needs no live hosting, and every seeded deal is honestly labelled as demo data.

## 12. Future Enhancements

1. **Going live** — host on a PHP + MongoDB host, point a domain at it, set `MONGO_URI` in `.env`.
2. **Deal verification workflow** — admin uses web search (or an assistant) to check which sales are currently live, confirms them on the brand's official site, then updates the deal and link in the admin panel; expired deals auto-move to the expired section by date.
3. **Monetisation** — Google AdSense once the live site has real traffic (needs a live domain, privacy policy and AdSense approval), or a subscription model (e.g. premium deal alerts) later.
4. **Deal alerts** — email users when a wishlisted brand posts a new deal.
5. **Brand logos** — real favicon logos with monogram fallback (done 2026-11-16, expanded 2026-11-17: 45 of 50 brands show a real logo; 5 keep a monogram because their favicon is unreadable or missing — Muntaha Jewellery, Metro Shoes, Pizza Hut, Medora, Luscious); a future step is uploading higher-resolution logos via the admin panel.
6. **Ratings summary** — show average rating on brand cards; helpful-vote on reviews.
