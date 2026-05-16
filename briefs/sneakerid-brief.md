# PROJECT BRIEF — SneakerID Ecommerce Platform
**Tipe:** GREENFIELD
**Stack:** Laravel 12 · PHP 8.3+ · MySQL 8.0+ · Blade · Tailwind CSS
**Design System:** Velocità Lux
**Lokasi Project:** `D:\Kuliah\project allied\`
**Tanggal:** 2026-05-17

---

## CARA PAKAI

```powershell
cd "D:\Kuliah\project allied"
claude
```

Lalu ketik di Claude Code:
```
/start briefs/sneakerid-brief.md
```

---

## 1. Latar Belakang & Konteks

SneakerID adalah platform ecommerce sneakers premium buatan lokal yang ingin tampil sekelas Nike.com, Adidas.com, dan JD Sports. Project ini dibangun dari nol (GREENFIELD) — repo masih kosong, belum ada kode apapun.

Referensi desain sudah tersedia dalam 4 file HTML di dalam folder project:
- `sneakerid_premium_home/code.html` — Homepage
- `sneakerid_product_detail/code.html` — Product Detail
- `sneakerid_secure_checkout/code.html` — Checkout
- `admin_dashboard_overview/code.html` — Admin Dashboard
- `velocit_lux/DESIGN.md` — Design system & token lengkap

**Instruksi wajib untuk design-director:** Baca semua 4 file HTML referensi DAN `velocit_lux/DESIGN.md` sebelum menghasilkan `docs/design-direction.md`. Reproduksi layout, warna, tipografi, dan komponen secara akurat dalam Blade views.

---

## 2. Tujuan

Membangun platform ecommerce sneakers yang:
- Punya tampilan premium mengikuti design system Velocità Lux
- Fungsional penuh: browsing, cart, checkout, order tracking
- Ada dashboard admin untuk manajemen produk, order, dan laporan
- Responsive di semua device (mobile-first)
- Dark/light mode otomatis sesuai preferensi device

---

## 3. Role & Auth

### Role
1. **Admin** — akses penuh ke `/admin/*`
2. **Customer** — akses ke belanja, cart, wishlist, order

### Fitur Auth
- Register / Login / Logout
- Forgot Password
- Edit Profile + Ganti Password
- Role-based middleware (AdminMiddleware)

---

## 4. Database Requirements

### Tabel Wajib
| Tabel | Deskripsi |
|-------|-----------|
| `users` | Tambah kolom `role` enum(admin, customer) |
| `brands` | id, name, slug, logo, timestamps |
| `categories` | id, name, slug, timestamps |
| `products` | id, brand_id, category_id, name, slug, sku, description, price, stock, gender, color, release_date, thumbnail, is_featured, status, timestamps |
| `product_images` | id, product_id, image_path, timestamps |
| `carts` | id, user_id, timestamps |
| `cart_items` | id, cart_id, product_id, quantity, size, timestamps |
| `wishlists` | id, user_id, product_id, timestamps (unique: user+product) |
| `orders` | id, user_id, invoice_number, total_amount, shipping_address, courier, status, payment_proof, timestamps |
| `order_items` | id, order_id, product_id, quantity, size, price, timestamps |
| `order_status_histories` | id, order_id, status, note, timestamps |

### Order Status Flow
`pending` → `paid` → `processing` → `packed` → `shipped` → `delivered` → `completed`
*(dapat juga: `cancelled`, `refunded`)*

---

## 5. Fitur Product

- CRUD produk (admin)
- Multiple image upload per produk
- Filter: brand, kategori, gender, harga
- Search by nama/SKU
- Featured product (homepage highlight)
- Pagination
- SEO-friendly slug

**Fields produk:** name, slug, sku, description, price, stock, gender (men/women/unisex), color, release_date, thumbnail, is_featured, status (active/inactive)

---

## 6. Fitur Ecommerce (Customer Flow)

```
Homepage → Product Listing → Product Detail
                                    ↓
                            Add to Cart / Wishlist
                                    ↓
                               Cart Review
                                    ↓
                              Checkout Form
                    (address + courier + payment proof upload)
                                    ↓
                         Order Created + Invoice
                                    ↓
                            Order Tracking & History
```

### Checkout Rules
- Form: shipping address, pilih kurir, upload bukti bayar
- Auto-generate invoice number: `INV-YYYYMMDD-XXXX`
- Stock otomatis berkurang saat order dibuat
- Semua dalam satu DB transaction

---

## 7. Admin Dashboard

### Stats Cards
- Total Revenue
- Total Orders
- Total Produk Aktif
- Total Customer

### Konten
- Revenue chart (Chart.js atau simple Blade chart)
- Tabel Latest Orders (5 terakhir) + status badge
- Tabel Low Stock Sneakers (stock < 10)
- Best selling sneakers

### Admin Manajemen
- CRUD Produk + upload gambar multiple
- CRUD Brand + upload logo
- CRUD Kategori
- Kelola Order (lihat detail, update status, lihat bukti bayar)
- Lihat daftar Customer

---

## 8. Design System — Velocità Lux (WAJIB DIIKUTI PERSIS)

### Font
- **Heading / Display:** Sora (800/700/600 weight) — via Google Fonts
- **Body / Label:** Inter (400 weight) — via Google Fonts

### Color Tokens
```
Primary (Electric Blue):   #003ec7 / #0052ff
Secondary (Crimson):       #bc000a / #e2241f
Surface Light:             #fcf8f8
Surface Dark:              #050505
Card Dark:                 #121212
On-Surface Light:          #1c1b1b
On-Surface Dark:           #ffffff
Outline:                   #737688
Container:                 #f0edec
```

### Spacing & Shape
- Base unit: **8px** (semua spacing kelipatan 8)
- Button radius: `0.5rem` (8px)
- Card radius: `1rem` (16px)
- Pill: `9999px`
- Transition: `200ms ease-out` untuk semua hover/focus
- Max container: `1440px`

### Component Rules
- **Navbar:** Fixed, `backdrop-blur-md bg-white/80 dark:bg-black/80`, glassmorphism
- **Product Card:** hover `scale(1.02)` + border glow, badge "New" (blue) / "Limited" (red), wishlist heart icon
- **Buttons Primary:** solid `#1c1b1b` (light) / `#ffffff` (dark), 16px vertical padding
- **Shadow:** sangat soft — `0px 4px 20px rgba(0,0,0,0.04)`, TIDAK boleh shadow berat
- **Dark mode:** OLED Black `#050505`, card `#121212`, accent glow pada primary

### Dark Mode Implementation
```html
<!-- Di <head> semua layout — WAJIB ada -->
<script>
  const theme = localStorage.getItem('theme') ||
    (window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light');
  document.documentElement.classList.toggle('dark', theme === 'dark');
</script>
```

### Tailwind Config Wajib
```js
tailwind.config = {
  darkMode: "class",
  theme: {
    extend: {
      colors: {
        "primary": "#003ec7",
        "primary-container": "#0052ff",
        "secondary": "#bc000a",
        "secondary-container": "#e2241f",
        "surface": "#fcf8f8",
        "on-surface": "#1c1b1b",
        "on-surface-variant": "#434656",
        "surface-container": "#f0edec",
        "surface-container-low": "#f6f3f2",
        "surface-container-high": "#ebe7e7",
        "outline": "#737688",
        "outline-variant": "#c3c5d9",
        "inverse-surface": "#313030",
      },
      fontFamily: {
        "display": ["Sora", "sans-serif"],
        "body": ["Inter", "sans-serif"],
      },
      borderRadius: {
        "card": "1rem",
      }
    }
  }
}
```

---

## 9. Arsitektur Kode (MVC + Service-Repository)

### Layer Structure
```
Request → Controller → Service → Repository → Model → Database
```

### Controller Rules
- Slim controller — hanya terima request dan return response
- Business logic → Service
- Semua query → Repository

### Struktur Direktori
```
app/
├── Http/
│   ├── Controllers/
│   │   ├── HomeController.php
│   │   ├── ProductController.php
│   │   ├── CartController.php
│   │   ├── WishlistController.php
│   │   ├── CheckoutController.php
│   │   ├── OrderController.php
│   │   └── Admin/
│   │       ├── DashboardController.php
│   │       ├── ProductController.php
│   │       ├── BrandController.php
│   │       ├── CategoryController.php
│   │       └── OrderController.php
│   ├── Middleware/
│   │   └── AdminMiddleware.php
│   └── Requests/
│       ├── StoreProductRequest.php
│       ├── UpdateProductRequest.php
│       └── CheckoutRequest.php
├── Models/
│   ├── User.php, Brand.php, Category.php
│   ├── Product.php, ProductImage.php
│   ├── Cart.php, CartItem.php, Wishlist.php
│   └── Order.php, OrderItem.php, OrderStatusHistory.php
├── Repositories/
│   ├── ProductRepository.php
│   └── OrderRepository.php
└── Services/
    ├── OrderService.php    — invoice, kurangi stock, transaction
    ├── CartService.php     — sync cart, hitung total
    └── ProductService.php  — filter, search, eager loading
```

---

## 10. Blade Views Structure

```
resources/views/
├── layouts/
│   ├── app.blade.php          — customer (navbar + footer)
│   ├── admin.blade.php        — admin (sidebar + header)
│   └── guest.blade.php        — auth pages
├── components/
│   ├── navbar.blade.php       — glassmorphism, fixed
│   ├── footer.blade.php       — dark multi-column
│   ├── product-card.blade.php
│   ├── sidebar.blade.php      — admin sidebar
│   ├── status-badge.blade.php
│   ├── toast.blade.php
│   └── dark-toggle.blade.php
├── home/index.blade.php
├── shop/index.blade.php + show.blade.php
├── cart/index.blade.php
├── checkout/index.blade.php
├── orders/index.blade.php + show.blade.php
├── wishlist/index.blade.php
└── admin/
    ├── dashboard/index.blade.php
    ├── products/ (index, create, edit)
    ├── brands/index.blade.php
    ├── categories/index.blade.php
    └── orders/ (index, show)
```

---

## 11. Routes

```php
// Public
GET  /                     → HomeController@index
GET  /shop                 → ProductController@index
GET  /products/{slug}      → ProductController@show

// Customer (auth required)
GET|POST|PATCH|DELETE /cart/* → CartController
POST /wishlist/toggle         → WishlistController@toggle
GET  /wishlist                → WishlistController@index
GET|POST /checkout            → CheckoutController
GET  /orders                  → OrderController@index
GET  /orders/{invoice}        → OrderController@show

// Admin (auth + AdminMiddleware)
GET  /admin/dashboard         → Admin\DashboardController@index
RESOURCE /admin/products      → Admin\ProductController
RESOURCE /admin/brands        → Admin\BrandController
RESOURCE /admin/categories    → Admin\CategoryController
GET|PATCH /admin/orders/*     → Admin\OrderController
```

---

## 12. Status Badge Colors

| Status | Tailwind Class |
|--------|---------------|
| pending | `bg-yellow-100 text-yellow-800` |
| paid | `bg-blue-100 text-blue-800` |
| processing | `bg-indigo-100 text-indigo-800` |
| packed | `bg-purple-100 text-purple-800` |
| shipped | `bg-cyan-100 text-cyan-800` |
| delivered | `bg-green-100 text-green-800` |
| completed | `bg-emerald-100 text-emerald-800` |
| cancelled | `bg-red-100 text-red-800` |
| refunded | `bg-gray-100 text-gray-800` |

---

## 13. Seeder (Data Awal)

```
Admin default:
  email:    admin@sneakerid.com
  password: password

Brands:     Nike, Adidas, New Balance, Puma, Jordan
Categories: Running, Basketball, Lifestyle, Training
Products:   20 sample produk (gambar: picsum.photos placeholder)
```

---

## 14. Wave Plan (Referensi untuk wave-planner)

### Wave 1 — Foundation
```
be-developer:
  - Semua migrations (11 tabel)
  - Semua Models + relationships
  - AdminMiddleware
  - DatabaseSeeder (admin, brands, categories, 20 products)
  - Laravel Breeze install + konfigurasi kolom role
```

### Wave 2 — Backend Core
```
be-developer:
  - Repositories (ProductRepository, OrderRepository)
  - Services (OrderService, CartService, ProductService)
  - Controllers: Home, Product, Cart, Wishlist, Checkout, Order
  - Admin Controllers: Dashboard, Product, Brand, Category, Order
  - Form Requests: StoreProductRequest, CheckoutRequest, dll
  - Routes lengkap (web.php)
  - Storage filesystem config + php artisan storage:link
```

### Wave 3 — Frontend Customer
```
fe-developer (referensi: sneakerid_premium_home + sneakerid_product_detail + sneakerid_secure_checkout):
  - layouts/app.blade.php (navbar glassmorphism + footer)
  - layouts/guest.blade.php
  - Semua components/ (navbar, footer, product-card, dark-toggle, toast, status-badge)
  - home/index.blade.php (hero + featured + brands + new arrivals)
  - shop/index.blade.php (grid + filter sidebar)
  - shop/show.blade.php (product detail + gallery + size picker)
  - cart/index.blade.php
  - checkout/index.blade.php (2-column form)
  - orders/index.blade.php + show.blade.php (tracking timeline)
  - wishlist/index.blade.php
```

### Wave 4 — Frontend Admin
```
fe-developer (referensi: admin_dashboard_overview):
  - layouts/admin.blade.php (sidebar + header)
  - components/sidebar.blade.php
  - admin/dashboard/index.blade.php (stats cards + chart + tables)
  - admin/products/ (index + create + edit + multiple image upload)
  - admin/brands/index.blade.php
  - admin/categories/index.blade.php
  - admin/orders/ (index + show + status update form)
```

### Wave 5 — Polish
```
be-developer + fe-developer:
  - Dark mode localStorage persistence
  - Lazy image loading di product grid
  - SEO meta tags (title, description, og)
  - Toast notifications
  - Mobile responsive fixes (320px - 1440px)
  - Breeze auth views restyle sesuai Velocità Lux
```

---

## 15. Acceptance Criteria

```
AUTH:
[ ] Register customer → redirect ke /
[ ] Login admin → redirect ke /admin/dashboard
[ ] Customer akses /admin/* → redirect ke /

CUSTOMER FLOW:
[ ] Product listing + pagination berfungsi
[ ] Search dan filter (brand, kategori, gender) berfungsi
[ ] Add to cart tersimpan di DB
[ ] Checkout: stock berkurang + invoice ter-generate + order tersimpan
[ ] Upload bukti bayar tersimpan di storage/
[ ] Order history + tracking tampil per user

ADMIN:
[ ] Stats cards akurat (revenue, orders, products, customers)
[ ] CRUD produk + multiple image upload berfungsi
[ ] Update status order + catat ke order_status_histories
[ ] Low stock warning (stock < 10) tampil di dashboard

DESIGN:
[ ] Font Sora pada semua heading, Inter untuk body
[ ] Dark mode toggle berfungsi + persist di localStorage
[ ] Navbar glassmorphism berfungsi saat scroll
[ ] Product card hover: scale(1.02) + border glow — BUKAN shadow berat
[ ] Status badge warna sesuai mapping
[ ] Responsive: 320px · 768px · 1024px · 1440px+

PERFORMA:
[ ] Eager loading aktif (no N+1: Product::with(['brand','category','images']))
[ ] Lazy image loading di product grid
[ ] storage:link sudah jalan (gambar bisa diakses via URL)
```

---

## 16. Catatan Teknis untuk Agent

- `be-developer` wajib ikuti `laravel-conventions/SKILL.md` (Service-Repository pattern)
- `fe-developer` wajib reproduksi komponen persis dari 4 HTML referensi
- Dark mode: Tailwind `darkMode: "class"` — BUKAN CSS media query
- Semua Blade view extend layout yang sesuai (app / admin / guest)
- `OrderService` wajib pakai `DB::transaction()` yang mencakup: create order + order items + decrement stock + create status history + clear cart
- Tailwind via CDN — config `tailwind.config` inline di setiap layout, persis seperti di HTML referensi
- Laravel Breeze: `composer require laravel/breeze && php artisan breeze:install blade`
- Icons: Material Symbols Outlined dari Google CDN (admin panel)
- Image upload: `Storage::disk('public')->put()` + `php artisan storage:link`
