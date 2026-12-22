// BrandList - performance tests (database/performance-tests.js)
// Compares a query's speed BEFORE and AFTER indexing, using
// explain("executionStats"). Run with:  mongosh < database/performance-tests.js
//
// What to record for the report (see docs/ACADEMIC_DOCUMENTATION.md):
//   executionTimeMillis - how long the query took
//   totalDocsExamined   - documents MongoDB scanned (want: close to returned)
//   totalKeysExamined   - index entries scanned
//   nReturned           - documents actually returned
//   index used          - winningPlan.inputStage.indexName (or COLLSCAN = no index)
//
// HOW THIS SCRIPT WORKS:
//   1. It drops the brands_category_id index, runs the query (COLLSCAN - slow),
//      and prints the stats.
//   2. It recreates the index, runs the same query again (IXSCAN - fast),
//      and prints the stats.
//   3. Compare the two runs: docs examined should drop from "all brands"
//      to "only the matching brands".

use('brandlist_db');

const query = { category_id: db.categories.findOne({ slug: 'clothing-fashion' })._id };
const printStats = (label, stats) => {
  const s = stats.executionStats;
  print(label);
  print('  executionTimeMillis : ' + s.executionTimeMillis + ' ms');
  print('  totalDocsExamined   : ' + s.totalDocsExamined);
  print('  totalKeysExamined   : ' + s.totalKeysExamined);
  print('  nReturned           : ' + s.nReturned);
  print('  stage               : ' + stats.queryPlanner.winningPlan.inputStage.stage
    + (stats.queryPlanner.winningPlan.inputStage.indexName ? ' (' + stats.queryPlanner.winningPlan.inputStage.indexName + ')' : ' (no index - COLLSCAN)'));
};

// ---- BEFORE: drop the index, so MongoDB must scan every brand ----
db.brands.dropIndex('brands_category_id');
print('\n--- BEFORE indexing (index dropped) ---');
printStats('Query: all brands in Clothing & Fashion', db.brands.find(query).explain('executionStats'));

// ---- AFTER: recreate the index and run the same query again ----
db.brands.createIndex({ category_id: 1 }, { name: 'brands_category_id' });
print('\n--- AFTER indexing (index recreated) ---');
printStats('Query: all brands in Clothing & Fashion', db.brands.find(query).explain('executionStats'));

// ---- Second example: the "active deals" compound index ----
print('\n--- Active-deals query (uses discounts_status_enddate index) ---');
const now = new Date();
printStats('Query: active discounts', db.discounts.find({
  status: 'active', start_date: { $lte: now }, end_date: { $gte: now },
}).explain('executionStats'));

print('\nDone. Copy the two runs above into the performance comparison table in the academic documentation.');
print('Expected result: after indexing, totalDocsExamined falls to (almost) nReturned,');
print('and the winning stage changes from COLLSCAN to IXSCAN.');
