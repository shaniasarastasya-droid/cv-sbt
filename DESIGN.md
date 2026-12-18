---
name: Industrial Precision
colors:
  surface: '#f7f9fb'
  surface-dim: '#d8dadc'
  surface-bright: '#f7f9fb'
  surface-container-lowest: '#ffffff'
  surface-container-low: '#f2f4f6'
  surface-container: '#eceef0'
  surface-container-high: '#e6e8ea'
  surface-container-highest: '#e0e3e5'
  on-surface: '#191c1e'
  on-surface-variant: '#444651'
  inverse-surface: '#2d3133'
  inverse-on-surface: '#eff1f3'
  outline: '#757682'
  outline-variant: '#c5c5d3'
  surface-tint: '#4059aa'
  primary: '#00236f'
  on-primary: '#ffffff'
  primary-container: '#1e3a8a'
  on-primary-container: '#90a8ff'
  inverse-primary: '#b6c4ff'
  secondary: '#505f76'
  on-secondary: '#ffffff'
  secondary-container: '#d0e1fb'
  on-secondary-container: '#54647a'
  tertiary: '#4b1c00'
  on-tertiary: '#ffffff'
  tertiary-container: '#6e2c00'
  on-tertiary-container: '#f39461'
  error: '#ba1a1a'
  on-error: '#ffffff'
  error-container: '#ffdad6'
  on-error-container: '#93000a'
  primary-fixed: '#dce1ff'
  primary-fixed-dim: '#b6c4ff'
  on-primary-fixed: '#00164e'
  on-primary-fixed-variant: '#264191'
  secondary-fixed: '#d3e4fe'
  secondary-fixed-dim: '#b7c8e1'
  on-secondary-fixed: '#0b1c30'
  on-secondary-fixed-variant: '#38485d'
  tertiary-fixed: '#ffdbcb'
  tertiary-fixed-dim: '#ffb691'
  on-tertiary-fixed: '#341100'
  on-tertiary-fixed-variant: '#773205'
  background: '#f7f9fb'
  on-background: '#191c1e'
  surface-variant: '#e0e3e5'
  status-pending: '#f59e0b'
  status-verified: '#10b981'
  status-processing: '#3b82f6'
  status-shipped: '#8b5cf6'
  status-completed: '#059669'
  status-cancelled: '#ef4444'
  border-subtle: '#e2e8f0'
typography:
  display-lg:
    fontFamily: Hanken Grotesk
    fontSize: 48px
    fontWeight: '700'
    lineHeight: 56px
    letterSpacing: -0.02em
  headline-lg:
    fontFamily: Hanken Grotesk
    fontSize: 32px
    fontWeight: '600'
    lineHeight: 40px
  headline-lg-mobile:
    fontFamily: Hanken Grotesk
    fontSize: 24px
    fontWeight: '600'
    lineHeight: 32px
  headline-md:
    fontFamily: Hanken Grotesk
    fontSize: 24px
    fontWeight: '600'
    lineHeight: 32px
  headline-sm:
    fontFamily: Hanken Grotesk
    fontSize: 20px
    fontWeight: '600'
    lineHeight: 28px
  body-lg:
    fontFamily: Inter
    fontSize: 18px
    fontWeight: '400'
    lineHeight: 28px
  body-md:
    fontFamily: Inter
    fontSize: 16px
    fontWeight: '400'
    lineHeight: 24px
  body-sm:
    fontFamily: Inter
    fontSize: 14px
    fontWeight: '400'
    lineHeight: 20px
  label-md:
    fontFamily: JetBrains Mono
    fontSize: 14px
    fontWeight: '500'
    lineHeight: 20px
  label-sm:
    fontFamily: JetBrains Mono
    fontSize: 12px
    fontWeight: '500'
    lineHeight: 16px
    letterSpacing: 0.05em
rounded:
  sm: 0.125rem
  DEFAULT: 0.25rem
  md: 0.375rem
  lg: 0.5rem
  xl: 0.75rem
  full: 9999px
spacing:
  base: 8px
  container-max-width: 1280px
  gutter: 24px
  margin-mobile: 16px
  margin-desktop: 32px
  stack-xs: 4px
  stack-sm: 12px
  stack-md: 24px
  stack-lg: 48px
---

## Brand & Style

The visual identity of the design system is anchored in the concepts of **reliability, structural integrity, and industrial efficiency**. It is designed for CV SBT to bridge the gap between a high-utility administrative tool and a professional B2B marketplace. 

The aesthetic follows a **Corporate / Modern** movement with a "Modern-Industrial" twist. This is achieved through a structured grid, high-contrast typography, and a "Flat 2.0" approach that utilizes subtle depth to organize complex data. The UI should feel enterprise-ready: every element must serve a functional purpose, conveying a sense of order and institutional trust.

**Key visual principles:**
- **Clarity over Decoration:** Minimal use of unnecessary graphics; focus on data legibility.
- **Structural Strength:** Use of strong vertical and horizontal alignments to mirror the industrial nature of mesh and clamp products.
- **Trustworthy Professionalism:** A palette and type scale that feels established and authoritative.
- **Efficiency:** Streamlined workflows for order management and procurement.

## Colors

The palette is dominated by **Deep Navy Blue**, representing stability and corporate authority, complemented by **Slate Gray** to provide a balanced, neutral industrial feel. 

