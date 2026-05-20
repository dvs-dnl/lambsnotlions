# Lambs Not Lions — WordPress Theme

**Version:** 1.0.0  
**Requires WordPress:** 6.0+  
**Requires PHP:** 8.0+  
**License:** GPL-2.0+

---

## Deployment: WordPress Admin Upload

The quickest way to get the theme live:

1. **Zip the theme folder**  
   Compress the `wp-theme/` directory into `lambsnotlions-theme.zip`.  
   On a Mac: right-click the folder → Compress.

2. **Upload via WordPress Admin**  
   Log in to `lambsnotlions.com/wp-admin`  
   → Appearance → Themes → Add New → Upload Theme  
   → Choose `lambsnotlions-theme.zip` → Install Now → Activate.

3. **Set your Front Page**  
   Settings → Reading → "A static page" → Front Page: [your home page]

4. **Assign navigation menus**  
   Appearance → Menus  
   - Create a menu with: Articles, Community, Stories, Resources, About  
   - Assign it to "Primary Navigation" and "Footer Navigation"

5. **Configure the newsletter widget**  
   Appearance → Widgets → "Footer — Newsletter"  
   Drop in your Mailchimp/ConvertKit embed block here.  
   Until you do, a plain HTML form placeholder renders.

---

## Deployment: GitHub Desktop Workflow

This is the preferred workflow for iterating on design.

### First-time setup

1. Open GitHub Desktop → File → Clone Repository  
   Repository: `dvs-dnl/lambsnotlions-theme`  
   Local path: wherever you keep local projects

2. Point your local WordPress install at the theme:  
   Symlink `wp-theme/` into `wp-content/themes/lambsnotlions/`  
   OR copy the contents there and work from that copy.

3. Activate the theme in WP Admin.

### Day-to-day

1. Edit files in `wp-theme/`
2. Refresh your local WordPress to see changes
3. GitHub Desktop → Review changes → Commit → Push to `origin`
4. On the server: pull the repo or use a deploy hook to sync `wp-theme/` into `wp-content/themes/lambsnotlions/`

### Recommended server deploy

If your host supports SSH:

```bash
cd /path/to/wp-content/themes/lambsnotlions
git pull origin main
```

Or use a GitHub Action / webhook to auto-deploy on push to `main`.

---

## File map

```
wp-theme/
├── style.css              Theme header + all CSS
├── functions.php          Theme setup, enqueues, helpers
├── index.php              Fallback template
├── front-page.php         Homepage (hero, pillars, stats, cards, CTA)
├── single.php             Article template (schema, author bio, related)
├── archive.php            Category/tag/author listing grid
├── page.php               Generic page
├── 404.php                404 page
├── header.php             <head>, sticky nav, mobile drawer
├── footer.php             Footer grid, newsletter, copyright
├── assets/
│   └── js/
│       └── main.js        Mobile menu, sticky header, smooth scroll
└── README.md              This file
```

---

## Adding a newsletter provider

### Mailchimp
1. Log into Mailchimp → Audience → Signup forms → Embedded forms
2. Copy the embed code
3. WP Admin → Appearance → Widgets → "Footer — Newsletter" → Custom HTML widget → paste

### ConvertKit
1. ConvertKit → Landing Pages & Forms → [your form] → Embed → HTML
2. Same as above — paste into the widget area

The homepage CTA section (`front-page.php`) checks for the `footer-newsletter` widget area first; if nothing is there it renders a plain HTML placeholder form.

---

## Brand quick reference

| Token       | Value     | Use                         |
|-------------|-----------|------------------------------|
| Ember       | `#C4622D` | Primary, CTAs, links         |
| Sage        | `#7A8C6E` | Section eyebrows, accents    |
| Linen       | `#F9F5EF` | Background                   |
| Charcoal    | `#1E2023` | Body text                    |
| Stone       | `#8B7355` | Muted text, timestamps       |

Fonts: **Playfair Display 700** (headings) + **Libre Baskerville 400/700** (body)  
Both loaded from Google Fonts in `functions.php`.

---

## SEO notes

- Schema.org `Article` JSON-LD is output on every `single.php` page.
- A fallback `<meta name="description">` fires if Yoast SEO or RankMath is not active.
- Install Yoast SEO or RankMath for full SEO control — the theme detects them and defers automatically.
- Heading hierarchy: every template uses a single `<h1>` per page.

---

## Accessibility

- Skip-to-content link is the first focusable element on every page.
- All interactive elements have visible focus styles.
- Mobile nav has a focus trap and closes on Escape.
- All images require alt text (enforced by WordPress media library prompts).
- ARIA labels on all navigation regions.

---

## Troubleshooting

**Fonts not loading**  
Check that your host isn't blocking Google Fonts. Alternatively, self-host using `google-webfonts-helper.herokuapp.com` and update the `@font-face` declarations in `style.css`.

**Menu not showing**  
Go to Appearance → Menus → assign your menu to "Primary Navigation".

**Homepage showing blog instead of front page**  
Settings → Reading → set a static front page.

**Newsletter form doing nothing**  
The default form has `action="#"` — it's a placeholder. Connect it to Mailchimp/ConvertKit via the widget area, or hook into `wp_ajax_` for a custom handler.
