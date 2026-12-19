# OmniWire Media — Complete Repair, ToolsHub Phase 1 & Handover Report

**Date:** December 19, 2026  
**Project Owner:** Ikram  
**Branch:** `audit/2026-12-19-complete-repair`  
**Pull Request URL:** https://github.com/Ikram4545/omniwire-media/pull/new/audit/2026-12-19-complete-repair  
**Approval:** Owner approved all 5 confirmations (*"Sab approved"*) on December 19, 2026.

---

## 1. Issue-by-Issue Repair & Verification Evidence

| Issue ID | Fix Applied | Live Verification Evidence | Status |
| :--- | :--- | :--- | :--- |
| **P0-1** | Hardened `.htaccess` (`<FilesMatch>` blocking `.bak*`, `.broken*`, `.zip`, `.tar.gz`, `.sql`, `.sqlite*`, `.md`, `meta.txt`, and exposed scripts + security headers). Moved **80 exposed files** (DB backups, PHP backups, broken PHP, zips, reports, petrol backups, `gsc_service_account.json`) to `/home/omniwiremedia/protected_backups/` (**zero deletions**). Updated `index.php:934 & 4441` to prefer `protected_backups/gsc_service_account.json`. | `/news_portal.db` → `403`, `/news_portal.db.bak-20261022` → `404`, `/index.php.bak-20261022` → `404`, `/index.php.broken-20261022` → `404`, `/REPORT-new-passport-fee.md` → `404`, `/gsc_service_account.json` → `404`, `/error_log` → `403`. Origin `/site_core.zip?cb=origincheck` & `/temp_index.zip?cb=origincheck` → **`404 BYPASS`** *(bare URL still `200 CF-HIT` — owner must click **Purge Everything** in Cloudflare!)*. | **COMPLETED BUT NOT FULLY VERIFIED** *(Cloudflare edge purge required for 2 cached `.zip` URLs)* |
| **P0-2** | Removed hardcoded `bauval.org` ad script injection from `index.php:19409` AND cleared `bauval.org` from `site_settings` (`adsense_header_code` & `adsense_sticky_code`). Bumped `$cacheVersion = 'v11'` and rotated 133 stale HTML cache files. | Live homepage (no query) & sample article contain **0** `bauval.org` occurrences; clean `ca-pub-1432014132233776` & `G-FPZVK4K12W` preserved. | **COMPLETED AND VERIFIED** |
| **P0-3** | Replaced fake `pub-9988776655443322` + placeholder Media.net/Ezoic/Infolinks in `public_html/tools/ads.txt` with verified `google.com, pub-1432014132233776, DIRECT, f08c47fec0942fa0`. Set `tools/data/ad-config.json` `global_ads_active: false` with empty slots until approval. | Live `https://tools.omniwiremedia.com/ads.txt` confirmed verified publisher ID only; zero fake IDs. | **COMPLETED AND VERIFIED** |
| **P0-4** | Removed identical injected `"Related Intelligence & Market Data"` promo box from **101/101** published articles via idempotent migration `database/repair_batch1_2026_12_19.py` (all article text, IDs, slugs, and publish dates preserved). | DB post-check: `promo=0`, `articles=114 (pub=104)`; live article smoke test confirms box gone. | **COMPLETED AND VERIFIED** |
| **P1-1** | Cleared `is_breaking=1` on **4 stale Sep 21–23 articles** and `homepage_trending` on **ID 105** (original `created_at` dates preserved!). Updated homepage SQL to order by `datetime(created_at) DESC, id DESC`, use canonical category slugs, show `Breaking` badge **only** if `<48h`, replace fake `Live 24h` with `Editor's Picks` / `Most Recent`, and `Live Global Feed` with `Latest Published Articles`. | Live homepage confirms no `Breaking Trending Story`, no `Live 24h`, honest `Latest Published Articles` heading. | **COMPLETED AND VERIFIED** |
| **P1-2** | Added null-safe casting on `parse_url` (`index.php:54–62`) to eliminate PHP 8.2 deprecation warnings. Verified `$siteUrl` is defined at `index.php:19057` before `$homeSchema`. | `php -l index.php`: zero syntax errors. | **COMPLETED AND VERIFIED** |
| **P1-3** | Added 301 redirects `/terms` → `/terms-of-service` and `/editorial-team` → `/team`. Created `templates/disclaimer.php` (`/disclaimer`) and `templates/corrections.php` (`/corrections`). Fixed `index.php` schema `publishingPrinciples` → `/editorial-policy` and `correctionsPolicy` → `/corrections`. Updated `sitemap.xml` (**176** canonical URLs). | `/terms` → `301`, `/editorial-team` → `301`, `/disclaimer` → `200`, `/corrections` → `200`, `/terms-of-service` → `200`. **176/176** sitemap URLs return HTTP `200`. | **COMPLETED AND VERIFIED** |
| **P1-4** | Fixed **4 redirected category links** in header nav & mobile menu (`finance-crypto`, `cybersecurity`, `health-wellness`, `sports` → canonical slugs) and fixed 4 matching links in `templates/team.php`. | Live homepage confirms zero redirected category slugs in nav. Manual GSC actions still needed by owner. | **COMPLETED BUT NOT FULLY VERIFIED** *(indexing recovery requires 3–4 weeks + owner GSC requests)* |
| **P1-5** | Standardized `articles.author` + `authors.editorial-desk` name to `OmniWire Media Editorial Team` (`Owner: Ikram` disclosed on `/team`, `/about-us`, `/privacy-policy`, `/editorial-policy`). Removed unverified `Devin Chen`, `Elena Rostova`, `Marcus Vance` from `tools/data/blog-posts.json` and changed ToolsHub blog schema `@type` from `Person` → `Organization`. | `/author/editorial-desk` renders all published articles; ToolsHub blog confirms zero unverified names. | **COMPLETED AND VERIFIED** |
| **P1-6** | Updated `mobiles.php` meta description (`exact PTA tax` → `estimated PTA tax`), relabeled nav link `Live Scores` → `Cricket (Demo)`, added `Free Tools` link. **Removed fake hardcoded `AggregateRating` (4.8 / min 18 reviews)** from `mobile.php` Product schema and fixed `price: "0"` schema on `TBA` phones (`ID 125`, `ID 137`). | Live `/mobiles` confirms `estimated PTA tax`; `/mobile/apple-iphone-16-pro-max` has no `AggregateRating`; `/mobile/infinix-gt-10-pro` omits `price: "0"`. Per-model FBR C&F audit remains in 30-day roadmap. | **COMPLETED BUT NOT FULLY VERIFIED** *(per-model FBR valuation audit queued)* |
| **P1-7** | Updated `/sports/live` `<h1>` to `Pakistan vs South Africa (Demo Simulation)` and header nav label on main site from pulsing red `Live Cricket` to `Cricket Demo`. | Live `/sports/live` HTTP 200 with explicit Demo Simulation heading & header badge. | **COMPLETED AND VERIFIED** |
| **P1-8** | Connected ToolsHub (`https://tools.omniwiremedia.com/`) in main site header, mobile drawer, footer, About page, and `/mobiles`. Clearly relabeled ToolsHub `/speed` page as `Core Web Vitals Simulator (Educational Estimate)` linking to Google PageSpeed Insights. | Live homepage & `/speed` verified. | **COMPLETED AND VERIFIED** |
| **P1-9** | Added HTTP security headers (`X-Content-Type-Options: nosniff`, `X-Frame-Options: SAMEORIGIN`, `Referrer-Policy: strict-origin-when-cross-origin`, `Permissions-Policy`, `Strict-Transport-Security`) in `.htaccess`. | Live response headers confirmed on homepage. CSRF tokens on legacy forms queued for next maintenance pass. | **COMPLETED BUT NOT FULLY VERIFIED** *(CSRF tokens deferred)* |
| **P2-1** | Replaced broken 404 Unsplash image on **ID 193** with HTTP 200 `photo-1508514177221-188b1cf16e9d`. Added descriptive `image_alt` to **IDs 175, 176, 177, 178, 184, 185**. | DB post-check: `missing_alt=0`, replacement image HTTP 200. | **COMPLETED AND VERIFIED** |
| **P2-2** | Normalized **8** legacy/duplicate category values on articles into the 6 canonical slugs (`fintech-crypto: 27`, `world-sports: 18`, `ai-tech: 17`, `digital-business: 16`, `enterprise-cyber: 15`, `health-longevity: 11`). | Zero legacy category labels left in `articles`. | **COMPLETED AND VERIFIED** |
| **P2-5** | Rewrote `templates/privacy.php` (updated Dec 19, 2026) with GA4 (`G-FPZVK4K12W`), AdSense cookies, opt-out links, EEA/UK/CH CMP disclosure, client-side tools notice, and Owner Ikram contact. | Live `/privacy-policy` HTTP 200. CMP itself must be toggled in AdSense UI by owner. | **COMPLETED BUT NOT FULLY VERIFIED** *(AdSense CMP toggle pending owner)* |

