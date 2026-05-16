# Wave Plan
Generated: 2026-05-17
Scope: GREENFIELD (Laravel 12 Ecommerce)
Total Waves: 5
Total Features: ~35 discrete features
Strategy: adaptive (single per wave, team for Wave 5 polish)

## Dependency Graph

```
Wave 1 (Foundation)
    │
    ├── migrations (11 tables)
    ├── models + relationships
    ├── Breeze auth + AdminMiddleware
    └── DatabaseSeeder
            │
            ▼
Wave 2 (Backend Core)
    │
    ├── Repositories (Product, Order)
    ├── Services (Product, Cart, Order)
    ├── Controllers (Home, Product, Cart, Wishlist, Checkout, Order)
    ├── Admin Controllers (Dashboard, Product, Brand, Category, Order)
    ├── Form Requests
    └── Routes (web.php)
            │
            ▼
Wave 3 (Frontend Customer)
    │
    ├── Layouts (app, guest)
    ├── Components (navbar, footer, product-card, dark-toggle, toast, status-badge)
    └── Views (home, shop, cart, checkout, orders, wishlist)
            │
            ▼
Wave 4 (Frontend Admin)
    │
    ├── Admin Layout + Sidebar
    └── Admin Views (dashboard, products CRUD, brands, categories, orders)
            │
            ▼
Wave 5 (Polish)
    │
    ├── Dark mode localStorage persistence
    ├── Lazy image loading
    ├── SEO meta tags
    ├── Toast notifications
    ├── Mobile responsive fixes
    └── Breeze auth views restyle
```

## Critical Path
Wave 1 -> Wave 2 -> Wave 3 -> Wave 4 -> Wave 5 (sequential, no shortcuts)

---

## Wave 0: Foundation (GREENFIELD Project Init)
**Note:** Laravel project not yet created. Wave 1 agent MUST create project first.

- Strategy: single
- Agent: be-developer
- Tasks: `composer create-project laravel/laravel . --prefer-dist` + Breeze + initial config
- Depends on: none
- Files: ~5 (composer.json, .env, config files)

---

## Wave 1: Foundation (Migrations, Models, Seeder, Breeze)

### Features/Tasks
- Create 11 migration files (users, brands, categories, products, product_images, carts, cart_items, wishlists, orders, order_items, order_status_histories)
- Create 12 model files with relationships (User, Brand, Category, Product, ProductImage, Cart, CartItem, Wishlist, Order, OrderItem, OrderStatusHistory)
- Create AdminMiddleware for role-based access
- Configure Breeze for Blade + custom role column
- Create DatabaseSeeder with admin user, 5 brands, 4 categories, 20 sample products
- Run `php artisan storage:link`

### Files to CREATE (per agent)

**be-developer:**
```
database/migrations/xxxx_create_users_table.php          (add role column to Breeze default)
database/migrations/xxxx_create_brands_table.php
database/migrations/xxxx_create_categories_table.php
database/migrations/xxxx_create_products_table.php
database/migrations/xxxx_create_product_images_table.php
database/migrations/xxxx_create_carts_table.php
database/migrations/xxxx_create_cart_items_table.php
database/migrations/xxxx_create_wishlists_table.php
database/migrations/xxxx_create_orders_table.php
database/migrations/xxxx_create_order_items_table.php
database/migrations/xxxx_create_order_status_histories_table.php

app/Models/User.php                                        (extend Breeze with role)
app/Models/Brand.php
app/Models/Category.php
app/Models/Product.php
app/Models/ProductImage.php
app/Models/Cart.php
app/Models/CartItem.php
app/Models/Wishlist.php
app/Models/Order.php
app/Models/OrderItem.php
app/Models/OrderStatusHistory.php

app/Http/Middleware/AdminMiddleware.php

database/seeders/DatabaseSeeder.php

config/tailwind.config.js                                   (Velocita Lux tokens)
resources/css/app.css                                      (Tailwind directives)
```

### Files to MODIFY
```
composer.json                                              (add Breeze)
app/Http/Controllers/Auth/xxxController.php                (add role field)
database/migrations/xxxx_create_users_table.php            (Breeze default - add role)
```

### Test Plan
- [ ] `php artisan migrate` runs without errors
- [ ] `php artisan db:seed` creates admin user + brands + categories + 20 products
- [ ] `php artisan storage:link` succeeds
- [ ] AdminMiddleware blocks non-admin users at `/admin/*`
- [ ] Breeze auth routes work (register/login/logout)
- [ ] Models have correct relationships (hasMany, belongsTo)

### Role Assignment
- be-developer: ALL (single agent for foundation consistency)

### Dependencies on Previous Waves
- Depends on: Wave 0 (project init)

