# REVIEW

## Visual evaluation

### What I saw

On home-desktop the eye lands exactly where the brief wants it: the stair-stepped Clash headline "Form / and / design, built / for how / **Batangas** / lives." down the left, "Batangas" in burnt sienna, an olive Space-Mono eyebrow above, two stacked CTAs below, and an olive single-weight axonometric house on the right — a rust disc clipped into the top-right corner, an ochre triangle into the bottom-left. The dominant impression is genuine: warm manila cream (not white), confident flat color, big display type, line-art instead of stock — the mid-century Olivetti-brochure family reads at first glance and clearly clears the generic-AI baseline. Sections alternate cream / cream-deep / slate / olive so the page has rhythm, and the three-way type contrast (geometric display / warm serif / mono spec) lands.

But two things undercut it on close look. First, the axono house — the brief's "one bold move" — does not bleed: it sits boxed inside the centered grid, modestly sized and vertically centered, ringed by dead cream, stopping well short of the viewport edge, so the right column reads under-filled and the signature lands at ~60%. Second, and worse, the brand mark itself is wrong everywhere it appears: the header monogram, the ribbon divider, and the About "Two loops, one idea" centerpiece all render as two detached rounded-rectangle outlines (a generic two-pill / infinity glyph), not the firm's interlocking "ad" figure-eight — and the real og-image proves the actual mark is a true fused figure-eight. The page that was justified on "the real brand survives" is the page whose brand mark didn't.

### Visual pass/fail checks

- **No clipped or colliding content** — PASS. Scanned every body line on home/about/contact: decorative shapes consistently render behind text (`.shape{z-index:0}` under `.wrap{z-index:1}`, every section `overflow:hidden`); no first/last character occluded, no heading hidden behind art, no sidebar-stamp/heading collision.
- **Logo visible in header** — PASS. Monogram + "ANYO at DISENYO / ARCHITECTURAL SERVICES" lockup is plainly visible top-left in every capture (the *mark* is wrong — see Must Fix — but a logo is present and legible).
- **First-glance family recognizable** — PASS. Manila cream, asymmetric grid, olive axono line art, sienna disc + ochre triangle, big Clash display: the mid-century-print family reads in under five seconds (home-desktop hero).
- **Decorative system visible** — PASS. Well over two motifs: sienna disc, ochre triangle, olive arc, axonometric line illustrations, ribbon divider, hard ochre offset shadows on cards (home + about + contact).
- **Source imagery placed** — PASS. No real project photos existed in `source/images/` (only the logo bitmap + a discarded FB favicon); the build is correctly illustration-led rather than padded with generic stock, and the one real asset (og-image.jpg) ships to `docs/uploads/`.
- **Mobile holds** — PASS. home-mobile collapses to a single column, CTAs stack full-width, a labelled "Menu" toggle replaces the nav, text is not clipped and the corner disc stays behind the heading.

## Council consolidation

- **Designer**: The keystone fails — the "ad" figure-eight monogram renders as a generic two-pill outline in header, ribbon, and About explainer (and the footer ships the raw JPG), while the hero axono doesn't bleed and the paper grain is invisible.
- **UX**: Top of funnel is excellent but the conversion point collapses — the form posts to `REPLACE_ME`, a "[verify]" token renders in contact copy, no phone/email is published, and the header CTA is near-illegible.
- **UI**: Layout integrity and interaction hygiene are clean (44px targets, 16px inputs, real labels/hamburger, decoration behind text); only worth-shipping fixes are required-field markers and a real focus indicator.
- **Colour**: Palette is faithful and warm (correct cream, both accents working), but accent micro-text fails WCAG AA (process numbers 3.77:1, slate-band eyebrow 3.25:1) and the named olive-moss `#6E6F3B` never appears as a fill.
- **Programmer**: The build is wired to a dev server, not a host — extensionless absolute links 404 against the shipped `.html`, `robots.txt`/`sitemap.xml` point at `127.0.0.1`, the form posts to `REPLACE_ME`, and OG meta is broken/misspelled.

Shared issues named once: **Monogram wrong / footer raw bitmap** (designer + colour). **Form posts to `REPLACE_ME`** (UX + programmer). **Footer logo off-system** (designer + colour). **Root-relative paths break on static host** (programmer: links + og:image).

## Prioritised findings

### Must fix (revision will close these)

