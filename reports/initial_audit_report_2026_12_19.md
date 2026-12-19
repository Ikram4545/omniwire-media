# OmniWire Media — Complete Initial Audit, Backup & Prioritized Issue Report

**Date:** December 19, 2026  
**Branch:** `audit/2026-12-19-complete-repair` (production `main` and live server untouched)  
**Sites Audited:**
- Main Portal: `https://omniwiremedia.com/` (cPanel docroot: `/home/omniwiremedia/public_html`)
- Tools Platform: `https://tools.omniwiremedia.com/` (cPanel docroot: `/home/omniwiremedia/public_html/tools`)

**Mandatory Safety Guarantee:** Zero existing articles, database records, PHP files, `.htaccess` rules, cron jobs, or advertising codes were modified or deleted during this audit. All production backups were captured read-only and verified via restore integrity testing.

---

## 1. Technology Stack, Dependencies & Active Integrations

| Component | Verified Implementation |
| :--- | :--- |
| **Runtime** | PHP 8.2 (`ea-php82` on Apache/LiteSpeed cPanel host behind Cloudflare proxy) |
| **Main App** | Single-file monolith `index.php` (1,244,903 bytes / 20,003 lines) + standalone `mobiles.php`, `mobile.php`, `sports-live.php`, `gold-price.php`, `petrol-price.php` |
| **Database** | SQLite3 (`news_portal.db` — prod: 7,036,928 bytes; 114 articles [104 published, 10 drafts], 52 mobile devices, 24 tables) |
| **ToolsHub** | Standalone PHP app in `public_html/tools/` (`index.php` 23.7 KB, 19 views, 10 includes, JSON-backed data in `tools/data/`, 42 sitemap URLs) |
| **Other Subdomains (Protected)** | `biz`, `ikram`, `games`, `apps`, `alidrive` (plus `wordpress`, `wp`, `testweb`, `dashboard` folders — not modified) |
| **Frontend Libraries** | Tailwind CSS, `static/js/lucide.min.js` (444 KB), `static/js/main.js`, Three.js r128 (mobile 3D viewer); `sports-live.php` loads Tailwind Play CDN + unpkg Lucide |
| **Analytics & Ads** | GA4 `G-FPZVK4K12W`, AdSense `ca-pub-1432014132233776` (main `ads.txt`), third-party `bauval.org` ad scripts (hardcoded in `index.php:19409` + DB `site_settings`) |
| **Active Cron Jobs** | 1) `cron/generate_articles.php --batch=2` (`0 */6 * * *` and `35 5 * * *`)<br>2) `cron/omni_feed_cli.php` (`15 * * * *`) — reads `omni_bank/queue_in/` (currently `article_queue`: 39 published, 8 skipped_duplicate, 0 pending) |
| **GSC Property** | `https://omniwiremedia.com/` connected via service account (`tools.omniwiremedia.com` is NOT yet registered under the service account) |

---

## 2. Verified Backup & Restore Record

**Backup Location (Local, gitignored):** `backups/audit_20261219_023204/`

| Asset | Backup File | Size | Verification |
| :--- | :--- | ---: | :--- |
| Production SQLite DB | `prod_news_portal.db` | 7,036,928 B | `PRAGMA integrity_check`: `ok` · Restore test via SQLite `.backup()` API: `ok` (114 articles, 104 published, 52 mobiles restored) |
| Local SQLite DB | `local_news_portal.db` | 6,213,632 B | SHA256 differs from prod only due to live telemetry tables (`live_traffic_stats`: 82 vs 47, `page_views_telemetry`: 870 vs 735, `session_hits`: 8,659 vs 6,575) |
| Main App Core | `prod_index.php`, `prod_mobiles.php`, `prod_mobile.php`, `prod_sports-live.php`, `prod_gold-price.php`, `prod_petrol-price.php` | Complete | Read-only cPanel download confirmed |
| Main Config & SEO | `prod_.htaccess` (12,890 B), `prod_robots.txt` (104 B), `prod_sitemap.xml` (34,353 B) | Complete | Diff confirmed: prod `.htaccess` matches local except 1 cPanel PHP handler comment line |
| ToolsHub Core | `backups/audit_20261219_023204/tools/` (`index.php`, `.htaccess`, `ads.txt`, `robots.txt`, `sitemap.xml`, `data/blog-posts.json`, `data/ad-config.json`, `views/speed.php`, `includes/seo.php`, `header.php`, `footer.php`) | Complete | Read-only cPanel download confirmed |

