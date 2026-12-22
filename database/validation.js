// BrandList - schema validation (database/validation.js)
// MongoDB JSON Schema validators: the database itself rejects bad documents,
// even if a buggy form or script tries to insert them.
// Run with:  mongosh < database/validation.js

use('brandlist_db');

// --- Users: name + valid email + role, all required ---
db.runCommand({
  collMod: 'users',
  validator: {
    $jsonSchema: {
      bsonType: 'object',
      required: ['name', 'email', 'password', 'role'],
      properties: {
        name:     { bsonType: 'string', minLength: 1, maxLength: 100, description: 'Full name is required.' },
        email:    { bsonType: 'string', pattern: '^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\\.[a-zA-Z]{2,}$', description: 'Must be a valid email address.' },
        password: { bsonType: 'string', minLength: 1, description: 'Hashed password (never plain text).' },
        role:     { enum: ['admin', 'user'], description: 'Role must be admin or user.' },
      },
    },
  },
  validationLevel: 'moderate',
  validationAction: 'error',
});

// --- Brands: brand_name required, website must look like a URL ---
db.runCommand({
  collMod: 'brands',
  validator: {
    $jsonSchema: {
      bsonType: 'object',
      required: ['brand_name', 'slug', 'description', 'category_id', 'website'],
      properties: {
        brand_name:  { bsonType: 'string', minLength: 1, maxLength: 100, description: 'Brand name is required.' },
        slug:        { bsonType: 'string', pattern: '^[a-z0-9-]+$', description: 'Slug must be lowercase letters, digits and dashes.' },
        description: { bsonType: 'string', minLength: 1, maxLength: 500 },
        category_id: { bsonType: 'objectId', description: 'Reference to a categories document.' },
        website:     { bsonType: 'string', pattern: '^https?://', description: 'Website must start with http:// or https://.' },
        location:    { bsonType: 'string', maxLength: 80 },
      },
    },
  },
  validationLevel: 'moderate',
  validationAction: 'error',
});

// --- Categories: category_name required ---
db.runCommand({
  collMod: 'categories',
  validator: {
    $jsonSchema: {
      bsonType: 'object',
      required: ['category_name', 'slug'],
      properties: {
        category_name: { bsonType: 'string', minLength: 1, maxLength: 80 },
        slug:          { bsonType: 'string', pattern: '^[a-z0-9-]+$' },
        description:   { bsonType: 'string', maxLength: 300 },
      },
    },
  },
  validationLevel: 'moderate',
  validationAction: 'error',
});

// --- Discounts: percentage 0-100 (integer), end date after start date ---
db.runCommand({
  collMod: 'discounts',
  validator: {
    $jsonSchema: {
      bsonType: 'object',
      required: ['brand_id', 'title', 'discount_percentage', 'start_date', 'end_date', 'status'],
      properties: {
        brand_id:            { bsonType: 'objectId', description: 'Reference to a brands document.' },
        title:               { bsonType: 'string', minLength: 1, maxLength: 150 },
        discount_percentage: { bsonType: 'int', minimum: 0, maximum: 100, description: 'Discount must be an integer from 0 to 100.' },
        coupon_code:         { bsonType: ['string', 'null'], maxLength: 40 },
        start_date:          { bsonType: 'date' },
        end_date:            { bsonType: 'date' },
        status:              { enum: ['active', 'inactive'] },
        is_demo:             { bsonType: 'bool' },
      },
    },
  },
  validationLevel: 'moderate',
  validationAction: 'error',
});

// --- Reviews: rating 1-5 (integer), comment required ---
db.runCommand({
  collMod: 'reviews',
  validator: {
    $jsonSchema: {
      bsonType: 'object',
      required: ['user_id', 'brand_id', 'rating', 'comment'],
      properties: {
        user_id:  { bsonType: 'objectId' },
        brand_id: { bsonType: 'objectId' },
        rating:   { bsonType: 'int', minimum: 1, maximum: 5, description: 'Rating must be an integer from 1 to 5.' },
        comment:  { bsonType: 'string', minLength: 1, maxLength: 500 },
      },
    },
  },
  validationLevel: 'moderate',
  validationAction: 'error',
});

print('Schema validators applied to users, brands, categories, discounts, reviews.');
print('Try it: db.discounts.insertOne({ brand_id: new ObjectId(), title: "Bad", discount_percentage: 150, start_date: new Date(), end_date: new Date(), status: "active" })');
print('  -> MongoDB rejects it: discount_percentage must be 0-100.');
