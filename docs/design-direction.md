# Design Direction — SneakerID Ecommerce Platform
Generated: 2026-05-17
Design System: Velocita Lux
Mode: FRESH (GREENFIELD)

---

## Brand Personality

**Velocita Lux** is engineered for the high-velocity world of premium sneaker commerce, where scarcity meets technical excellence. The brand personality is **exclusive, athletic, and technologically advanced**, evoking the feeling of a high-end digital gallery rather than a traditional storefront.

The style is **Modern Minimalist** infused with **Luxury Sports** aesthetics — aggressive whitespace, precision-engineered typography, and a "high-fidelity" finish. The interface acts as a silent stage for product photography.

---

## Color Palette

### Core Identity

| Token | Hex | Usage | Tailwind Class |
|-------|-----|-------|----------------|
| `primary` | `#003ec7` | CTAs, links, "In Stock", interactive highlights | `text-primary`, `bg-primary` |
| `primary-container` | `#0052ff` | Active nav background, primary highlights | `bg-primary-container`, `text-on-primary-container` |
| `secondary` | `#bc000a` | "Limited Drop" alerts, "Sold Out", urgency | `bg-secondary`, `text-secondary` |
| `secondary-container` | `#e2241f` | Secondary badges | `bg-secondary-container` |
| `tertiary` | `#952200` | Tertiary accents | `text-tertiary` |
| `tertiary-container` | `#bf3003` | Low stock badges | `bg-tertiary-container` |

### Surface Scale (Light Mode)

| Token | Hex | Usage | Tailwind Class |
|-------|-----|-------|----------------|
| `background` | `#fcf8f8` | Page background | `bg-background` |
| `surface` | `#fcf8f8` | Base surface | `bg-surface` |
| `surface-bright` | `#fcf8f8` | Bright variant | `bg-surface-bright` |
| `surface-dim` | `#dcd9d9` | Dimmed surface | `bg-surface-dim` |
| `surface-container-lowest` | `#ffffff` | Cards, inputs | `bg-surface-container-lowest` |
| `surface-container-low` | `#f6f3f2` | Elevated containers | `bg-surface-container-low` |
| `surface-container` | `#f0edec` | Container default | `bg-surface-container` |
| `surface-container-high` | `#ebe7e7` | Higher elevation | `bg-surface-container-high` |
| `surface-container-highest` | `#e5e2e1` | Highest elevation | `bg-surface-container-highest` |
| `surface-variant` | `#e5e2e1` | Variants | `bg-surface-variant` |

### Text & Borders

| Token | Hex | Usage | Tailwind Class |
|-------|-----|-------|----------------|
| `on-surface` | `#1c1b1b` | Primary text | `text-on-surface` |
| `on-surface-variant` | `#434656` | Secondary text | `text-on-surface-variant` |
| `outline` | `#737688` | Borders, dividers | `border-outline` |
| `outline-variant` | `#c3c5d9` | Subtle borders | `border-outline-variant` |
| `inverse-surface` | `#313030` | Dark surfaces | `bg-inverse-surface` |
| `inverse-on-surface` | `#f3f0ef` | Text on dark | `text-inverse-on-surface` |
| `inverse-primary` | `#b7c4ff` | Primary on dark | `text-inverse-primary` |

### Fixed Colors (High Contrast)

| Token | Hex | Usage |
|-------|-----|-------|
| `primary-fixed` | `#dde1ff` | Fixed primary bg |
| `primary-fixed-dim` | `#b7c4ff` | Fixed primary dim |
| `on-primary-fixed` | `#001452` | Text on fixed primary |
| `on-primary-fixed-variant` | `#0038b6` | Text variant on fixed |
| `secondary-fixed` | `#ffdad5` | Fixed secondary bg |
| `secondary-fixed-dim` | `#ffb4aa` | Fixed secondary dim |
| `on-secondary-fixed` | `#410001` | Text on fixed secondary |
| `tertiary-fixed` | `#ffdbd2` | Fixed tertiary bg |
| `tertiary-fixed-dim` | `#ffb4a1` | Fixed tertiary dim |
| `on-tertiary-fixed` | `#3c0800` | Text on fixed tertiary |

