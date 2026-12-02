# The Schneider Team — 내집장만 website (WordPress rebuild for techpulsekorea.com)

A WordPress rebuild of The Schneider Team's Korean real-estate site. It keeps every function of the current site, uses the exact original images, sticks to one brand color, and adds the 내집장만 digital-newspaper slideshow and columns on the home page.

![Home page](guides/img/home.jpg)

| | |
|---|---|
| **Live preview (static, view-only)** | https://i-redspector.github.io/techpulsekorea/ |
| **Slideshow samples** | https://i-redspector.github.io/techpulsekorea/slideshow-samples/ |
| **Upload-ready zips** | [`dist/naejip.zip`](dist/naejip.zip) (theme) · [`dist/naejip-core.zip`](dist/naejip-core.zip) (plugin + content) |
| **Install on DreamHost** | [guides/01-install-on-dreamhost.md](guides/01-install-on-dreamhost.md) |
| **Custom @techpulsekorea.com email** | [guides/02-custom-domain-email.md](guides/02-custom-domain-email.md) |
| **Upload & edit the site yourself** | [guides/03-editing-and-uploading.md](guides/03-editing-and-uploading.md) |

> The preview is a static snapshot of the WordPress build, so the contact form and search don't send anything there. On WordPress everything is live.

---

## What's in this repository

```
wp-content/
  themes/naejip/          ← the theme (design): upload as naejip.zip
  plugins/naejip-core/    ← companion plugin: newspaper issues, agents, inquiries,
                             one-click content import (+ 283 original images)
guides/                   ← step-by-step guides for the client
scripts/build-zips.sh     ← builds dist/naejip.zip + dist/naejip-core.zip
```

Content lives in the plugin and design lives in the theme, so the content stays safe if the theme is ever changed.

## Functions (current site → rebuild)

| Current site | Rebuild |
|---|---|
| 내집장만 newspaper issues (96) on Issuu | ✅ All 96 issues with their exact covers. Each issue is a dashboard entry (VOL., Issuu link **or** PDF, cover). |
| Issue slideshow on the home page | ✅ **5 selectable styles**: Coverflow, Card stack, Reader + thumbnails, Filmstrip, Page-turn flipbook. Switched in Customizer, no code. |
| Issues open on issuu.com (visitor leaves the site) | ⭐ **In-site reader**: issues open in a full-screen viewer on your site (Issuu embed or PDF), with a "open in new window" fallback |
| Full issue list | ✅ Archive with **find by VOL. number**, range filters (1–16 … 77–96), and a page per issue with prev/next |
| Columns: 세미나 / 생생 정보 / 내집관리 | ✅ All 34 articles with images and dates. Home shows the 3 columns (lead card + latest list). Category pages with tabs, search and pagination. |
| Agents | ✅ 10 agents with photos, titles, phone and email. Managed in the dashboard; display order is a simple number. |
| Contact / consultation form | ✅ Every message is **saved in the dashboard** *and* emailed. Spam protection (honeypot, timing, rate limit). Buy/Sell/Mortgage buttons pre-select the inquiry type. |
| Mortgage calculator | ⭐ Live payment with tax, insurance, HOA and PMI, a breakdown chart, and a year-by-year amortization table |
| Buy / Sell sections, About, footer CTA | ✅ Editable in Customizer |
| County IDX search / map | ❌ Removed, as requested |

### Better than the competitor build
- **WordPress-managed**: the client adds a new issue in about 1 minute (paste link + cover → Publish), and the slideshow, "최신호" badge, masthead VOL. number and issue count all update automatically. The competitor's site is a static Astro build that needs a developer for every new issue.
- **Readers stay on the site**: the competitor sends readers to issuu.com; here the issue opens in an on-site reader.
- **Style is a setting, not a sample**: all 5 slideshow styles are built in, and the client picks one in *Customize*.
- **One brand color** (`#1d6cc5`, the logo blue); every tint and shade is generated from it, so changing one value re-themes the whole site.
- Jump-to-volume on the slideshow, keyboard and swipe support, autoplay that pauses on hover or when off-screen, and reduced-motion support.
- A working contact pipeline with an inquiry inbox; the competitor's form has no backend.
- Mobile quick-call/consult bar, reading progress bar, related articles, prev/next, share buttons, schema.org `RealEstateAgent` and Open Graph tags.
- Lean front end: no jQuery or page builder. Swiper (and page-flip) load only on pages that use them.

## Screens

| Slideshow samples | In-site reader | Mobile |
|---|---|---|
| ![](guides/img/samples.jpg) | ![](guides/img/reader.jpg) | ![](guides/img/mobile.jpg) |

| Add a new issue | Customizer |
|---|---|
| ![](guides/img/admin-new-issue.jpg) | ![](guides/img/admin-customizer.jpg) |

## Quick start (developer)

```bash
./scripts/build-zips.sh      # → dist/naejip.zip, dist/naejip-core.zip
```
Then follow [guides/01-install-on-dreamhost.md](guides/01-install-on-dreamhost.md): upload both zips, activate them, and run **Tools → 내집장만 Demo Import** (or `wp naejip import` over SSH).

Requirements: WordPress 6.4+ (tested on 7.1), PHP 7.4+ (8.2+ recommended).

## Credits
- [Swiper](https://swiperjs.com) 11 (MIT), [StPageFlip](https://github.com/Nodlik/StPageFlip) 2.0.7 (MIT), bundled locally
- Fonts: Pretendard (OFL), Noto Serif KR (OFL)
- All newspaper covers, photos and article content belong to The Schneider Team.
