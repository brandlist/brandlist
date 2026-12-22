# BrandList — Viva Questions & Answers

Short, easy answers for the project demonstration. Each answer is 2–4 lines — enough to explain, short enough to remember.

---

### 1. What is BrandList?
BrandList ("All Brands. One List.") is a curated brands-and-deals platform. Users browse beloved labels and global icons, find their latest deals, search and filter, save favourites and compare offers in one place.

### 2. Which technologies did you use, and why?
PHP 8 for the backend, MongoDB for the database, HTML/CSS/JavaScript for the frontend, running on XAMPP (Apache) on localhost. MongoDB was chosen because the project is for the Advanced DBMS course and the data (brands, deals, reviews) fits a flexible document model.

### 3. Why MongoDB instead of MySQL?
MongoDB stores data as flexible JSON-like documents, so a brand, a deal or a review can have different fields without changing a table schema. It also has powerful aggregation pipelines, which this project demonstrates.

### 4. What is a collection and a document?
A **collection** is like a table — a group of related records (e.g. `brands`). A **document** is one record inside it (one brand), stored as a JSON-like object with fields.

### 5. What is an ObjectId?
A unique 12-byte identifier MongoDB generates for every document's `_id` field. It contains a timestamp, machine id, process id and a counter, so ids are unique across servers.

### 6. How are collections related in your project?
Through **ObjectId references**: a brand stores `category_id` (the id of its category), a discount stores `brand_id`, and a review/wishlist row stores `user_id` + `brand_id`. The PHP code looks up the related document by that id.

