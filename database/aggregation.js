// BrandList - aggregation pipelines (database/aggregation.js)
// The 6 required reports, built with $match / $group / $sort / $lookup /
// $project / $unwind. Run with:  mongosh < database/aggregation.js

use('brandlist_db');

const now = new Date();
const show = (title, cursor) => {
  print('\n=== ' + title + ' ===');
  cursor.forEach((doc) => printjson(doc));
};

// 1. Total brands in each category.
//    $lookup joins categories -> brands, $project counts the joined array.
show('1. Total brands in each category', db.categories.aggregate([
  { $lookup: { from: 'brands', localField: '_id', foreignField: 'category_id', as: 'brands' } },
  { $project: { _id: 0, category: '$category_name', total_brands: { $size: '$brands' } } },
  { $sort: { total_brands: -1 } },
]));

// 2. Average discount per category.
//    $lookup deals -> brands -> categories, then $group + $avg.
show('2. Average discount per category', db.discounts.aggregate([
  { $lookup: { from: 'brands', localField: 'brand_id', foreignField: '_id', as: 'brand' } },
  { $unwind: '$brand' },
  { $lookup: { from: 'categories', localField: 'brand.category_id', foreignField: '_id', as: 'category' } },
  { $unwind: '$category' },
  { $group: { _id: '$category.category_name', avg_discount: { $avg: '$discount_percentage' }, deal_count: { $sum: 1 } } },
  { $project: { _id: 0, category: '$_id', avg_discount: { $round: ['$avg_discount', 1] }, deal_count: 1 } },
  { $sort: { avg_discount: -1 } },
]));

// 3. Highest discount per category (same join, $max instead of $avg).
show('3. Highest discount per category', db.discounts.aggregate([
  { $lookup: { from: 'brands', localField: 'brand_id', foreignField: '_id', as: 'brand' } },
  { $unwind: '$brand' },
  { $lookup: { from: 'categories', localField: 'brand.category_id', foreignField: '_id', as: 'category' } },
  { $unwind: '$category' },
  { $group: { _id: '$category.category_name', highest_discount: { $max: '$discount_percentage' } } },
  { $project: { _id: 0, category: '$_id', highest_discount: 1 } },
  { $sort: { highest_discount: -1 } },
]));

// 4. Total active discounts (one number: $match + $count).
show('4. Total active discounts', db.discounts.aggregate([
  { $match: { status: 'active', start_date: { $lte: now }, end_date: { $gte: now } } },
  { $count: 'total_active_discounts' },
]));

// 5. Most popular categories based on brand count.
//    Same as report 1, but only the top 3, most brands first.
show('5. Most popular categories (by brand count, top 3)', db.categories.aggregate([
  { $lookup: { from: 'brands', localField: '_id', foreignField: 'category_id', as: 'brands' } },
  { $project: { _id: 0, category: '$category_name', total_brands: { $size: '$brands' } } },
  { $sort: { total_brands: -1 } },
  { $limit: 3 },
]));

// 6. Number of reviews per brand ($group on brand_id, $lookup for the name).
show('6. Number of reviews per brand', db.reviews.aggregate([
  { $group: { _id: '$brand_id', review_count: { $sum: 1 }, avg_rating: { $avg: '$rating' } } },
  { $lookup: { from: 'brands', localField: '_id', foreignField: '_id', as: 'brand' } },
  { $unwind: '$brand' },
  { $project: { _id: 0, brand: '$brand.brand_name', review_count: 1, avg_rating: { $round: ['$avg_rating', 1] } } },
  { $sort: { review_count: -1 } },
]));

print('\nDone. All 6 aggregation reports ran successfully.');
