# COLOUR REVIEW

## What I saw

Opened all four screenshots (home desktop + mobile, about desktop, contact desktop). The surface is a genuine warm manila cream, not white — eyedropping the body field and cross-checking the CSS confirms `--cream #ECE4D2` (BRIEF § 3 surface), so the single most common drift (body text on `#ffffff`) did NOT happen here. The palette is alive: the hero word "Batangas" is burnt sienna, a sienna disc bleeds off the top-right of every hero/page-header, an ochre triangle sits bottom-left, the axono house and all icons are olive line art, drop caps are sienna, the credibility band ("Why owners choose us") is slate-pine with cream text, and the CTA band + footer are solid dark-olive blocks. On the about page the hero "photo" panel is a slate `#4A5A52` block with cream line art — i.e. the `duotone(#4A5A52,#ECE4D2)` base the brief named. Both accents (sienna AND ochre) are present and doing real work everywhere I looked. This is a faithful, warm, mid-century palette — not muddy neutrals + one soft accent.

Where it bites: the rendered olive *mass* is darker than the brand. The footer, CTA band, nav button and primary buttons are not the named olive-moss `#6E6F3B` — the CSS uses an invented `--olive-deep #3F4022` (a near-black brown-green) for every solid olive surface; `#6E6F3B` survives only as strokes (logo, hairlines, line art, arc). And several small accent labels fall under WCAG AA: the ochre eyebrow on the slate band, and the sienna Space Mono process numbers / spec labels on cream.

## Findings

### Ship blockers (must fix before publish)

- **Accent micro-text fails WCAG AA on light/coloured grounds** — `docs/index.html:256` `.process__num` sienna `#B5482F` on `--cream-deep #E2D8C0` = **3.77:1**; `docs/index.html:239` `.band-slate .eyebrow` ochre `#D9A441` on slate `#4A5A52` = **3.25:1** (accent-on-accent, seen as "WHY OWNERS CHOOSE US" on the home slate band); `.values .spec` (about) and `.srow li::before` arrows sienna on cream = **4.25:1**. All are ≥0.8125rem informational labels needing 4.5:1, and the process numbers carry actual sequence content. → Add a `--sienna-ink #9B3A24`-class darker sienna for small text and switch the slate-band eyebrow to `--cream`/`--ochre` only at large sizes, so every sub-1rem accent label clears 4.5:1.

### Important (should fix this revision pass)

- **Brand olive-moss `#6E6F3B` never appears as a fill** — `docs/index.html:26` `--olive-deep #3F4022` replaces it on the footer (BRIEF § 5 calls for an "Olive-moss block"), CTA band, nav CTA and primary buttons (screenshots: footer + "Work with the architect" band read as dark brown-green, not moss). The substitution is contrast-driven (cream on `#6E6F3B` is only 4.19:1) and stays in-family, but the named hero brand colour is reduced to hairlines. → Keep `#3F4022` where cream text sits on it, but render `#6E6F3B` as one visible large flat fill (e.g. a divider band or the credibility strip) so the actual brand moss reads at scale, not just in 2–3px strokes.
- **Ghost / outline button text under-contrasts on hover** — `docs/index.html:168` `.btn--ghost:hover` paints cream `#ECE4D2` on olive `#6E6F3B` = **4.19:1** (e.g. "SEE SELECTED WORK"); below 4.5:1 for the tracked Space Mono caps. → Use `--olive-deep #3F4022` as the ghost hover fill (cream → 8.5:1) to match the primary button's ground.

### Nice to have (skip if budget tight)

- **Footer logo is the off-palette raw bitmap** — `docs/index.html:619` ships `og-image.jpg` on a cream tile with ochre border inside the dark-olive footer; its `#F3F4F6` photo field reads as a cool grey rectangle against the warm olive block, the one cool-white note in an otherwise warm footer. → Swap to the traced olive monogram SVG already used in the header so the footer mark tints to palette.
- **`--cream-deep #E2D8C0` bands are nearly invisible against `#ECE4D2`** — the "What we do" / process bands shift the surface only ~13% in luminance; the colour does almost no zoning work. → Deepen the band a step (e.g. `#DCCFB2`) or carry a hairline so the cream-on-cream section change is legible as a colour shift.

## Summary for the synthesiser

The palette is faithful and warm — correct cream surface, both accents working — so the only true colour blocker is WCAG: sienna and ochre micro-labels (process numbers 3.77:1, slate-band eyebrow 3.25:1) fall under AA and must be darkened before publish.
