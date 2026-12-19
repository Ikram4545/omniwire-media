# OmniWire Media — Content Strategy, 30-Day Calendar & AdSense Readiness Report

**Date:** December 19, 2026  
**Objective:** Sustainable organic Google search growth & AdSense policy readiness (zero product sales, zero paid memberships, zero fake traffic/content).

---

## 1. Strategic Architecture (Stop Topical Dilution)

Previous GSC evidence showed global B2B news topics (`NVIDIA B200`, `Bitcoin ETF`, `SCADA`, `HNDL`) competing against Forbes/Bloomberg/Cloudflare with 0 backlinks and near-0 Pakistani clicks, while **practical local utility pages** (`nadra-cnic-fee`, `passport-fee`, `lpg-price`) reached **Page 1 (Pos 2–5)** even without backlinks.

**Focus Going Forward:**
1. **Cluster A — Pakistan Mobile & Digital Utility (`omniwiremedia.com`):** Verified mobile prices, estimated FBR/PTA duty slabs (clearly labeled + source + date), DIRBS/IMEI guides, NADRA/Passport/FBR/LPG/Petrol/Gold official notifications.
2. **Cluster B — Free Browser Utilities (`tools.omniwiremedia.com`):** Phase 1 API-free client-side utilities now live (**PDF Studio, QR & Image Studio, Text Utilities** + existing SEO/Dev/Media suites) — zero server uploads, zero ongoing API cost, dedicated `/tool/{slug}` SEO landing pages.
3. **Cluster C — Selected AI & Cybersecurity Explainers:** Only publish well-sourced, genuinely original guides/comparisons (never mass-published AI wire rewrites). Existing Health/Crypto/Sports articles preserved (no deletions) and audited individually over time.

---

## 2. 30-Day Practical Content & Outreach Calendar (Dec 20, 2026 – Jan 18, 2027)

*Cadence: 2–3 thoroughly verified, human-reviewed pieces per week (no bulk AI publishing!).*

| Days | Primary Task / Target Topic | Cluster | Search Intent & Key Requirement |
| :--- | :--- | :--- | :--- |
| **Days 1–3** | **Manual GSC actions (Owner):** Check *Manual Actions*, add `tools.omniwiremedia.com` property, submit both sitemaps (`176` + `57` URLs), Request Indexing on `/mobiles`, `Passport vs CNIC Guide`, `DIRBS Guide`, `/pdf`, `/qr`, `/text`. | Technical / SEO | Kickstart Googlebot discovery of newly repaired/added pages. |
| **Days 4–6** | **Outreach & Real Traffic Push:** Send ready free editorial pitch to `editors@techjuice.pk` (canonical `/mobiles` URL). Share `/mobiles` + PDF/QR ToolsHub in relevant Pakistani tech communities organically. | Backlinks / Referral | Do not count backlink until publisher link is live. |
| **Days 7–10** | **Per-Model PTA Valuation Audit (Batch 1 — Top 15 Phones):** Replace generic 5-bucket slab estimates on iPhone 16/15/14 & Samsung S24/A55 series with verified C&F/FBR valuation references, source link & last-checked date. Fix `ID 125` & `ID 137` (`TBA`) prices from official retailers or keep clearly labeled `TBA`. | Cluster A | Highest commercial/buying-intent trust asset. |
| **Days 11–14** | **Guide:** *PTA Tax on iPhone 15 & iPhone 16 Series (Passport vs CNIC Slab Breakdown & Last-Checked Date)* — link to individual phone pages + `/mobiles` + Landed Cost guide. | Cluster A | Long-tail transactional Pakistan queries. |
| **Days 15–17** | **Guide:** *How to Merge & Compress PDFs Safely in Your Browser Without Uploading Files* — contextual link to `tools.omniwiremedia.com/tool/pdf-merger` and `/tool/pdf-compressor`. | Cluster B | High-intent evergreen utility traffic. |
| **Days 18–21** | **Guide:** *FBR Active Taxpayer List (ATL) Status Check & Non-Filer Charges* (refresh existing `766` slug with current official FBR notification date — preserve URL!). | Cluster A | Existing indexed page optimization. |
| **Days 22–24** | **Guide:** *How to Check NADRA CNIC, Smart Card & FRC Fees + Processing Time* (refresh existing Page-1 performer — preserve URL!). | Cluster A | Protect & expand Page 1 query share. |
| **Days 25–27** | **Guide:** *Free QR Code Best Practices for Wi-Fi, Business Cards & Menu Printing* — link to `tools.omniwiremedia.com/tool/qr-code-generator`. | Cluster B | Evergreen utility + internal cross-link. |
| **Days 28–30** | **30-Day GSC Review & Phase 2 Tools Planning (~Jan 18, 2027):** Compare Dec 19 – Jan 17 vs Nov 20 – Dec 17 (`30 imp, 0 clicks`). Verify PSI/Core Web Vitals scores once quota available. Decide on **Phase 2** ToolsHub builds (Sitemap Generator, Schema Generator, YouTube helpers, Meta Analyzer). | Measurement | Decide AdSense resubmission readiness based on actual data. |