### Semantic

| Token | Hex | Usage | Tailwind Class |
|-------|-----|-------|----------------|
| `error` | `#ba1a1a` | Error states | `text-error`, `bg-error` |
| `error-container` | `#ffdad6` | Error backgrounds | `bg-error-container` |
| `on-error` | `#ffffff` | Text on error | `text-on-error` |
| `on-error-container` | `#93000a` | Text in error container | `text-on-error-container` |
| `surface-tint` | `#004ced` | Tint color | `text-surface-tint` |

---

## Typography

### Font Stack

- **Headings**: `Sora` (Google Fonts) — weights 600, 700, 800
  - Justification: Geometric, modern edge, tight letter-spacing at large sizes creates impact for sneaker drops
- **Body**: `Inter` (Google Fonts) — weights 400, 700
  - Justification: Neutral, systematic character, exceptional legibility at small sizes
- **Icons**: `Material Symbols Outlined` (Google Fonts) — weight 400, FILL 0, opsz 24

### Type Scale

| Token | Font | Size | Weight | Line Height | Letter Spacing | Tailwind Class |
|-------|------|------|--------|-------------|----------------|----------------|
| `display-lg` | Sora | 64px | 800 | 1.1 | -0.04em | `text-display-lg` |
| `display-lg-mobile` | Sora | 40px | 800 | 1.1 | -0.03em | `text-display-lg-mobile` |
| `headline-xl` | Sora | 40px | 700 | 1.2 | -0.02em | `text-headline-xl` |
| `headline-xl-mobile` | Sora | 32px | 700 | 1.2 | -0.02em | `text-headline-xl-mobile` |
| `headline-md` | Sora | 24px | 600 | 1.3 | — | `text-headline-md` |
| `body-lg` | Inter | 18px | 400 | 1.6 | — | `text-body-lg` |
| `body-md` | Inter | 16px | 400 | 1.5 | — | `text-body-md` |
| `label-caps` | Inter | 12px | 700 | 1 | 0.1em | `text-label-caps` |

### Usage Notes

- `display-lg`: Hero sections, major collection titles only
- `headline-xl`: Section headings, product names
- `label-caps`: Category tags, breadcrumbs, SKU specs, button labels — ALWAYS uppercase with `tracking-widest`

---

## Spacing System

### Base Unit: 8px

All spacing MUST be multiples of 8px: `8, 16, 24, 32, 48, 64, 80, 120`

### Spacing Tokens

| Token | Value | Usage | Tailwind Class |
|-------|-------|-------|----------------|
| `unit` | 8px | Base unit | — |
| `gutter` | 24px | Grid gap, card gaps | `gap-gutter` |
| `margin-desktop` | 64px | Horizontal padding desktop | `px-margin-desktop` |
| `margin-mobile` | 20px | Horizontal padding mobile | `px-margin-mobile` |
| `section-gap` | 120px | Vertical spacing between sections | `py-section-gap` |
| `container-max` | 1440px | Max content width | `max-w-container-max` |

### Responsive Padding Classes

```html
<!-- Desktop: 64px horizontal -->
<nav class="px-margin-desktop">...</nav>

<!-- Mobile: 20px horizontal -->
<main class="px-margin-mobile md:px-margin-desktop">...</main>
```

---

## Border Radius

| Token | Value | Usage | Tailwind Class |
|-------|-------|-------|----------------|
| `sm` | 0.25rem (4px) | Small elements | `rounded-sm` |
| DEFAULT | 0.5rem (8px) | Buttons, inputs | `rounded` |
| `md` | 0.75rem (12px) | Cards | `rounded-xl` |
| `lg` | 1rem (16px) | Large containers | `rounded-lg` |
| `xl` | 1.5rem (24px) | Hero sections | `rounded-2xl` |
| `full` | 9999px | Pills, avatars | `rounded-full` |

