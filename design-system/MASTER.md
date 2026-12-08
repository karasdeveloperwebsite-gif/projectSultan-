# Sultan Fabrics — Global Design System (`MASTER.md`)

> **Global Source of Truth** for the Sultan Fabrics digital showroom and admin control center.
> Generated with **UI/UX Pro Max** (`--design-system`, `--direction rtl`, `--stack laravel`, `--domain ux`, `--domain style --rtl=full`) and tailored to **Laravel 13 + Livewire 4 + Blade + Tailwind CSS 4**.

---

## 1. Design Philosophy

Sultan Fabrics is a luxury Egyptian textile and men's traditional clothing brand. The interface must reflect the tactile precision of fine woven cloth—calm, structured, legible, and restrained.

- **Public Showroom Direction:** *Warm Textile Editorial Minimalism* — generous breathing room (`24–64px` section rhythm), crisp 1px Warm Sand borders, high-contrast Charcoal Brown typography on Light Ivory, and Burnt Copper reserved for primary calls to action.
- **Admin Dashboard Direction:** *App Shell (Sidebar + Filterable Data Table + Detail Panel)* — high scan speed, clear hierarchy, crisp `1px` borders, tabular numbers, predictable keyboard navigation, and zero decorative clutter.
- **Anti-Patterns (Strictly Avoided):**
  - No excessive gradients, glassmorphism blur layers, or heavy drop shadows.
  - No overly rounded "pill-everywhere" cards or generic dark-mode neon templates.
  - No emojis as UI icons; no mixing icon families.
  - No Champagne Gold dominance—gold (`#C5A46D`) is strictly a restrained accent (hairline dividers, featured stars, subtle active indicators).
  - No raw hex values scattered in Blade templates; always use semantic tokens (`bg-surface`, `text-ink`, `border-line`, `bg-brand-copper`, etc.).

---

## 2. Color Palette (Brand Foundation)

| Token Name | Hex | Role | Contrast Notes |
|---|---|---|---|
| **Light Ivory** | `#FAF7F1` | Primary page canvas (`--brand-ivory`) | Base light background |
| **Warm Sand** | `#E9DDCC` | Secondary surface & structural borders (`--brand-sand`) | Warm neutral divider |
| **Warm Sand Light** | `#F5EEE4` | Subtle tinted surface (`--brand-sand-light`) | Hover/table header tint |
| **Charcoal Brown** | `#3B3029` | Primary text & dark admin sidebar (`--brand-charcoal`) | `11.8:1` on `#FAF7F1` (AAA) |
| **Charcoal Dark** | `#2B231D` | Deepest ink / sidebar header (`--brand-charcoal-dark`) | `14.1:1` on `#FAF7F1` (AAA) |
| **Charcoal Muted** | `#625349` | Secondary / helper text (`--brand-charcoal-muted`) | `6.5:1` on `#FAF7F1` (AA+) |
| **Burnt Copper** | `#A85F3D` | Primary interactive CTA (`--brand-copper`) | `4.7:1` with `#FFFFFF` (AA) |
| **Burnt Copper Hover** | `#935133` | Primary hover state (`--brand-copper-hover`) | `5.8:1` with `#FFFFFF` (AA+) |
| **Burnt Copper Light** | `#F7EDE7` | Soft copper badge/tint (`--brand-copper-light`) | Pair with `#854528` text |
| **Sage Green** | `#7C8A72` | Secondary botanical accent (`--brand-sage`) | Use `#2E4E2C` for text on light |
| **Footer Deep** | `#242820` | Public footer background (`--brand-footer`) | Pair with `#FAF7F1` / `#E9DDCC` |
| **Soft Champagne Gold** | `#C5A46D` | Restrained luxury accent (`--brand-gold-champagne`) | Decorative / highlight only |

---

## 3. Semantic Color Tokens

Defined in `resources/css/app.css` under `:root` and exposed to Tailwind CSS 4 via `@theme`:

