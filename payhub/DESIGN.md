---
name: PayHub
colors:
  surface: '#fcf9f8'
  surface-dim: '#dcd9d9'
  surface-bright: '#fcf9f8'
  surface-container-lowest: '#ffffff'
  surface-container-low: '#f6f3f2'
  surface-container: '#f0edec'
  surface-container-high: '#ebe7e7'
  surface-container-highest: '#e5e2e1'
  on-surface: '#1c1b1b'
  on-surface-variant: '#494456'
  inverse-surface: '#313030'
  inverse-on-surface: '#f3f0ef'
  outline: '#7a7488'
  outline-variant: '#cbc3d9'
  surface-tint: '#6d23f9'
  primary: '#4800b2'
  on-primary: '#ffffff'
  primary-container: '#6200ee'
  on-primary-container: '#d0beff'
  inverse-primary: '#cfbdff'
  secondary: '#b80049'
  on-secondary: '#ffffff'
  secondary-container: '#e2165f'
  on-secondary-container: '#fffbff'
  tertiary: '#6f2300'
  on-tertiary: '#ffffff'
  tertiary-container: '#963200'
  on-tertiary-container: '#ffb79d'
  error: '#ba1a1a'
  on-error: '#ffffff'
  error-container: '#ffdad6'
  on-error-container: '#93000a'
  primary-fixed: '#e8ddff'
  primary-fixed-dim: '#cfbdff'
  on-primary-fixed: '#22005d'
  on-primary-fixed-variant: '#5300cd'
  secondary-fixed: '#ffd9de'
  secondary-fixed-dim: '#ffb2be'
  on-secondary-fixed: '#400014'
  on-secondary-fixed-variant: '#900038'
  tertiary-fixed: '#ffdbcf'
  tertiary-fixed-dim: '#ffb59a'
  on-tertiary-fixed: '#380d00'
  on-tertiary-fixed-variant: '#802a00'
  background: '#fcf9f8'
  on-background: '#1c1b1b'
  surface-variant: '#e5e2e1'
typography:
  display-currency:
    fontFamily: JetBrains Mono
    fontSize: 40px
    fontWeight: '700'
    lineHeight: 48px
    letterSpacing: -0.02em
  headline-lg:
    fontFamily: Inter
    fontSize: 32px
    fontWeight: '700'
    lineHeight: 40px
    letterSpacing: -0.01em
  headline-lg-mobile:
    fontFamily: Inter
    fontSize: 24px
    fontWeight: '700'
    lineHeight: 32px
  headline-md:
    fontFamily: Inter
    fontSize: 20px
    fontWeight: '600'
    lineHeight: 28px
  body-lg:
    fontFamily: Inter
    fontSize: 16px
    fontWeight: '400'
    lineHeight: 24px
  body-sm:
    fontFamily: Inter
    fontSize: 14px
    fontWeight: '400'
    lineHeight: 20px
  tabular-label:
    fontFamily: JetBrains Mono
    fontSize: 12px
    fontWeight: '500'
    lineHeight: 16px
    letterSpacing: 0.05em
rounded:
  sm: 0.25rem
  DEFAULT: 0.5rem
  md: 0.75rem
  lg: 1rem
  xl: 1.5rem
  full: 9999px
spacing:
  base: 8px
  container-padding: 24px
  gutter: 16px
  card-gap: 20px
---

## Brand & Style
The design system is engineered for a high-velocity "Super App" ecosystem, specifically optimized for the fintech and VTU (Virtual Top-Up) sectors. The aesthetic is **Corporate / Modern** with subtle **Glassmorphism** influences to denote layered depth and sophistication. 

The visual narrative centers on "Authoritative Speed"—communicating to the user that transactions are instantaneous while being backed by institutional-grade security. The UI utilizes high-quality iconography and modular card structures to organize complex financial data into digestible, actionable "micro-apps." Trust markers are integrated natively into the layout, using badge systems to signal reliability and scale without cluttering the interface.