### Estimated Files
- CREATE: 25 files (11 migrations + 12 models + 1 middleware + 1 seeder)
- MODIFY: 3 files (Breeze integration)

---

## Wave 2: Backend Core (Repositories, Services, Controllers, Routes)

### Features/Tasks
- Create Repositories: ProductRepository, OrderRepository, CartRepository, BrandRepository, CategoryRepository
- Create Services: ProductService, CartService, OrderService, WishlistService
- Create Controllers: HomeController, ProductController, CartController, WishlistController, CheckoutController, OrderController
- Create Admin Controllers: DashboardController, ProductController, BrandController, CategoryController, OrderController
- Create Form Requests: StoreProductRequest, UpdateProductRequest, CheckoutRequest, UpdateOrderStatusRequest
- Configure routes/web.php with all named routes
- Configure filesystem for public storage (image uploads)

### Files to CREATE (per agent)

**be-developer:**
```
app/Repositories/ProductRepository.php
app/Repositories/OrderRepository.php
app/Repositories/CartRepository.php
app/Repositories/BrandRepository.php
app/Repositories/CategoryRepository.php

app/Services/ProductService.php
app/Services/CartService.php
app/Services/OrderService.php
app/Services/WishlistService.php

app/Http/Controllers/HomeController.php
app/Http/Controllers/ProductController.php
app/Http/Controllers/CartController.php
app/Http/Controllers/WishlistController.php
app/Http/Controllers/CheckoutController.php
app/Http/Controllers/OrderController.php

app/Http/Controllers/Admin/DashboardController.php
app/Http/Controllers/Admin/ProductController.php
app/Http/Controllers/Admin/BrandController.php
app/Http/Controllers/Admin/CategoryController.php
app/Http/Controllers/Admin/OrderController.php

app/Http/Requests/StoreProductRequest.php
app/Http/Requests/UpdateProductRequest.php
app/Http/Requests/CheckoutRequest.php
app/Http/Requests/UpdateOrderStatusRequest.php

routes/web.php

config/filesystems.php                                     (public disk config)
```

### Files to MODIFY
```
bootstrap/app.php                                         (register AdminMiddleware)
```

### Test Plan
- [ ] `php artisan route:list` shows all routes with correct names
- [ ] ProductService correctly chains filters (brand, category, gender, price range)
- [ ] CartService calculates totals correctly
- [ ] OrderService wraps checkout in DB::transaction
- [ ] OrderService uses lockForUpdate for stock decrement
- [ ] Invoice number format: INV-YYYYMMDD-XXXX
- [ ] Admin controllers require auth + admin middleware

### Role Assignment
- be-developer: ALL (single agent for service-repository consistency)

### Dependencies on Previous Waves
- Depends on: Wave 1 (models, migrations must exist)

### Estimated Files
- CREATE: 28 files
- MODIFY: 1 file

---

## Wave 3: Frontend Customer (Layouts, Components, Views)

### Features/Tasks
- Create layouts: app.blade.php (navbar glassmorphism + footer), guest.blade.php
- Create components: navbar.blade.php, footer.blade.php, product-card.blade.php, dark-toggle.blade.php, toast.blade.php, status-badge.blade.php
- Create views: home/index.blade.php, shop/index.blade.php, shop/show.blade.php, cart/index.blade.php, checkout/index.blade.php, orders/index.blade.php, orders/show.blade.php, wishlist/index.blade.php
- Integrate Tailwind config with Velocita Lux design tokens
- Dark mode script in layout head

### Files to CREATE (per agent)

**fe-developer:**
```
resources/views/layouts/app.blade.php                      (customer layout with glassmorphism navbar)
resources/views/layouts/guest.blade.php                   (auth pages layout)
resources/views/layouts/admin.blade.php                    (admin layout shell)

resources/views/components/navbar.blade.php               (glassmorphism, fixed, dark mode)
resources/views/components/footer.blade.php               (multi-column, dark)
resources/views/components/product-card.blade.php         (hover scale, badge, wishlist heart)
resources/views/components/dark-toggle.blade.php          (toggle button)
resources/views/components/toast.blade.php                 (flash messages)
resources/views/components/status-badge.blade.php         (order status badges)
resources/views/components/sidebar.blade.php              (admin sidebar)

resources/views/home/index.blade.php                      (hero, featured, brands, new arrivals)
resources/views/shop/index.blade.php                      (product grid + filter sidebar)
resources/views/shop/show.blade.php                       (gallery, size picker, add to cart)
resources/views/cart/index.blade.php
resources/views/checkout/index.blade.php                  (2-column: form + summary)
resources/views/orders/index.blade.php
resources/views/orders/show.blade.php                      (tracking timeline)
resources/views/wishlist/index.blade.php

resources/views/auth/                                     (Breeze views - restyled)
resources/views/components/auth-card.blade.php            (login/register card)
```

