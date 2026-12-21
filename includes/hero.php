<?php
// includes/hero.php
?>
<style>
.hero-section {
  --bg-surface: #0b0f17;
  --bg-elevated: rgba(17, 24, 39, 0.72);
  --line-subtle: rgba(148, 163, 184, 0.16);
  --line-strong: rgba(226, 232, 240, 0.28);
  --text-primary: #f8fafc;
  --text-secondary: #cbd5e1;
  --text-muted: #94a3b8;
  --accent: #60a5fa;
  --accent-emerald: #34d399;

  position: relative;
  color: var(--text-primary);
  padding: 72px 24px 56px;
  font-family: 'Inter', system-ui, -apple-system, BlinkMacSystemFont, sans-serif;
  overflow: hidden;
}

.hero-section::before {
  content: "";
  position: absolute;
  inset: -120px auto auto 50%;
  transform: translateX(-50%);
  width: min(1100px, 95vw);
  height: 420px;
  background: radial-gradient(ellipse at center, rgba(96, 165, 250, 0.09) 0%, rgba(11, 15, 23, 0) 70%);
  pointer-events: none;
}

.hero-container {
  position: relative;
  max-width: 1220px;
  margin: 0 auto;
}

.hero-eyebrow {
  display: flex;
  align-items: center;
  justify-content: space-between;
  gap: 16px;
  padding-bottom: 18px;
  margin-bottom: 44px;
  border-bottom: 1px solid var(--line-subtle);
  font-size: 0.78rem;
  letter-spacing: 0.14em;
  text-transform: uppercase;
  color: var(--text-muted);
  flex-wrap: wrap;
}

.hero-status {
  display: inline-flex;
  align-items: center;
  gap: 9px;
  color: var(--text-secondary);
  letter-spacing: 0.04em;
  text-transform: none;
}

.hero-status-dot {
  width: 7px;
  height: 7px;
  border-radius: 50%;
  background: var(--accent-emerald);
  box-shadow: 0 0 0 4px rgba(52, 211, 153, 0.14);
}

.hero-grid {
  display: grid;
  grid-template-columns: minmax(0, 1.25fr) minmax(0, 0.75fr);
  gap: 64px;
  align-items: center;
}

.hero-title {
  margin: 0 0 24px;
  font-size: clamp(2.4rem, 4.8vw, 4.1rem);
  line-height: 1.03;
  font-weight: 600;
  letter-spacing: -0.035em;
  color: var(--text-primary);
}

.hero-title em {
  font-style: normal;
  color: var(--accent);
  font-weight: 500;
}

.hero-lead {
  margin: 0 0 32px;
  max-width: 54ch;
  font-size: 1.08rem;
  line-height: 1.65;
  color: var(--text-secondary);
  font-weight: 400;
}

.hero-lead strong {
  color: var(--text-primary);
  font-weight: 600;
}

.hero-pillars {
  display: grid;
  grid-template-columns: repeat(3, minmax(0, 1fr));
  border-top: 1px solid var(--line-subtle);
  border-bottom: 1px solid var(--line-subtle);
  margin-bottom: 34px;
}

.hero-pillar {
  padding: 16px 18px 16px 0;
}

.hero-pillar + .hero-pillar {
  padding-left: 18px;
  border-left: 1px solid var(--line-subtle);
}

.hero-pillar-num {
  display: block;
  font-size: 0.72rem;
  letter-spacing: 0.14em;
  color: var(--text-muted);
  margin-bottom: 4px;
}

.hero-pillar-title {
  font-size: 0.92rem;
  font-weight: 500;
  color: var(--text-primary);
}

.hero-actions {
  display: flex;
  align-items: center;
  gap: 20px;
  flex-wrap: wrap;
}

.hero-cta-primary {
  display: inline-flex;
  align-items: center;
  gap: 10px;
  padding: 14px 26px;
  border-radius: 2px;
  background: var(--text-primary);
  color: #090d14;
  font-size: 0.94rem;
  font-weight: 600;
  text-decoration: none;
  transition: transform 0.2s ease, background-color 0.2s ease;
}

.hero-cta-primary:hover {
  background: #e2e8f0;
  transform: translateY(-1px);
}

.hero-cta-secondary {
  display: inline-flex;
  align-items: center;
  gap: 8px;
  padding: 13px 4px;
  color: var(--text-secondary);
  font-size: 0.94rem;
  font-weight: 500;
  text-decoration: none;
  border-bottom: 1px solid var(--line-strong);
  transition: color 0.2s ease, border-color 0.2s ease;
}

.hero-cta-secondary:hover {
  color: var(--text-primary);
  border-color: var(--accent);
}

/* Architektonisches Logo-Feld */
.hero-mark-panel {
  position: relative;
  padding: 44px 36px;
  border: 1px solid var(--line-subtle);
  background: linear-gradient(180deg, rgba(17, 24, 39, 0.78) 0%, rgba(11, 15, 23, 0.45) 100%);
  backdrop-filter: blur(8px);
}

.hero-mark-panel::before,
.hero-mark-panel::after {
  content: "";
  position: absolute;
  width: 14px;
  height: 14px;
  border-color: var(--line-strong);
  pointer-events: none;
}

.hero-mark-panel::before {
  top: -1px;
  left: -1px;
  border-top: 1px solid;
  border-left: 1px solid;
}

.hero-mark-panel::after {
  bottom: -1px;
  right: -1px;
  border-bottom: 1px solid;
  border-right: 1px solid;
}

.hero-mark-caption {
  display: flex;
  justify-content: space-between;
  font-size: 0.7rem;
  letter-spacing: 0.14em;
  text-transform: uppercase;
  color: var(--text-muted);
  margin-bottom: 28px;
}

