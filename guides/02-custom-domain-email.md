# 2. Create and use an @techpulsekorea.com email address

DreamHost hosts the mailbox, so you get addresses like `info@techpulsekorea.com` or `kyung@techpulsekorea.com`.

**Before you start**
- Your DreamHost plan must include email. Some plans need the *Email* add-on; check **Billing & Account**.
- The domain's email (MX) records must point to DreamHost. This is automatic when the domain uses DreamHost's nameservers (`ns1.dreamhost.com`, `ns2.dreamhost.com`, `ns3.dreamhost.com`).

---

## A. Create the mailbox

1. Log in to **panel.dreamhost.com**.
2. Go to **Mail → Manage Email**.
3. Click **Create Email** (older panels: *Create New Email Address*).
4. Choose the domain **techpulsekorea.com**.
5. Type the part before the @ (for example `info`).
6. Mailbox type: choose **Fully Hosted Email**, then **Continue**.
7. Enter a mailbox display name (for example *The Schneider Team*), set a strong password (or click *Generate*), and click **Create Email**.

The new mailbox works within a few minutes. Repeat for each person (`k@`, `juliet@`, ...).

> **Forward-only address?** To send mail to an existing Gmail without a separate mailbox, choose **Forward Only** in step 6 and enter the destination address.

---

## B. Read mail in a browser (Webmail)

Go to **https://webmail.dreamhost.com** and sign in with the **full email address** and its password.
Shortcut: Panel → Mail → Manage Email → the *Webmail* link next to the address.

---

## C. Add it to your phone or computer

Use these settings in any mail app (iPhone Mail, Outlook, Mac Mail, Thunderbird):

| Setting | Value |
|---|---|
| Account type | **IMAP** (recommended; keeps mail in sync on all devices) |
| Incoming server | `imap.dreamhost.com`, port **993**, SSL/TLS |
| Outgoing server (SMTP) | `smtp.dreamhost.com`, port **587**, STARTTLS (or 465, SSL) |
| Username | the **full** email address, e.g. `info@techpulsekorea.com` |
| Password | the mailbox password |

App-specific notes:
- **iPhone / iPad**: Settings → Mail → Accounts → Add Account → *Other* → *Add Mail Account*. Choose **IMAP**, enter the servers above, and if asked, set *IMAP Path Prefix* to `INBOX` (capital letters).
- **Outlook**: turn **off** "Secure Password Authentication (SPA)" for both incoming and outgoing mail.
- **Gmail app**: Add account → *Other* → enter the address → *Personal (IMAP)* → use the settings above.

The panel also shows ready-made settings per address: **Mail → Manage Email → Email Setup Info**.

---

## D. Send and receive from Gmail (optional)

If you prefer the Gmail inbox:
1. Gmail → Settings → **Accounts and Import** → *Check mail from other accounts* → add `info@techpulsekorea.com` (POP server `pop.dreamhost.com`, port 995, SSL).
2. *Send mail as* → add the same address, using SMTP `smtp.dreamhost.com`, port 587, TLS.

---

## E. Connect it to the website

Put the new address in **Appearance → Customize → The Schneider Team 설정 → 연락처**:
- **대표 이메일**: the address shown on the website
- **상담 문의 알림 받을 이메일**: the address that receives contact-form notifications

Then follow *Guide 1 → Step 5* (WP Mail SMTP) so the website sends through this mailbox.

Sources: [DreamHost: Add or delete an email address](https://help.dreamhost.com/hc/en-us/articles/217139407-Add-an-email-address) · [DreamHost: Email client configuration overview](https://help.dreamhost.com/hc/en-us/articles/214918038-Email-client-configuration-overview) · [DreamHost: Set up email on an iPhone](https://help.dreamhost.com/hc/en-us/articles/216385537-Set-up-email-on-an-iPhone)