- **Monogram system (header + ribbon + About explainer + footer)** — `docs/index.html:372-377` & `:12` (favicon) render two stroked `rx="41"` rects; `docs/about.html:461-464` repeats it; `docs/index.html:619` footer drops the raw `og-image.jpg`; og-image proves the real mark is a fused figure-eight — the rendered mark is a generic two-pill/infinity glyph, so the one thing the whole direction was justified on (the real "ad" mark surviving) visibly fails, with the explainer copy describing a figure-eight beside the wrong SVG — Trace the real og-image figure-eight into ONE continuous closed olive path and reuse it in header, ribbon, About explainer, footer, and favicon.
- **Contact form endpoint** — `docs/contact.html:436` `action="https://formspree.io/f/REPLACE_ME"` — the site's only conversion path posts to a dead placeholder and no phone/email is published anywhere, so there is zero working way to book a consultation (BRIEF §1's primary objective) — Wire the firm's real Formspree ID plus a working Facebook Messenger fallback; do not publish until a submitted form actually lands.
- **Internal links + og:image are root-relative/extensionless** — `docs/index.html:385-388,523,609,636-639` (all pages) use `/work`, `/contact`, `href="/"`, and `og:image="/uploads/og-image.jpg"`; shipped files are `work.html` etc. in a static `docs/` bundle — every nav link 404s and the OG image won't resolve for scrapers or on a project subpath — Rewrite hrefs/src to real relative targets (`work.html`, `uploads/og-image.jpg`) and use an absolute production URL for `og:image`.
- **robots.txt + sitemap.xml point at localhost** — `docs/robots.txt:6` `Sitemap: http://127.0.0.1:59334/sitemap.xml`; `docs/sitemap.xml:4,7` `<loc>http://127.0.0.1:59334/</loc>` + a phantom `/blog`, with all five real pages missing — search engines get a dead, wrong sitemap — Regenerate both with the production origin and the five actual page URLs; delete `/blog`.
- **"[verify]" token in contact body** — `docs/contact.html:427`, visible in screenshot-contact-desktop left column ("Phone & email — by request [verify]") — a leaked internal TODO renders to the exact buyer judging "real architect vs. draftsman" and reads as unfinished — Delete "[verify]" from rendered text; keep verification notes in HTML comments only.
- **Accent micro-text fails WCAG AA** — `docs/index.html:256` `.process__num` sienna `#B5482F` on cream-deep = 3.77:1; `:239` `.band-slate .eyebrow` ochre on slate = 3.25:1; about `.values .spec` / `.srow li::before` sienna on cream = 4.25:1 — sub-1rem informational labels (some carrying sequence content) below the 4.5:1 floor — Add a darker `--sienna-ink` for small text and recolor the slate-band eyebrow to cream/ochre at large size only.
- **Hero axono does not bleed** — `docs/index.html:179-183,191-192` (`.hero__grid max-width:1320px; margin:0 auto`, `.hero__art svg width:100%`) + screenshot-home-desktop — BRIEF §5's "one bold move" is boxed in the centered grid, stops ~60px short of the edge, and floats vertically-centered in empty cream, so the page's primary signature lands at ~60% and Fingerprint #1 only partials — Break the right column full-bleed to the viewport edge, top-align to the cap-line, and enlarge so it commands the right two-thirds.
- **OG meta broken/misspelled** — `docs/index.html:8` `og:title="Anyoatdisenyo — …"` (brand is "Anyo at Disenyo"), identical across all 5 pages, and `og:description`/`og:url` absent everywhere — every share preview ships the brand name misspelled with no description, disqualifying for a portfolio piece — Set a distinct, correctly-spelled per-page `og:title`, add `og:description` (reuse meta description) and `og:url`.

### Defer

- **PRC license # / architect name / testimonial** — index.html:582-587 — the "licensed practice" claim is unsubstantiated, but the proof depends on client-supplied facts the build doesn't have — defer until the client provides them.
- **Placeholder projects read as real** — index.html:534,551,569-571 ("Lipa Family Home · PROJ. 009") — fabricated work shown as genuine is a trust risk, but resolving it is a content decision (no real projects exist yet) — flag to user; do not chase this pass.
- **Brand olive-moss `#6E6F3B` never appears as a fill** — `docs/index.html:25-26` uses `--olive-deep #3F4022` for all solid blocks — in-family and contrast-driven; defer.
- **Paper-grain texture invisible** — `docs/index.html:48` (`baseFrequency 0.85`, opacity 0.32) — the manila grain vanishes at viewing distance; cosmetic, defer.
- **Form required-markers + visible focus state** — `docs/contact.html:288` and labels — hygiene improvements (mark mandatory fields, restore a `:focus-visible` ring); defer.
- **`tel:+63` bare link, `<select>` option values, `lang="en-PH"`, footer `loading="lazy"`** — programmer nice-to-haves — minor cleanup; defer.

## Fingerprint check