### 7. Embedding vs referencing — what did you choose?
Small data that always belongs to one parent is **embedded** (the brand's monogram logo lives inside the brand document). Shared or growing data is **referenced** (deals and reviews are separate collections), because embedding them would make brand documents huge and duplicate data.

### 8. What CRUD operations did you implement?
**Create** (admin adds a brand/deal, user signs up, writes a review), **Read** (every listing/search page), **Update** (admin edits, activate/deactivate a deal, change a user role) and **Delete** (admin deletes brands/deals/users, user removes a wishlist item).

### 9. How does the search work?
The search page builds a MongoDB query from the keyword: a case-insensitive `$regex` on brand names and descriptions, plus a match on category names. Deal search adds min/max discount, an active-only date filter, and sorting by highest discount or A–Z, with pagination.

### 10. How do you know if a deal is active or expired?
By dates, not by hand: a deal is active only when `status = active` AND today is between `start_date` and `end_date`. If `end_date` has passed, it is expired and moves to the expired section automatically.

### 11. What is an aggregation pipeline?
A chain of stages that processes documents step by step — e.g. `$match` (filter), `$lookup` (join another collection), `$group` (summarise), `$sort`, `$project` (choose fields). This project has 6 reports, e.g. average discount per category and brands per category.

### 12. What does `$lookup` do?
It joins documents from another collection — the MongoDB equivalent of a SQL JOIN. Example: joining discounts with brands to compute the average discount per category.

### 13. What is schema validation?
Rules stored in the database itself (`$jsonSchema`) that reject bad documents — e.g. a discount percentage must be an integer from 0 to 100, a rating must be 1–5, an email must match a valid pattern. It protects the data even if a form has a bug.

### 14. What indexes did you create, and why?
Unique indexes on `users.email`, `brands.slug`, `categories.slug` and the wishlist pair `(user_id, brand_id)` to prevent duplicates; plus `brands.category_id`, `discounts.brand_id` and a compound `discounts(status, end_date)` index to speed up the most common queries.

### 15. How did you test performance?
With `explain("executionStats")` in `database/performance-tests.js`: the same query was run before and after creating an index. After indexing, `totalDocsExamined` drops to almost `nReturned` and the plan changes from `COLLSCAN` (full scan) to `IXSCAN` (index scan).

### 16. How are passwords stored?
Never in plain text. Signup uses PHP `password_hash()` (bcrypt), login checks with `password_verify()`. The database only ever holds the hash.

### 17. What is CSRF protection and how did you implement it?
CSRF is an attack where a malicious site submits a form on a logged-in user's behalf. Every state-changing form carries a random token stored in the session (`csrf_field()`), and the server rejects the request if the token does not match (`csrf_check()`).

### 18. How do you prevent XSS?
All data coming from the database or users is printed through `htmlspecialchars()` via the `esc()` helper, so injected HTML/JavaScript is shown as harmless text instead of running.

### 19. How does the admin panel work?
Admins log in at `admin/index.php` (role must be `admin`). The dashboard shows counts and an aggregation (brands per category). Admins can add/edit/delete brands, categories and discounts, activate/deactivate deals, and view users or change their roles — every admin page checks the role on the server.

### 20. How is the first admin created?
Through `admin/setup.php`, which works **only while no admin exists**. After the first admin is created it refuses to run again. There is no hardcoded admin password anywhere in the code.

### 21. How does the wishlist prevent duplicates?
Two layers: the toggle API checks for an existing row first, and the database has a unique compound index on `(user_id, brand_id)`, so even a race condition cannot create a duplicate.

### 22. How does Compare Deals work?
The user adds up to 3 deals (stored in the PHP session); the compare page builds a table with brand, category, discount, coupon, expiry and deal link, and highlights the highest discount.

### 23. Where does the brand data come from? Is it live?
No — the data is **not scraped live** from brand websites. Brands and deals are stored in our own MongoDB (seeded by `database/sample-data.js` and managed in the admin panel). The "Visit Website" button is simply a link to the brand's official site, whose URL was verified before seeding.

### 24. Are the discounts on the site real?
The seeded deals are **demo/sample data**, clearly labelled "Demo" on the site. Real offers must be verified by the admin on the brand's official website before being published. The project never invents a live discount or a coupon code.

### 25. How would this go live and earn money later?
The same code runs on a PHP + MongoDB host with a domain — only `.env` changes. The admin would keep deals updated by checking current sales and verifying them on official sites. Earning options: Google AdSense once there is real traffic (needs a live domain and AdSense approval), or a subscription model later.

### 26. What would you improve next?
Deal alerts by email when a wishlisted brand posts a new deal, real brand logos (with permission), average ratings on brand cards, and a proper deal-verification workflow in the admin panel.


### 27. Sir ne kaha tha ke duniya ki har brand search mein show honi chahiye. Ye kaise kiya?
Search pehle apne MongoDB mein dekhti hai. Brand wahan na mile to website free API (Wikidata aur Wikipedia) se us brand ki maloomat, logo aur official website le aati hai, use MongoDB mein save kar deti hai (`source: 'api'`), aur normal brand card ki tarah show karti hai. Agli dafa wo brand database se foran milta hai. Is tarah database khud barhta rehta hai — jitni brands search hongi, utni add hoti jayengi.

### 28. Kya is API ke liye server ya paisay chahiye?
Nahi. API website ke andar se call hoti hai, is liye sirf internet chahiye — XAMPP par localhost mein bhi chalti hai. Wikidata/Wikipedia API bilkul free hain aur in ke liye API key bhi nahi chahiye. Agar chahen to Brandfetch ki free key `.env` mein laga kar matching aur behtar ki ja sakti hai, lekin ye lazmi nahi. Server/hosting sirf tab chahiye jab website ko online live karna ho.

### 29. Kya API se live discount bhi aa jata hai?
Nahi, aur ye imandari se batana chahiye: koi ek API duniya bhar ki live sales ka percentage nahi deti, kyun ke sale har brand ki apni website par hoti hai. API se brand, logo aur official website aati hai; user "Visit Website" se official site par sale check karta hai. Jo deals website mein percentage ke saath show hoti hain, wo admin official website par verify karke add karta hai — website kabhi jhoota discount nahi dikhati.
