<?php
// includes/leistungen.php
?>
<section id="leistungen" class="relative py-24 border-b border-slate-800/70 bg-[#090d14] text-slate-100">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

    <!-- Kopfzeile im Editorial-Stil -->
    <div class="flex flex-col lg:flex-row lg:items-end lg:justify-between gap-6 pb-8 mb-12 border-b border-slate-800/80">
      <div class="space-y-3 max-w-2xl">
        <div class="text-xs font-mono-tech uppercase tracking-[0.18em] text-slate-400">
          Leistungsspektrum · TGA &amp; Energieberatung
        </div>
        <h2 class="text-3xl sm:text-4xl font-semibold tracking-tight text-white">
          Ingenieurdienstleistungen nach Maß
        </h2>
      </div>
      <p class="text-sm sm:text-base text-slate-400 max-w-md leading-relaxed">
        Präzise Vorbereitung, normgerechte Auslegung und dokumentierte Umsetzung für Wohngebäude.
      </p>
    </div>

    <!-- 3 Leistungen mit Bildstreifen & Haarlinien -->
    <div class="grid grid-cols-1 md:grid-cols-3 border-t border-l border-slate-800/80 bg-slate-950/50">

      <!-- 01 iSFP -->
      <article class="group flex flex-col justify-between border-r border-b border-slate-800/80 bg-[#0b1019]/90 transition-colors duration-300 hover:bg-[#0f1623]">
        <div>
          <div class="relative aspect-[16/9] w-full overflow-hidden border-b border-slate-800/80 bg-gradient-to-br from-slate-900 via-[#0d1524] to-slate-950">
            <img
              src="img/leistung-isfp.jpg"
              alt="Individueller Sanierungsfahrplan – Architektur und Gebäudekonzept"
              class="h-full w-full object-cover opacity-80 transition-transform duration-500 group-hover:scale-[1.03]"
              onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';"
            >
            <div class="hidden h-full w-full items-end justify-between p-4 text-[11px] font-mono-tech uppercase tracking-[0.16em] text-slate-500 bg-[radial-gradient(circle_at_top_right,rgba(96,165,250,0.14),transparent_60%)]">
              <span>Planung · iSFP</span>
              <span>01</span>
            </div>
            <div class="pointer-events-none absolute inset-0 bg-gradient-to-t from-[#0b1019] via-transparent to-transparent"></div>
            <span class="absolute top-3 left-3 px-2.5 py-1 text-[11px] font-mono-tech tracking-[0.14em] text-slate-200 bg-slate-950/80 border border-slate-700/70">
              01
            </span>
          </div>

          <div class="p-6 sm:p-7 space-y-3">
            <div class="text-[11px] font-mono-tech uppercase tracking-[0.14em] text-sky-400/90">
              Fahrplan &amp; Hülle
            </div>
            <h3 class="text-lg font-semibold text-white leading-snug">
              Individueller Sanierungsfahrplan (iSFP)
            </h3>
            <p class="text-sm text-slate-400 leading-relaxed">
              Strukturierte Vor-Ort-Analyse für Wohngebäude mit priorisierten Maßnahmen für Dämmung, Anlagentechnik und Effizienz – als Grundlage für den iSFP-Bonus.
            </p>
          </div>
        </div>

        <div class="px-6 sm:px-7 py-4 border-t border-slate-800/80 flex items-center justify-between gap-3 text-xs font-mono-tech">
          <span class="text-slate-400">BAFA-gestützt</span>
          <span class="text-emerald-400 font-medium">bis 650 € Zuschuss</span>
        </div>
      </article>

      <!-- 02 Heizlastberechnung -->
      <article class="group flex flex-col justify-between border-r border-b border-slate-800/80 bg-[#0b1019]/90 transition-colors duration-300 hover:bg-[#0f1623]">
        <div>
          <div class="relative aspect-[16/9] w-full overflow-hidden border-b border-slate-800/80 bg-gradient-to-br from-slate-900 via-[#0d1524] to-slate-950">
            <img
              src="img/leistung-heizlast.jpg"
              alt="Raumweise Heizlastberechnung – TGA und Wärmepumpen-Auslegung"
              class="h-full w-full object-cover opacity-80 transition-transform duration-500 group-hover:scale-[1.03]"
              onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';"
            >
            <div class="hidden h-full w-full items-end justify-between p-4 text-[11px] font-mono-tech uppercase tracking-[0.16em] text-slate-500 bg-[radial-gradient(circle_at_top_right,rgba(96,165,250,0.14),transparent_60%)]">
              <span>Simulation · CAD</span>
              <span>02</span>
            </div>
            <div class="pointer-events-none absolute inset-0 bg-gradient-to-t from-[#0b1019] via-transparent to-transparent"></div>
            <span class="absolute top-3 left-3 px-2.5 py-1 text-[11px] font-mono-tech tracking-[0.14em] text-slate-200 bg-slate-950/80 border border-slate-700/70">
              02
            </span>
          </div>

          <div class="p-6 sm:p-7 space-y-3">
            <div class="text-[11px] font-mono-tech uppercase tracking-[0.14em] text-sky-400/90">
              DIN EN 12831 · Abgleich
            </div>
            <h3 class="text-lg font-semibold text-white leading-snug">
              Raumweise Heizlastberechnung
            </h3>
            <p class="text-sm text-slate-400 leading-relaxed">
              Erfassung von Raumgeometrien, Bauteilaufbauten und U-Werten für eine belastbare Auslegung von Wärmepumpen, Pufferspeicher und Heizflächen.
            </p>
          </div>
        </div>

        <div class="px-6 sm:px-7 py-4 border-t border-slate-800/80 flex items-center justify-between gap-3 text-xs font-mono-tech">
          <span class="text-slate-400">Hydraulik &amp; Auslegung</span>
          <span class="text-emerald-400 font-medium">förderfähig</span>
        </div>
      </article>

      <!-- 03 Baubegleitung -->
      <article class="group flex flex-col justify-between border-r border-b border-slate-800/80 bg-[#0b1019]/90 transition-colors duration-300 hover:bg-[#0f1623]">
        <div>
          <div class="relative aspect-[16/9] w-full overflow-hidden border-b border-slate-800/80 bg-gradient-to-br from-slate-900 via-[#0d1524] to-slate-950">
            <img
              src="img/leistung-baubegleitung.jpg"
              alt="Baubegleitung – Qualitätsprüfung und Nachweisführung"
              class="h-full w-full object-cover opacity-80 transition-transform duration-500 group-hover:scale-[1.03]"
              onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';"
            >
            <div class="hidden h-full w-full items-end justify-between p-4 text-[11px] font-mono-tech uppercase tracking-[0.16em] text-slate-500 bg-[radial-gradient(circle_at_top_right,rgba(96,165,250,0.14),transparent_60%)]">
              <span>Nachweis · Vor Ort</span>
              <span>03</span>
            </div>
            <div class="pointer-events-none absolute inset-0 bg-gradient-to-t from-[#0b1019] via-transparent to-transparent"></div>
            <span class="absolute top-3 left-3 px-2.5 py-1 text-[11px] font-mono-tech tracking-[0.14em] text-slate-200 bg-slate-950/80 border border-slate-700/70">
              03
            </span>
          </div>

          <div class="p-6 sm:p-7 space-y-3">
            <div class="text-[11px] font-mono-tech uppercase tracking-[0.14em] text-sky-400/90">
              Qualitätssicherung
            </div>
            <h3 class="text-lg font-semibold text-white leading-snug">
              Baubegleitung
            </h3>
            <p class="text-sm text-slate-400 leading-relaxed">
              Ingenieurmäßige Begleitung der Ausführung vor Ort, Abnahme relevanter Details und lückenlose Dokumentation für KfW- und BAFA-Nachweise.
            </p>
          </div>
        </div>

        <div class="px-6 sm:px-7 py-4 border-t border-slate-800/80 flex items-center justify-between gap-3 text-xs font-mono-tech">
          <span class="text-slate-400">KfW / BAFA Nachweis</span>
          <span class="text-emerald-400 font-medium">förderfähig</span>
        </div>
      </article>

    </div>
  </div>
</section>