The background uses a very light cool gray (`#f8fafc`) to reduce eye strain during long administrative sessions while maintaining a clean, modern look. 

**Semantic Status Colors:**
These are critical for order management. They must be used consistently across badges, progress indicators, and icons:
- **Pending (Menunggu):** Amber/Gold, indicating an action is required or a queue.
- **Verified (Terverifikasi):** Emerald Green, signaling successful validation.
- **Processing (Diproses):** Bright Blue, showing active warehouse movement.
- **Shipped (Dikirim):** Violet, distinguishing logistics from internal processing.
- **Completed (Selesai):** Deep Green, denoting a finalized lifecycle.
- **Cancelled (Dibatalkan):** Red, for alerts or rejected orders.

## Typography

This design system utilizes a trio of typefaces to handle the diverse needs of an industrial procurement platform.

- **Hanken Grotesk (Headlines):** Chosen for its sharp, contemporary geometry. It feels precise and modern, perfect for high-level dashboard metrics and product titles.
- **Inter (Body):** The workhorse for the system. It provides exceptional legibility for product descriptions, customer data, and long-form information in forms.
- **JetBrains Mono (Data/Labels):** Used specifically for technical data, SKU numbers, Order IDs, and status badges. The monospaced nature emphasizes technical accuracy and makes tabular data easier to scan.

**Usage Notes:**
- All Indonesian text (Bahasa) should follow standard formal capitalization for professional contexts (e.g., "Daftar Pesanan" instead of "daftar pesanan").
- Use `label-sm` in all-caps for status badges to increase scannability.

## Layout & Spacing

The layout is built on a **12-column fluid grid** for desktop and a **4-column grid** for mobile. The system uses an **8px base unit rhythm** to ensure consistent spacing across all components.

**Grid Philosophy:**
- **Admin Dashboard:** Uses a fixed sidebar (280px) with a fluid content area. Content is organized into "Dashboard Cards" that span 3, 4, 6, or 12 columns depending on data complexity.
- **Product Catalog:** A responsive grid that scales from 1 column (mobile) to 4 columns (desktop).
- **Data Tables:** Tables should span the full width of their container, allowing for horizontal scrolling on mobile devices to preserve data integrity.

**Spacing Rhythm:**
- Use `stack-sm` for related internal elements (e.g., a label and its input).
- Use `stack-md` for spacing between distinct sections or cards.
- Use `gutter` for horizontal gaps between grid columns.

## Elevation & Depth

The design uses **Tonal Layers** and **Low-Contrast Outlines** rather than heavy shadows to maintain a clean, industrial feel. This approach ensures that the interface feels grounded and functional.

- **Surface Level 0 (Background):** Used for the main application background (`#f8fafc`).
- **Surface Level 1 (Cards/Containers):** Pure white (`#ffffff`) with a subtle 1px border (`#e2e8f0`). This is the primary surface for content.
- **Surface Level 2 (Modals/Dropdowns):** Pure white with a soft, ambient shadow (10% opacity, 12px blur) to provide clear separation from the main UI.

**Depth Markers:**
- Use a slight inset shadow for text input fields to indicate interactivity.
- High-priority buttons use a solid primary color fill with no shadow, relying on color contrast for hierarchy.

## Shapes

The shape language is **Soft (0.25rem)**. This subtle rounding provides a modern touch without sacrificing the professional, "engineered" feel required for an industrial distributor.

- **Standard Elements:** Buttons, input fields, and small cards use the base `rounded` (4px).
- **Large Containers:** Dashboard cards and modals use `rounded-lg` (8px).
- **Badges:** Status indicators use the base `rounded` (4px) to remain consistent with the technical aesthetic; avoid pill shapes as they feel too "consumer-soft."
- **Icons:** Should follow a linear, 2px stroke weight with slight corner rounding to match the UI.

## Components

### Buttons
- **Primary:** Solid `#1e3a8a` with white text. Used for "Finalisasi Pesanan" or "Kirim PO."
- **Secondary:** Outline `#64748b` with slate text. Used for "Batal" or "Kembali."
- **Ghost:** No background/border, navy text. Used for low-priority actions in tables.

### Data Tables (Order Management)
- **Header:** Background `#f1f5f9` with `label-sm` bold typography.
- **Rows:** White background with 1px bottom border. Hover state should use a very subtle gray tint.
- **Cells:** Use `body-sm` for general text and `label-sm` for technical IDs.

### Status Indicators (Badges)
- Small rectangular boxes with 4px border-radius.
- Text is `label-sm` uppercase.
- Background should be a 10-15% opacity version of the semantic color, with the text being the full-strength color (e.g., Pending: Light Amber background with Dark Amber text).

### Product Cards
- **Image:** Top-aligned with a 1:1 aspect ratio.
- **Details:** Product name in `headline-sm`, price in `body-md` bold, and SKU in `label-sm`.
- **Border:** 1px `#e2e8f0` throughout.

### Input Fields
- Labels must be `label-md` placed above the field.
- Placeholder text in light gray slate.
- Focus state: 2px border in Primary Blue with no glow/outer shadow.

### Order Tracking Timeline
- A vertical or horizontal line using the Secondary Slate color.
- Completed steps use Primary Blue icons; the current step uses a pulsed blue ring; future steps use a hollow gray circle.