---

## 2. ToolsHub Phase 1 Free Browser Utilities (Live & API-Free)

Added 3 new modular suites + **12 dedicated SEO `/tool/{slug}` landing pages** (each with step-by-step guide, privacy guarantee, WebApplication + FAQPage + BreadcrumbList schema) + updated `tools/sitemap.xml` (**42 → 57 URLs**):

- **PDF Studio (`/pdf`, `assets/js/pdf-studio.js` — `pdf-lib` + `PDF.js`):** `/tool/pdf-merger`, `/tool/pdf-splitter`, `/tool/pdf-compressor`, `/tool/jpg-to-pdf`, `/tool/pdf-to-jpg`
- **QR & Image Studio (`/qr`, `assets/js/qr-image.js` — `qrcodejs` + HTML5 Canvas):** `/tool/qr-code-generator`, `/tool/image-compressor`, `/tool/image-format-converter`
- **Text Utilities (`/text`, `assets/js/text-utils.js` — pure Vanilla JS):** `/tool/word-counter`, `/tool/character-counter`, `/tool/case-converter`, `/tool/text-formatter`

**Verification:** PHP 8.2 `-l` zero syntax errors; `node --check` zero JS syntax errors; all 15 suite/tool URLs + 3 JS files + `sitemap.xml` return live **HTTP 200**.  
*(Note: Full end-to-end interactive browser file-upload testing of PDF/Canvas/QR downloads is recommended as a quick manual smoke check before promoting heavily).*

