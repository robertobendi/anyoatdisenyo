# UI / INTERACTION REVIEW

## What I saw

Four screenshots opened cleanly: `screenshot-home-desktop.png`, `screenshot-home-mobile.png`, `screenshot-about-desktop.png`, `screenshot-contact-desktop.png`. No Work or Services capture exists, so those two pages are reviewed from markup only and noted as such. **Home desktop**: manila-cream header with the traced olive figure-eight monogram + "ANYO at DISENYO / ARCHITECTURAL SERVICES" wordmark top-left; nav (WORK · SERVICES · ABOUT) plus a dark olive "Book a consultation" button with a hard ochre offset shadow top-right; below the olive hairline, the hero is a true asymmetric two-column grid — a stair-stepped Clash headline ("Form / and / design, built / for how **Batangas** [sienna] / lives.") on the left, an olive single-weight axonometric house illustration on the right, a rust disc clipped into the top-right corner and an ochre triangle bottom-left. Two hero buttons: filled olive primary + olive-outline ghost ("See selected work"). Walking down: ribbon divider, "Drawn by hand…" split with a sienna drop-cap, three axono service teasers, three project cards on cool-paper with hairline frames + ochre offset shadows, a slate credibility band, an olive CTA band with a cream button.

**Mobile (375)**: header collapses to monogram + a bordered "Menu" button (a labelled, discoverable toggle — not a floating icon); hero text stacks above the illustration; the two CTAs stack full-width; a rust disc sits clipped behind the top-right of the eyebrow/heading. **Contact desktop**: split layout, studio info left, a `#F3F4F6` form card right with a 6px ochre offset shadow — labels sit ABOVE each field in Space Mono caps (Name, Email, Phone, Project type, About your project & site), underline-style inputs, a native select, and a "Send request" primary button. Crucially, across every screenshot I checked the first and last character of every line of body copy: nothing is clipped, occluded, or colliding — the decorative shapes consistently render *behind* the text (verified in CSS: `.shape{z-index:0}` vs `.wrap{z-index:1}` / grids `z-index:2`, and every `.section`/`.hero`/`.pagehead` is `overflow:hidden`).

## Findings

### Ship blockers (must fix before publish)

None. Layout integrity holds at 1440 and 375: no clipped, occluded, or colliding content on home, about, or contact. Touch targets meet 44px (`.btn`, `.nav a`, `.menu-toggle`, form fields all carry `min-height:44px`), inputs are `font-size:16px` so there is no iOS zoom-on-focus trap, the mobile nav collapses to a real hamburger sheet rather than an overflowing bar, and form labels are real `<label>`s above each field — none of the per-lens blocker conditions are met.

### Important (should fix this revision pass)

- **Contact form required fields** — `docs/contact.html:436-461` (form card, `screenshot-contact-desktop.png` right column) — `name`, `email`, and `message` carry the `required` attribute but nothing in the rendered label tells the user which fields are mandatory; phone is optional and looks identical. On the site's primary conversion form this only surfaces as a failed-submit surprise. → Append a visible required marker to the mandatory labels (e.g. `Name *` with a legend, or `<abbr title="required">*</abbr>` in sienna) and leave optional fields unmarked.
- **Form focus indicator** — `docs/contact.html:288` (`.field input/select/textarea:focus`) — focus removes the native outline (`outline:none`) and replaces it with only a 1px underline thickening plus an olive→sienna hue shift (`1.5px`→`2.5px`). On the busy cool-paper card this is easy to lose when tabbing, and it is a weak visible-focus affordance for keyboard users. → Keep a real focus indicator: add a `box-shadow`/background tint on `:focus-visible` or restore an outline, in addition to the underline change.

### Nice to have (skip if budget tight)

- **Nav link affordance** — `docs/index.html:143-148` (header nav, `screenshot-home-desktop.png` top bar) — nav links use the same Space Mono uppercase treatment as decorative eyebrows/spec labels and carry no persistent underline (ochre underline appears on hover only), so in a static frame they read as label text disambiguated only by position. → Give nav links a faint persistent underline or weight bump so they read as interactive at rest.
- **Mobile brand sub-line** — `docs/index.html:140` (`.brand__sub`, `screenshot-home-mobile.png` header) — "ARCHITECTURAL SERVICES" at `letter-spacing:0.34em` is wide enough to crowd or wrap beside the "Menu" button at ≤375px. → Hide `.brand__sub` (or drop the wordmark to monogram-only) under the 420px breakpoint.
- **Select looks like a text input** — `docs/contact.html:282-286` (`.field select`) — the project-type picker shares the underline-only styling of the text inputs, distinguished only by the native chevron. → Add a custom dropdown caret / slight background so it reads as a chooser, not a text field.
- **Hero corner disc vs eyebrow on mobile** — `screenshot-home-mobile.png` (hero top-right) — the rust `.shape--disc` sits behind the top-right of the eyebrow/heading; text stays on top (no occlusion) but contrast there is worth a glance. → Nudge the disc further off-corner on mobile (defer the contrast call to the colour reviewer).

## Summary for the synthesiser

Layout integrity is clean and interaction hygiene is strong (44px targets, 16px inputs, labelled fields, real hamburger, decoration kept behind text) — there are no UI ship blockers; the only worth-shipping fixes are marking the contact form's required fields and giving form inputs a real visible-focus state.
