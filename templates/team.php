<?php
/**
 * OmniWire Media - Editorial Masthead & Team
 * Target File: templates/team.php
 */
?>
<div class="max-w-4xl mx-auto space-y-8 animate-fade-in-up">
  <div class="border-b border-slate-800 pb-6">
    <div class="flex items-center gap-2 mb-2">
      <span class="px-2.5 py-0.5 rounded-full text-[10px] font-extrabold uppercase tracking-wider bg-emerald-500/10 text-emerald-400 border border-emerald-500/20">Newsroom Leadership</span>
      <span class="text-xs text-slate-500">Updated: December 19, 2026</span>
    </div>
    <h1 class="text-3xl sm:text-4xl font-serif font-extrabold text-white">Editorial Masthead &amp; Team</h1>
    <p class="text-xs sm:text-sm text-slate-400 mt-2">Who runs OmniWire Media, what the desk covers, and how to reach us.</p>
  </div>

  <div class="p-6 sm:p-8 rounded-3xl bg-slate-900 border border-slate-800 shadow-sm text-sm leading-relaxed space-y-8 text-slate-300">

    <!-- The Desk Section -->
    <section class="space-y-4">
      <h2 class="text-lg sm:text-xl font-serif font-bold text-white flex items-center gap-2">
        <i data-lucide="crown" class="w-5 h-5 text-emerald-400"></i> The Desk
      </h2>

      <div class="p-6 rounded-2xl bg-slate-950 border border-slate-800 flex flex-col sm:flex-row items-center sm:items-start gap-5">
        <div class="w-20 h-20 rounded-2xl bg-emerald-500/10 border border-emerald-500/30 flex items-center justify-center text-emerald-400 font-serif font-bold text-2xl shrink-0 shadow-lg">
          IR
        </div>
        <div class="space-y-2 text-center sm:text-left flex-1">
          <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
            <div>
              <h3 class="text-lg font-bold text-white font-serif">Ikram — Owner &amp; Publisher</h3>
              <p class="text-xs text-emerald-400 font-semibold">OmniWire Media Editorial Team</p>
            </div>
            <a href="<?= $basePrefix ?>/author/editorial-desk" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-slate-800 hover:bg-slate-700 text-xs font-bold text-slate-200 transition">
              <span>View Full Author Profile</span>
              <i data-lucide="arrow-right" class="w-3.5 h-3.5"></i>
            </a>
          </div>
          <p class="text-xs text-slate-400 leading-relaxed">
            OmniWire Media is an independent publication owned and operated by Ikram in Pakistan. We do not use invented contributor personas or fabricated credentials. Coverage direction, source verification, and corrections are managed directly by the OmniWire Media Editorial Team. Articles may be researched and drafted with AI assistance and are reviewed before publication.
          </p>
        </div>
      </div>
    </section>

    <!-- Editorial Board by Vertical -->
    <section class="space-y-4">
      <h2 class="text-lg sm:text-xl font-serif font-bold text-white flex items-center gap-2">
        <i data-lucide="layout-grid" class="w-5 h-5 text-emerald-400"></i> What the Desk Covers
      </h2>
      <p class="text-xs text-slate-400">
        The desk covers six topics. Articles are checked against their cited sources before publication:
      </p>

      <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <!-- AI Tech -->
        <div class="p-4 rounded-2xl bg-slate-950/80 border border-slate-800 space-y-1">
          <div class="flex items-center justify-between">
            <h4 class="text-xs font-bold text-white uppercase tracking-wider flex items-center gap-1.5">
              <i data-lucide="cpu" class="w-3.5 h-3.5 text-emerald-400"></i> AI &amp; Future Tech
            </h4>
            <a href="<?= $basePrefix ?>/category/ai-tech" class="text-[10px] text-emerald-400 hover:underline">Coverage &rarr;</a>
          </div>
          <p class="text-xs text-slate-400">Neural architectures, sovereign enterprise deployments, edge ML, and supercomputing infrastructure.</p>
        </div>

        <!-- Finance & Crypto -->
        <div class="p-4 rounded-2xl bg-slate-950/80 border border-slate-800 space-y-1">
          <div class="flex items-center justify-between">
            <h4 class="text-xs font-bold text-white uppercase tracking-wider flex items-center gap-1.5">
              <i data-lucide="coins" class="w-3.5 h-3.5 text-amber-400"></i> Finance, Gold &amp; Crypto
            </h4>
            <a href="<?= $basePrefix ?>/category/fintech-crypto" class="text-[10px] text-amber-400 hover:underline">Coverage &rarr;</a>
          </div>
          <p class="text-xs text-slate-400">Institutional capital flows, central-bank rate trajectories, sovereign debt walls, and blockchain liquidity.</p>
        </div>

        <!-- Cyber Security -->
        <div class="p-4 rounded-2xl bg-slate-950/80 border border-slate-800 space-y-1">
          <div class="flex items-center justify-between">
            <h4 class="text-xs font-bold text-white uppercase tracking-wider flex items-center gap-1.5">
              <i data-lucide="shield" class="w-3.5 h-3.5 text-cyan-400"></i> Cybersecurity &amp; Defense
            </h4>
            <a href="<?= $basePrefix ?>/category/enterprise-cyber" class="text-[10px] text-cyan-400 hover:underline">Coverage &rarr;</a>
          </div>
          <p class="text-xs text-slate-400">Critical infrastructure resilience, zero-trust network boundaries, cryptography, and vulnerability forensics.</p>
        </div>

        <!-- Digital Business -->
        <div class="p-4 rounded-2xl bg-slate-950/80 border border-slate-800 space-y-1">
          <div class="flex items-center justify-between">
            <h4 class="text-xs font-bold text-white uppercase tracking-wider flex items-center gap-1.5">
              <i data-lucide="briefcase" class="w-3.5 h-3.5 text-indigo-400"></i> Digital Business
            </h4>
            <a href="<?= $basePrefix ?>/category/digital-business" class="text-[10px] text-indigo-400 hover:underline">Coverage &rarr;</a>
          </div>
          <p class="text-xs text-slate-400">Enterprise SaaS metrics, distributed organizational economics, commercial productivity, and labor automation.</p>
        </div>

        <!-- Health & Longevity -->
        <div class="p-4 rounded-2xl bg-slate-950/80 border border-slate-800 space-y-1">
          <div class="flex items-center justify-between">
            <h4 class="text-xs font-bold text-white uppercase tracking-wider flex items-center gap-1.5">
              <i data-lucide="heart-pulse" class="w-3.5 h-3.5 text-rose-400"></i> Health &amp; Longevity
            </h4>
            <a href="<?= $basePrefix ?>/category/health-longevity" class="text-[10px] text-rose-400 hover:underline">Coverage &rarr;</a>
          </div>
          <p class="text-xs text-slate-400">Clinical biotechnology, cellular rejuvenation, metabolic optimization, and medical genomics.</p>
        </div>

        <!-- World Sports -->
        <div class="p-4 rounded-2xl bg-slate-950/80 border border-slate-800 space-y-1">
          <div class="flex items-center justify-between">
            <h4 class="text-xs font-bold text-white uppercase tracking-wider flex items-center gap-1.5">
              <i data-lucide="trophy" class="w-3.5 h-3.5 text-emerald-400"></i> World Sports &amp; Events
            </h4>
            <a href="<?= $basePrefix ?>/category/world-sports" class="text-[10px] text-emerald-400 hover:underline">Coverage &rarr;</a>
          </div>
          <p class="text-xs text-slate-400">International tournaments, strategic game management telemetries, and athletic governance.</p>
        </div>
      </div>
      
      <p class="text-xs text-slate-400 pt-2">
        Daily prices are published only when two sources agree, in line with our <a href="<?= $basePrefix ?>/editorial-policy" class="text-emerald-400 font-semibold hover:underline">Editorial &amp; Fact-Checking Policy</a>.
      </p>
    </section>

    <!-- Contact & Communications Channels -->
    <section class="space-y-4 pt-4 border-t border-slate-800">
      <h2 class="text-lg sm:text-xl font-serif font-bold text-white flex items-center gap-2">
        <i data-lucide="mail-check" class="w-5 h-5 text-emerald-400"></i> Contact the Newsroom
      </h2>

      <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <div class="p-4 rounded-2xl bg-slate-950/80 border border-slate-800 space-y-1">
          <span class="text-[11px] font-bold text-slate-400 uppercase tracking-wider">General Editorial Desk</span>
          <p><a href="mailto:editorial@omniwiremedia.com" class="text-xs font-mono text-emerald-400 hover:underline">editorial@omniwiremedia.com</a></p>
        </div>
        <div class="p-4 rounded-2xl bg-slate-950/80 border border-slate-800 space-y-1">
          <span class="text-[11px] font-bold text-slate-400 uppercase tracking-wider">Corrections &amp; Audit</span>
          <p><a href="mailto:editorial@omniwiremedia.com?subject=Correction" class="text-xs font-mono text-emerald-400 hover:underline">editorial@omniwiremedia.com (Subject: Correction)</a></p>
        </div>
        <div class="p-4 rounded-2xl bg-slate-950/80 border border-slate-800 space-y-1">
          <span class="text-[11px] font-bold text-slate-400 uppercase tracking-wider">Confidential News Tips</span>
          <p><a href="mailto:editorial@omniwiremedia.com?subject=News%20Tip" class="text-xs font-mono text-emerald-400 hover:underline">editorial@omniwiremedia.com (Subject: News Tip)</a></p>
        </div>
        <div class="p-4 rounded-2xl bg-slate-950/80 border border-slate-800 space-y-1">
          <span class="text-[11px] font-bold text-slate-400 uppercase tracking-wider">Contact the Desk</span>
          <p><a href="https://omniwiremedia.com/contact-us" target="_blank" rel="noopener noreferrer" class="text-xs font-mono text-emerald-400 hover:underline"></a></p>
        </div>
      </div>

      <div class="p-4 rounded-2xl bg-slate-950/60 border border-slate-800/80 flex items-center gap-3 text-xs text-slate-400">
        <i data-lucide="map-pin" class="w-4 h-4 text-emerald-400 shrink-0"></i>
        <span><strong>Newsroom Operations:</strong> OmniWire Media Operations Center &bull; Hyderabad, Pakistan &bull; Global Digital News Division</span>
      </div>

      <p class="text-[11px] text-slate-500 italic">
        Commercial and promotional queries are addressed separately. Editorial choices are conducted autonomously without influence from commercial relationships.
      </p>
    </section>

  </div>
</div>
