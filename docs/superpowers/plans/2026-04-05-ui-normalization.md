# LensCraft UI Normalization Implementation Plan

> **For agentic workers:** REQUIRED: Use superpowers:subagent-driven-development (if subagents available) or superpowers:executing-plans to implement this plan. Steps use checkbox (`- [ ]`) syntax for tracking.

**Goal:** Normalize all non-landing pages so they consistently follow the landing page's UI/UX style without changing the core page flows.

**Architecture:** Keep `index.html` as the visual source of truth and normalize the other static HTML files in contained batches. Reuse a shared visual vocabulary directly inside each file's local `<style>` block and existing markup, while preserving each page's current structure and JavaScript behavior.

**Tech Stack:** Static HTML, inline CSS, Tailwind CDN utility classes, vanilla JavaScript

---

## File Map

**Design source of truth**
- Modify: `index.html` only for reference during implementation; do not change it in this plan

**Design context and specs**
- Reference: `.impeccable.md`
- Reference: `docs/superpowers/specs/2026-04-05-ui-normalization-design.md`

**Auth pages**
- Modify: `login.html`
- Modify: `register.html`
- Modify: `forgot-password.html`

**Customer storefront pages**
- Modify: `products.html`
- Modify: `products-floating.html`
- Modify: `product-detail.html`
- Modify: `rentals.html`

**Internal dashboards**
- Modify: `admin.html`
- Modify: `staff.html`
- Modify: `settings.html`

**Manual verification**
- Inspect in browser: `index.html`, `login.html`, `register.html`, `forgot-password.html`, `products.html`, `product-detail.html`, `products-floating.html`, `rentals.html`, `admin.html`, `staff.html`, `settings.html`

## Chunk 1: Shared Visual Vocabulary

### Task 1: Define the normalized visual language before editing page markup

**Files:**
- Reference: `index.html`
- Reference: `.impeccable.md`
- Reference: `docs/superpowers/specs/2026-04-05-ui-normalization-design.md`

- [ ] **Step 1: Inspect the landing page styles to lock the source vocabulary**

Run:
```bash
sed -n '1,240p' index.html
```

Expected:
- `Playfair Display` and `Inter` are the typography pairing
- dark tinted shell and blurred nav are present
- white primary CTA is the dominant action style

- [ ] **Step 2: Record the normalized tokens to apply across non-landing pages**

Write down these decisions before coding:
- near-black page background
- charcoal panel surface
- soft neutral borders
- white primary CTA
- dark bordered secondary CTA
- restrained brass accent for active/focus emphasis
- semantic status colors remain separate

- [ ] **Step 3: Verify the target files in scope before editing**

Run:
```bash
ls login.html register.html forgot-password.html products.html products-floating.html product-detail.html rentals.html admin.html staff.html settings.html
```

Expected:
- all scoped files are present

## Chunk 2: Auth Normalization

### Task 2: Normalize the auth shell and forms

**Files:**
- Modify: `login.html`
- Modify: `register.html`
- Modify: `forgot-password.html`

- [ ] **Step 1: Review the three auth pages together**

Run:
```bash
for f in login.html register.html forgot-password.html; do
  echo "===== $f ====="
  sed -n '1,220p' "$f"
done
```

Expected:
- current auth pages share some dark styling but drift in copy, helper box treatment, and input/button details

- [ ] **Step 2: Update each auth page style block to use the same shell vocabulary**

Implement:
- shared dark background treatment
- blurred nav matching landing page
- unified panel background, border, radius, and shadow
- consistent input focus using brass accent instead of ad hoc values
- same primary and secondary button behavior

- [ ] **Step 3: Tighten auth headers, helper text, and support panels**

Implement:
- editorial serif page titles
- consistent supporting copy tone and spacing
- helper/demo/info boxes using the same panel grammar
- remove obvious English/Indonesian drift where it hurts consistency

- [ ] **Step 4: Verify the auth files were updated in the intended areas**

Run:
```bash
rg -n "font-serif|nav-blur|input-focus|bg-white text-black|border-neutral-800|focus" login.html register.html forgot-password.html
```

Expected:
- each file contains the normalized shell and control patterns

## Chunk 3: Storefront Normalization

### Task 3: Normalize the browse and rental storefront pages

**Files:**
- Modify: `products.html`
- Modify: `products-floating.html`
- Modify: `product-detail.html`
- Modify: `rentals.html`

- [ ] **Step 1: Review the storefront files together**

Run:
```bash
for f in products.html products-floating.html product-detail.html rentals.html; do
  echo "===== $f ====="
  sed -n '1,260p' "$f"
done
```

Expected:
- filters, cards, summary panels, nav shells, and modal accents are inconsistent across pages

- [ ] **Step 2: Normalize the shared storefront shell**

Implement:
- page headers that match landing-page hierarchy
- consistent nav shell and top spacing
- shared panel/card styling for filters, summaries, dropdowns, and side sections

- [ ] **Step 3: Normalize interactive controls and emphasis**

Implement:
- shared search/filter/input treatment
- brass active/focus state where pages currently use generic blue
- consistent CTA hierarchy for browse, rental, and modal actions
- modal panels that match the same summary and action-row language

