# Acceptance Criteria
Generated: 2026-05-17
Source: docs/wave-plan.md + briefs/sneakerid-brief.md

## Decision Framework

### Kapan PIVOT (ubah approach)
- Jika > 50% acceptance criteria gagal setelah wave execution
- Jika architecture assumption terbukti salah
- Jika estimated effort berubah > 2x dari planning

### Kapan STOP dan tanya user
- Jika butuh MySQL credentials yang belum provided
- Jika menemukan blocker yang tidak ada di pre-mortem
- Jika 2x fix loop gagal untuk issue yang sama

### Kapan lanjut tanpa tanya
- Fix untuk issue yang jelas root cause-nya
- Config change yang tidak impact business logic
- Styling issues yang tidak affect functionality

### Early warning signs
- `php artisan` error → kemungkinan missing dependencies
- Blank page → kemungkinan view/path error
- 500 error on checkout → kemungkinan transaction/stock issue

---

## Per-Feature Criteria

### Feature: Authentication (Register/Login/Logout)

**Done when ALL of these are true:**
1. [Functional] Customer register → account created with role=customer → redirect to /
2. [Functional] Admin login → redirect to /admin/dashboard
3. [Functional] Customer accessing /admin/* → redirect to /
4. [Functional] Logout → session destroyed → redirect to /
5. [UI] Auth pages styled per Velocità Lux

**NOT done if any of these are true:**
- Registration creates user but role is wrong
- Admin login redirects to / instead of /admin/dashboard
- Customer can access any /admin/* route

**Verification:**
- `POST /register` → expect redirect + user in DB
- `POST /login` as admin → expect redirect to /admin/dashboard
- `GET /admin/dashboard` as customer → expect redirect to /

---

### Feature: Product Listing + Filter + Search

**Done when ALL of these are true:**
1. [Functional] Products display in grid with pagination (12 per page)
2. [Functional] Filter by brand → URL param ?brand=X → only show brand X
3. [Functional] Filter by category → URL param ?category=X
4. [Functional] Filter by gender → URL param ?gender=men|women|unisex
5. [Functional] Search by name/SKU → URL param ?q=keyword
6. [Functional] Filters combine: ?brand=X&category=Y&gender=Z
7. [UI] Product cards show: image, name, price, brand, "New"/"Limited" badge
8. [UI] Empty search result shows "No products found" message

**NOT done if any of these are true:**
- Product images show broken image icon
- Pagination shows wrong page
- Filter returns products that don't match
- Search finds nothing when should find results

**Verification:**
- `GET /shop` → expect grid of product cards
- `GET /shop?brand=nike` → expect only Nike products
- `GET /shop?q=AJ1` → expect products with AJ1 in name/SKU

---

### Feature: Product Detail

**Done when ALL of these are true:**
1. [Functional] Product page shows: name, price, description, brand, category, color, release date
2. [Functional] Size selector grid (US sizes)
3. [Functional] Quantity selector
4. [Functional] Image gallery with thumbnail navigation
5. [Functional] "Add to Cart" → saves to DB cart_items
6. [Functional] "Add to Wishlist" → toggles wishlist state
7. [UI] "New" badge (blue) or "Limited" badge (red) per product status
8. [UI] Breadcrumb: Home → Shop → Category → Product Name

**NOT done if any of these are true:**
- Add to cart does not persist after page refresh
- Wishlist heart does not show filled/unfilled state
- Size selector allows selecting out-of-stock sizes

**Verification:**
- `GET /products/{slug}` → expect product detail page
- Add to cart → `SELECT * FROM cart_items WHERE product_id = X` returns row

---

### Feature: Shopping Cart

**Done when ALL of these are true:**
1. [Functional] Cart displays all items for logged-in user
2. [Functional] Update quantity → cart item quantity updates
3. [Functional] Remove item → cart item deleted
4. [Functional] Total price calculated correctly (qty × price)
5. [Functional] Size displayed per cart item
6. [UI] Empty cart shows "Your cart is empty" message
7. [UI] Cart icon in navbar shows item count badge

**NOT done if any of these are true:**
- Cart does not persist between sessions
- Total price is wrong when quantity changes
- Removing item does not update total

**Verification:**
- `GET /cart` → expect cart items for logged-in user
- Update quantity → cart item quantity changes in DB

---

### Feature: Checkout + Order Creation

**Done when ALL of these are true:**
1. [Functional] Checkout form: shipping address, courier selection, payment proof upload
2. [Functional] Invoice number auto-generated: INV-YYYYMMDD-XXXX
3. [Functional] Stock decremented on order creation (with lockForUpdate)
4. [Functional] Order items created with correct price (price at time of order)
5. [Functional] Cart cleared after successful checkout
6. [Functional] Payment proof uploaded to storage/app/public/payment-proofs/
7. [API] All operations wrapped in DB::transaction
8. [UI] Success page shows invoice number and order summary
9. [Validation] Payment proof: max 2MB, allowed types: jpeg, png, jpg, webp

**NOT done if any of these are true:**
- Checkout succeeds but stock does not decrease
- Concurrent checkouts cause overselling (race condition)
- Invoice number collision (two orders same INV-YYYYMMDD-XXXX)
- Payment proof file not accessible after upload
- Payment proof upload fails silently (file too large, wrong type)

**Verification:**
- `POST /checkout` → order created + cart cleared + stock decremented
- `SELECT stock FROM products WHERE id = X` → decremented value

---

### Feature: Order Tracking

**Done when ALL of these are true:**
1. [Functional] Order history list: all orders for logged-in user
2. [Functional] Order detail: items, total, status, timeline
3. [Functional] Status badge color matches mapping
4. [Functional] Status history shows all transitions with timestamps
5. [UI] Order timeline: visual progress through statuses

**NOT done if any of these are true:**
- Customer sees another customer's orders
- Status badge shows wrong color
- Status history missing entries

**Verification:**
- `GET /orders` → only current user's orders
- `GET /orders/{invoice}` → expect order with items + status history

---

### Feature: Wishlist

**Done when ALL of these are true:**
1. [Functional] Toggle wishlist from product page or cart
2. [Functional] Wishlist page shows all favorited products
3. [Functional] Remove from wishlist works
4. [Functional] Wishlist persists between sessions
5. [UI] Heart icon filled/unfilled based on state

**NOT done if any of these are true:**
- Wishlist items duplicate (unique constraint violated)
- Heart icon state does not match DB state

**Verification:**
- `POST /wishlist/toggle` → toggles wishlist for product
- `GET /wishlist` → shows user's wishlisted products

---

### Feature: Admin Dashboard Stats

**Done when ALL of these are true:**
1. [Functional] Total Revenue: sum of all completed orders
2. [Functional] Total Orders: count of all orders
3. [Functional] Total Active Products: count where status=active
4. [Functional] Total Customers: count where role=customer
5. [Functional] Revenue chart (Chart.js): last 7 days or 30 days
6. [UI] Stats cards with correct numbers

**NOT done if any of these are true:**
- Stats show wrong numbers
- Chart does not render
- Numbers do not update when new order placed

**Verification:**
- `GET /admin/dashboard` → stats cards with correct values

---

### Feature: Admin Product Management

**Done when ALL of these are true:**
1. [Functional] Product CRUD (create, read, update, delete)
2. [Functional] Multi-image upload: up to 5 images per product
3. [Functional] Product status toggle (active/inactive)
4. [Functional] Featured product toggle
5. [UI] Product table with image thumbnail, name, price, stock, status
6. [UI] Create/Edit form: all product fields + image gallery

**NOT done if any of these are true:**
- Product images not saving to storage
- Multiple images not displaying in edit form
- Delete product does not cascade delete images

**Verification:**
- `GET /admin/products` → product table
- `POST /admin/products` with images → images in storage/app/public/products/

---

### Feature: Admin Order Management

**Done when ALL of these are true:**
1. [Functional] Order list with status badge
2. [Functional] Order detail: customer info, items, shipping address, payment proof
3. [Functional] Update order status → creates entry in order_status_histories
4. [UI] Status update form with note field

**NOT done if any of these are true:**
- Status update does not create history entry
- Payment proof image not accessible

**Verification:**
- `PATCH /admin/orders/{id}` with status → status_history row created

---

### Feature: Dark Mode

**Done when ALL of these are true:**
1. [Functional] Toggle button switches between light/dark
2. [Functional] Preference saved to localStorage
3. [Functional] Respects prefers-color-scheme on first visit
4. [UI] No flash of wrong theme on page load
5. [UI] Dark mode: OLED black (#050505), card (#121212), accent glow

**NOT done if any of these are true:**
- Theme reverts to default on page refresh
- White flash visible before JS executes
- Colors do not match Velocità Lux dark tokens

**Verification:**
- Toggle theme → localStorage has 'theme' key
- Reload page → theme persists

---

### Feature: Responsive Design

**Done when ALL of these are true:**
1. [UI] Mobile (320px): single column, hamburger menu
2. [UI] Tablet (768px): 2-column product grid
3. [UI] Desktop (1024px): 3-column product grid
4. [UI] Large (1440px+): max-width container, 4-column grid

**NOT done if any of these are true:**
- Horizontal scroll on mobile
- Text too small to read
- Buttons not tappable on mobile

**Verification:**
- Chrome DevTools device toolbar: 320px, 768px, 1024px, 1440px

---

### Feature: Seeder Data

**Done when ALL of these are true:**
1. [Data] Admin user: admin@sneakerid.com / password
2. [Data] 5 brands: Nike, Adidas, New Balance, Puma, Jordan
3. [Data] 4 categories: Running, Basketball, Lifestyle, Training
4. [Data] 20 sample products with images (picsum.photos)

**NOT done if any of these are true:**
- Admin cannot login with default credentials
- Products do not have brand/category associations

**Verification:**
- `php artisan db:seed` → all data present
- Login as admin@sneakerid.com → success