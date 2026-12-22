// BrandList - database setup (database/setup.js)
// Creates the brandlist_db database and all collections.
// Run with:  mongosh < database/setup.js
// (Or open mongosh, then: load("database/setup.js"))

use('brandlist_db');

db.createCollection('users');
db.createCollection('brands');
db.createCollection('categories');
db.createCollection('discounts');
db.createCollection('reviews');
db.createCollection('wishlists');
db.createCollection('newsletter_subscribers');
db.createCollection('contact_messages');

print('Database "brandlist_db" created with 8 collections.');
print('Next: mongosh < database/sample-data.js   (demo data)');
print('Then: mongosh < database/indexes.js       (indexes)');
print('Then: mongosh < database/validation.js    (schema validation)');
