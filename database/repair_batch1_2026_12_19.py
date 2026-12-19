"""
OmniWire Media — Safe Idempotent Batch 1 DB Repair Migration (2026-12-19)
Preserves ALL articles, IDs, slugs, publish dates (created_at), users, and live telemetry.
Always run against a staging copy first and verify PRAGMA integrity_check before production.
"""
import sqlite3
import sys
import re
import os

PROMO_BOX_START = '<div class="my-8 p-6 rounded-2xl bg-gradient-to-r from-slate-900 to-slate-950 border border-emerald-500/30 shadow-xl">'
PROMO_BOX_MARKER = 'Related Intelligence & Market Data'

CATEGORY_MAP = {
    'Enterprise Cyber Defense': 'enterprise-cyber',
    'AI & Frontier Tech': 'ai-tech',
    'Fintech & Crypto': 'fintech-crypto',
    'Health & Longevity': 'health-longevity',
    'World Sports': 'world-sports',
    'finance-crypto': 'fintech-crypto',
    'cybersecurity': 'enterprise-cyber',
    'health-wellness': 'health-longevity',
    'sports': 'world-sports',
}

# Verified replacement alt texts for the 6 published articles missing image_alt
MISSING_ALT_MAP = {
    175: 'Gold bullion market chart illustrating October 2026 gold price movement in Pakistan',
    176: 'Fuel price chart showing October 2026 petrol and diesel rate updates in Pakistan',
    177: 'Income tax slab overview graphic for salaried individuals in Pakistan for FY 2026-27',
    178: 'Financial analytics dashboard representing minimum wage rates across Pakistan provinces',
    184: 'Reference graphic for Honda motorcycle price list updates in Pakistan',
    185: 'Monetary policy trend visual covering the State Bank of Pakistan 12 percent policy rate',
}

# Verified working fallback image (HTTP 200 Unsplash energy/finance graphic already used in repo)
# ID 193 had 404 URL photo-1509391365360-2e959784a276
BROKEN_IMG_ID = 193
REPLACEMENT_IMG_193 = 'https://images.unsplash.com/photo-1508514177221-188b1cf16e9d?w=1200&auto=format&fit=crop&q=80'

