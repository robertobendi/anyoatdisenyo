# FRONTEND ENGINEER REVIEW

## What I saw

All four screenshots open and the build renders cleanly. Home desktop (1440px): manila-cream field, an inline olive figure-eight monogram + "ANYO at DISENYO / ARCHITECTURAL SERVICES" lockup top-left, three mono nav links plus an olive "Book a consultation" chip top-right, a stepped Clash headline ("Form / and / design, built / for how / **Batangas** [sienna] / lives."), an axonometric olive house line-drawing bleeding right, a sienna disc pinned top-right, ribbon divider, three service teasers, three project cards with `PROJ. 0NN · YEAR · TYPE` spec lines, slate credibility band, olive CTA band, olive footer. Mobile (375px) collapses to a single column with a bordered "Menu" toggle. About and Contact desktop render their page-headers, body, and the contact form (Name / Email / Phone / Project type select / message + "Send request"). Markup is genuinely strong on the things pixels can't show: one `<h1>` per page, clean `h2→h3` nesting with no skipped levels, real `<header>/<nav aria-label>/<main id="main">/<section>/<address>/<footer>` landmarks, a working skip link, decorative SVGs `aria-hidden` while meaningful ones carry `role="img"` + `aria-label`, every form input wired to a `<label for>`, and a honeypot field.

The defects are in the layer screenshots can't capture — the static-export and meta plumbing. The pages were rendered against a PHP dev server (`127.0.0.1:59334`), and that server's URL conventions leaked straight into the exported artifact: `robots.txt` and `sitemap.xml` still point at localhost, every internal link is an extensionless absolute path (`/work`) that does not match the shipped files (`work.html`), and the contact form posts to a literal `REPLACE_ME`. The site looks finished and is, underneath, not wired to its own host.

## Findings

### Ship blockers (must fix before publish)

- **Internal links** — all 5 pages, header/footer/CTA (`docs/index.html:385-388`, `:523`, `:609`, `:636-639`; identical across pages) — every nav link, the logo (`href="/"`), all CTAs (`href="/contact"`) and footer links use root-relative extensionless paths (`/work`, `/services`, `/about`, `/contact`), but the exported files are `work.html`, `services.html`, etc., and the artifact is a static `docs/` + `.nojekyll` (GitHub-Pages-style) bundle with no rewrite layer. Under static hosting `/work` 404s, and on a project subpath the leading `/` breaks every link including the `/uploads/og-image.jpg` image. → Rewrite internal hrefs/src to the real relative targets (`work.html`, `uploads/og-image.jpg`) or export extensionless `work/index.html` folders so links resolve without a server.
- **robots.txt + sitemap.xml** — `docs/robots.txt:6` (`Sitemap: http://127.0.0.1:59334/sitemap.xml`) and `docs/sitemap.xml:4,7` (`<loc>http://127.0.0.1:59334/</loc>`, `…/blog`) — both files ship dev-server localhost URLs; the sitemap advertises a phantom `/blog` page that doesn't exist and omits all five real pages. Search engines get a dead, wrong sitemap. → Regenerate both with the production origin and the five actual page URLs; delete the `/blog` entry.
- **Contact `<form>`** — `docs/contact.html:436` (`action="https://formspree.io/f/REPLACE_ME"`) — the site's only conversion path posts to a placeholder endpoint; submitting returns a Formspree error and the `REPLACE_ME` token leaks into shipped HTML. → Insert the firm's real Formspree form ID (or a working POST endpoint) before publish.

### Important (should fix this revision pass)

- **`<meta property="og:description">`** — absent on every page incl. home (`docs/index.html:8-10` jumps og:title→og:type→og:image) — the brief requires og:description on the home page at minimum; social/link previews ship with no description. → Add a per-page `og:description`, reusing each page's `meta name="description"`.
- **`<meta property="og:title">`** — identical on all 5 pages and misspelled: `content="Anyoatdisenyo — Architectural Services, Batangas City"` (`docs/index.html:8`, same string in about/services/work/contact `:8`) — the brand is "Anyo at Disenyo" (three words), not "Anyoatdisenyo", and a shared og:title makes every shared page look the same. → Set a distinct, correctly-spelled og:title per page.
- **`<meta property="og:image">`** — `content="/uploads/og-image.jpg"` (`docs/index.html:10`, all pages) — social scrapers (Facebook/LinkedIn/X) require an absolute URL; a root-relative path won't resolve, so the OG image silently fails. `og:url` is also missing. → Use the absolute production URL for `og:image` and add `og:url`.
- **Footer phone link** — `docs/index.html:629` and every other footer (`href="tel:+63"`) — the `tel:` href is just a bare country code, so the link dials nothing usable on every page. → Drop the `<a href="tel:">` wrapper until the real number is known, or wire the verified number.

### Nice to have (skip if budget tight)

- **Footer logo `<img>`** — `docs/index.html:619` (and all pages) — the only raster image sits below the fold but has no `loading="lazy"` (width/height are already set). → Add `loading="lazy"` to defer it.
- **Project-type `<select>` options** — `docs/contact.html:452-455` — options have no `value` attributes, so the submission relies on visible text. → Add explicit `value` attributes for stable form data.
- **`<html lang="en">`** — all pages `:2` — a Batangas/Philippines audience would be marginally better served by `lang="en-PH"`. → Tighten the locale tag.

## Summary for the synthesiser

The site renders beautifully but is wired to a dev server, not its host: internal links are extensionless absolute paths that 404 against the shipped `.html` files, `robots.txt`/`sitemap.xml` still point at `127.0.0.1`, and the contact form posts to `REPLACE_ME` — three export-layer blockers that make the published build unnavigable and non-converting despite clean, accessible markup.