*Note:* `public_html/ads.txt` is served dynamically via `index.php` (no static file on disk, returns HTTP 200 with 59 bytes).

---

## 3. Prioritized Issue Report (Evidence-Backed)

### P0 — CRITICAL (Security, Public Data Exposure & AdSense Policy Blockers)

| ID | Issue | Exact Evidence | Impact | Proposed Fix (Requires Approval) |
| :--- | :--- | :--- | :--- | :--- |
| **P0-1** | **Publicly downloadable database backups, raw PHP source & archives** | Safe HTTP HEAD checks returned **HTTP 200**: `/news_portal.db.bak-20261022` (4.6 MB), `/index.php.bak-20261022` (1.24 MB), `/index.php.broken-20261022` (1.23 MB), `/site_core.zip` (315 KB), `/temp_index.zip` (249 KB), `/REPORT-new-passport-fee.md` (8 KB), `/NEW-passport-fee-*.meta.txt`. Over 18 `.db.bak-*`, 22 `index.php.bak-*`, and 17 `petrol-price*.php` backup files sit in `public_html/`. Root cause: `.htaccess:118` regex `(\.(db\|sqlite\|sqlite3\|log\|bak)($\|_)\|bak_)` misses hyphenated `.bak-`, `.broken-`, `.zip`, `.md`, and `.meta.txt`. | **Severe data breach risk:** DB backups contain `admin_users`, `dashboard_users`, leads, outreach emails, and owner payment settings in `site_settings`. Raw PHP exposes application logic. | 1) Immediately tighten `.htaccess` `<FilesMatch>` to deny `.bak.*`, `.broken.*`, `.zip`, `.tar.gz`, `.sql`, `.sqlite*`, `.md`, `.meta.txt`, and unblocked diagnostic scripts (`audit_all_articles.php`, `run_*`, `sync_*`, `purge_*`, `clear_cache*`, `ap_*`, `make_zip.php`, `pack_core.php`, `b1read.php`, `unzip_hd_images.php`).<br>2) Move all backup/archive/report files out of `public_html/` into `protected_backups/` (no deletion without verification).<br>3) Move `gsc_service_account.json` outside `public_html/` (currently returns 403, best practice is outside webroot) and rotate credentials after cleanup. |
| **P0-2** | **Third-party `bauval.org` ad scripts hardcoded & inside AdSense DB slots** | Live homepage loads `https://bauval.org/22/...` **5 times**. `index.php:19409` appends two `bauval.org` scripts into **every** article body. In `site_settings`, `adsense_header_code` (564 B) and `adsense_sticky_code` (225 B) actually contain `bauval.org` scripts (`adsense=False`). | High risk of AdSense rejection, Google Spam/Unwanted-Software penalties, slow page load, and deceptive interstitial/redirect risk. | **Pending owner approval** (rule: never remove ad code without approval): confirm whether `bauval.org` should be completely removed so only clean AdSense `ca-pub-1432014132233776` remains. |
| **P0-3** | **Fake/placeholder publisher IDs in `tools.omniwiremedia.com/ads.txt`** | `public_html/tools/ads.txt` contains `google.com, pub-9988776655443322, DIRECT`, `media.net, 8CU129384`, `ezoic.com, 99214`, and `infolinks.com`. | Breaks AdSense authorization verification and violates seller transparency. | Replace with verified `google.com, pub-1432014132233776, DIRECT, f08c47fec0942fa0` (owner approval required before changing ad config). |
| **P0-4** | **Unnatural templated promo box across 101 of 104 articles** | 101 published articles contain the identical `"Related Intelligence & Market Data"` block linking to iPhone 16 Pro Max, Galaxy S24 Ultra, `/mobiles`, and `/sports/live` — regardless of topic (Cybersecurity, Health, Crypto, SaaS). | Classic site-wide scaled/unnatural cross-linking footprint; aligns with Dec 2–18 Core Update + Dec 8–9 Spam Update drop (Dec 14–17: 4 consecutive days of 0 impressions). | Remove the injected promo block cleanly from unrelated articles via reversible DB script; keep only contextually relevant internal links. |

---

### P1 — HIGH (SEO Visibility, Indexing, Trust, Content Accuracy & PHP Errors)

