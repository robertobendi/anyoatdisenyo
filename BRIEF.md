# BRIEF

## 0 · Selected direction
- **Picked**: Candidate B — Mid-century print (Paul Rand / Push Pin × the firm's own monogram)
- **Justification**: This is the only candidate that grows the entire system out of the firm's *actual* brand mark — the observed monogram is explicitly "vaguely mid-century-corporate" single-weight geometry, and B redraws its figure-eight loop into ribbon dividers and echoes it in axonometric line illustration, so the brand survives instead of being fought. It also solves the load-bearing constraint ANALYSIS flags (zero project photos exist) by being illustration-led, so it ships a credible, design-literate site *today* without waiting on a photo shoot. For a practical Batangas homeowner judging "real architect vs. draftsman," the crafted Olivetti-brochure register reads as competence and aesthetic sensibility, where Candidate A's restraint is disallowed (no reference commits to it) and Candidate C's tape/redline collage risks reading as unfinished to a buyer who wants assurance the project will be *managed* competently.

## 1 · Analysis
- **Business**: Anyo at Disenyo is a small owner-operated architectural firm in Batangas City, Philippines, selling design and building-documentation services (the name is Filipino for "form and design").
- **Primary audience**: Batangas-area property owners — homeowners planning to build/renovate and small-business owners needing a commercial building — arriving ready to gauge competence and style before booking a consultation.
- **Primary objective**: Convert a Batangas property owner into a booked design consultation; secondarily, prove design quality with a credible portfolio structure and establish an owned web home that supersedes the Facebook page.
- **Hard facts**: Anyo at Disenyo (lockup "ANYO at DISENYO / ARCHITECTURAL SERVICES"); architectural firm; Batangas City, Batangas, Philippines; facebook.com/anyoatdisenyo; ~281 FB likes `[verify]`; phone `[verify]`; email `[verify]`; street address `[verify]`; hours `[verify]`; full service list `[verify]`; pricing `[verify]`.
- **Voice**: Considered, grounded, quietly professional — writes like a working architect who respects the client's site and budget, plain-spoken and confident, light on jargon, leading with work and process over adjectives.
- **Constraints**: Carry olive/moss `#6E6F3B` as the anchor brand color; the figure-eight monogram must survive and may seed decoration; portfolio-led structure required; ignore all Facebook-derived blues/UI as non-brand noise.

## 2 · Aesthetic family

- **Family**: Mid-century print (Paul Rand / Push Pin × the firm's own monogram)
- **One-line signature**: Asymmetric grid on textured manila cream — an axonometric single-weight olive line drawing fills the right two-thirds, a Clash Display headline steps down the left column, and flat burnt-sienna and ochre geometric shapes punctuate the corners like a 1960s Olivetti brochure cover.

This family treats the firm the way a mid-century studio (Olivetti's brochures, Paul Rand's corporate work, Push Pin's warm geometry) would treat an architecture practice: confident flat color, single-weight line illustration in place of stock photography, and a grid you can feel. Applied to Anyo at Disenyo, the considered/grounded voice becomes short brochure captions set in a humanist serif (Newsreader) with monospace spec labels (Space Mono) that read like a draftsman's title block — design-literate, not loud. The restraint is *compositional* (lots of cream, deliberate asymmetry) rather than *minimalist*, so the page still has personality a generic AI site never reaches for. Crucially, the axonometric drawing language is the same single-weight geometry as the existing monogram, so the illustration system and the logo are visibly one family. Think Olivetti-brochure warmth dialed for a professional regional buyer — bold flat blocks, but never carnival.

## 3 · Brand

### Verdict
keep-and-polish — ANALYSIS §Brand assets observed calls the og-image "the brand mark — strong, usable ground truth," so we preserve the figure-eight monogram and olive identity exactly and grow the system around it.

### Logo asset
- **Source file**: `source/images/og-image.jpg` (it contains the full logo lockup — monogram + wordmark — on a `#F3F4F6` field). `source/images/favicon.ico` is Facebook's own chrome favicon, NOT the brand — discard it.
- **How the build should use it**: Copy `source/images/og-image.jpg` to `assets/img/og-image.jpg` and wire it as the social/OG meta image only. For the in-page header, **trace the figure-eight "ad" monogram into an inline SVG** filled `#6E6F3B` (olive) at ~44px height, so it scales crisply and tints to the palette; place it top-left beside an SVG/text wordmark reading **`ANYO at DISENYO`** in Clash Display 600 graphite (`#5B5B5B`) with a smaller `ARCHITECTURAL SERVICES` line in Space Mono tracked caps beneath. Discard the bitmap from the header itself (keep it only for meta/favicon generation). Generate the favicon from the same traced monogram.
- **What the logo actually looks like**: An interlocking "ad" monogram — two rounded, ribbon-like loops fused into a horizontal figure-eight/infinity shape in flat olive/moss green with white negative-space counters, above a two-line spaced-gray-caps wordmark "ANYO at DISENYO / ARCHITECTURAL SERVICES."

### Palette
- `#ECE4D2` — Manila cream — surface (dominant background, carries paper grain)
- `#2E2A24` — Bistre brown-black — ink (body text)
- `#6E6F3B` — Olive moss — accent 1 / primary brand ink + axono line color
- `#B5482F` — Burnt sienna — accent 2 (warm geometric pop)
- `#D9A441` — Ochre mustard — decorative highlight (corner shapes, underlines)
- `#4A5A52` — Slate pine — supporting cool ink
- `#5B5B5B` — Graphite gray — secondary text (brand wordmark gray)
- `#F3F4F6` — Cool paper — form-field / panel surface (brand field)

### Typography
- **Display**: Clash Display at weight 600 (Fontshare)
- **Body**: Newsreader at weight 400 (Google)
- **Accent / eyebrow**: Space Mono at weight 400, tracked uppercase (Google)
Clash Display gives the confident geometric brochure headline, Newsreader keeps body warm and design-literate without going corporate-sans, and Space Mono spec labels mimic an architect's title-block annotations.

### Voice
Considered, grounded, plainspoken-with-pride — short declarative brochure captions that lead with the work and the process ("Drawn by hand before it's built."), warm but never folksy, refined but never pretentious.

### Sample copy
- **Hero headline**: Form and design, built for how Batangas lives.
- **Hero subhead**: A Batangas City architectural studio drawing houses and small commercial spaces around your site, your budget, and your family — from first sketch to permit-ready plans.
- **Primary CTA**: Book a consultation

## 4 · Plan

### Site map
- **Home** (`/`) — establish credibility + design sensibility and route to consultation — click "Book a consultation."
- **Work** (`/work`) — prove design quality with a real portfolio structure — browse projects, then inquire.
- **Services** (`/services`) — explain what the firm does and how the process runs — understand scope, then inquire.
- **About** (`/about`) — show the architect/studio is a real credentialed local professional — build trust.
- **Contact** (`/contact`) — capture the inquiry — submit the consultation form / call.

### Navigation
- **Header nav**: Work, Services, About, Contact (logo top-left links Home). Max 5.
- **Footer**: Studio name + traced monogram, Batangas City address `[verify]`, phone `[verify]`, email `[verify]`, Facebook link (facebook.com/anyoatdisenyo), copyright line, secondary links to Services + Contact.

### Page content briefs

**Home (`/`)** — Goal: convince in one scroll, then convert. Section order: hero (asymmetric headline + axono house + corner shapes + CTA) → monogram ribbon divider → positioning statement (one confident paragraph on form-and-design philosophy) → services teaser (three axono service icons in a row) → selected work teaser (two–three project cards with Space Mono codes) → credibility band (Batangas-rooted, owner-operated, "real architect" line) → CTA band ("Book a consultation"). One primary CTA repeated in hero + closing band. Imagery: axono hero illustration + three service icons + two–three duotone project placeholders.

**Work (`/work`)** — Goal: portfolio as proof. Section order: compact asymmetric page header ("WORK — Selected Projects") → project grid (cards: duotone photo, title, Space Mono "PROJ. 0NN · YEAR · TYPE", margin caption with location) → monogram ribbon divider → CTA band. Cards are placeholders until real project photos exist (label clearly in an HTML comment). Imagery: 4–6 duotone project photographs.

**Services (`/services`)** — Goal: scope clarity + process confidence. Section order: page header → alternating service rows (each row asymmetric: axono illustration one side, plainspoken description + bullet scope the other, sienna/ochre corner shape) for the core services `[verify exact list]` (e.g. Schematic Design, Construction Drawings, Permit Documentation, Design Supervision) → numbered process strip ("01 → 04" in Space Mono) → CTA band. Imagery: one axono illustration per service row.

**About (`/about`)** — Goal: trust in the person/studio. Section order: page header → studio story (Newsreader body, grounded, local) → values/credentials list `[verify credentials]` → monogram explainer (show the figure-eight, unpack "Anyo at Disenyo = form and design") → CTA band. Imagery: one duotone studio/desk portrait placeholder + the traced monogram SVG.

**Contact (`/contact`)** — Goal: capture the inquiry. Section order: page header → split panel (left: address/phone/email/hours `[verify]` + Facebook link + simplified location accent; right: consultation form on a `#F3F4F6` cool-paper card) → footer. Form fields: name, email, phone, project type (select), message. Imagery: simplified axonometric location/pin accent SVG.

### Collections
- `pages` (default) — Home, Services, About static content blocks.
- `posts` (default) — kept for future field notes / process posts; not surfaced in nav at launch.
- `contact` (default) — contact-page fields + inquiry handling.
- `projects` (**new — justified**): an architecture firm is portfolio-led and each project needs typed, repeatable fields the Work grid renders — `title` (text), `slug` (slug), `location` (text), `year` (number), `project_type` (select: Residential / Commercial / Renovation), `summary` (textarea), `body` (markdown), `cover_image` (url), `published` (boolean). Without this, the portfolio is unmaintainable hand-HTML.
- `services` (**new — justified**): the Services page renders repeating rows (`name` text, `slug` slug, `blurb` textarea, `scope` markdown, `icon` text, `order` number); typing them keeps the alternating-row layout and the home teaser in sync from one source.

### Forms
- **Formspree placeholder**: `action="https://formspree.io/f/REPLACE_ME"` on the Contact form, with an adjacent HTML comment: `<!-- Replace REPLACE_ME with the firm's Formspree form ID; email/phone not recoverable from source — [verify with client] -->`. (Mailto is not viable: no email address is recoverable from the scrape.)

## 5 · Design

### Direction
Treat Anyo at Disenyo like a mid-century print studio would — Olivetti-brochure warmth, Paul Rand confidence, Push Pin geometry — built directly on the firm's own single-weight monogram. Flat olive line illustration replaces the absent photography, manila cream and paper grain carry the whole surface, and burnt-sienna/ochre shapes act as composition weights rather than decoration. The register stays professional (this is a buyer judging competence), so it reads as crafted and design-literate, never carnival.

### Layout signature
Every hero and major section header runs an **asymmetric two-column grid where a single-weight olive axonometric line illustration bleeds into the right two-thirds of the viewport while a Clash Display headline steps down the narrow left column, anchored by one flat burnt-sienna disc pinned to the top-right corner and one ochre triangle pinned to the bottom-left.**

### Type scale
Modular ratio ≈ 1.5 (perfect fifth), fluid via `clamp()`:
- Display (hero h1): `clamp(3.25rem, 8vw, 6.5rem)` / line-height 0.92 / Clash Display 600–700
- H1: `clamp(2.5rem, 5vw, 4rem)` / line-height 1.0 / Clash Display 600
- H2: `clamp(1.9rem, 3.2vw, 2.6rem)` / line-height 1.08 / Clash Display 600
- H3: `1.375rem` / Clash Display 600
- Body: `1.0625rem` / line-height 1.55 / Newsreader 400
- Small/caption: `0.8125rem` / `letter-spacing: 0.1em` / UPPERCASE / Space Mono 400 (eyebrows + spec labels)

### Spacing & rhythm
- Container max-width: **1180px** (generous brochure measure; hero illustration may bleed past it to the viewport edge).
- Section vertical padding: small `clamp(3.5rem, 6vw, 5rem)`; large `clamp(6rem, 11vw, 9rem)`.
- Grid gutters: `2rem` (32px) desktop, `1.25rem` mobile.
- Baseline grid: align headings and captions to a soft 8px vertical rhythm; not strict pixel-snapping, but section paddings and label leading are 8px multiples.

### Decorative system
- Axonometric single-weight line illustrations — hero (house) + one per Services row + service teaser icons on Home.
- Flat geometric shapes (sienna disc, ochre triangle, olive arc) — pinned to section corners as compositional weights, per the layout signature.
- Paper-grain texture — global background overlay on the manila-cream surface (subtle, low-opacity).
- Space Mono spec labels — project codes/years/types on Work cards ("PROJ. 014 · 2024 · RESIDENTIAL") and the numbered process strip on Services.
- Monogram ribbon divider — the figure-eight loop redrawn as a continuous single-weight olive rule, placed between hero and the next section on Home and Work.

### Components
- **Header / nav**: Manila-cream bar, traced olive monogram + Clash wordmark top-left, four nav links right in Space Mono tracked caps with an ochre underline on hover; thin olive hairline beneath. Mobile: hamburger toggling a full-cream sheet.
- **Hero**: The layout-signature grid — left column Clash headline stepping down + Space Mono eyebrow + subhead + CTA; right two-thirds an olive axono house illustration bleeding to the edge; sienna disc top-right, ochre triangle bottom-left.
- **Content section**: Asymmetric — a Space Mono eyebrow + Clash H2 in the left column, Newsreader body in a measured right column ≤62ch, with at least one corner shape per section.
- **Card**: Square-ish project card on cool-paper `#F3F4F6`, duotone cover image up top, Clash title, Space Mono spec line, location margin caption; a 1px olive hairline frame and a hard `4px` ochre offset shadow (no soft blur, no `border-radius: 8px`).
- **Footer**: Olive-moss block, cream text, traced monogram, address/phone/email `[verify]`, Facebook link, Space Mono copyright; one ochre triangle bleeding off a corner.
- **Buttons**: Rectangular solid olive fill, cream label in Space Mono tracked caps, hard ochre offset shadow that collapses on `:active`; secondary button is olive outline on cream. No pill shapes, no rounded corners beyond 2px.
- **Forms**: Cool-paper `#F3F4F6` card, labels in Space Mono tracked caps, inputs with 1px olive underline-style borders, focus state thickens the underline to sienna; submit uses the primary button.

### Per-page layout

**Home (`/`)**
1. Header/nav.
2. Hero — layout signature in full: Clash headline "Form and design, built for how Batangas lives." steps down the left column, olive axono house bleeds right two-thirds, sienna disc top-right, ochre triangle bottom-left, primary CTA below subhead.
3. Monogram ribbon divider (figure-eight continuous rule).
4. Positioning statement — left eyebrow + Clash H2, Newsreader paragraph right, olive arc in the corner.
5. Services teaser — row of three axono icons with Space Mono labels.
6. Selected work teaser — two–three cards with hard ochre offset shadows.
7. Credibility band — slate-pine tint strip, "Owner-operated. Batangas-rooted." line.
8. CTA band — olive block, cream Clash headline, "Book a consultation" button.
9. Footer.
*Signature moment*: the hero house illustration is the page's bleed; the ribbon divider directly under it is the second.

**Work (`/work`)**
1. Header.
2. Compact asymmetric page header "WORK — Selected Projects" with a small axono fragment right and sienna disc corner.
3. Project grid (2-col desktop / 1-col mobile) of duotone cards with Space Mono spec lines and location margin captions.
4. Monogram ribbon divider.
5. CTA band → Footer.
*Signature moment*: card grid alternates a subtle `rotated(-1deg)` / `rotated(+1deg)` on hover only; the page header carries the asymmetric axono.

**Services (`/services`)**
1. Header.
2. Page header (asymmetric, axono right).
3. Alternating service rows — odd rows axono-left/text-right, even rows reversed; each with a sienna or ochre corner shape.
4. Numbered process strip "01 → 04" in Space Mono on a manila band.
5. CTA band → Footer.
*Signature moment*: the alternation makes each row re-enact the asymmetric grid, flipped.

**About (`/about`)**
1. Header.
2. Page header — Clash "About the studio" left, duotone studio/desk portrait placeholder right (the photo that fills the signature's right two-thirds here).
3. Studio story — Newsreader body, measured column, olive arc corner.
4. Values/credentials list `[verify]` — Space Mono labels.
5. Monogram explainer — the traced figure-eight shown large in olive with the "form and design" gloss.
6. CTA band → Footer.
*Signature moment*: the monogram explainer renders the actual brand mark at scale as the visual centerpiece.

**Contact (`/contact`)**
1. Header.
2. Page header (asymmetric, simplified location/pin axono right, ochre triangle corner).
3. Split panel — left: address/phone/email/hours `[verify]` + Facebook link; right: Formspree consultation form on a `#F3F4F6` cool-paper card with hard ochre offset shadow.
4. Footer.
*Signature moment*: the form card carries the hard ochre offset shadow; the location accent fills the header's right side.

### Imagery plan

| Page | Slot | Treatment | Source | Search query (if photo) | Aspect |
|------|------|-----------|--------|--------------------------|--------|
| Home | Hero illustration | `untouched` (line art) | SVG illustration — axonometric single-weight olive house with low roof, on cream | — | 4:3 |
| Home | Service teaser icons (×3) | `untouched` (line art) | SVG illustration — axono icons (sketch/plan, house frame, supervision clipboard) in olive | — | 1:1 |
| Home | Work teaser cards (×2–3) | `duotone(#6E6F3B, #ECE4D2)` | Photograph (Wikimedia) | modern house Philippines exterior | 4:3 |
| Home | CTA band corner shape | `untouched` | Color block — ochre triangle / sienna disc SVG | — | — |
| Work | Project cards (×4–6) | `duotone(#6E6F3B, #ECE4D2)` | Photograph (Wikimedia) | Batangas Philippines building architecture; Filipino contemporary house | 4:3 |
| Work | Header fragment | `untouched` (line art) | SVG illustration — axono plan fragment in olive | — | 3:2 |
| Services | Service row illustrations (×4) | `untouched` (line art) | SVG illustration — axono per service (schematic, construction drawing, permit stamp, site supervision) | — | 1:1 |
| About | Studio portrait | `duotone(#4A5A52, #ECE4D2)` | Photograph (Wikimedia) | architect drafting desk studio | 3:2 |
| About | Monogram explainer | `untouched` | Source asset — `source/images/og-image.jpg` figure-eight traced to inline SVG, olive | — | 1:1 |
| Contact | Location accent | `untouched` (line art) | SVG illustration — simplified axono map pin / Batangas marker in olive | — | 1:1 |
| Global | Background | `untouched` | SVG/PNG paper-grain texture overlay on `#ECE4D2` | — | tile |

### Motion
Motion is deliberate and print-like, CSS only. Corner shapes (sienna disc, ochre triangle) drift ~12–20px on scroll via a slow parallax using `transform: translateY()` keyed to scroll position through CSS (or a single tiny passive scroll handler limited to setting a CSS custom property). Axonometric illustrations draw themselves in once with a `stroke-dashoffset` transition on entry; buttons and cards collapse their hard offset shadow on `:active`/`:hover` with a 120ms `ease-out` transform. Everything respects `prefers-reduced-motion: reduce` (no parallax, no draw-in). The only JavaScript is a vanilla nav-toggle for the mobile menu.

### What NOT to do
- Do NOT echo any Facebook chrome blue (`#0866ff`, `#0064e0`, etc.) — those are scrape noise, not the brand.
- Do NOT use rounded "friendly" UI (`border-radius: 8px` cards, pill buttons, soft drop shadows) — this family uses hard offset shadows and 1–2px corners only.
- Do NOT center a single hero column on a white field — every hero is the asymmetric two-column grid on manila cream.
- Do NOT replace the axonometric line system with generic stock photography for the hero — illustration is the system, photos are duotone supporting players.
- Do NOT lapse into the default-Claude trap: centered hero on white over a generic stock photo with an Inter heading and one button; palette of 3 neutrals + 1 muted accent; Inter + Lora; a tidy 3-card homepage with `border-radius: 8px` as the only decoration; a 5rem heading on white at modular scale 1.25.

## 6 · Fingerprint

1. The Home hero is an asymmetric two-column grid on `#ECE4D2` manila cream: a Clash Display 600 headline stepping down the left ~33% column and a single-weight `#6E6F3B` olive axonometric house illustration bleeding into the right ~66% to the viewport edge — never a centered single column.
2. A flat `#B5482F` burnt-sienna disc is pinned to the top-right corner and a `#D9A441` ochre triangle to the bottom-left of every hero/page-header section as compositional weights.
3. Every H2 carries a Space Mono 400 UPPERCASE eyebrow above it at `0.8125rem`, `letter-spacing: 0.1em`, color `#6E6F3B` olive.
4. Project cards on `/work` and the Home teaser sit on `#F3F4F6` cool-paper with a 1px `#6E6F3B` olive hairline frame and a hard `4px 4px 0` `#D9A441` ochre offset shadow (no blur, no border-radius beyond 2px).
5. Each Work card shows a Space Mono spec line in the format `PROJ. 0NN · YEAR · TYPE` (e.g. `PROJ. 014 · 2024 · RESIDENTIAL`) and a location margin caption.
6. A monogram ribbon divider — the figure-eight "ad" loop redrawn as one continuous single-weight `#6E6F3B` olive rule — sits between the hero and the next section on Home and Work.
7. The header logo is the figure-eight monogram traced to inline SVG in `#6E6F3B` at ~44px, beside a Clash Display 600 wordmark `ANYO at DISENYO` in `#5B5B5B` graphite — not the raw `og-image.jpg` bitmap.
8. All portfolio photographs render `duotone(#6E6F3B, #ECE4D2)`; no untouched/full-color stock photo appears anywhere on the site.
9. Body text is Newsreader 400 at `1.0625rem`, line-height 1.55, on manila cream `#ECE4D2` — never pure `#ffffff`, never Inter.
10. The Services page numbered process strip runs `01 → 04` set in Space Mono on a manila band, and service rows alternate axono-left/text-right then reversed down the page.
