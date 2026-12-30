# PROJECT_STATUS.md — Making of Champions

**Theme:** `making-of-champions` (Pure FSE Block Theme)
**Version:** `0.1.0`
**Target:** WordPress 7.2 (`theme.json` v3), PHP 8.2+
**Last Updated:** 2026-12-30

## Current Phase

**Phase 4.4 — Full Mobile Optimization Pass (360px–430px) (Complete)**

Completed a full mobile responsiveness and touch-interaction optimization pass across the homepage and `/get-involved/` while preserving all desktop layouts, brand colours, fonts, images, and editable PHP data arrays:
- **Global Mobile Safety & Touch Targets (`assets/css/main.css`):** Added `overflow-x: hidden; overflow-x: clip;` on `html`, `body`, and `.wp-site-blocks` (preserving sticky header behaviour), standardized compact mobile horizontal (`1rem` / `1.5rem` sm+) and vertical (`2rem` mobile / `2.5rem` sm / `3rem` lg) spacing, and ensured `40px–44px` minimum touch targets on buttons, pills, and icon controls.
- **Header & Mobile Drawer (`assets/css/main.css`, `assets/js/main.js`):** Scaled mobile header logo (`46px` max-height) and padding, styled the `#0D5C2F` mobile menu drawer with `44px` link rows and gold-accented submenus, and injected a full-width solid gold (`#D4AF37`) `GET INVOLVED` CTA button inside the mobile menu drawer via `initHeaderNav()`.
- **Hero & About Us (`assets/css/main.css`):** Tuned mobile hero height (`62vh`), `clamp(1.75rem, 6.2vw, 2.35rem)` headline, and `40×40` slider arrows so headline + CTA fit cleanly above the fold; tightened About Us mobile spacing, `4:3` `object-top` photo framing, and `15px` relaxed body typography.
- **Touch-First Edge-to-Edge Carousels (`assets/css/main.css`):** Converted `Latest stories` on `< 640px` into a horizontal snap carousel and aligned `Athlete Spotlight`, `Latest news`, and `Upcoming events` with `touch-action: pan-x`, `82vw` (`max-width: 300px`) mobile cards with next-card peek, and single-line compact headers.
- **Programmes, Impact (2×2 Mobile), Partners, Get Involved & Footer (`assets/css/main.css`):** Set `Our programmes` to a clean 1-col mobile stack (`1.75rem` gap), `Impact & Achievements` to a scannable 2×2 mobile grid (`1.95rem` gold numbers), `Partners & Sponsors` to capped `36px` mobile borderless logos (`1.25rem` gap), `/get-involved/` to stacked full-width mobile CTA buttons and compact `1rem` opportunity cards, and the borderless `#0D5C2F` footer to compact left-aligned mobile spacing with `40×40` social tap targets.
- **Our Story (`patterns/our-story-intro.php`, `templates/page-our-story.html`, `parts/header.html`):** Preserved the two-column split intro with Mission/Vision pillars and routed the `About Us → Our Story` dropdown item directly to `/our-story/`.
- **Upcoming Events Carousel (`patterns/upcoming-events.php`, `templates/front-page.html`, `assets/css/main.css`, `assets/js/main.js`):** Added full-bleed `#0D5C2F` horizontal drag-to-scroll events carousel directly below Latest news and above Partners & Sponsors with editable `$upcoming_events` array (6 Nigerian athletics events), live `DD D : HH H : MM M` countdown pills, gold calendar badges, arrow controls, and centered `See more events →` CTA.
- **Minimalist Single-Column Footer (`patterns/footer-minimal.php`, `parts/footer.html`, `assets/css/main.css`):** Redesigned into a clean left-aligned `#141414` footer with `3px` `#0D5C2F` top border, editable `$footer_links` vertical stack, `Copyright 2026 Making of Champions`, and editable `$social_links` monochrome SVG icon row (Facebook, Instagram, LinkedIn, TikTok, X, YouTube).
- **Dedicated Get Involved Page (`templates/page-get-involved.html`, `patterns/cta-banner.php`, `templates/front-page.html`, `parts/header.html`):** Removed the dark Get Involved band from the homepage (which now ends cleanly with Partners & Sponsors → Footer), routed the header's gold `GET INVOLVED` button directly to `/get-involved/`, and rebuilt Get Involved as a compact executive 12-column dark charcoal (`#0F1110`) layout with editable `$opportunities` cards.
- **Partners & Sponsors Left-Aligned Borderless Layout (`patterns/partners.php`, `assets/css/main.css`):** Redesigned into a clean European Athletics-inspired left-aligned, side-by-side category layout (`$partner_rows` editable array) on `#FFFFFF` with thin `#E5E7EB` category underlines spanning each logo group and completely borderless, shapeless logos (`40–52px` height, `rounded-full` clipping for circular emblems).
- **Latest News Editorial Redesign (`patterns/news-media.php`, `assets/css/main.css`, `assets/js/main.js`):** Clean white horizontal drag-to-scroll carousel (`Latest news` + `SEE ALL` pill + `36×36` arrow buttons), zero category/`Uncategorized` badges, `16:10` rounded `object-top` thumbnails with `0.5s` hover zoom, date/headline/2-line excerpt/`Read more →` stack, pulling live WordPress posts dynamically with a clearly documented `$latest_news` editable fallback array.
- **Executive Impact Section (`patterns/impact.php`, `assets/css/main.css`):** Redesigned with a deep forest green gradient (`#073E20 → #0B512A → #063219`) and faint diagonal track-lane lines, clean header (`ELEVATING NIGERIAN ATHLETICS ON THE GLOBAL STAGE.`) with horizontal divider rule, editable `$impact_stats` array, sleek `40px × 3px` gold top accent bars, `#E2C044` tabular-nums count-up stats, and 4/2/1 responsive grid.
- **Our Programmes Editorial Redesign (`patterns/programmes.php`, `assets/css/main.css`):** Redesigned into an airy, borderless 3-column layout on a crisp `#FFFFFF` canvas with sentence-case `Our programmes` heading, editable `$programmes` array, `16:10` rounded photos with `0.5s` hover zoom, uppercase `#0D5C2F` eyebrows, sentence-case titles, and bottom-aligned `#0D5C2F` → `#D4AF37` inline action links with arrow shift.
- **Athlete Spotlight Carousel (`patterns/athletes.php`, `assets/css/main.css`, `assets/js/main.js`):** Reworked into a World Athletics-inspired horizontal drag-to-scroll showcase with a single editable `$spotlight_athletes` array (6 athlete cards using uploaded MoC photography + crisp SVG Nigerian flag `assets/icons/flag-ngr.svg`), `SEE ALL` pill button, mouse click-and-drag + touch swipe + prev/next controls, alternating subtle track tints (`#EBF5EF`, `#FDF8E7`, `#F0F4F2`), event pill badges, Mark stats, and responsive peeking cards.
- **4-Column Latest Stories (`patterns/latest-stories.php`, `templates/front-page.html`, `assets/css/main.css`):** Added directly below About Us with a pure white `#FFFFFF` background, `Latest stories` header + `See all stories →` link (`#0D5C2F` hover `#D4AF37`), editable `$latest_stories` config array, 4/2/1 responsive grid, `16:10` `object-top` thumbnails with hover zoom, dates, forest-green category pills, 2-line clamped headlines, and 3-line clamped excerpts.
- **Centered Editorial About Us (`patterns/about-moc.php`, `templates/page-about-us.html`, `assets/css/main.css`):** White background with subtle `#F5F7F6` diagonal geometric curves, logo mark, `OUR VISION` eyebrow with `#D4AF37` underline, two-line `WELCOME TO / MAKING OF CHAMPIONS` headline, rounded `16:10` (`4:3` mobile) `object-top` featured photo card with caption, lead/body paragraphs, `#0D5C2F` inline links (hover `#D4AF37`), and `#0D5C2F` CTA button (`Learn more about Making of Champions →`) with `#094322` hover and arrow right-shift animation.

