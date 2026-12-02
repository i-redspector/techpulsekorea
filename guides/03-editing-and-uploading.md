# 3. Upload content and edit the site yourself

Everything is managed from **https://techpulsekorea.com/wp-admin**. The left menu has four custom sections:

| Menu | What it is |
|---|---|
| **내집장만 소식지** | Newspaper issues. They feed the home-page slideshow and the *소식지 보관함* (archive) page. |
| **Posts** | Columns: 부동산 세미나 / 부동산 생생 정보 / 내집관리 |
| **에이전트 (Agents)** | Team members shown on the home page and the *우리 팀* page |
| **상담 문의 (Inquiries)** | Every contact-form message (a red badge shows new ones) |

---

## 1. Add a new newspaper issue (most common task)

![New issue screen](img/admin-new-issue.jpg)

1. **내집장만 소식지 → 새 호 추가**.
2. **VOL.**: already filled with the next number (for example 97). Change it if needed.
3. **Issuu 링크**: open the issue on issuu.com, copy the address from the browser bar (for example `https://issuu.com/myhomeproject/docs/97`) and paste it here.
   *Or*, instead of Issuu, click **PDF 선택 / 업로드** and upload the PDF.
4. **표지 이미지 (Cover)** (right sidebar): click **표지 이미지 설정** and upload the cover image (JPG/PNG, about 700 × 760 px).
5. Title: leave it empty and it becomes "내집장만 VOL. 97" automatically.
6. Click **Publish**.

Done. The new issue is now first in the home-page slideshow with the **NEW** label, the hero shows 97 as the latest issue, and the issue counts update automatically. Visitors can click it to read inside your website.

**Edit or remove an issue:** 내집장만 소식지 → 전체 호. Hover the row, then **Edit** or **Trash**.

---

## 2. Write a column / article

1. **Posts → Add New Post**.
2. Enter the **title**, then write in the editor. Press **Enter** for a new paragraph and click **+** to add an image, heading, list, YouTube video, etc.
3. Right sidebar → **Categories**: tick **부동산 세미나**, **부동산 생생 정보** or **내집관리**.
4. Right sidebar → **Featured image**: this image appears on the cards and at the top of the article.
5. **Publish**.

On the home page, the *소식 & 칼럼* section has one tab per category. The newest post in each category becomes the large card, and the next four are listed beside it.

*Tips*
- To schedule a post: click *Publish → Immediately* and choose a future date.
- Headings: use **Heading 3** for sub-titles (shown with the blue line).
- Seminar flyer: upload it as the *Featured image* and also add it inside the post.

---

## 3. Add or update an agent

1. **에이전트 → 에이전트 추가**.
2. Title = English name (e.g. *Juliet Lee*).
3. Fill **한글 이름**, **직함**, **전화번호** and **이메일**.
4. **프로필 사진** (sidebar): a square photo works best (min. 480 × 480).
5. **Page Attributes → Order**: lower numbers appear first (1 = first).
6. **Publish**.

The agent count on the home page updates automatically.

---

## 4. Read contact-form inquiries

**상담 문의 (Inquiries)** lists every message with name, phone, email and date. Click one to see the full message, with clickable phone and email links. A copy is also emailed to the address set in the Customizer.

---

## 5. Change text, phone, colors and slideshow style

**Appearance → Customize → The Schneider Team 설정** (changes preview live; click **Publish** to save):

| Section | You can change |
|---|---|
| 연락처 | phone, email, address, Facebook link, top-bar text, inquiry email |
| 내집장만 슬라이드쇼 | slideshow style (4 choices), autoplay speed, hero title and text |
| 홈 화면 섹션 | Buy/Sell photos, team-intro text, years in business, show/hide Agents and Contact sections, consult-banner text |
| 브랜드 색상 | the single site color (all shades are generated from it) |

To compare the four slideshow styles, open the **슬라이드쇼 스타일 비교** page, or add `?slider=flipbook` (or `coverflow`, `cards`, `rack`) to the home address, e.g. `techpulsekorea.com/?slider=flipbook`.

**Logo:** Appearance → Customize → *Site Identity* → **Logo**. Upload an image to replace the text logo (the blue "THE SCHNEIDER TEAM" box is used if no logo is set).

---

## 6. Menus

**Appearance → Menus**. Two menus exist:
- **메인 메뉴 (Main)**: the header
- **푸터 메뉴 (Footer)**: the footer

Add pages, categories or custom links from the left panel, drag to reorder, and click **Save Menu**.

---

## 7. Edit a page (우리 팀, 상담 예약, 모기지 계산기…)

**Pages → All Pages → Edit**. The page text is the introduction shown under the title. The layout is selected in the sidebar under **Template** (e.g. *상담 문의 (Contact)*). Don't change the template unless you mean to.

---

## 8. Images and files

**Media → Add New Media File** to upload images or PDFs. WordPress creates every size it needs automatically. Keep photos under about 2 MB (resize phone photos before uploading).

---

## 9. SFTP (advanced, optional)

To upload large files or the plugin folder directly:
1. Panel → **Websites → SFTP Users & Files** to see or reset the SFTP username and password.
2. In **FileZilla** or **Cyberduck**: Host `sftp://techpulsekorea.com` (or the server name shown in the panel), port 22.
3. Your site lives in `/home/USERNAME/techpulsekorea.com/`. The theme is in `wp-content/themes/naejip/` and the plugin in `wp-content/plugins/naejip-core/`.

---

## 10. Who can log in

**Users → Add New User**:
- **Administrator**: everything, including themes and plugins (keep to 1–2 people)
- **Editor**: can write and edit all posts, issues and pages (recommended for staff)
- **Author**: can only write their own posts

---

### Quick troubleshooting
| Problem | Fix |
|---|---|
| New issue not in the slideshow | Make sure it is **Published**, has a **VOL.** number and a **cover image**. |
| A page shows "Not Found" | Settings → Permalinks → **Save Changes** (refreshes URL rules). |
| Contact emails not arriving | Check **상담 문의**: messages are always saved there. Then set up WP Mail SMTP (Guide 1, Step 5). |
| The reader shows a blank page | Some issues may be private on Issuu. Make them public on issuu.com, or upload the PDF on the issue instead. |