---

## 3. Backups & Rollback Procedure

- **Local Pre-Audit Backup:** `backups/audit_20261219_023204/` (DB + restore test `ok` + core PHP + ToolsHub snapshot)
- **Local Pre-Deploy DB Backup:** `backups/pre_deploy_20261219_024842/news_portal.db` (7,036,928 B)
- **Server Protected Backup Dir:** `/home/omniwiremedia/protected_backups/cleanup_20261219/` (all 79 moved backup/zip/report files) + `/home/omniwiremedia/protected_backups/gsc_service_account.json` + `cache_bak_*/`
- **Rollback Steps:** Re-upload backed-up `prod_news_portal.db` / PHP files via cPanel and bump `$cacheVersion` (e.g. `'v12'`) to invalidate `/dev/shm` + disk HTML cache.

---

## 4. Owner Action Checklist (Remaining Manual / External Items)

1. **Cloudflare Dashboard (URGENT — 1 minute):** Click **Caching → Configuration → Purge Everything** so `/site_core.zip` and `/temp_index.zip` stop returning `200 CF-HIT` (origin already returns `404`).
2. **Rotate Credentials (Security Hygiene):** Rotate cPanel password & `gsc_service_account.json` key (because old `.db.bak-*` / `index.php.bak-*` files were temporarily downloadable prior to today's lockdown).
3. **Google Search Console:**
   - Verify **Security & Manual Actions → Manual Actions** is clean.
   - Add `https://tools.omniwiremedia.com/` property & submit `sitemap.xml` (**57 URLs**).
   - Resubmit `https://omniwiremedia.com/sitemap.xml` (**176 URLs**).
   - Click **Request Indexing** on `/mobiles`, `/article/passport-vs-cnic-phone-registration-pakistan-fbr-tax-slabs-dirbs-duty-guide`, `/article/how-to-check-dirbs-imei-status-before-buying-used-phone-pakistan-guide`, `/pdf`, `/qr`, `/text`.
4. **Outreach:** Send the prepared free pitch to `editors@techjuice.pk` (`https://omniwiremedia.com/mobiles`).
5. **AdSense Console:** Confirm previous rejection reason, enable **Google-certified Privacy & Messaging CMP** for EEA/UK/Switzerland, and wait **~3–4 weeks (mid-Jan 2027)** for real traffic/indexing recovery before re-applying.
6. **Optional Future Phases:** Per-model FBR C&F audit, CSRF tokens on legacy forms, ToolsHub **Phase 2** (live PSI API key + Sitemap/Schema/Meta generators), **Phase 3** (AI Studio with rate limits & API budget), and real Lighthouse/PSI scores once API quota resets.
