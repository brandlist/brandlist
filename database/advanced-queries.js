// BrandList - advanced queries (database/advanced-queries.js)
// The 8 required advanced MongoDB queries, each runnable in mongosh.
// Run with:  mongosh < database/advanced-queries.js

use('brandlist_db');

const now = new Date();
const nextWeek = new Date(now.getTime() + 7 * 24 * 60 * 60 * 1000);

// Helper: print a query result nicely.
const show = (title, cursor) => {
  print('\n=== ' + title + ' ===');
  cursor.forEach((doc) => printjson(doc));
};

// 1. Find all clothing brands.
//    First find the Clothing category id, then all brands that reference it.
const clothing = db.categories.findOne({ slug: 'clothing-fashion' });
show('1. All clothing brands', db.brands.find(
  { category_id: clothing._id },
  { projection: { brand_name: 1, website: 1, _id: 0 } }
).sort({ brand_name: 1 }));

// 2. Find discounts above 30%.
show('2. Discounts above 30%', db.discounts.find(
  { discount_percentage: { $gt: 30 } },
  { projection: { title: 1, discount_percentage: 1, _id: 0 } }
).sort({ discount_percentage: -1 }));

// 3. Find active discounts (status active AND today inside the date window).
show('3. Active discounts', db.discounts.find(
  { status: 'active', start_date: { $lte: now }, end_date: { $gte: now } },
  { projection: { title: 1, discount_percentage: 1, end_date: 1, _id: 0 } }
).sort({ discount_percentage: -1 }));

// 4. Find deals expiring soon (active deals ending within the next 7 days).
show('4. Deals expiring soon (next 7 days)', db.discounts.find(
  { status: 'active', end_date: { $gte: now, $lte: nextWeek } },
  { projection: { title: 1, discount_percentage: 1, end_date: 1, _id: 0 } }
).sort({ end_date: 1 }));

// 5. Find the highest discount (one document, sorted by percentage desc).
show('5. Highest discount', db.discounts.find(
  {},
  { projection: { title: 1, discount_percentage: 1, _id: 0 } }
).sort({ discount_percentage: -1 }).limit(1));

// 6. Find brands by name (case-insensitive partial match, e.g. "khaadi").
show('6. Brands by name (search "khaadi")', db.brands.find(
  { brand_name: { $regex: 'khaadi', $options: 'i' } },
  { projection: { brand_name: 1, website: 1, _id: 0 } }
));

// 7. Find brands WITHOUT active discounts.
//    Two steps: collect brand_ids that HAVE an active deal, then $nin them.
const brandsWithActiveDeals = db.discounts.distinct('brand_id', {
  status: 'active', start_date: { $lte: now }, end_date: { $gte: now },
});
show('7. Brands without active discounts', db.brands.find(
  { _id: { $nin: brandsWithActiveDeals } },
  { projection: { brand_name: 1, _id: 0 } }
).sort({ brand_name: 1 }));

// 8. Find reviews for a particular brand (Sapphire), newest first,
//    joined with the reviewer's name via $lookup.
print('\n=== 8. Reviews for Sapphire (with reviewer name) ===');
db.reviews.aggregate([
  { $match: { brand_id: db.brands.findOne({ slug: 'sapphire' })._id } },
  { $lookup: { from: 'users', localField: 'user_id', foreignField: '_id', as: 'reviewer' } },
  { $unwind: '$reviewer' },
  { $project: { _id: 0, reviewer: '$reviewer.name', rating: 1, comment: 1, created_at: 1 } },
  { $sort: { created_at: -1 } },
]).forEach((doc) => printjson(doc));

print('\nDone. All 8 queries ran successfully.');
