# Project Signal
generated_at: 2026-05-17

## Codebase Analysis
GREENFIELD — repo kosong, tidak ada source code
Stack confirmed: Laravel 12 · PHP 8.3+ · MySQL 8.0+ · Blade · Tailwind CSS
Design refs: 4 HTML files + velocit_lux/DESIGN.md
Docker: NOT AVAILABLE (host-only mode)

## Requirements
[From brief-reader]

### Tech Stack
| Component | Technology |
|-----------|-----------|
| Framework | Laravel 12 |
| PHP | 8.3+ |
| Database | MySQL 8.0+ |
| Frontend | Blade + Tailwind CSS |
| Auth | Laravel Breeze |
| Icons | Material Symbols Outlined (Google CDN) |
| Design System | Velocità Lux |

### Features
- Auth: Register/Login/Logout/Forgot Password + Role-based (Admin/Customer)
- Product: CRUD + multi-image upload + filter (brand/category/gender/price) + search + featured + pagination
- Ecommerce: Cart (DB-backed) + Wishlist + Checkout + Invoice generation + Order tracking
- Admin: Dashboard stats + chart + CRUD products/brands/categories/orders
- Design: Velocità Lux with dark/light mode

### Database (11 tables)
users, brands, categories, products, product_images, carts, cart_items, wishlists, orders, order_items, order_status_histories

### Wave Plan
- Wave 1: Foundation (migrations, models, seeder, Breeze)
- Wave 2: Backend Core (repos, services, controllers, routes)
- Wave 3: Frontend Customer (layouts, components, views)
- Wave 4: Frontend Admin (admin layout, dashboard, CRUD views)
- Wave 5: Polish (dark mode, lazy load, SEO, responsive)

## Scope & Estimate
type: GREENFIELD
effort: XL
risk_flags:
  - Order transaction atomicity (DB::transaction required)
  - Stock race condition (needs lockForUpdate)
  - Image upload complexity (multi-image + storage:link)
  - Breeze + custom role integration overhead
  - Chart.js integration for admin dashboard
  - Dark mode state sync (localStorage + class)
  - Complex product filtering (query builder chaining)
  - Invoice number generation under concurrent inserts