---

## Layout & Grid

### Grid System

- **Desktop**: 12-column fluid grid
- **Mobile**: 4-column grid (via `grid-cols-1` md: `md:grid-cols-2` etc.)

### Container

- Max width: `1440px` (`max-w-container-max`)
- Centered: `mx-auto`

### Product Grid

| View | Columns | Items Per Row |
|------|---------|--------------|
| Desktop | 12 | 4 (col-span-3 each) or 2 (col-span-6 for featured) |
| Tablet | 8 | 2 |
| Mobile | 4 or 1 | 1-2 |

### Common Grid Patterns

```html
<!-- Product detail: 7 cols images, 5 cols info -->
<div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter lg:gap-16">
  <div class="lg:col-span-7">...</div>
  <div class="lg:col-span-5">...</div>
</div>

<!-- Checkout: 8 cols form, 4 cols summary -->
<div class="grid grid-cols-12 gap-gutter">
  <div class="col-span-12 lg:col-span-8">...</div>
  <div class="col-span-12 lg:col-span-4">...</div>
</div>

<!-- Admin bento: mixed 12-col grid -->
<div class="grid grid-cols-12 gap-gutter">
  <div class="col-span-12 lg:col-span-8">...</div>
  <div class="col-span-12 lg:col-span-4">...</div>
</div>
```

### Responsive Breakpoints

| Breakpoint | Width | Usage |
|------------|-------|-------|
| Default | 0-767px | Mobile |
| `md` | 768px+ | Tablet |
| `lg` | 1024px+ | Desktop |
| `xl` | 1280px+ | Wide |

---

## Components

### Navigation Bar (Glassmorphism)

```html
<header class="bg-surface/80 backdrop-blur-xl border-b border-outline-variant/30 docked full-width top-0 sticky z-50 shadow-sm">
  <nav class="flex justify-between items-center w-full px-margin-desktop py-4 max-w-container-max mx-auto">
    <!-- Logo -->
    <div class="font-headline-xl text-headline-xl tracking-tighter text-on-surface">SneakerID</div>
    <!-- Nav Links -->
    <div class="hidden md:flex items-center gap-8">
      <a class="font-label-caps text-label-caps text-on-surface-variant hover:text-primary transition-colors duration-200">Drops</a>
      <a class="font-label-caps text-label-caps text-primary border-b-2 border-primary pb-1">New Arrivals</a>
    </div>
    <!-- Icons -->
    <div class="flex items-center gap-6">
      <button class="material-symbols-outlined text-on-surface-variant hover:bg-surface-container-low transition-all duration-200 p-2 rounded-full">favorite</button>
    </div>
  </nav>
</header>
```

**Key characteristics:**
- `bg-surface/80` with `backdrop-blur-xl` (glassmorphism effect)
- Border: `border-b border-outline-variant/30`
- Sticky positioning with high z-index
- Logo uses `font-headline-xl tracking-tighter`
- Active nav link: `text-primary border-b-2 border-primary`

### Product Card (Hover Scale)

```html
<div class="group relative bg-surface border border-transparent hover:border-outline-variant/30 hover:scale-[1.02] transition-all duration-300 overflow-hidden">
  <div class="relative aspect-square overflow-hidden bg-surface-container-highest">
    <img class="w-full h-full object-cover mix-blend-multiply group-hover:scale-110 transition-transform duration-300">
    <!-- Badge -->
    <span class="absolute top-4 right-4 bg-primary text-white font-label-caps text-[10px] px-3 py-1 rounded-full">TRENDING</span>
    <!-- Hover Actions -->
    <div class="absolute inset-0 bg-black/5 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center gap-4">
      <button class="bg-white p-3 rounded-full shadow-lg hover:scale-110 transition-transform">
        <span class="material-symbols-outlined text-black">shopping_cart</span>
      </button>
    </div>
  </div>
  <div class="p-6">
    <p class="font-label-caps text-[10px] text-outline mb-1 uppercase tracking-widest">Brand</p>
    <h4 class="font-headline-md text-headline-md text-on-surface mb-2 truncate">Product Name</h4>
    <p class="font-headline-md text-headline-md text-primary">$220.00</p>
  </div>
</div>
```

