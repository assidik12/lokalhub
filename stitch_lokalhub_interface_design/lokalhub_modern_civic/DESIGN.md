---
name: LokalHub Modern Civic
colors:
  surface: '#f9f9fe'
  surface-dim: '#d9dadf'
  surface-bright: '#f9f9fe'
  surface-container-lowest: '#ffffff'
  surface-container-low: '#f3f3f8'
  surface-container: '#ededf3'
  surface-container-high: '#e7e8ed'
  surface-container-highest: '#e2e2e7'
  on-surface: '#191c1f'
  on-surface-variant: '#42474f'
  inverse-surface: '#2e3034'
  inverse-on-surface: '#f0f0f5'
  outline: '#727780'
  outline-variant: '#c2c7d1'
  surface-tint: '#2d6197'
  primary: '#00355f'
  on-primary: '#ffffff'
  primary-container: '#0f4c81'
  on-primary-container: '#8ebdf9'
  inverse-primary: '#a0c9ff'
  secondary: '#006a6a'
  on-secondary: '#ffffff'
  secondary-container: '#90efef'
  on-secondary-container: '#006e6e'
  tertiary: '#532800'
  on-tertiary: '#ffffff'
  tertiary-container: '#743b00'
  on-tertiary-container: '#f9a767'
  error: '#ba1a1a'
  on-error: '#ffffff'
  error-container: '#ffdad6'
  on-error-container: '#93000a'
  primary-fixed: '#d2e4ff'
  primary-fixed-dim: '#a0c9ff'
  on-primary-fixed: '#001c37'
  on-primary-fixed-variant: '#07497d'
  secondary-fixed: '#93f2f2'
  secondary-fixed-dim: '#76d6d5'
  on-secondary-fixed: '#002020'
  on-secondary-fixed-variant: '#004f4f'
  tertiary-fixed: '#ffdcc4'
  tertiary-fixed-dim: '#ffb780'
  on-tertiary-fixed: '#2f1400'
  on-tertiary-fixed-variant: '#6f3800'
  background: '#f9f9fe'
  on-background: '#191c1f'
  surface-variant: '#e2e2e7'
  news-vibrant: '#E63946'
  umkm-growth: '#2A9D8F'
  verified-badge: '#FFB703'
  surface-background: '#F8FAFC'
  text-main: '#1E293B'
typography:
  headline-xl:
    fontFamily: Inter
    fontSize: 48px
    fontWeight: '700'
    lineHeight: 56px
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
    fontSize: 24px
    fontWeight: '600'
    lineHeight: 32px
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
  label-md:
    fontFamily: Inter
    fontSize: 14px
    fontWeight: '600'
    lineHeight: 20px
    letterSpacing: 0.05em
  label-sm:
    fontFamily: Inter
    fontSize: 12px
    fontWeight: '500'
    lineHeight: 16px
rounded:
  sm: 0.125rem
  DEFAULT: 0.25rem
  md: 0.375rem
  lg: 0.5rem
  xl: 0.75rem
  full: 9999px
spacing:
  container-max: 1280px
  gutter: 1.5rem
  margin-mobile: 1rem
  stack-sm: 0.5rem
  stack-md: 1.5rem
  stack-lg: 3rem
---

## Brand & Style

The design system for LokalHub is built on the intersection of **regional reliability** and **high-performance engineering**. It embodies a "Modern Civic" personality: professional, authoritative, and community-centric. The visual language must communicate the technical rigor of the "Service Pattern" and "Clean Architecture" while remaining accessible to local UMKM owners and citizens.

The chosen style is **Corporate / Modern** with a focus on **Minimalism**. It prioritizes extreme clarity, generous whitespace, and a rigid structural hierarchy to ensure the platform feels lightweight and exceptionally fast. The aesthetic avoids unnecessary decoration, opting for precise alignment and subtle tonal layering to differentiate content types (News vs. UMKM).

**Emotional Response:**
- **Trust:** Through stable, professional color choices and a clean, systematic layout.
- **Efficiency:** Through rapid information retrieval and a lack of visual clutter.
- **Empowerment:** Highlighting regional growth by giving UMKM listings a "premium" institutional feel.

## Colors

