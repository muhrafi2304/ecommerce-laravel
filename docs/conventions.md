# SneakerID — Coding Conventions

## Architecture: Service-Repository Pattern

```
Request → Controller → Service → Repository → Model → Database
```

- **Controller**: Slim — only receive request and return response
- **Business Logic**: Service layer
- **All Queries**: Repository layer

---

## Controller Conventions

```php
// app/Http/Controllers/ProductController.php
class ProductController extends Controller
{
    public function index(ProductService $service) { /* ... */ }
    public function show(string $slug, ProductService $service) { /* ... */ }
}
```

- One method per action (index, show, create, store, edit, update, destroy)
- Use route model binding where possible
- Inject services via constructor or method injection
- Return: `view()`, `redirect()`, `response()->json()`

---

## Service Conventions

```php
// app/Services/ProductService.php
class ProductService
{
    public function __construct(
        private ProductRepository $repo
    ) {}

    public function getFilteredProducts(array $filters): Collection { /* ... */ }
}
```

- One service per domain (ProductService, CartService, OrderService)
- Inject repositories in constructor
- No HTTP concerns (no request/response objects)
- Return domain objects, collections, or DTOs

---

## Repository Conventions

```php
// app/Repositories/ProductRepository.php
class ProductRepository
{
    public function __construct(private Product $model) {}

    public function getActiveWithRelations(): Collection
    {
        return $this->model
            ->with(['brand', 'category', 'images'])
            ->where('status', 'active')
            ->orderBy('created_at', 'desc')
            ->get();
    }
}
```

- One repository per model
- Inject model in constructor
- No business logic — data access only
- Use scopes for common queries

---

## Model Conventions

```php
class Product extends Model
{
    protected $fillable = [
        'brand_id', 'category_id', 'name', 'slug', 'sku',
        'description', 'price', 'stock', 'gender', 'color',
        'release_date', 'thumbnail', 'is_featured', 'status'
    ];

    public function brand(): BelongsTo { return $this->brand(); }
    public function category(): BelongsTo { return $this->category(); }
    public function images(): HasMany { return $this->images(); }
    public function cartItems(): HasMany { return $this->cartItems(); }

    public function scopeActive($q) { $q->where('status', 'active'); }
    public function scopeFeatured($q) { $q->where('is_featured', true); }
}
```

- Define relationships as methods (not array syntax)
- Use `$fillable` for mass assignment
- Add scopes for frequently used query conditions
- Use proper type hints

---

## Migration Conventions

```php
// database/migrations/xxxx_create_products_table.php
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->foreignId('brand_id')->constrained()->cascadeOnDelete();
            $table->foreignId('category_id')->constrained()->cascadeOnDelete();
            $table->string('name');
            $table->string('slug')->unique();
            // ...
            $table->timestamps();
        });
    }
};
```

- One table per migration file
- Use `$table->foreignId()` over `$table->unsignedBigInteger()`
- Use `constrained()->cascadeOnDelete()` for foreign keys
- Use `timestamps()` for created_at/updated_at

---

## Route Conventions

```php
// routes/web.php

// Public
Route::get('/', HomeController::class)->name('home');
Route::get('/shop', [ProductController::class, 'index'])->name('shop');
Route::get('/products/{slug}', [ProductController::class, 'show'])->name('products.show');

// Customer (auth)
Route::middleware('auth')->group(function () {
    Route::resource('cart', CartController::class)->only(['index', 'store', 'update', 'destroy']);
    Route::post('/wishlist/toggle', [WishlistController::class, 'toggle'])->name('wishlist.toggle');
});

// Admin
Route::middleware(['auth', 'admin'])->prefix('admin')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('admin.dashboard');
    Route::resource('products', ProductController::class);
});
```

- Use named routes (`->name('...')`)
- Use controller array syntax: `[Controller::class, 'method']`
- Group routes by domain and middleware
- Resource routes for CRUD operations

---

## Form Request Conventions

```php
// app/Http/Requests/StoreProductRequest.php
class StoreProductRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'slug' => 'required|string|max:255|unique:products,slug',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'brand_id' => 'required|exists:brands,id',
            'category_id' => 'required|exists:categories,id',
            // ...
        ];
    }
}
```

- One FormRequest per store/update action
- Use validation rules array
- Custom messages in `messages()` method if needed

---

## Middleware Conventions

```php
// app/Http/Middleware/AdminMiddleware.php
class AdminMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        if (!$request->user() || $request->user()->role !== 'admin') {
            return redirect('/')->with('error', 'Access denied.');
        }
        return $next($request);
    }
}
```

- Register in `bootstrap/app.php`
- Use for role-based access control
- Return redirect for unauthorized access