## Approved Decisions

- **Pure Full Site Editing (FSE) block theme** with HTML templates in `templates/` and template parts in `parts/`.
- **Native Gutenberg editing first** — all homepage sections, text, buttons, and images are editable in WordPress.
- **Custom Hero Slider block (`moc/hero-slider`)** built with vanilla WordPress block APIs (`InnerBlocks` wrapping `core/cover` slides) — no build tools or external slider libraries.
- **Brand colours:** Primary Dark Green (`#005C46`), Secondary Green (`#2B8456`), Accent Gold (`#EECD54`), White (`#FFFFFF`), Dark Charcoal (`#171717`).
- **Typography:** Locally hosted `Barlow Condensed` (headings `600`/`700`/`800`) and `Inter` (body & UI `400`/`500`/`600`/`700`).
- **Homepage only** — secondary pages are deferred to the next phase.

## Completed

- [x] **Phase 1:** Created `making-of-champions/` FSE theme scaffold and documentation.
- [x] **Phase 2:** Configured global design system in `theme.json` with local `Barlow Condensed` and `Inter` `.woff2` fonts.
- [x] **Phase 3:** Aligned `theme.json` brand palette to `#005C46`, `#2B8456`, `#EECD54`, `#FFFFFF`, `#171717`.
- [x] Built `moc/hero-slider` custom Gutenberg block (`blocks/hero-slider/block.json`, `index.js`, `render.php`, registered in `inc/blocks.php`) with editable `core/cover` slides, prev/next arrows, dot indicators, keyboard navigation, touch swipe, and autoplay controls.
- [x] Updated `parts/header.html` (sticky header with site logo, 6 navigation links, mobile overlay menu, and Gold `GET INVOLVED` CTA).
- [x] Updated `parts/footer.html` (logo, short description, navigation, social links, contact placeholders, copyright).
- [x] Created modular homepage patterns in `patterns/`:
  - `hero-slider.php` (3 editable slides)
  - `about-moc.php` (split layout + sporting photo placeholder + `OUR STORY`)
  - `mission.php` (brand green & gold Discover / Develop / Empower section)
  - `programmes.php` (3 editable programme placeholder cards)
  - `athletes.php` (3 editable featured athlete placeholder cards)
  - `news-media.php` (native `core/query` reading WordPress Posts)
  - `partners.php` (4 editable partner logo placeholders)
  - `cta-banner.php` (`THE NEXT CHAMPION COULD BE YOU.` + `GET INVOLVED`)