**Key characteristics:**
- `hover:scale-[1.02]` — subtle lift on hover
- `hover:border-outline-variant/30` — border appears on hover
- Image: `group-hover:scale-110` inside container
- Badge: top-right absolute, `rounded-full`, `font-label-caps text-[10px]`
- Product info padding: `p-6`
- Brand label: `text-outline uppercase tracking-widest`

### Buttons

#### Primary (Solid Dark)

```html
<button class="w-full py-6 bg-on-surface text-surface font-label-caps text-label-caps rounded-lg hover:opacity-90 active:scale-[0.98] transition-all">
  Add to Cart
</button>
```

- Background: `bg-on-surface` (dark)
- Text: `text-surface` (light)
- Padding: `py-6` (24px vertical)
- Border radius: `rounded-lg`
- Hover: `opacity-90`
- Active: `active:scale-[0.98]`

#### Ghost (Outline)

```html
<button class="w-full py-6 border border-on-surface text-on-surface font-label-caps text-label-caps rounded-lg flex items-center justify-center gap-2 hover:bg-surface-container-low transition-all">
  <span class="material-symbols-outlined text-[18px]">favorite</span>
  Add to Wishlist
</button>
```

- Border: `border border-on-surface`
- Hover: `hover:bg-surface-container-low`

#### Primary Blue

```html
<button class="w-full bg-primary text-on-primary py-5 rounded-full font-bold text-lg hover:bg-primary/90 transition-all duration-200 shadow-lg active:scale-95">
  Place Order
</button>
```

- Background: `bg-primary`
- Text: `text-on-primary`
- Border radius: `rounded-full` (pill shape)
- Hover: `hover:bg-primary/90`
- Active: `active:scale-95`

### Size Selector Grid

```html
<div class="grid grid-cols-4 gap-2">
  <button class="py-4 border border-outline-variant rounded-lg font-label-caps text-label-caps hover:border-primary hover:text-primary transition-all">7</button>
  <button class="py-4 border border-primary bg-surface-container-low text-primary rounded-lg font-label-caps text-label-caps">9</button>
  <button class="py-4 border border-outline-variant rounded-lg font-label-caps text-label-caps opacity-40 cursor-not-allowed">13</button>
</div>
```

- Grid: `grid-cols-4 gap-2`
- Default size: `border border-outline-variant`
- Selected: `border border-primary bg-surface-container-low text-primary`
- Disabled: `opacity-40 cursor-not-allowed`

### Color Swatch Selector

```html
<div class="flex gap-3">
  <button class="w-10 h-10 rounded-full border-2 border-primary bg-primary ring-2 ring-offset-2 ring-transparent transition-all"></button>
  <button class="w-10 h-10 rounded-full border border-outline-variant bg-inverse-surface hover:ring-2 hover:ring-primary hover:ring-offset-2 transition-all"></button>
  <button class="w-10 h-10 rounded-full border border-outline-variant bg-secondary-container hover:ring-2 hover:ring-primary hover:ring-offset-2 transition-all"></button>
</div>
```

- Size: `w-10 h-10`
- Shape: `rounded-full`
- Selected: `border-2 border-primary ring-2 ring-offset-2 ring-transparent`
- Unselected: `border border-outline-variant`

### Form Inputs (Underline Style)

```html
<input class="border-b-2 border-outline-variant bg-transparent py-3 focus:border-primary focus:ring-0 transition-colors duration-200 outline-none" placeholder="Enter city" type="text"/>
```

- Border: `border-b-2 border-outline-variant` (bottom only)
- Focus: `focus:border-primary`
- Background: `bg-transparent`
- No ring on focus: `focus:ring-0`

### Radio/Courier Cards (Peer Checked)