---

## 3. AdSense Policy Readiness Assessment (`PENDING TRAFFIC RECOVERY`)

> **Important:** AdSense approval can **never** be guaranteed. This checklist documents verified technical/policy readiness as of **December 19, 2026**.

| Policy Area | Status | Evidence / Action |
| :--- | :---: | :--- |
| **Third-party suspicious ads removed (`bauval.org`)** | **COMPLETED** | Removed from `index.php:19409` AND `site_settings` DB slots (no more 5× popunder/iframe scripts). |
| **Verified `ads.txt` on BOTH domains** | **COMPLETED** | `omniwiremedia.com/ads.txt` and `tools.omniwiremedia.com/ads.txt` both serve `google.com, pub-1432014132233776, DIRECT, f08c47fec0942fa0`. Fake placeholder IDs removed. |
| **ToolsHub pre-approval ad slots disabled** | **COMPLETED** | `tools/data/ad-config.json` set to `global_ads_active: false` with fake slot IDs cleared. Zero accidental-click ads near upload/download buttons. |
| **Essential Trust & Policy Pages** | **COMPLETED** | `/about-us`, `/contact-us`, `/privacy-policy`, `/terms-of-service` (with `/terms` 301), `/disclaimer`, `/corrections`, `/editorial-policy`, `/team` (with `/editorial-team` 301) all live HTTP 200. |
| **Transparent Ownership & AI Disclosure** | **COMPLETED** | Zero fake authors (`Devin Chen`, `Elena Rostova`, `Marcus Vance` removed from ToolsHub; generic desk standardized with Owner: Ikram disclosed). |
| **Misleading Claims / Fake Schema Removed** | **COMPLETED** | Fake hardcoded `AggregateRating` removed from all 52 phone pages; `price: 0` fixed; `exact PTA tax` → `estimated PTA tax`; `/sports/live` labeled `Demo Simulation`; ToolsHub Speed tool labeled `Simulator`. |
| **Unnatural Injected Promo Box Removed** | **COMPLETED** | Identical promo box removed cleanly from all 101 published articles. |
| **Public DB/Source Exposure Closed** | **COMPLETED** | `.htaccess` hardened + dead `.bak-*`, `.broken-*`, `.zip`, `.md`, `meta.txt`, and `gsc_service_account.json` moved out of `public_html/`. |
| **EEA / UK / Switzerland Consent (CMP)** | **PENDING OWNER** | Enable Google's certified **Privacy & Messaging CMP** inside AdSense dashboard before serving personalized ads to EEA/UK/CH visitors. |
| **Organic Traffic & Search Visibility** | **NOT READY YET** | Current 28-day baseline: `30 imp, 0 clicks` (post Dec 2026 Core + Spam updates). **Recommendation:** Wait **3–4 weeks (~mid-Jan 2027)** until impressions, indexing (`/mobiles`, ToolsHub), and real traffic recover before applying/re-applying to avoid another *Low Value Content* rejection. |
| **Previous AdSense Rejection Reason** | **PENDING OWNER** | Confirm exact message from AdSense console email/dashboard so any specific policy item is cross-checked before resubmitting. |

---

## 4. Phase 2 & Phase 3 Roadmap (Not Started — Cost/Access Dependent)

- **Phase 2 (Browser/Utility Extensions — No Paid API Required):** Sitemap Generator, Schema Markup Generator (Article/FAQ/Breadcrumb/Product), Meta Tag Analyzer (client-side paste/fetch), YouTube Description/Tag Helper. *(Note: Real Website Speed Checker requires a free-tier Google PageSpeed Insights API key with server-side caching + rate limiting).*
- **Phase 3 (Free AI Studio — Requires Owner API Key & Cost Budget):** AI Text Summarizer, Email Writer, Paragraph Rewriter, Caption Generator, Blog Outline Generator, PDF/Document Assistant — strictly gated behind daily IP rate limits, input size caps, response caching, abuse protection, and cost monitoring (cannot promise unlimited free use without budget approval).
