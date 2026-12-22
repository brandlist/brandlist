// BrandList - indexes (database/indexes.js)
// Creates every index the application relies on.
// Run with:  mongosh < database/indexes.js

use('brandlist_db');

// Unique: one account per email (also enforced in signup.php).
db.users.createIndex({ email: 1 }, { unique: true, name: 'users_email_unique' });

// Unique: one brand per URL slug.
db.brands.createIndex({ slug: 1 }, { unique: true, name: 'brands_slug_unique' });

// Unique: one category per URL slug.
db.categories.createIndex({ slug: 1 }, { unique: true, name: 'categories_slug_unique' });

// Unique pair: a user can wishlist the same brand only once.
db.wishlists.createIndex({ user_id: 1, brand_id: 1 }, { unique: true, name: 'wishlists_user_brand_unique' });

// Lookup speed: all brands of one category (brands.php, categories.php).
db.brands.createIndex({ category_id: 1 }, { name: 'brands_category_id' });

// Lookup speed: all deals of one brand (brand-details.php, admin).
db.discounts.createIndex({ brand_id: 1 }, { name: 'discounts_brand_id' });

// Compound: the "active deals" filter used on the home + deals pages
// (status + end_date) so MongoDB can answer it from the index.
db.discounts.createIndex({ status: 1, end_date: 1 }, { name: 'discounts_status_enddate' });

// Sorting: highest-discount lists.
db.discounts.createIndex({ discount_percentage: -1 }, { name: 'discounts_percentage_desc' });

// Reviews of one brand, newest first.
db.reviews.createIndex({ brand_id: 1, created_at: -1 }, { name: 'reviews_brand_created' });

// Newsletter: avoid duplicate subscriptions.
db.newsletter_subscribers.createIndex({ email: 1 }, { unique: true, name: 'newsletter_email_unique' });

print('Indexes created:');
db.getCollectionInfos().forEach((c) => {
  print('  ' + c.name + ': ' + db[c.name].getIndexes().map((i) => i.name).join(', '));
});