| Semantic Token | CSS Variable | Resolved Value | Tailwind Utility |
|---|---|---|---|
| Primary | `--color-primary` | `#A85F3D` | `bg-primary` / `text-primary` |
| Primary Hover | `--color-primary-hover` | `#935133` | `hover:bg-primary-hover` |
| On Primary | `--color-on-primary` | `#FAF7F1` | `text-on-primary` |
| Secondary | `--color-secondary` | `#7C8A72` | `bg-secondary` / `text-secondary` |
| Accent (Restrained) | `--color-accent` | `#C5A46D` | `text-accent` / `border-accent` |
| Background | `--color-background` | `#FAF7F1` | `bg-background` |
| Surface | `--color-surface` | `#FFFFFF` | `bg-surface` |
| Surface Subtle | `--color-surface-subtle` | `#F5EEE4` | `bg-surface-subtle` |
| Text Primary | `--color-text-primary` | `#3B3029` | `text-ink` |
| Text Secondary | `--color-text-secondary` | `#625349` | `text-ink-muted` |
| Border | `--color-border` | `#E2D5C4` | `border-line` |
| Border Subtle | `--color-border-subtle` | `#EFE6D9` | `border-line-subtle` |
| Focus Ring | `--color-ring` | `#A85F3D` | `ring-ring` |
| Success | `--color-success` | `#2E6F40` | `text-success` / `bg-success-soft` (`#ECFDF3`) |
| Warning | `--color-warning` | `#B45309` | `text-warning` / `bg-warning-soft` (`#FEF3C7`) |
| Error / Danger | `--color-error` | `#BE123C` | `text-error` / `bg-error-soft` (`#FFF1F2`) |
| Information | `--color-info` | `#1D4ED8` | `text-info` / `bg-info-soft` (`#EFF6FF`) |

---

## 4. Typography & DIN Next Arabic

- **Primary & Unified Font Family:** `'DIN Next Arabic', ui-sans-serif, system-ui, -apple-system, sans-serif`
- **Bilingual Policy:** `DIN Next Arabic` is used for **both Arabic (`dir="rtl"`) and English (`dir="ltr"`)** across the entire public showroom and admin dashboard. No competing fonts (`Tajawal`, `Plus Jakarta Sans`, `Instrument Sans`) may be loaded or mixed between components.
- **Loading Strategy:** Self-hosted WOFF2/WOFF files in `public/fonts/din-next-arabic/` with `font-display: swap;` to eliminate FOUT/FOIT layout shifts.
- **Numeric Data:** Tables, prices, SKUs, and KPIs use `tabular-nums` (`font-variant-numeric: tabular-nums`) for clean vertical alignment.

---

## 5. Font Sizes & Weights

| Role | Size (`rem` / `px`) | Line Height | Weight | Usage |
|---|---|---|---|---|
| **Display** | `2.25rem` (36px, scale `32–40px`) | `1.2` | `700` (Bold) | Public hero headlines |
| **H1** | `1.75rem–2rem` (28–32px) | `1.25` | `700` (Bold) | Page titles |
| **H2** | `1.5rem–1.75rem` (24–28px) | `1.3` | `700` (Bold) | Major section headings |
| **H3** | `1.25rem–1.375rem` (20–22px) | `1.35` | `600–700` | Card / panel group titles |
| **H4** | `1.125rem` (18px) | `1.4` | `600` (SemiBold) | Subsections, modal titles |
| **Body** | `0.9375rem–1rem` (15–16px) | `1.6` | `400` (Regular) | Editorial & general UI copy |
| **Body Compact (Admin)** | `0.875rem` (14px) | `1.5` | `400–500` | Admin tables, forms, sidebar nav |
| **Small / Caption** | `0.75rem–0.8125rem` (12–13px) | `1.4` | `500–600` | Labels, badges, breadcrumbs, table headers |

*Approved weights:* `400` (Regular), `500` (Medium), `600` (SemiBold/DemiBold), `700` (Bold).

---

## 6. Spacing Scale

4px base unit (`0.25rem`). Admin density is tuned to **7/10** (compact, scannable); public showroom uses **4/10** (spacious editorial).

| Token | Value | Usage |
|---|---|---|
| `--space-1` | `0.25rem` (4px) | Tight icon/badge gaps |
| `--space-2` | `0.5rem` (8px) | Inline element spacing, input vertical padding |
| `--space-3` | `0.75rem` (12px) | Form field gaps, compact button padding |
| `--space-4` | `1rem` (16px) | Standard card padding (compact), grid gaps |
| `--space-5` | `1.25rem` (20px) | Card header padding, form section spacing |
| `--space-6` | `1.5rem` (24px) | Admin main container padding, section gaps |
| `--space-8` | `2rem` (32px) | Modal padding, major layout separation |
| `--space-12` | `3rem` (48px) | Public section vertical rhythm (mobile) |
| `--space-16` | `4rem` (64px) | Public section vertical rhythm (desktop) |

