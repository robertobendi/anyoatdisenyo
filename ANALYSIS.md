# ANALYSIS

## Business
Anyo at Disenyo is a small architectural firm based in Batangas City, Philippines, offering architectural design and related building services (the name is Filipino for "form and design"). The Facebook description states it "is an architectural firm with service expertise on…" (truncated in the scrape), and the firm's own logo subtitle reads "ARCHITECTURAL SERVICES" — placing it as a design-and-documentation practice serving residential and likely small commercial clients. With only ~281 page likes it reads as an owner-operated local studio, not a large corporate firm. It makes money by selling design services: schematic design, construction drawings/plans, and probably permit documentation and design supervision for clients building or renovating in the Batangas region. The exact full service list is not recoverable from the source and is marked `[verify]` below.

## Audience
- **Primary**: Property owners in and around Batangas City — homeowners and families planning to build a new house or renovate, plus small-business owners needing a commercial building designed. They arrive ready to discuss a project and want to gauge competence, style, and trustworthiness before booking a consultation.
- **Secondary**: Contractors and material suppliers (collaboration), prospective hires/interns (junior architects, drafters), local permitting offices, and referrers (past clients sharing the page).

## What they're trying to convey
- Competent, credentialed local professional — "a real architect, not a draftsman moonlighting."
- Form-and-design sensibility (the name and the considered monogram signal aesthetics matter here, not just code compliance).
- Approachable local firm — small, personal, regionally rooted in Batangas rather than a faceless Manila corporate practice.

## What's broken about the current presentation
- The entire web presence is a Facebook page — no owned website, no controlled hero, no domain authority; the brand lives on rented land.
- Anonymous visitors hit a cookie/login wall (the screenshot is a Facebook consent interstitial), so non-members see almost nothing of the actual work.
- No portfolio surfaced to the open web — for an architecture firm, *the work is the pitch*, and there are zero project photos in the scraped source.
- No clear call-to-action, services list, or contact path visible outside the platform; phone/email/address are not recoverable from the scrape.
- Brand colors are diluted by Facebook chrome (the scraped palette is all FB UI blue), so the actual olive/moss identity from the logo is invisible to a casual viewer.

## Primary objective
Convert a Batangas-area property owner into a booked design consultation (inquiry/call). Secondary: showcase a credible project portfolio that proves design quality; establish an owned, professional web home that outranks/supersedes the Facebook page.

## Hard facts to preserve
- Business name: **Anyo at Disenyo** (logo lockup: "ANYO at DISENYO / ARCHITECTURAL SERVICES").
- Discipline: architectural firm / architectural services.
- Location: **Batangas City, Batangas, Philippines** (og_title "Anyo at Disenyo | Batangas City"; "1 persona è stata qui" check-in).
- Social proof: ~281 Facebook likes `[verify — small/early]`.
- Source page: facebook.com/anyoatdisenyo.
- Full service list, phone, email, street address, hours, pricing: **not present in source** `[verify — must be supplied by client]`.

## Brand assets observed
- **Logo** `[from og-image]`: A square profile-image lockup on a near-white field. The mark is an **interlocking "ad" monogram** — two rounded, ribbon-like loops fused into a horizontal **figure-eight / infinity shape**, rendered in flat olive/moss green with white negative-space counters. Below it, a two-line wordmark in spaced gray capitals: **"ANYO at DISENYO"** (with a smaller lowercase "at") over **"ARCHITECTURAL SERVICES"**. Clean, geometric, vaguely mid-century-corporate; no photography, no gradient. This og-image *is* the brand mark — strong, usable ground truth.
- **Brand colors observed** (eyedropped from og-image pixels):
  - `#6E6F3B — olive / moss / army green — the monogram fill (primary brand color)`
  - `#5B5B5B — medium graphite gray — the "ANYO at DISENYO" wordmark`
  - `#7A7A7A — lighter gray — "ARCHITECTURAL SERVICES" subline`
  - `#F3F4F6 — cool off-white / pale gray — logo background field`
  - (Ignore the `palette.json` blues `#0866ff`/`#0064e0` etc. — those are Facebook UI chrome, not the brand.)
- **Imagery style**: None observable from the brand itself — the source yielded no project photos. The only brand artifact is the flat vector logo. Imagery direction is therefore open (an architecture firm conventionally leans on environmental/architectural photography).
- **Decorative motifs already in use**: The figure-eight/infinity loop of the monogram is the one recurring shape — a continuous-ribbon motif that could extend into dividers or section accents. Otherwise bare.
- **Social-media caveat**: Source is a social-media URL (`metadata.json.social_family = "facebook"`) — anonymous scraping yielded almost no usable HTML (`text.md` empty, `links.json` empty), and `screenshot.png` is a Facebook **cookie-consent wall in Italian**, NOT the brand's page. Treat the screenshot as **low-signal**: do not eyedrop or echo any of its blues/UI. Visual signal comes essentially entirely from `og-image.jpg` (the logo), supplemented by reasoned inference about what a local architecture firm should look like.

## Voice
**Considered, grounded, quietly professional.** Writes like a working architect who respects the client's budget and site: plain-spoken and confident, light on jargon, leading with the work and the process rather than adjectives. Speaks to a practical Batangas homeowner who wants assurance the project will be designed well and managed competently — warm but not folksy, refined but not pretentious.

## Constraints the next stage must respect
- **Carry the olive/moss green (`~#6E6F3B`) as the anchor brand color** — it is the firm's actual identity and the only strong asset; pairing it with graphite gray and a cool off-white is already implied.
- **The figure-eight / interlocking-loop monogram must survive** as the logo and may seed a decorative motif; don't propose a mark that fights it.
- **Architecture firm = portfolio-led** — the rebuild needs a real project-gallery structure even though no photos exist yet (placeholder/commissioned imagery), and a clear consultation CTA.
- **No locked typography or layout** beyond the above — direction is otherwise open; the existing wordmark is set in a clean spaced sans, so a geometric/humanist-sans or refined-serif pairing are both viable.
- Ignore all Facebook-derived palette and UI as non-brand noise.
