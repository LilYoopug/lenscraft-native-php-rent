# LensCraft UI Normalization Design

Date: 2026-04-05
Scope: Normalize all non-landing pages so they follow the landing page's UI/UX style and feel like one coherent product.

## Objective

Bring the non-landing pages into alignment with `index.html` without rewriting their application logic or reshaping their core information architecture.

Pages in scope:
- `login.html`
- `register.html`
- `forgot-password.html`
- `products.html`
- `products-floating.html`
- `product-detail.html`
- `rentals.html`
- `admin.html`
- `staff.html`
- `settings.html`

Landing page source of truth:
- `index.html`

## Current Problems

The app already shares some tokens with the landing page, but each page defines its own interpretation of:
- panel backgrounds
- card radius and shadow
- form field styling and focus states
- button hierarchy
- top navigation and sidebar emphasis
- modal styling
- accent color usage
- spacing rhythm and heading hierarchy

This makes the experience feel like multiple mockups rather than one product.

## Design Direction

Use a system-first normalization pass.

The landing page establishes the product's visual voice:
- dark, tinted background
- premium editorial serif headings
- restrained neutral body text
- blurred navigation shell
- elevated charcoal panels
- high-contrast white CTAs

Other pages should inherit that visual language directly. Internal pages may be denser and more operational, but they should not visually break from the landing page.

## Visual System

### Palette

Base palette:
- Near-black page background
- Charcoal panel surfaces
- Soft neutral borders
- White primary text
- Muted neutral secondary text

Accent palette:
- One restrained brass accent for active navigation, focus emphasis, and selected states
- Semantic colors remain distinct for success, warning, danger, and info badges

Rules:
- Brass is brand emphasis, not a general replacement for all interactive color
- White remains the primary CTA fill to preserve the landing page's contrast language
- Blue should be removed from generic focus or active states unless the meaning is semantic

### Typography

Use the same pairing as the landing page:
- `Playfair Display` for major page titles, key section headers, and modal titles
- `Inter` for body copy, controls, metadata, labels, tables, and helper text

Hierarchy rules:
- Customer pages should preserve larger, editorial headers
- Internal pages should use the same heading family but tighter spacing and more compact supporting copy
- Section subtitles and helper text should use consistent muted neutral values

### Surfaces

Standardize these shared surface types:
- page background
- nav shell
- sidebar shell
- primary content panels
- secondary summary panels
- dropdowns and floating overlays
- modal containers

Shared qualities:
- dark tinted fills
- consistent border contrast
- rounded corners within one radius family
- restrained shadows
- hover elevation only where it supports affordance

### Controls

Primary button:
- white fill
- dark text
- subtle hover shift and small scale lift

Secondary button:
- dark surface with border
- white or near-white text on hover

Inputs and selects:
- one consistent height family
- same background, border, placeholder, and focus ring
- brass focus treatment instead of ad hoc blue

Navigation:
- shared topbar treatment across all pages
- admin/staff/settings sidebars keep layout but share active-state styling and spacing rules

### Motion

Keep motion restrained:
- preserve existing fade-in behavior where useful
- standardize hover and press timing
- avoid page-specific decorative animations

## Page-Specific Normalization

### Auth Pages

Files:
- `login.html`
- `register.html`
- `forgot-password.html`

Changes:
- unify topbar with landing page shell treatment
- align auth card surface, spacing, and heading rhythm
- make helper panels and footers match the same panel language
- remove copy/style drift where English and Indonesian usage feels inconsistent

### Customer Storefront Pages

Files:
- `products.html`
- `products-floating.html`
- `product-detail.html`
- `rentals.html`

Changes:
- normalize page header hierarchy and supporting copy tone
- align filter bars, search inputs, cards, summary boxes, and pagination controls
- make detail-page rental panels and modals share the same component grammar
- keep storefront pages premium and product-led, not dashboard-heavy

### Admin and Staff Dashboards

Files:
- `admin.html`
- `staff.html`

Changes:
- preserve current dashboard structure and JS-driven sections
- normalize topbar, sidebar, stat cards, tables, badges, and action buttons
- make active nav states use the shared accent and contrast rules
- reduce per-page one-off styling differences between admin and staff screens

### Settings

Files:
- `settings.html`

Changes:
- align settings shell with admin/staff conventions
- normalize cards, forms, section headers, and floating nav styling
- keep dark mode as the primary normalized experience for this pass
- avoid expanding the scope into a full dual-theme redesign

## Implementation Strategy

1. Extract a shared style vocabulary into repeated CSS patterns that can be safely added to existing static HTML files.
2. Normalize customer-facing pages first so storefront screens consistently match the landing page.
3. Normalize admin, staff, and settings after that, preserving their structure but aligning surfaces and controls.
4. Limit edits to contained batches to avoid large, risky all-at-once rewrites.

## Constraints

- Do not redesign `index.html`; it remains the source of truth.
- Do not rewrite application logic unless a styling change requires a small markup adjustment.
- Do not remove existing flows, sections, or controls.
- Do not introduce new visual themes per page.
- Do not do a full responsive or accessibility overhaul beyond what is needed for consistency and safe cleanup.

## Verification

Before completion:
- visually compare each updated page against `index.html`
- verify shared controls behave consistently
- confirm no page lost navigation or key actions
- review auth, storefront, and dashboard pages at mobile and desktop widths
- check that semantic states still read clearly after accent normalization

## Expected Outcome

After this pass, the full product should feel like one brand system:
- landing page remains premium and aspirational
- customer pages feel like a natural continuation of that experience
- internal pages feel operational but still clearly part of LensCraft

This is a consistency pass, not a full redesign.