---

## 7. Border Radius

Restrained, architectural corners—no overly bubbly rounding.

| Token | Value | Usage |
|---|---|---|
| `--radius-sm` | `0.375rem` (6px) | Checkboxes, small tags, nested nav items |
| `--radius-md` | `0.5rem` (8px) | Inputs, selects, buttons, dropdown items |
| `--radius-lg` | `0.75rem` (12px) | Cards, tables, modals, alerts |
| `--radius-xl` | `1rem` (16px) | Public editorial feature containers |
| `--radius-full` | `9999px` | Status badges, avatars, toggle switches |

---

## 8. Shadows

Minimal, warm-tinted (`rgba(59, 48, 41, ...)`), never heavy or cold gray.

| Token | Value | Usage |
|---|---|---|
| `--shadow-xs` | `0 1px 2px 0 rgba(59, 48, 41, 0.04)` | Cards, inputs, secondary buttons |
| `--shadow-sm` | `0 2px 6px -1px rgba(59, 48, 41, 0.06), 0 1px 2px -1px rgba(59, 48, 41, 0.04)` | Dropdowns, popovers |
| `--shadow-md` | `0 10px 25px -5px rgba(59, 48, 41, 0.10), 0 4px 10px -4px rgba(59, 48, 41, 0.06)` | Modals, mobile drawer |

---

## 9. Borders

- **Standard structural border:** `1px solid var(--color-border)` (`#E2D5C4`).
- **Subtle internal divider:** `1px solid var(--color-border-subtle)` (`#EFE6D9`).
- **Dark sidebar divider:** `1px solid #241D18`.
- **Interactive focus border:** `1px solid var(--color-primary)` (`#A85F3D`) paired with `3px` focus ring.

---

## 10. Icon System

- **Library:** **Lucide** (consistent `24×24` viewBox, `stroke="currentColor"`, `stroke-width="1.75"`, `stroke-linecap="round"`, `stroke-linejoin="round"`).
- **Blade Component:** `<x-ui.icon name="..." class="w-4 h-4" />`
- **Sizes:**
  - `14px` (`w-3.5 h-3.5`): Inline badges, breadcrumbs
  - `16px` (`w-4 h-4`): Buttons, table actions, form prefixes
  - `18px–20px` (`w-5 h-5`): Sidebar navigation, header actions
  - `24px` (`w-6 h-6`): Empty states, alert icons
- **Accessibility:** Decorative icons beside visible text must include `aria-hidden="true"`. Icon-only buttons must have an `aria-label` (or `sr-only` text).

---

## 11. Button Variants

Component: `<x-ui.button variant="primary|secondary|outline|danger|ghost" size="sm|md|lg">`

- **Primary:** `bg-primary text-on-primary hover:bg-primary-hover` — main save/create CTA.
- **Secondary:** `bg-brand-sand-light text-ink border border-line hover:bg-brand-sand` — secondary actions.
- **Outline:** `bg-surface text-ink border border-line hover:bg-background` — cancel, filters, locale switch.
- **Danger:** `bg-error text-white hover:bg-rose-800` — destructive confirmations.
- **Icon Button:** Square (`36×36px` `md`, `32×32px` `sm`), `min-w-[44px] min-h-[44px]` touch target on mobile, centered icon, required `aria-label`.
- **Loading State:** Supports Livewire `wire:loading.attr="disabled"` and optional spinner without shifting button width.

---

## 12. Form Controls

Components: `<x-ui.input>`, `<x-ui.textarea>`, `<x-ui.select>`, `<x-ui.checkbox>`, `<x-ui.radio>`