---

## Blade View Conventions

```
resources/views/
├── layouts/
│   ├── app.blade.php          # Customer layout (navbar + footer)
│   ├── admin.blade.php        # Admin layout (sidebar + header)
│   └── guest.blade.php        # Auth pages
├── components/
│   ├── navbar.blade.php
│   ├── footer.blade.php
│   ├── product-card.blade.php
│   ├── sidebar.blade.php
│   ├── status-badge.blade.php
│   └── toast.blade.php
├── home/index.blade.php
├── shop/index.blade.php
├── shop/show.blade.php
├── cart/index.blade.php
├── checkout/index.blade.php
├── orders/index.blade.php
├── orders/show.blade.php
├── wishlist/index.blade.php
└── admin/
    ├── dashboard/index.blade.php
    ├── products/index.blade.php
    ├── products/create.blade.php
    ├── products/edit.blade.php
    ├── brands/index.blade.php
    ├── categories/index.blade.php
    ├── orders/index.blade.php
    └── orders/show.blade.php
```

- Use `layouts.app`, `layouts.admin`, `layouts.guest` for extends
- Components in `components/` directory
- Use `View::make()` or `view()` helper
- Use slot for component content

---

## Database Seeder Conventions

```php
// database/seeders/DatabaseSeeder.php
class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Admin
        User::create([
            'name' => 'Admin',
            'email' => 'admin@sneakerid.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        // Brands
        collect(['Nike', 'Adidas', 'New Balance', 'Puma', 'Jordan'])->each(function ($name) {
            Brand::create(['name' => $name, 'slug' => Str::slug($name)]);
        });

        // Categories
        collect(['Running', 'Basketball', 'Lifestyle', 'Training'])->each(function ($name) {
            Category::create(['name' => $name, 'slug' => Str::slug($name)]);
        });
    }
}
```

- Seed admin user first
- Use `collect()->each()` for multiple records
- Use `Str::slug()` for generating slugs
- Run in order: users → brands → categories → products

---

## File Upload Conventions

```php
// Store
$path = $request->file('image')->store('products', 'public');

// Retrieve
Storage::disk('public')->url($path);

// Link storage
// php artisan storage:link
```

- Use `Storage::disk('public')` for user uploads
- Store in `storage/app/public/`
- Run `php artisan storage:link` after setup
- Validate file type and size in FormRequest

---

## Order Transaction Rules

```php
// app/Services/OrderService.php
public function checkout(array $data, User $user): Order
{
    return DB::transaction(function () use ($data, $user) {
        // 1. Create order
        $order = Order::create([/* ... */]);

        // 2. Create order items
        foreach ($cartItems as $item) {
            OrderItem::create([/* ... */]);
        }

        // 3. Decrement stock (with lockForUpdate)
        Product::where('id', $item->product_id)
            ->lockForUpdate()
            ->decrement('stock', $item->quantity);

        // 4. Create status history
        OrderStatusHistory::create([/* ... */]);

        // 5. Clear cart
        CartItem::where('cart_id', $cart->id)->delete();

        return $order;
    });
}
```

- ALL order operations MUST be wrapped in `DB::transaction()`
- Use `lockForUpdate()` on stock check to prevent race conditions
- Execute in order: order → items → stock decrement → history → clear cart
- Throw exception on failure — transaction auto-rolls back

---

## Naming Conventions

| Item | Convention | Example |
|------|-----------|---------|
| Model | PascalCase singular | `ProductImage` |
| Table | snake_case plural | `product_images` |
| Controller | PascalCase + Controller | `ProductController` |
| Service | PascalCase + Service | `ProductService` |
| Repository | PascalCase + Repository | `ProductRepository` |
| Middleware | PascalCase | `AdminMiddleware` |
| View | kebab-case | `product-detail.blade.php` |
| Route | kebab-case | `/product-detail` |
| Variable | camelCase | `$totalAmount` |
| Method | camelCase | `getActiveProducts()` |
| Scope | lowercase | `->active()` |

---

## Tailwind CSS Conventions

- Use `@tailwind` or CDN with JIT
- Use CSS custom properties for design tokens
- Use `dark:` variant for dark mode (class-based)
- Use `group-hover:` for card interactions
- Use `backdrop-blur:` for glassmorphism
- No arbitrary values unless in design tokens

---

## Dark Mode Implementation

```html
<!-- In <head> of every layout -->
<script>
  const theme = localStorage.getItem('theme') ||
    (window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light');
  document.documentElement.classList.toggle('dark', theme === 'dark');
</script>
```

- Tailwind: `darkMode: 'class'`
- Store preference in `localStorage`
- Respect `prefers-color-scheme` as fallback