The palette is anchored by **Trustworthy Deep Blue** (#0F4C81), representing the stability of a regional portal and the "Clean Architecture" foundation. This is complemented by a **Professional Teal** (#008080) for primary interactions and calls to action.

To create clear cognitive separation between the two core pillars of the platform:
- **News & Announcements:** Uses a high-visibility **Vibrant Red** for urgency and editorial impact.
- **UMKM Directory:** Utilizes **Growth Green**, emphasizing local economy and sustainability.

The default color mode is **light**, utilizing a soft slate-white background to reduce eye strain during long-form reading of news articles. Neutral tones are derived from the slate family to maintain a cool, professional temperature throughout the UI.

## Typography

The system utilizes **Inter** exclusively to ensure a systematic, utilitarian, and neutral tone that scales perfectly across devices. The typography strategy relies on a strict vertical rhythm and high contrast between headlines and body text to facilitate rapid scanning.

- **Headlines:** Use Bold (700) and Semi-Bold (600) weights with slight negative letter spacing to feel "compact" and professional.
- **Body Text:** Standardized at 16px for optimal readability in news articles, using a generous 1.5x line height.
- **Labels:** Used for categories (News, UMKM) and metadata (date, views). These are often uppercase with increased tracking to differentiate them from actionable text.

## Layout & Spacing

This design system uses a **fixed grid** approach for desktop (12 columns) and a **fluid vertical stack** for mobile. The layout is intentionally "airy" to reflect the "Service Pattern" logic—everything has its place, and nothing is cluttered.

- **Desktop (1024px+):** 12-column grid, 1280px max-width, 24px (1.5rem) gutters.
- **Tablet (768px - 1023px):** 8-column grid, 24px gutters, 32px side margins.
- **Mobile (Up to 767px):** Single column, 16px side margins.

**Spacing Rhythm:**
Use a base-8 scale (8px, 16px, 24px, 48px). Sections are separated by large gaps (stack-lg) to allow the "white space" to act as a structural separator, reducing the need for heavy divider lines.

## Elevation & Depth

To maintain a "high-performance" feel, elevation is used sparingly. We avoid heavy shadows that can look dated or cluttered.

- **Surface Tiers:** The primary background is the lowest tier (#F8FAFC). Cards and containers use a pure white surface (#FFFFFF).
- **Subtle Outlines:** Instead of shadows, use 1px borders in a soft slate (#E2E8F0) for standard cards and input fields.
- **Interactive Depth:** Only the "Featured" items and primary buttons receive a soft, ambient shadow (10% opacity, 8px blur, 4px Y-offset) to indicate their importance.
- **Navigation:** The top header uses a backdrop blur (glassmorphism) with 90% opacity to maintain context while scrolling without blocking the "clean" visual flow.

## Shapes

The shape language is **Soft** (roundedness: 1). This provides a professional, modern edge that is friendly but not overly "bubbly" or consumer-grade.

- **Standard Elements:** 4px (0.25rem) radius for buttons and input fields.
- **Cards & Banners:** 8px (0.5rem) radius to create a distinct container for news images and UMKM galleries.
- **Badges/Chips:** Use the "Pill" style for category labels (News/UMKM) to differentiate them from structural card elements.

## Components

**Buttons:**
- **Primary:** Deep Blue background, white text, 4px radius.
- **Secondary:** Transparent with 1px Professional Teal border and text.
- **Category-specific:** Use News-Vibrant or UMKM-Growth only for their respective section "View All" buttons.

**Cards (The "Agregator" Unit):**
- **News Card:** Top-aligned image, category pill overlay, bold title, and view count metadata at the bottom.
- **UMKM Card:** Focus on the business name and "Verified" badge. Must include a prominent "Contact WhatsApp" button using the brand's secondary green.

**Inputs & Search:**
- High-contrast search bars with a subtle slate border. Use 16px padding and 14px text. The search button should be integrated into the bar for a "Service Pattern" compact look.

**Badges:**
- **Verified:** Gold background, dark text, small crown icon.
- **Featured:** Subtle blue tint background with Primary Color text.

**Navigation:**
- Simple, text-based links with a 2px bottom border active state in Professional Teal. No dropdowns unless necessary; prioritize a clean, flat hierarchy.