- **1. Asymmetric hero grid, headline left, olive axono bleeding right to edge** — PARTIAL. The asymmetric grid + stepped Clash headline + olive axono-right are clearly present (screenshot-home-desktop), but the illustration is boxed in the centered grid and does not bleed to the viewport edge.
- **2. Sienna disc top-right + ochre triangle bottom-left on every hero/page-header** — PRESENT. Visible on home, about, and contact headers.
- **3. Space Mono uppercase olive eyebrow above every H2 at 0.8125rem** — PRESENT. "FORM & DESIGN", "WHAT WE DO", "SELECTED WORK" etc. sit above each heading.
- **4. Cards on `#F3F4F6` with 1px olive hairline + hard 4px ochre offset shadow** — PRESENT. Card styling renders with hairline frame and hard ochre offset, no blur/radius (note: home teaser media is line-art, not duotone photos).
- **5. Work card spec line `PROJ. 0NN · YEAR · TYPE` + location caption** — PRESENT. `PROJ. 014 · 2024 · RESIDENTIAL` with "Batangas City, Batangas" caption (index.html:534-536).
- **6. Monogram ribbon divider as continuous figure-eight olive rule** — PARTIAL. A divider exists (`.ribbon`, index.html:443) but renders as a ~34px generic two-pill glyph between hairlines, not the firm's true figure-eight, and reads as a tiny tick rather than a ribbon.
- **7. Header logo = figure-eight monogram traced to inline SVG at ~44px beside Clash wordmark** — MISSING. It is an inline SVG beside the wordmark, but it depicts two detached rounded rectangles, not the interlocking "ad" figure-eight — the defining element is absent.
- **8. All portfolio photos duotone; no untouched full-color stock anywhere** — PRESENT. No untouched stock photo appears; the duotone treatment (`.duotone`, index.html:233-235) is used on the About slate panel and home media is olive line-art.
- **9. Body Newsreader 400 at 1.0625rem, lh 1.55, on manila cream — never white, never Inter** — PRESENT. CSS confirms Newsreader, 17px, `background-color:var(--cream)`, line-height 1.55 (index.html:44-51).
- **10. Services process strip `01 → 04` Space Mono + alternating rows** — PARTIAL. Process numbers exist in markup (home shows 01–03; `.process__num` confirmed), but no Services screenshot was captured to verify the `01 → 04` strip and the row alternation.

## Generic-AI tells

- **Centered hero on white over generic stock photo** — ABSENT. Asymmetric two-column grid on manila cream with olive line-art, no stock photo.
- **Only Inter / Inter + Lora loaded as fonts** — ABSENT. Clash Display + Newsreader + Space Mono loaded (index.html:16-17).
- **Palette is 3 neutrals + 1 muted accent** — ABSENT. Cream + olive + sienna + ochre + slate + graphite, both accents doing real work.
- **H1 / display capped near 3rem** — ABSENT. Display `clamp(3.25rem, 8vw, 6.5rem)`, renders ~100px.
- **Three identical cards as the home page's primary content** — ABSENT. Three-up rows (service icons, work cards) appear but are secondary to the hero and carry real spec/identity styling.
- **All decoration is border-radius + soft shadow** — ABSENT. Hard ochre offset shadows, 1–2px corners, flat geometric shapes + axono line art.
- **Modular scale 1.25 with body-sized H1** — ABSENT. Scale ≈1.5; display is genuinely large.
- **Logo missing or replaced by generic SVG when og-image existed** — PRESENT. The real figure-eight og-image existed but the header/ribbon/explainer use a generic two-pill SVG instead of the traced mark — a structural tell, and the build's central failure.
- **Real source imagery dropped (source/images/* unused)** — ABSENT. The one real source asset (og-image.jpg) is shipped to `docs/uploads/` and used for meta/footer; the FB favicon was correctly discarded per brief.
- **Decorative kit unused — all ornament is CSS only** — ABSENT. Custom axonometric SVG illustrations (house, service icons, map pin, desk) are real ornament beyond CSS shapes.

## Overall

Lead with the mediocre: the build commits the single most damaging error available to this direction — the firm's "ad" figure-eight monogram, the entire justification for Candidate B, renders as a generic two-pill outline in the header, the ribbon divider, and the About centerpiece (where the copy literally describes a figure-eight beside the wrong glyph), and the footer falls back to a pasted JPG. On top of that the artifact is wired to a dev server rather than a host: extensionless absolute links 404 against the shipped `.html`, `robots.txt`/`sitemap.xml` advertise `127.0.0.1`, the only conversion form posts to `REPLACE_ME`, and a "[verify]" TODO leaks into contact copy — so as shipped it is both unnavigable and non-converting. What's genuinely good (and it is good) — the warm cream surface, the type contrast, the hierarchy, the accessibility hygiene, the asymmetric composition — is undercut by a hero "bold move" that doesn't bleed and accent micro-text that fails WCAG. I would not sign my name to this going out as a portfolio piece while the keystone mark is wrong and the links are broken. All five role reviews landed on disk.

## Verdict

verdict: revise
