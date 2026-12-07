# WHITEBRICKS Website: Phase 1 (Foundation and Homepage)

Professional construction services, Tanga, Tanzania.
Stack: HTML5, CSS3, vanilla JavaScript, PHP 8.1+. No database yet (Phase 1).

## 1. Run it locally

You need PHP 8.1 or newer. Check with `php -v`.

```bash
cd whitebricks
php -S localhost:8000 -t public
```

Open <http://localhost:8000>. Stop the server with `Ctrl+C`.

Windows: install PHP (or XAMPP) and run the same command from PowerShell or Command Prompt.
XAMPP alternative: copy the whole `whitebricks` folder into `htdocs` and open
`http://localhost/whitebricks/public/`. The site detects its sub-folder automatically.

Fonts (Manrope and Inter) load from Google Fonts, so they need an internet connection.
Offline, the site falls back to system fonts and stays fully usable.

## 2. Test it

**Automated checks (portfolio rules, translations, services, rendering):**

```bash
php tests/run.php
```

Expected last line: `44 passed, 0 failed`.

**Manual checklist (about 5 minutes):**

| # | What to do | Expected result |
|---|------------|-----------------|
| 1 | Open the homepage | Kiswahili by default; `SW` highlighted gold |
| 2 | Click `EN`, then reload | English; the choice is remembered |
| 3 | Narrow the browser to about 375px | Menu becomes a button; no sideways scrolling |
| 4 | Tap the menu button | Drawer opens with "Omba Makadirio" at the bottom; `Esc` or a link closes it |
| 5 | Check the bottom-right corner on mobile/tablet | Floating WhatsApp button; hidden on desktop (1024px and wider) |
| 6 | Click any service card | Opens `quotation.php?service=...` and shows the chosen service |
| 7 | Open `quotation.php?service=nonsense` | Page loads; unknown service is ignored |
| 8 | Scroll the homepage | Projects section shows the experience panel, no project photos |
| 9 | Press `Tab` repeatedly | Visible focus outline everywhere; "skip to content" link appears first |
| 10 | Disable JavaScript | Content and navigation still work |

**Test the portfolio rules yourself:** edit `app/data/projects.php` and add a record
(the format is documented at the top of that file). With 1-2 genuine records the
projects appear; with 3 or more the featured section appears. Remove the records
again afterwards: the real list must stay empty until real photos exist.

## 3. Folder structure

```
whitebricks/
├── config/site.php            Brand constants and contact details (empty until confirmed)
├── app/
│   ├── bootstrap.php          Loaded first by every page
│   ├── helpers.php            url(), asset(), icon(), e(), render(), WhatsApp link
│   ├── i18n.php               t(), tr(), language cookie and switching
│   ├── data.php               Data access seam (arrays now, MySQL later)
│   ├── portfolio.php          Approved genuine-project display rules
│   ├── data/                  services.php, projects.php (empty)
│   ├── lang/                  sw.php, en.php (interface text)
│   └── views/
│       ├── layout/            header.php, footer.php
│       ├── pages/             home, quotation (placeholder), resources (placeholder)
│       ├── sections/          hero, intro, services, projects, why, process, cta
│       └── partials/          service-card, project-card, whatsapp-float
├── public/                    ← web root: point the server here
│   ├── index.php, quotation.php, resources.php
│   └── assets/                css/main.css, js/main.js, img/ (icons, hero, favicon)
└── tests/run.php
```

Only `public/` is meant to be web-accessible. On shared hosting, upload the whole
folder and set the document root to `public/`. If the host does not allow that,
tell me and I will adapt the layout.

## 4. Reusable components

- **Layout:** `header.php` / `footer.php`, used by every page through `render()`.
- **Sections:** one file per homepage section; each can be reused on other pages.
- **Partials:** `service-card`, `project-card`, `whatsapp-float`.
- **CSS:** design tokens (the four approved colours) at the top of `main.css`;
  shared `.btn`, `.kicker`, `.section`, `.container`, `.icon` classes.
- **Icons:** one SVG sprite, `icon('name')`.

## 5. Responsive approach

Mobile-first: base styles are for phones; `min-width` media queries add layout at
640px, 900px, 1000-1100px and 1200px (inline desktop navigation). Tap targets are
at least 42-48px high. Images carry width/height to avoid layout shift.

## 6. Approved decisions: where each is implemented

| Decision | Where |
|----------|-------|
| Kiswahili default, SW \| EN switch | `app/i18n.php`, header |
| "Omba Makadirio" in header; hero CTAs | `layout/header.php`, `sections/hero.php` |
| Floating WhatsApp button on mobile | `partials/whatsapp-float.php`, `main.css` section 15 |
| Genuine-projects-only, 0 / 1-2 / 3+ rules | `app/portfolio.php` (tested) |
| Sand Gold only on dark or as accent; gold buttons use Deep Green text | `main.css` tokens and `.btn--gold` |
| Static hero, lazy loading, `font-display: swap` | `sections/hero.php`, `layout/header.php`, project card |
| Service cards link with `?service=` | `partials/service-card.php`, `public/quotation.php` |
| Five-step process and master-builder emphasis | `sections/process.php` |

## 7. Things to know

- **No contact details were invented.** `config/site.php` has empty fields for the
  WhatsApp number, phone and email. While the number is empty, the floating
  WhatsApp button links to the quotation page, and the footer omits the empty lines.
  Fill them in when confirmed (WhatsApp format: digits only, e.g. `255712345678`).
- **Hero image** is a temporary line drawing (an illustration, not a photo, and
  not a WhiteBricks project). Replace `public/assets/img/hero-architecture.svg`
  with a real optimized photo when available.
- **Kiswahili wording** is a working draft and should be reviewed by a native
  speaker or the owner before launch.
- **Placeholders:** `quotation.php` and `resources.php` are minimal pages so links
  work. The real quotation form, database and uploads are Phase 2.
- About, Services, Projects and Contact currently point to homepage sections;
  they become full pages in later phases.
