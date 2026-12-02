# The Schneider Team — 내집장만 website (WordPress, for techpulsekorea.com)

A WordPress theme and companion plugin that rebuild The Schneider Team's Korean-American real-estate site. It keeps every function of the current site, uses the original images, follows one brand color, and puts the 내집장만 digital newspaper and the columns on the home page.

![Home page](guides/img/home.jpg)

| | |
|---|---|
| **Live preview (static, view-only)** | https://i-redspector.github.io/techpulsekorea/ |
| **Slideshow style comparison** | https://i-redspector.github.io/techpulsekorea/slideshow-samples/ |
| **Upload-ready zips** | [`dist/naejip.zip`](dist/naejip.zip) (theme) · [`dist/naejip-core.zip`](dist/naejip-core.zip) (plugin + content) |
| **Install on DreamHost** | [guides/01-install-on-dreamhost.md](guides/01-install-on-dreamhost.md) |
| **Custom @techpulsekorea.com email** | [guides/02-custom-domain-email.md](guides/02-custom-domain-email.md) |
| **Upload & edit the site yourself** | [guides/03-editing-and-uploading.md](guides/03-editing-and-uploading.md) |

> The preview is a static snapshot of the WordPress build, so the contact form and search don't send anything there. On WordPress everything is live.

## Design: "Magazine Stand"
- **Issue stand hero**: a blue panel with the 내집장만 name, the latest-issue facts and the slideshow side by side.
- **Magazine-rack slideshow (default)**: the latest cover stands large with a shelf of past issues beside it (below it on phones). Three more styles can be switched on in the Customizer: page-turn **flipbook**, **3D rotating display** and **card deck**.
- **One toolbar for every style**: previous/next, VOL. counter, pause, "넘겨보기" (read) and jump-to-VOL., plus an autoplay timer bar.
- **Columns hub**: one tab per category (세미나 / 생생 정보 / 내집관리), each with a feature card and the latest posts.
- Rounded cards, Pretendard typography and a single brand blue (`#1d6cc5`). Every tint is generated from that one value, so changing it re-themes the site.

## What's in this repository

```
wp-content/
  themes/naejip/          ← the theme (design): upload as naejip.zip
  plugins/naejip-core/    ← companion plugin: newspaper issues, agents, inquiries,
                             one-click content import (+ 283 original images)
guides/                   ← step-by-step guides for the client
scripts/build-zips.sh     ← rebuilds dist/naejip.zip + dist/naejip-core.zip
dist/                     ← upload-ready zips
```

Content lives in the plugin and design lives in the theme, so content stays safe if the theme is ever changed.

## Functions

| Function | How it works here |
|---|---|
| 내집장만 newspaper (96 issues) | Each issue is a dashboard entry: VOL. number, Issuu link **or** PDF, and cover image. All 96 are imported with their original covers. |
| Home-page slideshow | 4 styles, switched in Appearance → Customize. New issues appear automatically with a **NEW** label. |
| Reading an issue | Opens in an on-site reader (Issuu embed or PDF), with a "새 창" (new window) fallback. Every issue also has its own page. |
| Issue archive (소식지 보관함) | Jump to a VOL. number, filter by range (1–25 … 76–96), sort newest/oldest. |
| Columns: 세미나 / 생생 정보 / 내집관리 | All 34 existing articles. Category pages with tabs, search and pagination. Articles have a sticky side panel (consult + latest issue), share buttons and related posts. |
| Agents (우리 팀) | 10 agents with photos, titles, phone and email, managed in the dashboard. |
| Contact (상담 예약) | Every message is **saved in the dashboard** *and* emailed. Spam protection (honeypot, timing, rate limit). Buy/Sell/Mortgage links pre-select the inquiry type. |
| Mortgage calculator | Monthly payment with tax, insurance, HOA and PMI, a breakdown chart and a yearly schedule |
| Mobile | Phone-friendly layouts and a floating 전화 / 소식지 / 상담 예약 bar |
| County IDX / map | Not included, as requested |

## Screens

| Style comparison | In-site reader | Mobile |
|---|---|---|
| ![](guides/img/samples.jpg) | ![](guides/img/reader.jpg) | ![](guides/img/mobile.jpg) |

| Add a new issue | Customizer |
|---|---|
| ![](guides/img/admin-new-issue.jpg) | ![](guides/img/admin-customizer.jpg) |

## Quick start (developer)

```bash
./scripts/build-zips.sh
```
Then follow [guides/01-install-on-dreamhost.md](guides/01-install-on-dreamhost.md): upload both zips, activate them, and run **Tools → 내집장만 Demo Import** (or `wp naejip import` over SSH).

Requirements: WordPress 6.4+ (tested on 7.1), PHP 7.4+ (8.2+ recommended).

## Credits
- [Swiper](https://swiperjs.com) 11 (MIT) and [StPageFlip](https://github.com/Nodlik/StPageFlip) 2.0.7 (MIT), bundled locally
- Font: Pretendard (OFL)
- All newspaper covers, photos and article content belong to The Schneider Team.