### Files to MODIFY
```
resources/views/layouts/app.blade.php                     (add dark mode script to head)
resources/views/shop/index.blade.php                      (integrate filter components)
```

### Test Plan
- [ ] Homepage renders with hero, featured products, brands section
- [ ] Shop page shows product grid with pagination
- [ ] Product detail shows gallery, size selector, add to cart
- [ ] Cart page shows items with quantity controls
- [ ] Checkout page has 2-column layout (form + order summary)
- [ ] Dark mode toggle works and persists in localStorage
- [ ] All pages responsive (320px to 1440px)
- [ ] No console errors on any page

### Role Assignment
- fe-developer: ALL (single agent for design consistency)

### Dependencies on Previous Waves
- Depends on: Wave 2 (controllers/routes must exist for links to work)

### Estimated Files
- CREATE: 21 files
- MODIFY: 2 files

---

## Wave 4: Frontend Admin (Dashboard, CRUD Views)

### Features/Tasks
- Admin layout with fixed sidebar navigation
- Dashboard with stats cards (revenue, orders, products, customers)
- Chart.js revenue chart in dashboard
- Latest orders table with status badges
- Low stock sneakers table (stock < 10)
- Products CRUD with multi-image upload
- Brands CRUD with logo upload
- Categories CRUD
- Orders management with status update

### Files to CREATE (per agent)

**fe-developer:**
```
resources/views/admin/dashboard/index.blade.php           (stats cards, chart, tables)
resources/views/admin/products/index.blade.php            (table with actions)
resources/views/admin/products/create.blade.php           (form with multi-image)
resources/views/admin/products/edit.blade.php             (form pre-filled, image management)
resources/views/admin/brands/index.blade.php              (table + create modal)
resources/views/admin/categories/index.blade.php         (table + create modal)
resources/views/admin/orders/index.blade.php              (table with filters)
resources/views/admin/orders/show.blade.php               (detail + status update form)
```

### Files to MODIFY
```
resources/views/admin/dashboard/index.blade.php           (add Chart.js CDN if not present)
```

### Test Plan
- [ ] Admin sidebar navigation works
- [ ] Dashboard stats show correct numbers
- [ ] Chart.js renders revenue chart
- [ ] Products CRUD: create/edit/delete with image upload works
- [ ] Multi-image upload stores files in storage/app/public/products
- [ ] Brands CRUD with logo upload works
- [ ] Categories CRUD works
- [ ] Orders table shows all orders with status badges
- [ ] Order detail shows payment proof image
- [ ] Status update creates order_status_history record
- [ ] Low stock warning shows products with stock < 10

### Role Assignment
- fe-developer: ALL (single agent for admin UI consistency)

### Dependencies on Previous Waves
- Depends on: Wave 3 (layouts/admin.blade.php, sidebar component must exist)

### Estimated Files
- CREATE: 8 files
- MODIFY: 1 file

---

## Wave 5: Polish (Dark Mode, Lazy Load, SEO, Responsive)

### Features/Tasks
- **BE:** Dark mode localStorage persistence (localStorage.getItem/setItem + theme toggle API)
- **FE:** Lazy image loading (loading="lazy" + IntersectionObserver for above-fold)
- **BE:** SEO meta tags (title, description, og:image per page)
- **FE:** Toast notifications (success/error for cart, checkout, wishlist)
- **FE:** Mobile responsive fixes (test all breakpoints 320px-1440px)
- **FE:** Breeze auth views restyle (login/register/forgot-password to Velocita Lux)

### Files to CREATE (per agent)

**be-developer:**
```
app/Http/Controllers/HomeController.php                  (add SEO meta data)
app/Http/Controllers/ProductController.php               (add og:image meta)
app/Http/View/Composers/SeoComposer.php                  (SEO meta composer)

resources/views/components/seo-meta.blade.php            (meta tags partial)
```

**fe-developer:**
```
resources/views/components/toast.blade.php                (enhance with JS toast)
resources/views/shop/index.blade.php                      (add loading="lazy" to images)
resources/views/shop/show.blade.php                       (lazy load gallery images)
resources/views/admin/products/create.blade.php           (image preview on upload)
```

### Files to MODIFY
```
resources/views/layouts/app.blade.php                     (add SEO meta partial, enhance dark mode)
resources/views/shop/index.blade.php                      (add lazy loading)
resources/views/shop/show.blade.php                       (add lazy loading)
resources/views/home/index.blade.php                       (add lazy loading)
resources/views/components/product-card.blade.php          (add lazy loading)
resources/views/auth/login.blade.php                       (restyle to Velocita Lux)
resources/views/auth/register.blade.php                    (restyle to Velocita Lux)
resources/views/auth/forgot-password.blade.php             (restyle to Velocita Lux)
resources/views/layouts/guest.blade.php                   (ensure consistent dark mode)
```

