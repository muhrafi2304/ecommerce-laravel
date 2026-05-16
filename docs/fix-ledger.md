# Fix Ledger

---

## TC-001: Admin layout missing dark CSS
- Environment: all
- Previous attempts: 0
- Forbidden strategies: none yet
- New strategy: Add dark mode CSS override block (similar to app.blade.php lines 47-118) to admin.blade.php
- Rationale: Admin layout uses same Tailwind color tokens (bg-background, text-on-background) which rely on CSS overrides for dark mode. The app.blade.php has 70+ lines of `.dark` CSS rules; admin.blade.php needs the same system to work.
- Status: ⏳ In Progress

---

## TC-002: Hardcoded arbitrary values not responding to dark:
- Environment: all
- Previous attempts: 0
- Forbidden strategies: none yet
- New strategy: Add inline `dark:bg-*` variants to navbar.blade.php and footer.blade.php for the hardcoded dark colors (`#141316`, `#211f26`). For product-card.blade.php, the `dark:bg-[#121217]` is redundant (same as light) — remove it.
- Rationale: Minimal change per-file. The CSS override approach (option B) only works for app layout; inline dark: variants are more maintainable for components used across layouts.
- Status: ⏳ In Progress

---

## TC-003: Images too bright in dark mode
- Environment: all
- Previous attempts: 0
- Forbidden strategies: none yet
- New strategy: Add `dark:brightness-75` to hero image in home/index.blade.php line 9. Add `dark:brightness-90` to product images in product-card.blade.php line 18.
- Rationale: Brightness filter is more efficient than overlay approaches. Minimal change: just two class additions.
- Status: ⏳ In Progress