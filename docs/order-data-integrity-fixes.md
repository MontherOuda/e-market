# Order Data Integrity Fixes

This document explains the order, cart, and wishlist data fixes added to the project.

## Problems Fixed

### Orders had no store reference

Older orders did not store `store_id`, while admin and seller screens need to know which store owns an order. A migration adds nullable `orders.store_id` and backfills it from the first product found in each order's items.

New checkout requests now save `store_id` from the cart products. Because the current `orders` table supports only one `store_id`, checkout blocks carts that contain products from more than one store.

### Order items were modeled as a Pivot

`OrderItem` was extending `Pivot`, but `order_items` is a real table with its own primary key, price snapshot, product name snapshot, and timestamps. It now extends `Model`, has fillable fields, and uses timestamps.

### Order item timestamps were missing

The `order_items` table now has `created_at` and `updated_at`. This makes order item rows behave like normal Laravel models and keeps a useful audit trail.

### Duplicate cart and wishlist rows were possible

The cart and wishlist tables could contain duplicate rows. Before adding unique indexes, the migration cleans existing data:

- `carts`: duplicate `cookie_id + product_id` rows are merged by summing quantities.
- `wishlists`: duplicate `user_id + product_id` rows are reduced to one row.

Then named unique indexes are added so future duplicates are blocked.

### Order statuses had no defaults

`orders.status` now defaults to `Pending`, and `orders.payment_status` defaults to `pending`. This prevents inserts from failing or producing inconsistent state when those values are not explicitly provided.

### Seller admin screens assumed a store always exists

Seller order and dashboard queries now handle users without a store by returning empty datasets instead of throwing errors. Dashboard store statistics also ignore orders with no `store_id`.

## Safe Commands

Use this on a database that has real data:

```bash
php artisan migrate
php artisan test
php artisan route:list
```

Do not use this on a database that has important data:

```bash
php artisan migrate:fresh
```

`migrate:fresh` drops all tables and permanently removes products, orders, users, and other records unless you have a backup.

## Manual Checks

After migration, verify these flows:

- Add a product to cart, checkout, and confirm `orders.store_id` is saved.
- Open admin orders and dashboard pages.
- Open seller orders and dashboard pages for a seller with a store.
- Open seller orders and dashboard pages for a seller without a store.
- Add the same product to cart more than once and confirm quantity updates.
- Toggle the same product in wishlist more than once and confirm duplicates are not created.