## Colors
The palette leverages a high-energy **Primary Purple** to signify power and stability, paired with a **Secondary Magenta** used strategically for promotional highlights, CTAs, and secondary actions. 

The color system operates in a tiered light mode:
- **Surface Primary:** Pure white (#FFFFFF) for cards and actionable containers.
- **Surface Secondary:** A soft ice-blue tint (#F8F9FF) for the canvas background to reduce eye strain.
- **Success/Warning/Error:** Standardized utility colors, but softened to match the vibrant primary brand tones.
- **Data-Viz:** A range of purple-to-magenta gradients are used for financial charts and balance visualizers to maintain brand cohesion.

## Typography
This design system employs a dual-typeface strategy. **Inter** handles all UI labels, body copy, and headlines, providing a neutral, highly legible foundation that feels modern and professional.

For all financial figures, transaction IDs, and currency displays, the system switches to **JetBrains Mono**. This tabular monospace font ensures that numbers align perfectly in vertical lists and ledger views, facilitating quick scanning of balances and expenses. 

Scale is used to enforce hierarchy: Large, bold Inter headings for section titles, and tight, monospaced labels for metadata.

## Layout & Spacing
The layout follows a **Fixed Grid** philosophy on desktop (1280px max-width) and a **Fluid Modular** approach on mobile. A 12-column grid is used for the dashboard, with elements snapping to a base-8 rhythm.

**Modular Reflow:**
- **Mobile:** 4-column layout with 24px side margins. Cards occupy 100% width.
- **Tablet:** 8-column layout. Cards reflow into 2-column grids.
- **Desktop:** 12-column layout. Sidebar navigation is fixed (280px), and content modules utilize the remaining span in 4 or 6 column blocks.

"Zero-Data" layouts utilize CSS-only skeletons and flexbox containers that maintain structural integrity even before content loads, preventing layout shifts (CLS).

## Elevation & Depth
Depth is created through **Tonal Layers** and **Layered Shadows**. Instead of heavy black shadows, this design system uses "Ambient Shadows" tinted with the primary purple (#6200EE at 8-12% opacity).

1.  **Level 0 (Base):** The #F8F9FF canvas.
2.  **Level 1 (Cards):** White background with a 1px soft border (#F1F1F1) and a 4px blur shadow. Used for secondary info.
3.  **Level 2 (Active Modules):** White background with a 16px blur, 4px Y-offset shadow. Used for the main balance card and primary actions.
4.  **Level 3 (Overlays):** Glassmorphic blurs (backdrop-filter: blur(12px)) for modals and bottom sheets to maintain context of the underlying super-app dashboard.

## Shapes
The shape language is defined by the **24px (1.5rem) border radius** for all primary cards and container elements. This high degree of roundedness communicates a friendly, modern "Super App" feel, contrasting with the sharp, technical nature of the monospaced typography.

Smaller interactive elements like buttons and input fields follow a 12px (0.75rem) radius to maintain internal balance, while "Trust Badges" and status indicators use a full pill-shape (999px).

## Components
- **Balance Cards:** High-contrast containers utilizing the Primary Purple. Includes a "Hide Balance" toggle and quick-action icons (Send, Top-up, Bills).
- **Progressive Disclosure Forms:** Multi-step VTU flows where secondary fields (e.g., "Select Package") only appear after the primary field (e.g., "Phone Number") is validated.
- **Quick Action Grid:** A 4-column icon grid on mobile with 24px rounded containers. Icons are simplified glyphs with vibrant magenta accents.
- **Transaction Lists:** Uses JetBrains Mono for the amount column (right-aligned) and Inter for the merchant name (left-aligned).
- **Trust Markers:** Floating badges or footer-fixed components with "NDIC Insured" and user-count metrics, styled with thin borders and #6200EE text to appear authoritative without being distracting.
- **Input Fields:** Large tap targets (56px height) with floating labels. Focus states use a 2px Primary Purple stroke.
- **Buttons:** Primary buttons use a solid #6200EE fill; secondary buttons use a white fill with a #E91E63 stroke.