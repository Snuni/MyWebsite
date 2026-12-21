<?php
// includes/rechner.php
?>
<section id="rechner" class="relative py-24 border-b border-slate-800/70 bg-[#090d14] text-slate-100">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

    <!-- Kopfzeile -->
    <div class="flex flex-col lg:flex-row lg:items-end lg:justify-between gap-6 pb-8 mb-10 border-b border-slate-800/80">
      <div class="space-y-2">
        <div class="text-xs font-mono-tech uppercase tracking-[0.18em] text-slate-400">
          Förderarchitektur · Orientierung
        </div>
        <h2 class="text-3xl sm:text-4xl font-semibold tracking-tight text-white">
          Klarheit vor dem Antrag.
        </h2>
      </div>

      <!-- Visueller 3-Schritte-Fluss (SVG) -->
      <div class="flex items-center gap-3 text-xs font-mono-tech text-slate-400" aria-hidden="true">
        <span class="px-2.5 py-1 border border-slate-800 bg-[#0b1019] text-slate-200">1. Bestand</span>
        <svg class="w-5 h-3 text-slate-600" viewBox="0 0 20 12" fill="none">
          <path d="M1 6H18M14 2L18 6L14 10" stroke="currentColor" stroke-width="1.2"/>
        </svg>
        <span class="px-2.5 py-1 border border-slate-800 bg-[#0b1019] text-sky-400">2. Nachweis</span>
        <svg class="w-5 h-3 text-slate-600" viewBox="0 0 20 12" fill="none">
          <path d="M1 6H18M14 2L18 6L14 10" stroke="currentColor" stroke-width="1.2"/>
        </svg>
        <span class="px-2.5 py-1 border border-emerald-500/30 bg-emerald-500/5 text-emerald-400">3. Zuschuss</span>
      </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 border border-slate-800/80 bg-[#0b1019]/90">

      <!-- Linke Spalte: Visuelle Vorhaben-Auswahl -->
      <div class="lg:col-span-7 p-6 sm:p-8 border-b lg:border-b-0 lg:border-r border-slate-800/80 flex flex-col justify-between gap-6">
        <div class="grid sm:grid-cols-3 border-t border-l border-slate-800/80" id="project-options" role="tablist" aria-label="Sanierungsvorhaben">
          <button
            type="button"
            role="tab"
            aria-selected="true"
            onclick="setProject('isfp')"
            id="btn-isfp"
            class="project-tab text-left p-5 border-r border-b border-slate-800/80 bg-[#101929] transition-colors cursor-pointer"
          >
            <div class="flex items-center justify-between mb-4">
              <span class="text-[11px] font-mono-tech text-sky-400">01</span>
              <svg class="w-5 h-5 text-sky-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                <path d="M4 19h16M7 15V9m5 6V5m5 10v-3"/>
              </svg>
            </div>
            <div class="text-sm font-semibold text-white">iSFP-Fahrplan</div>
            <div class="text-xs text-slate-400 mt-1">Maßnahmenfolge</div>
          </button>

          <button
            type="button"
            role="tab"
            aria-selected="false"
            onclick="setProject('massnahmen')"
            id="btn-massnahmen"
            class="project-tab text-left p-5 border-r border-b border-slate-800/80 bg-transparent hover:bg-[#0e1522] transition-colors cursor-pointer"
          >
            <div class="flex items-center justify-between mb-4">
              <span class="text-[11px] font-mono-tech text-slate-500">02</span>
              <svg class="w-5 h-5 text-slate-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                <path d="M3 11l9-7 9 7v9a1 1 0 0 1-1 1h-5v-6h-6v6H4a1 1 0 0 1-1-1v-9z"/>
              </svg>
            </div>
            <div class="text-sm font-semibold text-white">Einzelmaßnahmen</div>
            <div class="text-xs text-slate-400 mt-1">Hülle &amp; Bauteile</div>
          </button>

          <button
            type="button"
            role="tab"
            aria-selected="false"
            onclick="setProject('waermepumpe')"
            id="btn-waermepumpe"
            class="project-tab text-left p-5 border-r border-b border-slate-800/80 bg-transparent hover:bg-[#0e1522] transition-colors cursor-pointer"
          >
            <div class="flex items-center justify-between mb-4">
              <span class="text-[11px] font-mono-tech text-slate-500">03</span>
              <svg class="w-5 h-5 text-slate-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                <circle cx="12" cy="12" r="3"/>
                <path d="M12 2v3m0 14v3M4.9 4.9l2.1 2.1m10 10 2.1 2.1M2 12h3m14 0h3M4.9 19.1l2.1-2.1m10-10 2.1-2.1"/>
              </svg>
            </div>
            <div class="text-sm font-semibold text-white">Wärmepumpe</div>
            <div class="text-xs text-slate-400 mt-1">System &amp; Abgleich</div>
          </button>
        </div>

        <!-- Mini-Leiste statt Textblock -->
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 text-xs">
          <div class="px-3.5 py-2.5 border border-slate-800/80 bg-[#090e17] flex items-center gap-2.5">
            <span class="w-1.5 h-1.5 rounded-full bg-sky-400 shrink-0"></span>
            <span class="text-slate-300">Richtlinien-dynamisch</span>
          </div>
          <div class="px-3.5 py-2.5 border border-slate-800/80 bg-[#090e17] flex items-center gap-2.5">
            <span class="w-1.5 h-1.5 rounded-full bg-sky-400 shrink-0"></span>
            <span class="text-slate-300">Keine starren Euro-Versprechen</span>
          </div>
          <div class="px-3.5 py-2.5 border border-slate-800/80 bg-[#090e17] flex items-center gap-2.5">
            <span class="w-1.5 h-1.5 rounded-full bg-emerald-400 shrink-0"></span>
            <span class="text-slate-300">Antragsreife Nachweise</span>
          </div>
        </div>
      </div>

      <!-- Rechte Spalte: Dezenter Bildanker + verdichtete Einordnung -->
      <div class="lg:col-span-5 bg-[#090e17] flex flex-col justify-between overflow-hidden">
        <div>
          <!-- Dezenter Bildanker mit Übergang in die Fläche -->
          <div class="relative aspect-[21/9] w-full overflow-hidden border-b border-slate-800/80 bg-[#0b1019]">
            <img
              id="calc-visual"
              src="img/leistung-isfp.jpg"
              alt="Sanierungsfahrplan und Grundriss"
              class="h-full w-full object-cover opacity-65 transition-opacity duration-300"
              onerror="this.style.opacity='0.15';"
            >
            <div class="pointer-events-none absolute inset-0 bg-gradient-to-t from-[#090e17] via-[#090e17]/35 to-transparent"></div>
            <div class="absolute bottom-2.5 left-6 right-6 flex items-center justify-between text-[10px] font-mono-tech uppercase tracking-[0.16em] text-slate-300">
              <span>Profil</span>
              <span id="calc-badge" class="text-emerald-400">Hebel · Roadmap</span>
            </div>
          </div>

          <div class="p-6 sm:p-8 space-y-5">
            <div>
              <h3 id="calc-title" class="text-xl font-semibold text-white">iSFP-Fahrplan</h3>
              <p id="calc-summary" class="text-sm text-slate-400 mt-1.5">
                Strukturierte Sanierungsreihenfolge als Basis für Folgeförderungen.
              </p>
            </div>

            <!-- Ruhige Visualisierung statt Zahlen-Versprechen -->
            <div class="space-y-3 pt-1">
              <div>
                <div class="flex justify-between text-[11px] font-mono-tech text-slate-400 mb-1.5">
                  <span>Technische Tiefe</span>
                  <span id="bar-tech-label" class="text-slate-200">Gebäudeanalyse</span>
                </div>
                <div class="h-1.5 w-full bg-slate-800/90 overflow-hidden">
                  <div id="bar-tech" class="h-full bg-sky-400 transition-all duration-300" style="width: 65%;"></div>
                </div>
              </div>

              <div>
                <div class="flex justify-between text-[11px] font-mono-tech text-slate-400 mb-1.5">
                  <span>Förder-Relevanz</span>
                  <span id="bar-fund-label" class="text-emerald-400">Aktuelle Richtlinie prüfen</span>
                </div>
                <div class="h-1.5 w-full bg-slate-800/90 overflow-hidden">
                  <div id="bar-fund" class="h-full bg-emerald-400/80 transition-all duration-300" style="width: 75%;"></div>
                </div>
              </div>
            </div>
          </div>
        </div>

        <div class="px-6 sm:px-8 py-5 border-t border-slate-800/80 flex items-center justify-between gap-4">
          <span id="calc-norm" class="text-[11px] font-mono-tech text-slate-500">Vor-Ort · Merkblatt</span>
          <a href="#kontakt" class="px-5 py-2.5 text-sm font-medium text-[#090d14] bg-slate-100 hover:bg-white transition-colors shrink-0">
            Einschätzung anfragen &rarr;
          </a>
        </div>
      </div>

    </div>
  </div>
</section>

<script>
  function setProject(type) {
    const map = {
      isfp: {
        img: 'img/leistung-isfp.jpg',
        alt: 'Sanierungsfahrplan und Grundriss',
        badge: 'Hebel · Roadmap',
        title: 'iSFP-Fahrplan',
        summary: 'Strukturierte Sanierungsreihenfolge als Basis für Folgeförderungen.',
        techLabel: 'Gebäudeanalyse',
        techWidth: '65%',
        fundLabel: 'Aktuelle Richtlinie prüfen',
        fundWidth: '75%',
        norm: 'Vor-Ort · Merkblatt'
      },
      massnahmen: {
        img: 'img/leistung-baubegleitung.jpg',
        alt: 'Gebäudehülle und Ausführung vor Ort',
        badge: 'Hülle · Bauphysik',
        title: 'Einzelmaßnahmen',
        summary: 'Gezielte Eingriffe an Fassade, Dach oder Fenstern mit Anschlussprüfung.',
        techLabel: 'Bauteil & Detail',
        techWidth: '80%',
        fundLabel: 'Programmabhängig',
        fundWidth: '65%',
        norm: 'Detailplanung · Nachweis'
      },
      waermepumpe: {
        img: 'img/leistung-heizlast.jpg',
        alt: 'Wärmepumpe und hydraulische Verteilung',
        badge: 'TGA · Auslegung',
        title: 'Wärmepumpe',
        summary: 'Heizlast, Hydraulik und Systemtemperaturen sauber aufeinander abgestimmt.',
        techLabel: 'DIN EN 12831 · Abgleich',
        techWidth: '95%',
        fundLabel: 'Bonus- & Stichtagsabhängig',
        fundWidth: '85%',
        norm: 'Heizlast · Hydraulik'
      }
    };

    const item = map[type] || map.isfp;

    ['isfp', 'massnahmen', 'waermepumpe'].forEach((key) => {
      const btn = document.getElementById('btn-' + key);
      const active = key === type;
      btn.setAttribute('aria-selected', active ? 'true' : 'false');
      btn.classList.toggle('bg-[#101929]', active);
      btn.classList.toggle('bg-transparent', !active);

      const num = btn.querySelector('span');
      const icon = btn.querySelector('svg');
      if (num) {
        num.classList.toggle('text-sky-400', active);
        num.classList.toggle('text-slate-500', !active);
      }
      if (icon) {
        icon.classList.toggle('text-sky-400', active);
        icon.classList.toggle('text-slate-400', !active);
      }
    });

    const visual = document.getElementById('calc-visual');
    visual.style.opacity = '0.2';
    visual.src = item.img;
    visual.alt = item.alt;
    visual.onload = () => {
      visual.style.opacity = '0.65';
    };

    document.getElementById('calc-badge').textContent = item.badge;
    document.getElementById('calc-title').textContent = item.title;
    document.getElementById('calc-summary').textContent = item.summary;
    document.getElementById('bar-tech-label').textContent = item.techLabel;
    document.getElementById('bar-tech').style.width = item.techWidth;
    document.getElementById('bar-fund-label').textContent = item.fundLabel;
    document.getElementById('bar-fund').style.width = item.fundWidth;
    document.getElementById('calc-norm').textContent = item.norm;
  }
</script>