.hero-img {
  width: 100%;
  max-height: 270px;
  object-fit: contain;
  display: block;
  margin: 0 auto 28px;
}

.hero-mark-meta {
  display: flex;
  justify-content: space-between;
  gap: 12px;
  padding-top: 16px;
  border-top: 1px solid var(--line-subtle);
  font-size: 0.8rem;
  color: var(--text-muted);
}

.hero-mark-meta strong {
  color: var(--text-secondary);
  font-weight: 500;
}

/* Untere Kennzahlen-Leiste */
.hero-metrics {
  display: grid;
  grid-template-columns: repeat(4, minmax(0, 1fr));
  margin-top: 56px;
  border-top: 1px solid var(--line-subtle);
}

.hero-metric {
  padding: 20px 20px 8px 0;
}

.hero-metric + .hero-metric {
  padding-left: 20px;
  border-left: 1px solid var(--line-subtle);
}

.hero-metric-label {
  display: block;
  font-size: 0.72rem;
  letter-spacing: 0.12em;
  text-transform: uppercase;
  color: var(--text-muted);
  margin-bottom: 6px;
}

.hero-metric-value {
  font-size: 0.96rem;
  font-weight: 500;
  color: var(--text-primary);
}

.hero-metric-value.is-accent {
  color: var(--accent-emerald);
}

.image-fallback {
  color: var(--text-muted);
  font-size: 0.9rem;
  text-align: center;
  padding: 40px 16px;
}

@media (max-width: 980px) {
  .hero-grid {
    grid-template-columns: 1fr;
    gap: 40px;
  }

  .hero-mark-panel {
    max-width: 460px;
  }

  .hero-metrics {
    grid-template-columns: repeat(2, minmax(0, 1fr));
  }

  .hero-metric:nth-child(3) {
    padding-left: 0;
    border-left: none;
  }
}

@media (max-width: 640px) {
  .hero-section {
    padding: 44px 18px 40px;
  }

  .hero-pillars {
    grid-template-columns: 1fr;
  }

  .hero-pillar + .hero-pillar {
    padding-left: 0;
    border-left: none;
    border-top: 1px solid var(--line-subtle);
  }

  .hero-metrics {
    grid-template-columns: 1fr;
  }

  .hero-metric + .hero-metric {
    padding-left: 0;
    border-left: none;
    border-top: 1px solid var(--line-subtle);
  }
}
</style>

<section class="hero-section" aria-label="Startbereich">
  <div class="hero-container">
    <div class="hero-eyebrow">
      <span>Ingenieurbüro Idrizi · Weil der Stadt</span>
      <span class="hero-status">
        <span class="hero-status-dot" aria-hidden="true"></span>
        (in Kürze) Energie-Effizienz-Experte (BAFA / KfW)
      </span>
    </div>

    <div class="hero-grid">
      <div>
        <h1 class="hero-title">
          Energieberatung mit System.<br>
          <em>Normgerecht</em> geplant.
        </h1>

        <p class="hero-lead">
          Energieberatung und Technische Gebäudeausrüstung von M.Sc. Eng. Idrizi.
          Präzise Auslegung für Wärmepumpen, Gebäudehüllen und Energieausweise
        </p>

        <div class="hero-pillars">
          <div class="hero-pillar">
            <span class="hero-pillar-num">01</span>
            <span class="hero-pillar-title">iSFP &amp; Sanierung</span>
          </div>
          <div class="hero-pillar">
            <span class="hero-pillar-num">02</span>
            <span class="hero-pillar-title">Heizlast &amp; Abgleich</span>
          </div>
          <div class="hero-pillar">
            <span class="hero-pillar-num">03</span>
            <span class="hero-pillar-title">BAFA &amp; KfW</span>
          </div>
        </div>

        <div class="hero-actions">
          <a href="#kontakt" class="hero-cta-primary">Erstgespräch anfragen &rarr;</a>
          <a href="#rechner" class="hero-cta-secondary">Förderungen prüfen</a>
        </div>
      </div>

      <aside class="hero-mark-panel" aria-label="Markenzeichen">
        <div class="hero-mark-caption">
          <span>Marke</span>
          <span>DIN · TGA</span>
        </div>

        <img
          src="img/logo.png"
          alt="Ingenieurbüro Idrizi"
          class="hero-img"
          onerror="this.style.display='none'; this.nextElementSibling.style.display='block';"
        >
        <div class="image-fallback" style="display:none;">
          [ Wärmepumpen-Visual / CAD Simulation ]
        </div>

        <div class="hero-mark-meta">
          <span>Standort: <strong>Region Stuttgart</strong></span>
          <span>Simulation: <strong>Hottgenroth</strong></span>
        </div>
      </aside>
    </div>

    <div class="hero-metrics">
      <div class="hero-metric">
        <span class="hero-metric-label">Qualifikation</span>
        <span class="hero-metric-value">M.Sc. Eng.</span>
      </div>
      <div class="hero-metric">
        <span class="hero-metric-label">Berechnung</span>
        <span class="hero-metric-value">Hottgenroth CAD</span>
      </div>
      <div class="hero-metric">
        <span class="hero-metric-label">Regelwerk</span>
        <span class="hero-metric-value">DIN EN 12831 / 18599</span>
      </div>
      <div class="hero-metric">
        <span class="hero-metric-label">Förderung</span>
        <span class="hero-metric-value is-accent">Bis zu 50–80 % Zuschuss</span>
      </div>
    </div>
  </div>
</section>
