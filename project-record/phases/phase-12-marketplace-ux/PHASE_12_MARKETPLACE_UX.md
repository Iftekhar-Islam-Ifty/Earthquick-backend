# Phase 12 — Marketplace clarity and premium UI

**Status:** In progress; source and live mobile review completed 2026-12-02. This phase does not replace open Phase 10 catalog/journey checks or Phase 11 hosting/security gates.

## Architecture decision

Keep `/` as the neutral Rthquick entry, `/stores/nous-telos` and `/stores/bright` as distinct store homes, each `/catalog` as its store-wide product listing, and existing `/shop/...` routes as category listings. Keep one cart and checkout. Heaven remains a Bright product brand, not a third store.

## Findings

- `/shop` redirects to `/stores` although the Shop menu lists categories. The top-level action and menu disagree.
- The marketplace hero uses an abstract node graphic and generic claim. On live mobile, the first screen does not show the store or category choices.
- The hero, store heading, card copy, and final tagline repeat the marketplace/store relationship.
- Bright's hero uses an image with baked-in promotional text. Any crop or replacement must wait for an approved source image.
- Existing Phase 10 Phase 7 still needs the complete variant, reduced-motion, and cart-to-checkout browser journeys. Phase 10 Phase 8 needs verified Bright product and policy data. Phase 11 still has production hosting and recovery gates.

## Work order

1. **Navigation clarity:** Make Shop lead to the existing homepage category section (or an approved general product listing later); keep Stores leading to the existing stores directory. Preserve category deep links and mobile menu behavior. Check keyboard, touch, and browser back.
2. **Marketplace content:** Remove redundant generic explanatory copy, correct store/brand wording, and use precise category names. Keep genuine product/store facts; do not invent price, delivery, warranty, or brand claims.
3. **Hero redesign (implemented locally):** The type-led hero uses the owner-selected “A marketplace for / everyday discoveries.” headline and “Choose a store, or go straight to what you need.” on a solid warm background. The primary action reaches stores and the secondary action reaches the existing categories. No placeholder illustration or unapproved image is used. Approved real imagery can be considered later only if it adds product context without repeating the store cards.
4. **Store and catalog polish:** Audit one representative page from each page type at 1440, 1024, 768, 390, and 360px. Standardize heading spacing, card borders, image fit, button/focus states, and product metadata hierarchy with existing design tokens. Remove decorative labels or repeated claims only when the resulting page remains clear.
5. **Quality gate:** Verify direct URLs, search/filter/sort, product variants, cart and checkout flow, reduced motion, keyboard and touch navigation, no horizontal overflow, and images loading. Run targeted tests and compare against the deployed version. Do not close Phase 10/11 release gates without their separate evidence.

## Dependency and completion rules

Approved real photos and verified Bright catalog data are needed for final imagery and sales copy. Production hosting, SMTP, backups, and security verification remain Phase 11. Phase 12 is complete only after the implemented UI and the above browser checks pass; a plan or partial code change does not complete it.

## Delivered 2026-12-02

- `/shop` now redirects to the existing category section on the neutral marketplace homepage. Store links and category deep links are unchanged.
- Removed the repeated checkout tagline below the category links and removed the redundant Heaven sentence from the marketplace store card; the Bright store still presents Heaven as its product brand.
- PHP syntax, route listing, and `git diff --check` passed. After starting the local PHP server and MySQL, the homepage rendered and `/shop` reached the existing category section in the browser. `SharedUiTest` passed (1 test, 56 assertions). The live site still shows the deployed revision, not these local changes.
- Additional copy pass: Nous Telos category description, product recommendations, empty catalog text, and Rthquick logo alt text now use literal buyer-facing wording. Removed the homepage tagline's unused CSS rule.

## Hero implementation — 2026-12-02

- Replaced the generic hero copy and abstract network illustration with a short, type-led composition on a solid warm background. The primary action goes to stores; the secondary action goes to existing categories. Removed the old network CSS and forced tiny single-line mobile description. Browser review passed at 360, 390, 768, 1024 and 1440 CSS-pixel widths with no document horizontal overflow; the store cards appear just after the short hero on mobile. The Browse categories action reached its section. `SharedUiTest` passed (1 test, 56 assertions), and `git diff --check` and route listing passed. This is local QA only; deployment and the remaining Phase 12 page-wide quality gate are still open.

- Owner copy refinement: restored the original two-line headline and gold italic emphasis while retaining the new centered hero layout, background, supporting line and actions.

## Category presentation — 2026-12-02

- Kept store selection before category browsing so the marketplace entry stays store-led. Replaced the numbered category cards with three large editorial rows in one warm panel. Existing category URLs remain unchanged. Local browser review at desktop and 390/360px found no horizontal overflow; the Electronics row opened `/shop/electronics`. `SharedUiTest` passed (1 test, 56 assertions) and `git diff --check` passed. Phase-wide visual QA remains open.

- Added three lightweight, transparent category motifs (garment, home textile, switch) to the existing rows. Avoided old category photographs with baked-in Earthquick branding and electrical demo images with DEMO text. The motifs are decorative; labels and links remain semantic. Local browser QA passed at desktop and 390px mobile: all three motifs loaded, labels remained readable, and there was no horizontal overflow. SharedUiTest passed (1 test, 56 assertions); git diff --check passed.

## About and support consolidation — 2026-12-02

- Moved the contact form, support channels and short FAQ from About to /contact. About now contains the marketplace explanation and two store summaries; removed its redundant category section and stale Bright preview copy.
- Summarized Bright, Heaven and Bright-provided warranty on About. The old Bright information URL returns a permanent redirect to that summary. Marketplace delivery and returns terms remain on their existing policy page; product-specific warranty details remain on product pages.
- Updated footer, Bright store and policy links, sitemap, contact redirects and targeted tests. Local /about and /contact returned HTTP 200; the old Bright URL returned HTTP 301. Blade compilation, CommunicationsTest (8 tests), SharedUiTest and the sitemap test passed. Browser screenshot review remains pending because the computer-use connection timed out.