### Test Plan
- [ ] Dark mode persists across page refreshes (localStorage)
- [ ] Dark mode respects system preference (prefers-color-scheme fallback)
- [ ] Images below fold load lazily (no network request until scroll)
- [ ] Each page has unique title and meta description
- [ ] Product pages have og:image set to product thumbnail
- [ ] Toast notifications appear for: add to cart, checkout success, wishlist toggle
- [ ] Mobile: all pages usable at 320px width
- [ ] Tablet: correct breakpoint transitions
- [ ] Auth pages match Velocita Lux design (fonts, colors, spacing)
- [ ] Console errors: 0 per page

### Role Assignment
- be-developer: SEO meta tags + dark mode persistence logic
- fe-developer: Lazy loading + toast + responsive fixes + auth restyle
- Strategy: team (2 teammates, parallel work on different file sets)

### Dependencies on Previous Waves
- Depends on: Wave 4 (full app built)

### Estimated Files
- CREATE: 7 files
- MODIFY: 12 files

---

## Summary

| Wave | Strategy | Agent(s) | Files (CREATE) | Files (MODIFY) | Duration |
|------|----------|-----------|----------------|----------------|----------|
| Wave 0 | single | env-configurator | 5 | 0 | ~5 min |
| Wave 1 | single | be-developer | 25 | 3 | ~45 min |
| Wave 2 | single | be-developer | 28 | 1 | ~60 min |
| Wave 3 | single | fe-developer | 21 | 2 | ~60 min |
| Wave 4 | single | fe-developer | 8 | 1 | ~45 min |
| Wave 5 | team | be-developer + fe-developer | 7 | 12 | ~45 min |
| **TOTAL** | | | **94** | **19** | ~4.2 hrs |

---

## Wave Contract — Shared Interfaces

### Wave 2 -> Wave 3 Contract

**BE creates:** GET /shop with query params: `?brand=X&category=Y&gender=Z&min_price=N&max_price=M&search=Q`
**FE consumes:** Product listing with filter sidebar, pagination

Response shape:
```
Collection of Product items with structure:
{
  id, name, slug, sku, price, stock, thumbnail,
  brand: { id, name, slug },
  category: { id, name, slug },
  images: [{ id, image_path }],
  is_featured: bool,
  created_at: datetime
}
Paginated: ?page=N&per_page=12
```

**BE creates:** POST /cart
**FE sends:** `{ product_id, quantity, size }`
**FE consumes:** Redirect to /cart with success toast

**BE creates:** POST /checkout with file upload (payment_proof)
**FE sends:** `{ shipping_address, courier, payment_proof: File }`
**BE responds:** Redirect to /orders/{invoice} with order confirmation

---

### Wave 3 -> Wave 4 Contract

**BE provides:** Admin route middleware `['auth', 'admin']`
**FE renders:** Admin layout with sidebar navigation

**BE provides:** CRUD endpoints for /admin/products, /admin/brands, /admin/categories, /admin/orders
**FE uses:** Form submissions with enctype="multipart/form-data" for image/logo upload

**Image upload contract:**
- Store in: `storage/app/public/products/` (products) or `storage/app/public/logos/` (brands)
- Access via: `/storage/products/filename.jpg`
- Max size: 2MB per image
- Allowed types: jpeg, png, jpg, webp

---

## Risk Flags & Mitigations

| Risk | Mitigation |
|------|------------|
| Order transaction atomicity | OrderService MUST wrap all in DB::transaction |
| Stock race condition | Use lockForUpdate() on stock decrement |
| Image upload complexity | Follow storage:link convention, validate in FormRequest |
| Breeze + role integration | Extend Breeze controllers with role guard |
| Chart.js integration | Use Chart.js CDN, simple line chart for revenue |
| Dark mode state sync | localStorage + class toggle on html element |
| Product filter chaining | Repository scopes for each filter type |
| Invoice number collision | Use DB lock or atomic counter |

---

## Execution Order

```
1. Wave 0: Project init (env-configurator)
   └── git checkout -b wave-0-foundation

2. Wave 1: Foundation (be-developer)
   └── git checkout -b wave-1-foundation

3. Wave 2: Backend Core (be-developer)
   └── git checkout -b wave-2-backend-core

4. Wave 3: Frontend Customer (fe-developer)
   └── git checkout -b wave-3-frontend-customer

5. Wave 4: Frontend Admin (fe-developer)
   └── git checkout -b wave-4-frontend-admin

6. Wave 5: Polish (be-developer + fe-developer, parallel)
   └── git checkout -b wave-5-polish

7. Merge all waves to develop branch
```