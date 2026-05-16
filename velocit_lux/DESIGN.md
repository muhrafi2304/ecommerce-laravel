---
name: Velocità Lux
colors:
  surface: '#fcf8f8'
  surface-dim: '#dcd9d9'
  surface-bright: '#fcf8f8'
  surface-container-lowest: '#ffffff'
  surface-container-low: '#f6f3f2'
  surface-container: '#f0edec'
  surface-container-high: '#ebe7e7'
  surface-container-highest: '#e5e2e1'
  on-surface: '#1c1b1b'
  on-surface-variant: '#434656'
  inverse-surface: '#313030'
  inverse-on-surface: '#f3f0ef'
  outline: '#737688'
  outline-variant: '#c3c5d9'
  surface-tint: '#004ced'
  primary: '#003ec7'
  on-primary: '#ffffff'
  primary-container: '#0052ff'
  on-primary-container: '#dfe3ff'
  inverse-primary: '#b7c4ff'
  secondary: '#bc000a'
  on-secondary: '#ffffff'
  secondary-container: '#e2241f'
  on-secondary-container: '#fffbff'
  tertiary: '#952200'
  on-tertiary: '#ffffff'
  tertiary-container: '#bf3003'
  on-tertiary-container: '#ffddd5'
  error: '#ba1a1a'
  on-error: '#ffffff'
  error-container: '#ffdad6'
  on-error-container: '#93000a'
  primary-fixed: '#dde1ff'
  primary-fixed-dim: '#b7c4ff'
  on-primary-fixed: '#001452'
  on-primary-fixed-variant: '#0038b6'
  secondary-fixed: '#ffdad5'
  secondary-fixed-dim: '#ffb4aa'
  on-secondary-fixed: '#410001'
  on-secondary-fixed-variant: '#930005'
  tertiary-fixed: '#ffdbd2'
  tertiary-fixed-dim: '#ffb4a1'
  on-tertiary-fixed: '#3c0800'
  on-tertiary-fixed-variant: '#891e00'
  background: '#fcf8f8'
  on-background: '#1c1b1b'
  surface-variant: '#e5e2e1'
typography:
  display-lg:
    fontFamily: Sora
    fontSize: 64px
    fontWeight: '800'
    lineHeight: '1.1'
    letterSpacing: -0.04em
  display-lg-mobile:
    fontFamily: Sora
    fontSize: 40px
    fontWeight: '800'
    lineHeight: '1.1'
    letterSpacing: -0.03em
  headline-xl:
    fontFamily: Sora
    fontSize: 40px
    fontWeight: '700'
    lineHeight: '1.2'
    letterSpacing: -0.02em
  headline-xl-mobile:
    fontFamily: Sora
    fontSize: 32px
    fontWeight: '700'
    lineHeight: '1.2'
    letterSpacing: -0.02em
  headline-md:
    fontFamily: Sora
    fontSize: 24px
    fontWeight: '600'
    lineHeight: '1.3'
  body-lg:
    fontFamily: Inter
    fontSize: 18px
    fontWeight: '400'
    lineHeight: '1.6'
  body-md:
    fontFamily: Inter
    fontSize: 16px
    fontWeight: '400'
    lineHeight: '1.5'
  label-caps:
    fontFamily: Inter
    fontSize: 12px
    fontWeight: '700'
    lineHeight: '1'
    letterSpacing: 0.1em
rounded:
  sm: 0.25rem
  DEFAULT: 0.5rem
  md: 0.75rem
  lg: 1rem
  xl: 1.5rem
  full: 9999px
spacing:
  unit: 8px
  container-max: 1440px
  gutter: 24px
  margin-desktop: 64px
  margin-mobile: 20px
  section-gap: 120px
---

## Brand & Style

The design system is engineered for the high-velocity world of premium sneaker commerce, where scarcity meets technical excellence. The brand personality is **exclusive, athletic, and technologically advanced**, evoking the feeling of a high-end digital gallery rather than a traditional storefront.

We utilize a **Modern Minimalist** style infused with **Luxury Sports** aesthetics. This is achieved through aggressive whitespace, precision-engineered typography, and a "high-fidelity" finish. The interface acts as a silent stage for the product photography, ensuring that the sneakers—the ultimate heroes—remain the focal point. The emotional response should be one of "digital prestige"—clean, fast, and uncompromisingly premium.

## Colors

The palette is built on a foundation of absolute neutrals to maintain a high-fashion editorial feel. 