```html
<label class="relative flex items-center p-6 border border-outline-variant rounded-xl cursor-pointer hover:bg-surface-container-low transition-all duration-200 group">
  <input class="hidden peer" name="courier" type="radio"/>
  <div class="flex flex-col flex-1">
    <span class="font-bold text-on-surface">Express Delivery</span>
    <span class="text-on-surface-variant text-sm">2-3 Business Days</span>
  </div>
  <span class="font-bold text-primary">$15.00</span>
  <div class="absolute inset-0 border-2 border-transparent peer-checked:border-primary rounded-xl"></div>
</label>
```

- Peer pattern for radio selection
- Selected state: `peer-checked:border-primary`
- Hover effect: `hover:bg-surface-container-low`

### Badges

| Badge | Background | Text | Use Case |
|-------|------------|------|----------|
| NEW | `bg-primary` | `text-on-primary` | New releases |
| TRENDING | `bg-primary` | `text-white` | Trending items |
| LIMITED | `bg-secondary` | `text-on-secondary` | Limited drops |
| EXCLUSIVE | `bg-tertiary` | `text-on-tertiary` | Exclusive items |
| Sold Out Soon | `bg-secondary` | `text-white` | Low stock urgency |
| Processing | `bg-tertiary-fixed` | `text-on-tertiary-fixed-variant` | Order status |
| Paid | `bg-primary/10` | `text-primary` | Order status |
| Shipped | `bg-surface-container-highest` | `text-on-surface-variant` | Order status |

Badge specs:
- Font: `font-label-caps text-[10px]` (or `text-[11px]` for status badges)
- Padding: `px-3 py-1`
- Border radius: `rounded` (small, rectangular) or `rounded-full` (pill)

### Admin Sidebar Navigation

```html
<aside class="bg-surface-container-lowest h-screen w-64 fixed left-0 top-0 border-r border-outline-variant flex flex-col gap-unit p-6 h-full z-50">
  <div class="mb-10">
    <h1 class="font-headline-md text-headline-md font-black text-on-surface">SneakerID Admin</h1>
  </div>
  <nav class="flex-grow space-y-2">
    <a class="flex items-center gap-3 bg-primary-container text-on-primary-container font-bold rounded-lg px-4 py-3" href="#">
      <span class="material-symbols-outlined">dashboard</span>
      <span>Dashboard</span>
    </a>
    <a class="flex items-center gap-3 text-on-surface-variant hover:bg-surface-container-high rounded-lg px-4 py-3" href="#">
      <span class="material-symbols-outlined">inventory_2</span>
      <span>Products</span>
    </a>
  </nav>
  <div class="mt-auto pt-6 border-t border-outline-variant">
    <button class="w-full bg-primary text-on-primary font-label-caps text-label-caps py-4 rounded-lg">
      New Drop
    </button>
  </div>
</aside>
```

- Width: `w-64` (256px)
- Position: `fixed left-0 top-0 h-screen`
- Active item: `bg-primary-container text-on-primary-container`
- Inactive item: `text-on-surface-variant hover:bg-surface-container-high`

### Footer

```html
<footer class="bg-surface-container-highest w-full relative mt-section-gap">
  <div class="grid grid-cols-1 md:grid-cols-4 gap-gutter px-margin-desktop py-section-gap max-w-container-max mx-auto">
    <!-- Footer columns -->
  </div>
</footer>
```

- Background: `bg-surface-container-highest`
- Top margin: `mt-section-gap`
- Padding: `py-section-gap`
- Container: same max-width as main content

---

## Dark Mode Implementation

### Approach: Class-Based Toggle

The HTML element receives `class="light"` or `class="dark"`. All dark mode colors use `dark:` prefix in Tailwind.

### Dark Mode Color Overrides