- [ ] **Step 4: Preserve page behavior while adjusting markup only where needed**

Implement:
- do not rename JS hooks unless markup requires it
- keep IDs, event targets, and dynamic containers stable

- [ ] **Step 5: Verify the storefront files keep their interactive anchors**

Run:
```bash
rg -n "id=|onclick=|addEventListener|focus:ring|bg-blue|bg-white text-black|nav-blur" products.html products-floating.html product-detail.html rentals.html
```

Expected:
- required IDs and JS hooks still exist
- generic blue usage is reduced to semantic cases or removed from brand emphasis

## Chunk 4: Dashboard Normalization

### Task 4: Normalize admin and staff dashboard surfaces

**Files:**
- Modify: `admin.html`
- Modify: `staff.html`

- [ ] **Step 1: Review the dashboard shell and repeated dashboard UI patterns**

Run:
```bash
for f in admin.html staff.html; do
  echo "===== $f ====="
  sed -n '1,260p' "$f"
done
```

Expected:
- both files already share a structure but differ in details such as active nav, cards, badges, and table styling

- [ ] **Step 2: Normalize topbar, sidebar, active nav, and section containers**

Implement:
- same topbar and sidebar surface treatment
- same active nav state using brass emphasis and stronger contrast
- same section/panel/card container grammar

- [ ] **Step 3: Normalize dashboard controls and data surfaces**

Implement:
- stat cards, tables, filter controls, and action buttons use one consistent hierarchy
- semantic badge colors remain intact
- hover and focus states match the shared system

- [ ] **Step 4: Verify dashboard consistency hooks**

Run:
```bash
rg -n "nav-item-active|badge-|table-row-hover|nav-blur|sidebar-blur|bg-white text-black|focus" admin.html staff.html
```

Expected:
- the two dashboards expose the same shell vocabulary and control hierarchy

## Chunk 5: Settings Normalization

### Task 5: Bring settings into the same dark-first system

**Files:**
- Modify: `settings.html`

- [ ] **Step 1: Review the settings page separately because it contains extra theme logic**

Run:
```bash
sed -n '1,360p' settings.html
```

Expected:
- `settings.html` contains both dark and light mode styling, plus floating nav and form-heavy content

- [ ] **Step 2: Normalize the default dark presentation first**

Implement:
- align topbar, sidebar, section cards, forms, buttons, and floating nav with admin/staff and landing-page tone
- preserve the current structure and existing JS behavior

- [ ] **Step 3: Avoid expanding into a full light-theme redesign**

Implement:
- keep light-mode code functional where possible
- do not spend this pass inventing a new dual-theme system
- if a shared dark-first style requires light-mode fallback tweaks, keep them minimal

- [ ] **Step 4: Verify settings still includes its existing hooks and toggles**

Run:
```bash
rg -n "light-mode|floating-nav|nav-item-active|toggle-password|bg-white text-black|focus" settings.html
```

Expected:
- theme/toggle hooks remain present
- normalized shell and control styling is visible in the file

## Chunk 6: Verification and Cleanup

### Task 6: Verify that the product now feels like one system

**Files:**
- Review: `index.html`
- Review: `login.html`
- Review: `register.html`
- Review: `forgot-password.html`
- Review: `products.html`
- Review: `products-floating.html`
- Review: `product-detail.html`
- Review: `rentals.html`
- Review: `admin.html`
- Review: `staff.html`
- Review: `settings.html`

- [ ] **Step 1: Run a static scan for leftover one-off accents and inconsistent focus usage**

Run:
```bash
rg -n "bg-blue|text-blue|border-blue|focus:ring-blue|focus:border-blue|#3b82f6|#2563eb" *.html
```

Expected:
- any remaining blue usage is intentional and semantic, not brand-default

- [ ] **Step 2: Run a static scan for the shared shell vocabulary**

Run:
```bash
rg -n "nav-blur|font-serif|bg-white text-black|border-neutral-800|text-neutral-400" login.html register.html forgot-password.html products.html products-floating.html product-detail.html rentals.html admin.html staff.html settings.html
```

Expected:
- all non-landing pages expose the shared visual system markers

- [ ] **Step 3: Manually inspect the pages in a browser at desktop and mobile widths**

Check:
- auth pages feel like the same family as the landing page
- storefront pages feel premium and consistent
- dashboards feel operational but visually aligned
- no key actions disappear on smaller widths
- nav, forms, cards, tables, and modals feel like one system

- [ ] **Step 4: Clean up obvious dead styling introduced during edits**

Implement:
- remove redundant one-off CSS rules that are replaced by the normalized system
- keep file-local CSS readable and focused

- [ ] **Step 5: Note environment limitation instead of a commit**

Document:
- the workspace is not a git repository, so commit steps are skipped in execution

## Execution Notes

- Follow the local project instruction in `AGENT.md`: do not rewrite everything in one huge pass.
- Use contained edits per file group.
- Prefer preserving existing IDs, classes tied to JavaScript, and page structure.
- If a page has mixed-language copy, clean up only the parts directly touched by normalization unless broader rewrite is necessary for consistency.

Plan complete and saved to `docs/superpowers/plans/2026-04-05-ui-normalization.md`. Ready to execute?