| ID | Issue | Exact Evidence | Proposed Fix |
| :--- | :--- | :--- | :--- |
| **P1-1** | **Homepage breaking/trending stale (87 days old)** | 4 published articles from **Sep 21–23, 2026** still carry `is_breaking=1` (IDs `21, 51, 57, 105`). `ID=105` (*Enterprise Ransomware*, Sep 23) occupies `homepage_trending`. Latest published article on the site is **Nov 15, 2026**. | Clear stale `is_breaking` flags, update trending logic to genuinely recent activity/date window, and move evergreen classics to *Editor's Picks* without altering original publish dates. |
| **P1-2** | **20,000+ PHP warnings flooding `error_log` (3.57 MB, 27,919 lines)** | `error_log` dominated by `Undefined variable $siteUrl` at `index.php` lines 18915–18946 (older) and lines 19064–19094 (current `$homeSchema`). Also PHP 8.2 deprecation warnings on lines 57 & 61 (`strpos`/`rtrim` given `null`). | Define `$siteUrl = 'https://omniwiremedia.com';` before schema block, add null guards (`$parsedPath ?? ''`), and archive/rotate `error_log`. |
| **P1-3** | **Duplicate `/terms` vs `/terms-of-service` + 404 policy routes** | `/terms` (HTTP 200, self-canonical) duplicates `/terms-of-service` (HTTP 200, self-canonical). `index.php:19078` links `correctionsPolicy` to `/terms`. `/disclaimer`, `/corrections`, and `/editorial-team` return **HTTP 404**. | 301-redirect `/terms` → `/terms-of-service`, `/editorial-team` → `/team`, create genuine `/disclaimer` and `/corrections` pages (linked from footer + schema `correctionsPolicy`). |
| **P1-4** | **Severe search visibility collapse & unindexed Mobile Hub** | GSC API (19 Dec 2026): Sep `590 imp / 11 clicks`, Oct `138 / 6`, Nov `62 / 5`, Dec 1–17 `15 / 0` (**Dec 14–17: 0 imp/day**). Last 28d (`Nov 20–Dec 17`): `30 imp / 0 clicks / Pos 29.27`. Last 3m/6m: `805 imp / 22 clicks / Pos 15.72`. Countries (Nov 15–Dec 18): USA 18, Brazil 7, **Pakistan only 2**. URL Inspection: `/mobiles`, `/mobile/apple-iphone-16-pro-max`, and `Passport vs CNIC Guide` = `URL is unknown to Google`; `DIRBS Guide` = `Discovered - currently not indexed`. | Fix site-wide quality/spam signals first, add `tools.omniwiremedia.com` to GSC, request indexing in GSC UI for `/mobiles` + guides, build real contextual internal links and external editorial outreach (TechJuice pitch still unsent). |
| **P1-5** | **Editorial authorship & E-E-A-T gaps (Main + ToolsHub)** | Main site: 104/104 articles under generic desk names (`OmniWire Editorial Desk`: 84, `OmniWire Media Editorial Desk`: 19, `OmniWire Market Desk`: 1). ToolsHub `blog-posts.json` (6 posts) lists `Devin Chen`, `Elena Rostova`, and `Marcus Vance` (note: `marcus-vance` was already 301'd away on main site). | Owner must supply real editor/contributor names, verified bios, and credentials (zero invented personas!). Clearly disclose editorial review & AI-assisted workflow. |
| **P1-6** | **Mobile catalog uses 5 repeated PTA slab buckets & 2 zero-price phones** | Across 52 phones: **29 phones (56%)** share `137,000 / 156,500`, **9** share `86,000 / 104,000`, **5** share `54,000 / 68,000`, **5** share `24,000 / 32,000`, **4** share `112,000 / 132,000`. Two phones marked `Available` have `price_pkr = 0` (`ID 125 Infinix GT 10 Pro`, `ID 137 Vivo V40 Pro`). `mobiles.php` meta description & `mobile.php` still contain the word `"exact"` (1 hit each). | Change `"exact"` → `"estimated"`, clearly label slab-based estimates with last-verified date + official FBR source, replace `0` price display with verified price or `TBA`, and audit per-model C&F valuations. |
| **P1-7** | **`/sports/live` is 100% static demo/simulation** | `sports-live.php` has **0** external cricket API calls, 9 `demo` + 5 `simulation` mentions, and loads dev `cdn.tailwindcss.com` + `unpkg.com/lucide@latest`. | Clearly label as **DEMO** across nav/title/UI (remove misleading "Live Cricket" promo claims) and replace dev CDN with compiled CSS. Paid cricket API requires owner approval. |
| **P1-8** | **ToolsHub disconnected from main site + Speed tool is simulated** | Main homepage has **0** links to `tools.omniwiremedia.com`. `tools/views/speed.php` has `pagespeed_api=False`, `simulator=True`. | Add clean ToolsHub links in main header/footer navigation; clearly label Speed tool as a *Simulator* until real PageSpeed API key is configured. |
| **P1-9** | **No CSRF protection & missing HTTP security headers** | `index.php` has `0` CSRF token checks. Live HTTP response lacks `HSTS`, `CSP`, `X-Frame-Options`, `X-Content-Type-Options`, and `Referrer-Policy`. | Add security headers in `.htaccess` and CSRF protection on admin/contact/comment forms. |

---

### P2 — MEDIUM (Technical Polish, Performance, Schema & Content Hygiene)

| ID | Issue | Exact Evidence | Proposed Fix |
| :--- | :--- | :--- | :--- |
| **P2-1** | **Broken external article image & 6 missing `image_alt`** | Article `ID=193` (*Solar Panel Prices*) external Unsplash URL returns **HTTP 404**. Published IDs `175, 176, 177, 178, 184, 185` have empty `image_alt`. | Replace broken image with verified local/working image and add descriptive alt text to all 6 articles. |
| **P2-2** | **Duplicate category labels on 7 published articles** | `'Enterprise Cyber Defense'` (2), `'AI & Frontier Tech'` (1), `'Fintech & Crypto'` (1), `'Health & Longevity'` (1), `'World Sports'` (1), `'finance-crypto'` (1) exist alongside canonical slugs (`ai-tech`, `enterprise-cyber`, `fintech-crypto`, `digital-business`, `health-longevity`, `world-sports`). | Normalize those 7 articles' `category` values to canonical slugs (zero URL changes, preserves article IDs/slugs). |
| **P2-3** | **2-hop redirect on `http://www.omniwiremedia.com/`** | `http://www.` → `301 https://www.` → `301 https://omniwiremedia.com/`. | Check Cloudflare SSL/Always Use HTTPS edge rule vs `.htaccess` ordering (minor; `https://www.` and `http://` are already 1-hop). |
| **P2-4** | **Duplicate Google Fonts CSS & heavy assets** | Homepage loads the identical Google Fonts `<link>` **twice**. `static/js/lucide.min.js` is **444 KB**. Two homepage images lack `loading="lazy"`. `/mobiles` HTML is 250 KB. | Deduplicate font link, add lazy loading on below-fold images, defer non-critical JS, and keep Lighthouse/PSI verification once quota resets. |
| **P2-5** | **Privacy Policy & EEA/UK/CH Consent (AdSense CMP)** | `/privacy-policy` mentions `adsense`, `cookie`, `gdpr`, `ccpa`, but omits explicit EEA/UK/Switzerland Google-certified CMP disclosure and AI-assisted editorial workflow disclosure. | Update Privacy Policy accurately after finalizing ad networks (`bauval.org` decision) and enable Google Privacy & Messaging CMP in AdSense console for EEA/UK/CH traffic. |
| **P2-6** | **Plaintext credential hygiene in local scratch script** | Existing `scratch/deploy_to_cpanel.py` (gitignored) stores cPanel credentials inline. `gsc_service_account.json` resides inside `public_html/` (403 blocked). | Move credentials to environment variables / outside webroot and rotate after deployment. |

---

### Verified Healthy Checks (Preserve As-Is!)
- **Main `sitemap.xml`:** **174/174** URLs return **HTTP 200**, **0** duplicates, **0** canonical mismatches.
- **ToolsHub `sitemap.xml`:** **42/42** URLs return **HTTP 200**.
- **ToolsHub `tools/data/*`:** `gsc-credentials.json`, `admin-auth.json`, `users.json`, `ad-config.json` all return **HTTP 403**.
- **Main DB & protected files:** `/news_portal.db`, `/gsc_service_account.json`, `/error_log`, `/cron/error_log` return **HTTP 403**; `/dashboard/` redirects `302` to `/`; `/admin` redirects `302` to `/admin/challenge`.
- **Homepage / Article / Mobile JSON-LD:** Live HTML outputs `NewsMediaOrganization`+`WebSite` (home), `NewsArticle` (article), `Product`+`BreadcrumbList` (mobile). *(Fix `$siteUrl` warning + `/terms` link).*
- **Cron scripts:** `omni_feed_cli.php` refuses web access safely (`cli`-only guard).

---

## 4. Performance Baseline Status

- **Live HTTP TTFB (homepage via Cloudflare):** `221 ms` (115,683 bytes, `zstd` encoded, `Cache-Control: public, max-age=600`).
- **Google PageSpeed Insights API (unauthenticated):** **BLOCKED** — returned `HTTP 429 Quota exceeded` across Home, `/mobiles`, and ToolsHub. Real Lighthouse/PSI scores will be measured once API quota resets or run via browser DevTools / authenticated PSI key. **No scores fabricated.**

---

## 5. Master Deliverables Tracker (Section 19 Status Labels)

| # | Deliverable | Status |
| :---: | :--- | :--- |
| 1 | Complete initial audit report | **COMPLETED AND VERIFIED** (this document) |
| 2 | Full list of identified issues | **COMPLETED AND VERIFIED** (P0/P1/P2 tables above) |
| 3 | Completed issue-by-issue repair report | **PENDING OWNER APPROVAL** (Batch 1 awaiting go-ahead) |
| 4 | Technical SEO report | **COMPLETED AND VERIFIED** (baseline complete; fixes queued) |
| 5 | Google indexing report | **COMPLETED AND VERIFIED** (GSC API data through Dec 17/19) |
| 6 | Keyword and content strategy | **PENDING OWNER APPROVAL** |
| 7 | Homepage improvement report | **PENDING OWNER APPROVAL** |
| 8 | Editorial trust improvement report | **BLOCKED** (needs real editor names/bios from owner) |
| 9 | Mobile and PTA verification report | **COMPLETED BUT NOT FULLY VERIFIED** (slabs audited; per-model FBR C&F audit pending) |
| 10 | Sports functionality verification report | **COMPLETED AND VERIFIED** (confirmed 100% demo/simulation) |
| 11 | ToolsHub audit and implementation report | **COMPLETED BUT NOT FULLY VERIFIED** (audit complete; Phase 1/2/3 builds queued) |
| 12 | Performance report with real measurements | **BLOCKED** (public PSI API quota 429; TTFB verified) |
| 13 | Security audit report | **COMPLETED AND VERIFIED** (P0 DB/source exposure confirmed) |
| 14 | AdSense policy readiness report | **PENDING OWNER APPROVAL** (blocked by P0-2 `bauval.org` & P0-3 fake `ads.txt`) |
| 15 | Database backup and restore verification | **COMPLETED AND VERIFIED** (`backups/audit_20261219_023204/`) |
| 16 | GitHub branch and commit references | **COMPLETED AND VERIFIED** (branch `audit/2026-12-19-complete-repair`) |
| 17 | Pull request links | **PENDING OWNER APPROVAL** (PR after Batch 1 fixes) |
| 18 | Staging preview links | **PENDING OWNER APPROVAL** |
| 19 | Production deployment confirmation | **PENDING OWNER APPROVAL** |
| 20 | Final regression test report | **PENDING OWNER APPROVAL** |
| 21 | Remaining issues and limitations | **COMPLETED AND VERIFIED** (documented above) |
| 22 | Complete maintenance documentation | **PENDING OWNER APPROVAL** |

---

## 6. Owner Decisions Needed Before Batch 1 Implementation

Please confirm these 5 items so we can proceed cleanly on branch `audit/2026-12-19-complete-repair` (without touching `main` or production until final approval):

1. **P0-1 Security Lockdown:** Approve hardening `.htaccess` immediately (blocking `.bak-*`, `.broken-*`, `.zip`, `.md`, `.meta.txt`, exposed utility scripts) + moving dead backup/archive files out of `public_html/` into `protected_backups/` + rotating exposed credentials.
2. **P0-2 `bauval.org` Third-Party Ad Scripts:** Approve removing `bauval.org` from `index.php:19409` and `site_settings` (`adsense_header_code` / `adsense_sticky_code`) so only clean Google AdSense (`ca-pub-1432014132233776`) remains?
3. **P0-3 `tools/ads.txt`:** Approve replacing placeholder `pub-9988776655443322` (and fake Media.net/Ezoic/Infolinks entries) with your real `pub-1432014132233776`?
4. **P1-5 Real Author Identity:** Share the real name(s) and brief genuine bio(s) you want displayed on Main Site + ToolsHub (otherwise we will use transparent *OmniWire Media Editorial Team — Owner: Ikram* with zero invented personas).
5. **Paid APIs / Scope:** Confirm **NO paid APIs** for now (keep `/sports/live` clearly labeled **DEMO**, keep ToolsHub Speed labeled **Simulator**, build **Phase 1 API-free browser tools** first: PDF Merge/Split/Compress/JPG↔PDF, Image Compress/Resize/Convert, QR Generator, Word/Char/Case/Text tools).
