# USER EXPERIENCE REVIEW

## What I saw

Four screenshots opened: home (desktop + mobile), about, contact. No
Work or Services capture exists, so those two pages are evaluated from
markup only. On **home-desktop**, the hero passes the 5-second test
cleanly: a Space Mono eyebrow "ARCHITECTURAL SERVICES · BATANGAS CITY",
a Clash headline stepping down the left — "Form and design, built for
how **Batangas** lives." (Batangas in burnt sienna) — a plain-spoken
subhead naming "A Batangas City architectural studio drawing houses and
small commercial spaces," and two stacked CTAs ("BOOK A CONSULTATION"
olive fill + "SEE SELECTED WORK" outline) beside an olive axono house.
A first-timer can answer what/who/next-action in one sentence. Below
the fold the markup runs a coherent funnel: ribbon → "Drawn by hand
before it's built." positioning → "Three ways we take a project from
idea to permit." (Schematic / Drawings / Supervision) → "A practice
judged by what gets built." work cards → "Why owners choose us"
credibility band → "Let's draw your project." closing CTA → footer.
Copy is genuinely in the brief's voice, not filler.

The trouble is all at the **conversion point**, which the screenshots
expose. On **contact-desktop**, the left "The studio" column literally
prints the string **"Phone & email — by request [verify]"** (contact.html:427)
— an internal TODO token rendered to the visitor. There is no phone
number and no email anywhere on the site (every instance is "by
request" or an HTML comment). And the consultation form — the *only*
conversion mechanism — posts to `https://formspree.io/f/REPLACE_ME`
(contact.html:436), a dead endpoint. The persistent header CTA "Book a
consultation" (index.html:388) renders top-right as a near-illegible
dark block. About and contact both carry the home's value prop forward
well ("A small studio, drawing for Batangas"; "Tell us about your
site."), so sub-page continuity is not the problem — the funnel is.

## Findings

### Ship blockers (must fix before publish)

- **Consultation form** — contact.html:436 `action="https://formspree.io/f/REPLACE_ME"` — the page's single conversion path posts to a placeholder endpoint; a visitor who fills it gets a Formspree error, and since no phone/email is published anywhere (all "by request"), there is **zero working way to book a consultation** — a direct failure of BRIEF §1's primary objective. → Wire the firm's real Formspree ID (or a working mailto/Messenger fallback) and do not publish until a submitted form actually reaches the studio.
- **"[verify]" token in body copy** — contact.html:427, visible in screenshot-contact-desktop left column — the literal string "Phone & email — by request [verify]" ships to users; to the exact buyer judging "real architect vs. draftsman," a leaked TODO marker instantly reads as unfinished and unprofessional. → Delete the "[verify]" remnant from the rendered text (keep verification notes in HTML comments only).

### Important (should fix this revision pass)

- **Trust proof is thin for the named audience** — index.html:582-587 ("A licensed practice") + about page — the home asserts "owner-operated… a real architect" and "licensed practice" but names no architect, shows no PRC license number, no testimonial, no established-since; for a Filipino homeowner the PRC license is the single proof that matters and it is absent. → Add the architect's name + PRC registration number + one named client line as soon as the client supplies them; an unsubstantiated "licensed" claim is weaker than a verifiable one.
- **Placeholder portfolio reads as real work** — index.html:521,569-571 ("Lipa Family Home · PROJ. 009 · 2023 · RENOVATION") and the Work grid — fabricated projects with specific names, years, and locations are presented to the visitor as genuine completed work (the "placeholder" note lives only in an HTML comment); a buyer who asks to see the Lipa Family Home and finds it doesn't exist loses all trust. → Mark sample entries as illustrative, or suppress the Work teaser/grid until real projects exist.
- **Header CTA effectively invisible** — screenshot-home-desktop top-right, index.html:388 `.nav__cta` — the always-on primary conversion affordance renders as a dark block with no legible label, so the persistent CTA the funnel relies on is lost above every page. → Make the header CTA label legibly contrast its fill (detailed contrast call deferred to colour/UI, but the UX cost is a missing persistent CTA).
- **No phone / call channel for a call-first audience** — contact.html:427, footer 486 — Batangas SME buyers strongly prefer to call or Viber; offering only "by request" plus a broken form gives the highest-intent visitor no immediate channel. → Surface the brand's actually-active Facebook Messenger as a concrete secondary contact CTA (the copy itself says the studio is "most active on its Facebook page").

### Nice to have (skip if budget tight)

- **Work + Services pages uncaptured** — no screenshot-work/services exists — the two pages carrying "prove design quality" and "scope clarity" couldn't be funnel-checked. → Capture both at 1440px next pass so the portfolio-proof step of the funnel can be verified.
- **Hero dual CTAs near-equal weight** — screenshot-home-desktop, index.html:409-410 — "Book a consultation" and "See selected work" sit close in prominence; keep the primary visually dominant so the funnel isn't diluted (visual weight deferred to designer).

## Summary for the synthesiser

The top of the funnel is excellent — hero passes the 5-second test and the copy is on-voice — but the bottom collapses: the consultation form posts to `REPLACE_ME`, a literal "[verify]" token renders on the contact page, and no phone/email is published, so a fully convinced visitor has no working way to book the consultation that BRIEF §1 names as the entire point.