- **Primary (Electric Blue):** Used for critical calls to action, "In Stock" indicators, and interactive highlights. It represents technical precision.
- **Secondary (Crimson):** Reserved exclusively for "Limited Drop" alerts, "Sold Out" states, or high-urgency notifications.
- **Neutrals:** A range of greys from `Cool Grey 50` to `Deep Charcoal 900` facilitates depth.
- **Color Mode:** The system supports a seamless transition between Light and Dark modes. 
    - *Light Mode:* Emphasizes airy whitespace with `Deep Black` (Neutral 900) text for maximum readability.
    - *Dark Mode:* Utilizes "OLED Black" surfaces with `High-Contrast White` text and subtle glow effects on primary accents to mimic a premium retail showroom at night.

## Typography

Typography in this design system is structural. We use **Sora** for headlines to provide a geometric, modern edge that feels "designed" and high-tech. Its tight letter-spacing at large sizes creates a sense of impact and urgency suitable for sneaker drops.

**Inter** is used for all functional and body text. It is selected for its neutral, systematic character and exceptional legibility at small sizes (labels, technical specs). 

**Usage Notes:**
- Use `display-lg` only for hero sections and major collection titles.
- Use `label-caps` for category tags, breadcrumbs, and technical shoe specifications (e.g., "SKU: 123-456").
- Maintain generous line-height for body text to reinforce the "luxury" feel through breathing room.

## Layout & Spacing

The design system employs a **12-column fluid grid** for desktop and a **4-column grid** for mobile. The philosophy is "Generous Breathing Room."

- **The 8px Rule:** All spacing increments must be multiples of 8px (8, 16, 24, 32, 48, 64, 80, 120).
- **Vertical Rhythm:** We use large vertical gaps (`section-gap`) between product categories to ensure the eye focuses on one story at a time.
- **Product Grids:** Product cards should span 3 columns on desktop (4 per row) or 6 columns (2 per row) for featured "High-Heat" items. On mobile, use a single-column scroll or a 2-column tight grid.
- **Safe Zones:** Content should be contained within a 1440px max-width container to prevent line lengths from becoming unreadable on ultra-wide monitors.

## Elevation & Depth

To maintain a minimalist aesthetic, we avoid heavy drop shadows. Instead, we use **Tonal Layering** and **Ghost Outlines**.

- **Light Mode:** Use extremely soft, diffused shadows (0px 4px 20px rgba(0,0,0,0.04)) only for floating elements like "Quick Add" drawers or navigation bars. Product cards should use a 1px border (`Neutral 100`) rather than a shadow.
- **Dark Mode:** Depth is created through surface luminosity. The background is `Pure Black` (#050505), and interactive cards are `Deep Charcoal` (#121212). 
- **Active State:** When a product card is hovered, it should subtly scale (1.02x) and increase its border-brightness rather than casting a shadow, maintaining a "digital-first" feel.

## Shapes

The shape language balances "engineered" precision with "organic" comfort.

- **Primary Elements:** Buttons and Input fields use a `0.5rem` (8px) radius, providing a modern but structured look.
- **Product Containers:** Sneaker cards and imagery use a `1rem` (16px) radius to soften the high-contrast visuals and feel more approachable.
- **Interactive Triggers:** Small UI elements like color-swatch pickers or "Add to Cart" icons should be fully circular (Pill-shaped) to distinguish them from structural content.

## Components

### Buttons
- **Primary:** Solid `Neutral 900` (Light Mode) or `White` (Dark Mode). High-contrast, no gradient. 16px vertical padding, 32px horizontal.
- **Ghost:** 1px border matching the text color. Used for secondary actions like "View Details."

### Product Cards
- **The "Drop" Card:** Features a large product image on a light grey/charcoal background. The price is displayed in `Sora Bold`. 
- **Badging:** Small, rectangular badges in the top-right corner for "New Release" (Electric Blue) or "Limited" (Crimson).

### Navigation
- **The "Sleek" Bar:** A fixed-position header with a glassmorphism effect (Backdrop Blur: 12px) to provide a hint of the content passing underneath. Minimalist icons for search, profile, and cart.

### Input Fields
- Underlined or subtly boxed with `Neutral 200`. On focus, the border-bottom transitions to `Primary Electric Blue`.

### Smooth Transitions
- All interactive states (hover, focus, page transitions) must use a `200ms ease-out` timing function to feel responsive and high-end.