- **Dimensions:** `min-height: 2.5rem` (40px) for inputs/selects; `padding: 0.5rem 0.75rem`; `font-size: 0.875rem`.
- **Labels:** Always visible above the field (`text-xs font-semibold text-ink mb-1.5`), never placeholder-only. Required indicator uses `*` with `text-error`.
- **Validation & Errors:** Invalid inputs receive `border-error focus:ring-error/20` and `aria-invalid="true" aria-describedby="{id}-error"`. Error text appears directly below the field in `text-xs text-error font-medium`.
- **RTL/LTR:** Logical properties (`ps-*`, `pe-*`, `text-start`) throughout. Explicit `dir="ltr"` for email, URL, SKU, and phone inputs.

---

## 13. Toggle Switches

Component: `<x-ui.toggle>`

- Accessible `<button role="switch" aria-checked="...">` or `<input type="checkbox" class="sr-only peer">` pattern.
- Track: `w-10 h-6 rounded-full`, off-state `bg-brand-sand`, on-state `bg-primary` (`#A85F3D`).
- Thumb: `w-4 h-4 bg-white rounded-full shadow-xs`, translates logically in both `dir="rtl"` and `dir="ltr"` (`ltr:translate-x-5 rtl:-translate-x-5`).

---

## 14. Cards

Component: `<x-ui.card>`

- Surface: `bg-surface border border-line rounded-xl shadow-xs`.
- Optional header slot (`px-5 py-4 border-b border-line-subtle`) with title + action slot.
- Body padding: `p-5` (default) or `p-0` (for embedded tables).

---

## 15. Tables

Component: `<x-ui.table>`

- Wrapper: `bg-surface border border-line rounded-xl shadow-xs overflow-hidden` with `overflow-x-auto` for responsive horizontal scrolling.
- Header (`thead th`): `bg-brand-sand-light/60 text-ink text-xs font-bold uppercase tracking-wider px-4 py-3 border-b border-line text-start`.
- Rows (`tbody tr`): `border-b border-line-subtle last:border-b-0 hover:bg-brand-sand-light/30 transition-colors`.
- Numeric columns use `tabular-nums`.

---

## 16. Badges

Component: `<x-ui.badge variant="neutral|success|warning|danger|info|featured">`

- Compact pill: `inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-xs font-semibold border whitespace-nowrap`.
- Variants:
  - `success`: `bg-brand-sage-light text-[#2E4E2C] border-brand-sage/35`
  - `warning`: `bg-amber-50 text-amber-800 border-amber-200`
  - `danger`: `bg-rose-50 text-rose-800 border-rose-200`
  - `info`: `bg-sky-50 text-sky-800 border-sky-200`
  - `featured`: `bg-brand-copper-light text-brand-copper border-brand-copper/30`
  - `neutral`: `bg-brand-sand-light text-ink-muted border-line`

---

## 17. Dropdowns

Component: `<x-ui.dropdown>`

- Alpine.js powered (`x-data="{ open: false }"`), `Escape` to close, click-outside dismissal, `aria-expanded` & `aria-haspopup="true"`.
- Panel: `bg-surface border border-line rounded-lg shadow-sm py-1 min-w-[11rem] z-30`, positioned with logical `end-0` (`rtl:left-0 ltr:right-0`).

---

## 18. Modals

Component: `<x-ui.modal>`

- Backdrop: `bg-brand-charcoal-dark/50 backdrop-blur-[2px]`.
- Dialog: `role="dialog" aria-modal="true"`, `bg-surface border border-line rounded-xl shadow-md w-full max-w-lg`, `Escape` key closes, traps or returns focus cleanly.
- Distinct header (`border-b border-line-subtle`), scrollable body, and footer (`border-t border-line-subtle bg-background/50`).

---

## 19. Alerts

Component: `<x-ui.alert variant="success|warning|error|info">`

- Inline banner with `role="alert"` (for errors/warnings) or `role="status"` (for success/info).
- Left/start accent icon + message + optional dismiss button (`aria-label`).

---

## 20. Navigation

- **Public Header:** Sticky top bar (`bg-brand-ivory/95 backdrop-blur-md border-b border-line`), clear active link state (`text-primary font-semibold`), accessible mobile drawer, and locale switcher.
- **Admin Top Header:** `h-14` (`56px`) white bar with `border-b border-line`, mobile sidebar trigger, page heading (`H1` / `text-lg font-bold`), locale switcher (`English` / `العربية`), and "View Showroom" external link.
- **Breadcrumbs:** `text-xs text-ink-muted` with `/` or directional chevron separator.

---

## 21. Sidebar (Admin Dashboard Foundation)

