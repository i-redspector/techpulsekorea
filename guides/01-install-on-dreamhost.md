# 1. Install the website on DreamHost (techpulsekorea.com)

This guide takes you from an empty DreamHost account to the finished website. It takes about 20 minutes. You don't need to write any code.

**What you need**
- Your DreamHost login (panel.dreamhost.com)
- The two zip files in this repository's [`dist/`](../dist) folder (open each file on GitHub and click **Download raw file**):
  - `naejip.zip`: the theme (design)
  - `naejip-core.zip`: the companion plugin (newspaper issues, agents, contact form, and the bundled content and images)

> The domain must be hosted on DreamHost: not *Redirected*, *Mirrored*, *Parked* or *DNS only*.

---

## Step 1: Install WordPress with DreamHost's installer

1. Log in to **panel.dreamhost.com**.
2. Go to **Websites → Manage Websites** and click **Manage** next to `techpulsekorea.com`. (If the domain isn't listed, click **Add Website** first and choose *Host my site*.)
3. Open the **Content** tab. Under *Website Tools*, click **Install WordPress**.
   - In DreamHost's newer screens this is *Add website → Install WordPress*. Under **Advanced Settings**, choose **PHP 8.2 or newer**, then click **Setup WordPress** and choose **Custom Installation** (not *Liftoff*).
4. Keep the automatic database option and click **Confirm Install**.
5. Within about 15 minutes DreamHost emails the primary email on your account. Click the link in that email and create the **administrator account**:
   - Username: use something other than `admin` (for example `schneider-admin`)
   - Password: use the strong password WordPress suggests and **save it in your password manager**
   - Email: the email address that should receive password-reset links

You can now log in at **https://techpulsekorea.com/wp-admin**.

### Turn on HTTPS (free SSL)
Panel → **Websites → Secure Certificates** (or **Manage Websites → Manage → Secure Hosting**) → **Add** → *Let's Encrypt* (free). Wait about 15 minutes, then visit `https://techpulsekorea.com`.

---

## Step 2: Upload the theme and plugin

1. In WordPress go to **Plugins → Add New Plugin → Upload Plugin**, choose `naejip-core.zip`, click **Install Now**, then **Activate**.
2. Go to **Appearance → Themes → Add New Theme → Upload Theme**, choose `naejip.zip`, click **Install Now**, then **Activate**.

> **Upload too large?** `naejip-core.zip` is about 24 MB because it contains every original image. If WordPress says the file exceeds the maximum upload size, use either fix below:
> - Panel → **Websites → Manage Websites → Manage → PHP** → *Modify php.ini*: set `upload_max_filesize = 64M` and `post_max_size = 64M`, or
> - Upload the unzipped `naejip-core` folder to `wp-content/plugins/` with SFTP (see *Guide 3 → SFTP*), then activate it on the Plugins page.

---

## Step 3: Import all the content (one click)

A blue notice now appears at the top of the dashboard. Click **Demo Import 실행**, or go to **Tools → 내집장만 Demo Import**, and press **Import content / 콘텐츠 불러오기**.

The importer creates:

| What | Count |
|---|---|
| 내집장만 newspaper issues (cover + Issuu link) | 96 |
| Columns: 세미나 / 생생 정보 / 내집관리 | 34 |
| Agents with photos, phone and email | 10 |
| Pages: 홈, 부동산 칼럼, 우리 팀, 상담 예약, 모기지 계산기, 슬라이드쇼 스타일 비교 | 6 |
| Header and footer menus | 2 |
| Original images placed in the Media Library | 283 |

It works in small batches so DreamHost's time limits are never reached. If the connection drops, click the button again: it resumes and never creates duplicates.

---

## Step 4: Check your settings

1. **Settings → General**: Site Title `The Schneider Team`. WordPress Address and Site Address should both be `https://techpulsekorea.com`.
2. **Settings → Permalinks**: should already be *Post name*. Click **Save Changes** once anyway; this refreshes the URL rules.
3. **Appearance → Customize → The Schneider Team 설정**:
   - **연락처**: phone, email and address. Also set *상담 문의 알림 받을 이메일* (the address that receives contact-form notifications).
   - **내집장만 슬라이드쇼**: pick the home-page slideshow style (compare them on the *슬라이드쇼 스타일 비교* page).
   - **브랜드 색상**: the single site color.
   Click **Publish**.

---

## Step 5: Make contact-form email reliable (recommended)

Contact-form messages are **always saved** under **상담 문의 (Inquiries)** in the dashboard. To make the email notifications arrive reliably, send them through a real mailbox:

1. Create `info@techpulsekorea.com` (see Guide 2).
2. Install the free plugin **WP Mail SMTP** (Plugins → Add New → search "WP Mail SMTP").
3. In its settings choose **Other SMTP** and enter:
   - SMTP Host `smtp.dreamhost.com`, Encryption **TLS**, Port **587**
   - Authentication **On**. Username: `info@techpulsekorea.com`. Password: that mailbox's password.
   - From Email: `info@techpulsekorea.com`
4. Use **WP Mail SMTP → Tools → Email Test** to confirm.

---

## Step 6: Keep it safe

- **Updates**: Panel → Manage Websites → Manage → *WordPress* → enable automatic updates. In WordPress, enable auto-updates for plugins.
- **Backups**: DreamHost keeps automatic backups. For extra safety, install **UpdraftPlus** and back up to Google Drive weekly.
- **Admin access**: give other staff the **Editor** role, not Administrator (Users → Add New User).

---

### Installing on a test address first (optional)
To review the site before replacing the live one, install WordPress on a subdomain such as `new.techpulsekorea.com` (Panel → Add Website → subdomain). Follow the same steps, then move it over with the free **Duplicator** plugin, or simply repeat Steps 1–4 on the main domain.

Sources: [DreamHost: Install WordPress using the DreamHost WordPress installer](https://help.dreamhost.com/hc/en-us/articles/215525277-How-to-install-WordPress-using-the-One-Click-Installer) · [DreamHost: Adding a website and hosting](https://help.dreamhost.com/hc/en-us/articles/360049378932-Adding-a-website-and-hosting) · [DreamHost: Configuring the WP Mail SMTP plugin](https://help.dreamhost.com/hc/en-us/articles/215526937-Configuring-the-WP-Mail-SMTP-plugin)