- [x] Created `templates/front-page.html` assembling header, all 8 homepage patterns, and footer.
- [x] Added responsive homepage & slider CSS (`assets/css/main.css`, `assets/css/editor.css`) and vanilla JS slider controller (`assets/js/main.js`).
- [x] Added SVG media placeholders in `assets/images/` (`placeholder-landscape.svg`, `placeholder-portrait.svg`, `placeholder-logo.svg`).

## Live Verification Checklist (Pending Sign-off)

Static code/JSON/template checks passed on disk. Complete these live checks in Local / WordPress Admin and report any issues found:

- [ ] **1. Active Theme:** Confirm **Making of Champions** is active under **Appearance → Themes**.
- [ ] **2. Front Page Assignment:** Confirm the site root (`/`) renders `templates/front-page.html` and appears under **Appearance → Editor → Templates → Front Page**.
- [ ] **3. Hero Slider Frontend:** Confirm all 3 slides transition smoothly, Previous/Next arrows and indicator dots work, autoplay advances and pauses on hover, and mobile swipe/responsive height look clean.
- [ ] **4. Hero Slider Gutenberg Editability:** Confirm in **Appearance → Editor → Templates → Front Page** that each of the 3 `core/cover` slides (`Slide 1`, `Slide 2`, `Slide 3`) can have its image, overlay, headline, description, and CTA edited independently without block recovery warnings.
- [ ] **5. Homepage Sections Editability:** Confirm About, Mission, Programmes, Featured Athletes, News & Media, Partners, and CTA sections are editable in Gutenberg and **News & Media** pulls WordPress Posts.
- [ ] **6. Header, Navigation & Footer Editability:** Confirm `parts/header.html` (logo, menu links, `GET INVOLVED` CTA) and `parts/footer.html` (logo, description, nav, social links, contact, copyright) are editable in **Appearance → Editor → Patterns / Template Parts**.
- [ ] **7. Media, Layout & Console Errors:** Confirm placeholder SVGs load without broken image icons, desktop/tablet/mobile layouts have no horizontal overflow, and browser DevTools Console has zero JS/CSS/404 errors.

## Unfinished / Content To Replace in WordPress

- [ ] Replace Hero Slider placeholder backgrounds with high-resolution athletics photography via Media Library.
- [ ] Replace About section image placeholder with an official MoC sporting photograph.
- [ ] Replace Programme placeholder titles, descriptions, images, and links with official MoC programmes.
- [ ] Replace Featured Athletes placeholder photos, names, disciplines, and biographies.
- [ ] Publish WordPress Posts under **Posts → Add New** to populate **News & Media**.
- [ ] Replace Partner Logo placeholders with official partner/sponsor logos.
- [ ] Update Footer contact details (office address, email, phone) and social media URLs.
- [ ] Set the Making of Champions logo in Site Logo if not already assigned in Site Editor.
- [ ] Build secondary pages (`About Us`, `Our Programmes`, `Athletes`, `News & Media`, `Contact`, `Get Involved`) in the next phase and update navigation links from `#anchor` to page URLs.
