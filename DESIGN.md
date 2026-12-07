# DESIGN.md: Dunia Website (`https://xar.biz.id`)

- **Design Read:** Reading this as: B2B/UMKM web agency service showcase for small-to-medium Indonesian businesses, with a clear trust-first light layout anchored by high-contrast navy product bands, dial `ENERGY 2 / RHYTHM 2 / MOTION 1`.
- **Identity:** Dunia Website (Yogyakarta, Indonesia): jasa pembuatan website mulai Rp100.000 (Landing, Company, Medium, Premium, Pro).
- **Color Palette (WCAG AA Checked):**
  - Core Light Ground & Surface: `--bg: #F4F8FF`, `--white: #FFFFFF`, `--line: #DCE6F8`
  - Core Dark Contrast Surface: `--n9: #050C2B`, `--n7: #0B1B5E`, `--n6: #0D357A`, `--dark-end: #0B3A5E`
  - Primary Brand Accent: `--blue: #0B57D0`, `--grad: linear-gradient(120deg, #0B57D0 0%, #0B7A70 100%)` (contrast >= 4.9:1 with white text across every stop)
  - Secondary Brand Teal / Mint: `--teal: #0B7A70`, `--mint: #7CF3DE` (used for text/focus on dark navy surfaces only)
  - WhatsApp Functional Accent: `#0E7A3E` (passes AA >= 5.2:1 for white text/icons)
  - Neutral Text: `--ink: #0B1B3A`, `--mut: #3F5279`
- **Typography:**
  - Single cohesive sans-serif geometric humanist family: `Plus Jakarta Sans` (`--head` & `--body`) for crisp Indonesian readability, numerals (`Rp`), and balanced heading hierarchy without font-mismatch overrides.
- **Liveliness Dials & Levers:**
  - `ENERGY 2`: Strong hero typography + dark showcase contrasting bands.
  - `RHYTHM 2`: Alternating light narrative, tab showcase, asymmetric keunggulan block, dark pricing matrix, vertical timeline, horizontal portfolio carousel, verification testimonials, and 2-col FAQ.
  - `MOTION 1`: Hover elevation, tab transitions, scroll reveals, lightbox controls, and JS guards honoring `prefers-reduced-motion` (no decorative spinning orbs or infinite pulsing beacons).
- **Radius & Elevation Hierarchy:**
  - Cards & Containers: `24px` (`--r`), interactive tabs `18px`, form controls `14px`, pill `999px` reserved selectively for primary nav/filter controls & primary CTAs.
  - Elevation: flat `1px solid var(--line)` cards by default, lift shadow reserved for sticky hero stat strip, active highlighted package/tab, hover affordance, and modal/overlay cards.