| Light Mode | Dark Mode | Tailwind Class |
|------------|-----------|----------------|
| `bg-background` (#fcf8f8) | `dark:bg-background` (#050505) |oled black |
| `bg-surface` (#fcf8f8) | `dark:bg-inverse-surface` (#313030) | deep charcoal |
| `text-on-surface` (#1c1b1b) | `dark:text-surface-bright` | high-contrast white |
| `bg-surface-container-lowest` (#ffffff) | `dark:bg-surface-container-lowest` | card surfaces stay light |

### Dark Mode Specific Tokens

| Token | Hex | Usage |
|-------|-----|-------|
| `inverse-surface` | `#313030` | Dark mode card background |
| `inverse-on-surface` | `#f3f0ef` | Text on inverse surface |
| `inverse-primary` | `#b7c4ff` | Primary on dark bg |

### Glassmorphism in Dark Mode

```html
<header class="bg-surface/80 dark:bg-background/80 backdrop-blur-xl">
```

### Icon Buttons (Dark Mode Compatible)

```html
<button class="hover:bg-surface-container-low dark:hover:bg-surface-container-highest transition-all duration-200 p-2 rounded-full">
```

---

## Transitions & Animations

### Timing

- Default: `transition-all duration-200`
- Hover lifts: `duration-300`
- Image zoom: `duration-500`
- Page-scale transforms: `duration-200`

### Easing

All transitions use `ease-out` implicitly via Tailwind's default. For custom:
```css
transition-timing-function: cubic-bezier(0.4, 0, 0.2, 1);
```

### Common Animation Patterns

```html
<!-- Card hover lift -->
<div class="hover:scale-[1.02] transition-all duration-300">

<!-- Image zoom on card hover -->
<img class="group-hover:scale-110 transition-transform duration-300">

<!-- Image zoom on container hover -->
<img class="group-hover:scale-105 transition-transform duration-500">

<!-- Button press -->
<button class="active:scale-[0.98] transition-all">

<!-- Full width button press -->
<button class="active:scale-95 transition-all">
```

---

## Forbidden Patterns (Anti-Slop)

- **NO purple/blue gradient backgrounds** — Use solid surfaces or single-color gradients only
- **NO excessive box-shadow** — Max blur 20px, opacity 4%. No heavy shadows on cards.
- **NO border-radius > 16px** without justification (except hero sections can use `rounded-2xl`)
- **NO generic hero sections** with stock illustrations
- **NO floating cards** with excessive padding
- **NO glassmorphism without backdrop-blur** — Glass effect must have actual blur
- **NO "Lorem ipsum"** placeholder text in production views
- **NO rainbow color schemes** — Stay within the defined palette only

---

## Required Patterns

1. **Consistent spacing scale** — Always use multiples of 8px
2. **Accessible color contrast** — WCAG AA minimum (4.5:1 for normal text)
3. **Mobile-first responsive** — Build for mobile, enhance for desktop
4. **Loading states** — For all async operations
5. **Empty states** — Informative, with action suggestions
6. **Error states** — Actionable recovery options
7. **Hover states** — All interactive elements must have visible hover feedback

---

## Tailwind Configuration

This is the EXACT tailwind.config that MUST be used in the project. Copy this verbatim:

```javascript
tailwind.config = {
  darkMode: "class",
  theme: {
    extend: {
      colors: {
        "on-surface-variant": "#434656",
        "on-primary-fixed-variant": "#0038b6",
        "on-tertiary-container": "#ffddd5",
        "tertiary-container": "#bf3003",
        "surface-container-low": "#f6f3f2",
        "surface-container": "#f0edec",
        "on-tertiary-fixed": "#3c0800",
        "on-error": "#ffffff",
        "primary-fixed": "#dde1ff",
        "on-primary-container": "#dfe3ff",
        "surface-tint": "#004ced",
        "on-tertiary": "#ffffff",
        "surface-container-high": "#ebe7e7",
        "outline-variant": "#c3c5d9",
        "tertiary": "#952200",
        "on-secondary": "#ffffff",
        "error": "#ba1a1a",
        "on-surface": "#1c1b1b",
        "outline": "#737688",
        "primary-fixed-dim": "#b7c4ff",
        "on-error-container": "#93000a",
        "on-secondary-fixed": "#410001",
        "on-background": "#1c1b1b",
        "secondary": "#bc000a",
        "on-primary-fixed": "#001452",
        "inverse-primary": "#b7c4ff",
        "surface-container-lowest": "#ffffff",
        "error-container": "#ffdad6",
        "surface-container-highest": "#e5e2e1",
        "primary-container": "#0052ff",
        "tertiary-fixed": "#ffdbd2",
        "surface-bright": "#fcf8f8",
        "secondary-container": "#e2241f",
        "surface": "#fcf8f8",
        "on-tertiary-fixed-variant": "#891e00",
        "on-primary": "#ffffff",
        "inverse-surface": "#313030",
        "inverse-on-surface": "#f3f0ef",
        "background": "#fcf8f8",
        "surface-dim": "#dcd9d9",
        "secondary-fixed": "#ffdad5",
        "secondary-fixed-dim": "#ffb4aa",
        "on-secondary-container": "#fffbff",
        "tertiary-fixed-dim": "#ffb4a1",
        "primary": "#003ec7",
        "surface-variant": "#e5e2e1",
        "on-secondary-fixed-variant": "#930005"
      },
      borderRadius: {
        "DEFAULT": "0.25rem",
        "lg": "0.5rem",
        "xl": "0.75rem",
        "full": "9999px"
      },
      spacing: {
        "container-max": "1440px",
        "unit": "8px",
        "margin-desktop": "64px",
        "section-gap": "120px",
        "gutter": "24px",
        "margin-mobile": "20px"
      },
      fontFamily: {
        "headline-xl-mobile": ["Sora"],
        "body-lg": ["Inter"],
        "label-caps": ["Inter"],
        "headline-xl": ["Sora"],
        "display-lg": ["Sora"],
        "display-lg-mobile": ["Sora"],
        "headline-md": ["Sora"],
        "body-md": ["Inter"]
      },
      fontSize: {
        "headline-xl-mobile": ["32px", {"lineHeight": "1.2", "letterSpacing": "-0.02em", "fontWeight": "700"}],
        "body-lg": ["18px", {"lineHeight": "1.6", "fontWeight": "400"}],
        "label-caps": ["12px", {"lineHeight": "1", "letterSpacing": "0.1em", "fontWeight": "700"}],
        "headline-xl": ["40px", {"lineHeight": "1.2", "letterSpacing": "-0.02em", "fontWeight": "700"}],
        "display-lg": ["64px", {"lineHeight": "1.1", "letterSpacing": "-0.04em", "fontWeight": "800"}],
        "display-lg-mobile": ["40px", {"lineHeight": "1.1", "letterSpacing": "-0.03em", "fontWeight": "800"}],
        "headline-md": ["24px", {"lineHeight": "1.3", "fontWeight": "600"}],
        "body-md": ["16px", {"lineHeight": "1.5", "fontWeight": "400"}]
      }
    },
  },
}
```

### Additional CSS (Required in head)

```html
<style>
  .material-symbols-outlined {
    font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
    vertical-align: middle;
  }
  .hide-scrollbar::-webkit-scrollbar { display: none; }
  .hide-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }
</style>
```

### Google Fonts (Required)

```html
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;700&family=Sora:wght@400;600;700;800&family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet"/>
```

---

## Reference Sites

The design draws inspiration from:
- **END Clothing** — Clean product presentation
- **SSENSE** — Editorial luxury feel
- **Nike SNKRS** — Drop-focused urgency
- **Farfetch** — Premium e-commerce UX

---

## Source Files

All design decisions extracted from:
1. `D:\project_allied\velocit_lux\DESIGN.md` — Design system definition
2. `D:\project_allied\sneakerid_premium_home\code.html` — Homepage reference
3. `D:\project_allied\sneakerid_product_detail\code.html` — Product detail reference
4. `D:\project_allied\sneakerid_secure_checkout\code.html` — Checkout reference
5. `D:\project_allied\admin_dashboard_overview\code.html` — Admin dashboard reference