def run_migration(db_path: str):
    if not os.path.exists(db_path):
        raise FileNotFoundError(f"Database not found: {db_path}")

    conn = sqlite3.connect(db_path)
    c = conn.cursor()

    before_total = c.execute("SELECT COUNT(*) FROM articles").fetchone()[0]
    before_pub = c.execute("SELECT COUNT(*) FROM articles WHERE is_published = 1").fetchone()[0]
    before_mobs = c.execute("SELECT COUNT(*) FROM mobile_devices").fetchone()[0]
    before_hits = c.execute("SELECT COUNT(*) FROM session_hits").fetchone()[0]

    # 1. Remove third-party bauval.org ad scripts from site_settings (preserve AdSense pub ID & GA4)
    bauval_cleaned = 0
    for key in ('adsense_header_code', 'adsense_sticky_code', 'adsense_incontent_code', 'monetag_banner_code', 'custom_head_scripts'):
        row = c.execute("SELECT setting_value FROM site_settings WHERE setting_key = ?", (key,)).fetchone()
        if row and row[0] and ('bauval' in row[0].lower() or 'monetag' in row[0].lower()):
            c.execute("UPDATE site_settings SET setting_value = '', updated_at = datetime('now') WHERE setting_key = ?", (key,))
            bauval_cleaned += 1

    # 2. Remove identical force-injected promo box from articles (preserving exact original text & dates)
    promo_removed = 0
    rows = c.execute("SELECT id, content FROM articles WHERE content LIKE ?", (f'%{PROMO_BOX_MARKER}%',)).fetchall()
    for aid, content in rows:
        idx = content.find(PROMO_BOX_START)
        if idx != -1 and PROMO_BOX_MARKER in content[idx:]:
            # Find closing </div></div></div> block of this injected promo widget
            tail = content[idx:]
            end_marker = 'Live Cricket Scorecard & Match Video Streams</div>\n      </div>\n      <span class="text-red-400 font-bold text-xs">→</span>\n    </a>\n  </div>\n</div>'
            end_idx = tail.find(end_marker)
            if end_idx != -1:
                new_content = (content[:idx] + tail[end_idx + len(end_marker):]).rstrip()
                c.execute("UPDATE articles SET content = ? WHERE id = ?", (new_content, aid))
                promo_removed += 1
            else:
                # Fallback LF/CRLF tolerant regex strictly targeting that single injected block
                cleaned, n = re.subn(
                    r'<div class="my-8 p-6 rounded-2xl bg-gradient-to-r from-slate-900 to-slate-950 border border-emerald-500/30 shadow-xl">.*?Live Cricket Scorecard & Match Video Streams</div>\s*</div>\s*<span class="text-red-400 font-bold text-xs">→</span>\s*</a>\s*</div>\s*</div>',
                    '',
                    content,
                    count=1,
                    flags=re.S
                )
                if n == 1:
                    c.execute("UPDATE articles SET content = ? WHERE id = ?", (cleaned.rstrip(), aid))
                    promo_removed += 1

    # 3. Clear stale is_breaking flags on old Sep 2026 articles (keep original created_at untouched!)
    breaking_cleared = c.execute(
        "UPDATE articles SET is_breaking = 0 WHERE is_breaking = 1 AND datetime(created_at) < datetime('now', '-7 days')"
    ).rowcount
    trending_cleared = c.execute(
        "UPDATE articles SET placement = 'standard' WHERE placement = 'homepage_trending' AND datetime(created_at) < datetime('now', '-14 days')"
    ).rowcount

    # 4. Normalize duplicate/legacy category labels (no slug/URL changes!)
    cats_fixed = 0
    for old_cat, new_cat in CATEGORY_MAP.items():
        n = c.execute("UPDATE articles SET category = ? WHERE category = ?", (new_cat, old_cat)).rowcount
        cats_fixed += n

    # 5. Add descriptive image_alt to the 6 published articles missing it
    alts_added = 0
    for aid, alt_text in MISSING_ALT_MAP.items():
        n = c.execute(
            "UPDATE articles SET image_alt = ? WHERE id = ? AND (image_alt IS NULL OR trim(image_alt) = '')",
            (alt_text, aid)
        ).rowcount
        alts_added += n

    # 6. Replace broken 404 image on ID 193 with verified working URL (only if still pointing to broken ID)
    img_fixed = c.execute(
        "UPDATE articles SET image_url = ?, featured_image = ? WHERE id = ? AND image_url LIKE '%photo-1509391365360-2e959784a276%'",
        (REPLACEMENT_IMG_193, REPLACEMENT_IMG_193, BROKEN_IMG_ID)
    ).rowcount

    # 7. Standardize generic author desk label to match transparent policy (no fake human names!)
    c.execute(
        "UPDATE articles SET author = 'OmniWire Media Editorial Team' WHERE author IN ('OmniWire Editorial Desk', 'OmniWire Media Editorial Desk', 'OmniWire Market Desk')"
    )
    authors_updated = c.rowcount

    # Update footer_publisher_name and authors.editorial-desk name to match (preserves /author/editorial-desk query!)
    c.execute(
        "UPDATE site_settings SET setting_value = 'OmniWire Media Editorial Team (Owner: Ikram)', updated_at = datetime('now') WHERE setting_key = 'footer_publisher_name'"
    )
    c.execute(
        "UPDATE authors SET name = 'OmniWire Media Editorial Team', bio = 'OmniWire Media is owned and operated by Ikram in Pakistan. Articles may be researched and drafted with AI assistance and are reviewed against cited primary sources before publication.' WHERE slug = 'editorial-desk'"
    )

    conn.commit()

    # Post-migration integrity & count verification
    integrity = c.execute("PRAGMA integrity_check").fetchone()[0]
    after_total = c.execute("SELECT COUNT(*) FROM articles").fetchone()[0]
    after_pub = c.execute("SELECT COUNT(*) FROM articles WHERE is_published = 1").fetchone()[0]
    after_mobs = c.execute("SELECT COUNT(*) FROM mobile_devices").fetchone()[0]
    after_hits = c.execute("SELECT COUNT(*) FROM session_hits").fetchone()[0]
    remaining_promo = c.execute("SELECT COUNT(*) FROM articles WHERE is_published = 1 AND content LIKE ?", (f'%{PROMO_BOX_MARKER}%',)).fetchone()[0]
    remaining_bauval = c.execute("SELECT COUNT(*) FROM site_settings WHERE lower(setting_value) LIKE '%bauval%'").fetchone()[0]
    remaining_breaking = c.execute("SELECT COUNT(*) FROM articles WHERE is_published = 1 AND is_breaking = 1").fetchone()[0]
    remaining_missing_alt = c.execute("SELECT COUNT(*) FROM articles WHERE is_published = 1 AND (image_alt IS NULL OR trim(image_alt) = '')").fetchone()[0]
    cats_now = c.execute("SELECT category, COUNT(*) FROM articles WHERE is_published = 1 GROUP BY category ORDER BY COUNT(*) DESC").fetchall()

    conn.close()

    assert integrity == 'ok', f"Integrity check FAILED: {integrity}"
    assert before_total == after_total, f"Article count changed! {before_total} -> {after_total}"
    assert before_pub == after_pub, f"Published count changed! {before_pub} -> {after_pub}"
    assert before_mobs == after_mobs, f"Mobile count changed! {before_mobs} -> {after_mobs}"
    assert before_hits == after_hits, f"Telemetry session_hits changed! {before_hits} -> {after_hits}"

    print(f"DB: {db_path}")
    print(f"  PRAGMA integrity_check: {integrity}")
    print(f"  Preserved: articles={after_total} (pub={after_pub}), mobiles={after_mobs}, session_hits={after_hits}")
    print(f"  Changes: bauval_settings_cleaned={bauval_cleaned}, promo_boxes_removed={promo_removed}, breaking_cleared={breaking_cleared}, trending_cleared={trending_cleared}, cats_normalized={cats_fixed}, alts_added={alts_added}, broken_img_fixed={img_fixed}, authors_standardized={authors_updated}")
    print(f"  Remaining checks: promo={remaining_promo}, bauval_settings={remaining_bauval}, breaking={remaining_breaking}, missing_alt={remaining_missing_alt}")
    print(f"  Categories now: {cats_now}")

if __name__ == '__main__':
    target = sys.argv[1] if len(sys.argv) > 1 else 'scratch/staging_news_portal.db'
    run_migration(target)