- **Expanded Width:** `w-64` (`256px`).
- **Collapsed Width:** `w-[4.5rem]` (`72px`) on desktop (`lg:`), persisted in `localStorage` (`sultan_admin_sidebar_collapsed`).
- **Surface:** Deep Charcoal Brown (`#3B3029`), header/footer chrome `#2E251F`, border `#241D18`.
- **Controls:**
  - Dedicated collapse/expand toggle button in sidebar header with directional Lucide chevron (`panel-left-close` / `chevrons-left` mirrored in RTL) and `aria-expanded`.
  - Mobile (`< lg`): Off-canvas slide-over drawer (`translate-x-full` in RTL, `-translate-x-full` in LTR) with backdrop overlay and close button.
- **Items:**
  - Consistent `20px` Lucide icons on every route.
  - Active state: Burnt Copper (`#A85F3D`) fill with Light Ivory (`#FAF7F1`) text and `aria-current="page"`.
  - Nested/grouped sections (`Catalog`, `Showcase`, `Content`, `System`) with collapsible group headers or clean dividers when collapsed.
  - **Collapsed Tooltips:** Floating label tooltip positioned at `start-full ms-2.5` on hover/focus when sidebar is collapsed.
  - Independent `overflow-y-auto custom-scrollbar` scrolling.

---

## 22. Responsive Breakpoints

Standard Tailwind CSS 4 mobile-first breakpoints:

| Prefix | Min Width | Layout Behavior |
|---|---|---|
| *(base)* | `0px` | Single-column, mobile off-canvas admin sidebar, `44×44px` touch targets |
| `sm` | `640px` | 2-column form grids, compact inline toolbars |
| `md` | `768px` | Tablet grids, wider filter bars |
| `lg` | `1024px` | Persistent collapsible admin sidebar, multi-column editorial grids |
| `xl` | `1280px` | Full desktop container (`max-w-7xl`) |

---

## 23. RTL / LTR Behavior

- `<html lang="{{ current_locale() }}" dir="{{ current_direction() }}">` sets `dir="rtl"` for Arabic and `dir="ltr"` for English.
- **Logical CSS Properties Only:** Use `ms-*`, `me-*`, `ps-*`, `pe-*`, `start-*`, `end-*`, `text-start`, `text-end`, `border-e`, `border-s`, `rounded-s-*`, `rounded-e-*`. Never hardcode `ml-`, `mr-`, `pl-`, `pr-`, `left-`, `right-`, `text-left` unless explicitly directional (e.g. `dir="ltr"` phone/email/SKU fields).
- **Directional Icons:** Chevrons and arrows that indicate navigation direction use `rtl:rotate-180`.

---

## 24. Interaction States (Hover, Focus, Active, Disabled, Loading)

- **Transitions:** `transition-colors duration-150 ease-out` for color/border changes; `200ms` for sidebar width and drawers. Respect `@media (prefers-reduced-motion: reduce)`.
- **Focus Visible:** `:focus-visible` uses `outline: 2px solid var(--color-ring); outline-offset: 2px;` or `ring-2 ring-primary/25 border-primary`. Never remove focus outlines without a visible replacement.
- **Disabled:** `disabled:opacity-50 disabled:cursor-not-allowed pointer-events-none`.
- **Loading:** Livewire `wire:loading` disables trigger buttons and swaps label or displays a subtle `animate-spin` Lucide `loader-2` icon.

---

## 25. Accessibility & Contrast Rules

1. **Contrast:** All body and UI text meets **WCAG 2.1 AA (>= 4.5:1)**; headings and large text >= 3:1. Muted text uses `#625349` on `#FAF7F1` (`6.5:1`), never low-contrast light gray.
2. **Keyboard Navigation:** All interactive elements (sidebar toggle, dropdowns, modals, toggles, table sort headers) are reachable via `Tab`, operable via `Enter`/`Space`, and dismissible via `Escape`.
3. **Touch Targets:** Interactive controls on mobile maintain a minimum `44×44px` hit area.
4. **Screen Readers:** Semantic landmarks (`<aside>`, `<header>`, `<main>`, `<nav>`), `aria-current="page"`, `aria-expanded`, `aria-describedby` for form errors, and `aria-hidden="true"` on decorative SVGs.
