# Central Pest Control (India) — Landing Page

Lightweight PHP + Tailwind CSS landing page for a pest control business in
Jodhpur, Rajasthan. No framework, suitable for standard PHP/Apache hosting.

## Stack

- **PHP 8+** (plain, no framework) — server-rendered templates + a small form endpoint
- **Tailwind CSS v4** — compiled to a static, minified stylesheet (no CDN, no runtime JS)
- **Vanilla JavaScript** — ~8 KB, no dependencies (mobile menu, FAQ accordion, scroll reveal, form UX)

## Structure

```
/
├── index.php                 # the landing page (all sections)
├── includes/
│   ├── config.php            # ALL business info + helpers + session/CSRF
│   ├── header.php            # <head>, SEO/OG/JSON-LD, top bar, navbar, mobile menu
│   ├── footer.php            # footer, mobile sticky CTA, script tag
│   └── icons.php             # inline SVG icon set (no icon library)
├── api/
│   └── lead.php              # lead form processing endpoint (validation + CSV log + optional mail)
├── assets/
│   ├── css/tailwind.css      # compiled — committed so the site runs without a build step
│   ├── js/main.js            # vanilla JS
│   └── images/               # optimised WebP + JPEG, favicons, OG image, logo
├── src/input.css             # Tailwind source (theme tokens, components, animations)
├── data/                     # lead log (leads.csv) — gitignored, blocked by .htaccess
├── .htaccess                 # caching, gzip, security headers, folder protection
├── robots.txt  sitemap.xml  site.webmanifest
└── package.json              # Tailwind build scripts (dev only)
```

## Local development

```bash
# 1. (optional) rebuild CSS after editing markup or src/input.css
npm install
npm run build          # or: npm run watch

# 2. run
php -S localhost:8000
```

Open http://localhost:8000

The compiled `assets/css/tailwind.css` is committed, so the site works on
plain hosting **without Node**. Only re-run the build if you change class names.

## Deployment (shared PHP hosting)

1. Upload the whole folder to the web root (`public_html` / `htdocs`).
2. Ensure `data/` is writable by PHP (e.g. `chmod 775 data`).
3. Set the real domain in **`includes/config.php`** → `SITE_URL`
   (also update `robots.txt` and `sitemap.xml`).
4. If you have TLS, uncomment the HTTPS redirect block in `.htaccess`.
5. Confirm `.htaccess` is honoured (Apache `AllowOverride All`). On Nginx,
   replicate the folder blocks + cache headers in the server config.

## Static demo (client preview, no PHP host)

```bash
./build-static.sh          # → ./dist  (rebuilds CSS, renders index.php to HTML, copies assets)
```

Drag the `dist/` folder onto <https://app.netlify.com/drop> (or push it to
Cloudflare Pages / GitHub Pages / Surge) for an instant shareable URL. Nav,
FAQ, mobile menu and the Call/WhatsApp CTAs all work; the lead form falls back
to WhatsApp because a static host has no backend. `dist/` is git-ignored — it's
a generated artifact, rebuild it any time.

For a demo with a *working* form, run the PHP version through a tunnel
(`php -S 0.0.0.0:8000` + `npx cloudflared tunnel --url http://localhost:8000`)
or upload to a free PHP host (InfinityFree, 000webhost).

## The lead form

- **Client:** required-field + phone validation, inline errors, loading state,
  success/error state, duplicate-submit prevention.
- **Server (`api/lead.php`):** re-validates everything, CSRF token, honeypot,
  per-session rate limit, header-injection sanitising. Escapes all output.
- **Storage:** appends to `data/leads.csv`.
- **Notification:** emails `EMAIL` (from config) if the host has `mail()`.
- **Integration point:** replace `deliver_lead()` in `api/lead.php` with your
  CRM / email API / WhatsApp Business API call. Read any keys from environment
  variables — do **not** hardcode them.

Without a mail server the enquiry is still captured in `leads.csv` and the user
sees a success message (they are also always shown the phone number).

## Editing business info

Everything lives in **`includes/config.php`** — phone, WhatsApp, email, address,
services, FAQs, process steps, Jodhpur areas, SEO strings, and the approved
business claims (`EXPERIENCE_LABEL` "35+ Years Experience", `SINCE_LABEL`
"Since 1993", `GUARANTEE_LABEL` "Guaranteed Service"). Nothing is duplicated
across templates.

## Customer reviews

Reviews live in **`data/reviews.php`**. The section renders on the page either way:

- **No verified reviews** (default): a neutral "we're gathering feedback" panel —
  **no placeholder or fabricated testimonials are ever shown to visitors.**
- **Real reviews added**: paste them into the `reviews` array and set
  `'published' => true`. They render in a **slider** (vanilla-JS, scroll-snap,
  prev/next + dots, autoplay that pauses on interaction, keyboard + swipe,
  respects `prefers-reduced-motion`). Star ratings only appear when a real
  `rating` is set. `Review` / `AggregateRating` schema is intentionally **not**
  emitted (no verified rating data yet).
- **Preview the slider layout**: open `/?reviews=demo` (or the generated
  `dist/reviews-preview.html`). It shows clearly-labelled sample cards behind a
  "not real customer feedback" banner — never visible to normal visitors.

## The logo

Source: the official CPC INDIA mark (sun / red disc / "CPC INDIA"). The black
background was made transparent (`assets/images/logo.png`, 512×512) without
altering the artwork; favicons and a dark-surface badge were derived from it.
The original artwork is not redrawn or distorted.

## Notes / assumptions

- No claims, ratings, certifications, prices, years-in-business or opening hours
  are stated anywhere (none were provided). JSON-LD contains verified fields only.
- Section photography is licensed stock (Unsplash / Pexels), optimised to
  WebP+JPEG and bundled locally.
- Service cards use a consistent inline-SVG **"no pests" badge** (the pest
  pictogram on a light plate with a red prohibition ring + slash), rendered by
  `pest_badge()` in `includes/icons.php` — no insect photography, no external
  files. The Commercial card swaps the red slash for an amber "covered" check.
- `SITE_URL` uses a placeholder domain — update before go-live.
- Google Maps uses a keyless `?output=embed` iframe + a normal Maps search link.
