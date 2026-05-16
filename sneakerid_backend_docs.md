# SneakerID Backend Documentation & Database Schema

## Tech Stack
- **Framework**: Laravel 12
- **Language**: PHP 8.3+
- **Database**: MySQL 8.0+
- **ORM**: Eloquent
- **Frontend**: Tailwind CSS + Blade
- **Auth**: Laravel Breeze

## Database Schema (Migrations)

### users
- id (bigint, primary)
- name (string)
- email (string, unique)
- password (string)
- role (enum: admin, customer)
- remember_token (string)
- timestamps

### brands
- id (bigint, primary)
- name (string)
- slug (string, unique)
- logo (string, nullable)
- timestamps

### categories
- id (bigint, primary)
- name (string)
- slug (string, unique)
- timestamps

### products
- id (bigint, primary)
- brand_id (foreign, brands)
- category_id (foreign, categories)
- name (string)
- slug (string, unique)
- sku (string, unique)
- description (text)
- price (decimal, 12, 2)
- stock (integer)
- gender (enum: men, women, unisex)
- color (string)
- release_date (date)
- thumbnail (string)
- is_featured (boolean, default: false)
- status (enum: active, inactive)
- timestamps

### product_images
- id (bigint, primary)
- product_id (foreign, products)
- image_path (string)
- timestamps

### orders
- id (bigint, primary)
- user_id (foreign, users)
- invoice_number (string, unique)
- total_amount (decimal, 12, 2)
- shipping_address (text)
- courier (string)
- status (enum: pending, paid, processing, packed, shipped, delivered, completed, cancelled, refunded)
- payment_proof (string, nullable)
- timestamps

## Architecture (MVC + Service Layer)
1. **Controllers**: Slim controllers handling request routing.
2. **Services**: Business logic (e.g., `OrderService` for stock reduction and invoice generation).
3. **Requests**: Validation for CRUD and Checkout.
4. **Middleware**: Role-based access control (Admin vs Customer).
