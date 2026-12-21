<?php
// includes/kontakt.php
$statusSuccess = isset($_GET['gesendet']) && $_GET['gesendet'] === 'success';
$errorCode = $_GET['fehler'] ?? '';

$statusMessage = '';
$statusType = '';

if ($statusSuccess) {
    $statusType = 'success';
    $statusMessage = 'Ihre Anfrage wurde erfolgreich übermittelt. Wir melden uns zeitnah mit einer Ersteinschätzung.';
} elseif ($errorCode === 'felder') {
    $statusType = 'error';
    $statusMessage = 'Bitte füllen Sie alle Pflichtfelder (Name, E-Mail und Objektbeschreibung) vollständig aus.';
} elseif ($errorCode === 'mail') {
    $statusType = 'error';
    $statusMessage = 'Bitte prüfen Sie Ihre E-Mail-Adresse – das Format scheint nicht gültig zu sein.';
} elseif ($errorCode === 'senden') {
    $statusType = 'error';
    $statusMessage = 'Der Versand konnte technisch nicht bestätigt werden. Bitte versuchen Sie es erneut oder schreiben Sie direkt an info@ing-idrizi.de.';
}
?>
<section id="kontakt" class="relative py-24 border-b border-slate-800/70 bg-[#090d14] text-slate-100">
  <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">

    <!-- Kopfzeile -->
    <div class="flex flex-col md:flex-row md:items-end md:justify-between gap-6 pb-8 mb-10 border-b border-slate-800/80">
      <div class="space-y-2">
        <div class="text-xs font-mono-tech uppercase tracking-[0.18em] text-slate-400">
          Projektanfrage · Weil der Stadt &amp; Region
        </div>
        <h2 class="text-3xl sm:text-4xl font-semibold tracking-tight text-white">
          Starten Sie Ihr Sanierungsvorhaben.
        </h2>
      </div>
      <p class="text-sm text-slate-400 max-w-sm leading-relaxed">
        Strukturierte schriftliche Anfrage für eine fundierte, unverbindliche Ersteinschätzung.
      </p>
    </div>

    <div class="border border-slate-800/80 bg-[#0b1019]/90 p-6 sm:p-10">

      <!-- Server-/Redirect-Feedback (nach send.php) -->
      <?php if ($statusMessage !== ''): ?>
        <div
          role="alert"
          aria-live="polite"
          class="mb-8 px-4 py-3.5 border text-sm flex items-start gap-3 <?php
            echo $statusType === 'success'
              ? 'border-emerald-500/40 bg-emerald-950/35 text-emerald-200'
              : 'border-amber-500/40 bg-amber-950/30 text-amber-200';
          ?>"
        >
          <span class="mt-0.5 font-mono-tech text-xs uppercase tracking-wider shrink-0">
            <?php echo $statusType === 'success' ? '[OK]' : '[HINWEIS]'; ?>
          </span>
          <span><?php echo htmlspecialchars($statusMessage, ENT_QUOTES, 'UTF-8'); ?></span>
        </div>
      <?php endif; ?>

      <!-- Clientseitige Fehlerübersicht bei fehlenden Angaben -->
      <div
        id="form-feedback"
        role="alert"
        aria-live="polite"
        class="hidden mb-8 px-4 py-3.5 border border-amber-500/40 bg-amber-950/30 text-amber-200 text-sm"
      ></div>

      <form id="contact-form" action="send.php" method="POST" novalidate class="space-y-6">
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
          <div>
            <label for="name" class="block text-xs font-mono-tech uppercase tracking-[0.12em] text-slate-300 mb-2">
              Vor- &amp; Nachname *
            </label>
            <input
              id="name"
              type="text"
              name="name"
              required
              autocomplete="name"
              class="w-full bg-[#090e17] border border-slate-800 px-3.5 py-2.5 text-sm text-white placeholder-slate-600 focus:outline-none focus:border-sky-400 transition-colors"
            >
            <p class="field-error hidden mt-1.5 text-xs text-amber-300"></p>
          </div>

          <div>
            <label for="email" class="block text-xs font-mono-tech uppercase tracking-[0.12em] text-slate-300 mb-2">
              E-Mail-Adresse *
            </label>
            <input
              id="email"
              type="email"
              name="email"
              required
              autocomplete="email"
              class="w-full bg-[#090e17] border border-slate-800 px-3.5 py-2.5 text-sm text-white placeholder-slate-600 focus:outline-none focus:border-sky-400 transition-colors"
            >
            <p class="field-error hidden mt-1.5 text-xs text-amber-300"></p>
          </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
          <div>
            <label for="telefon" class="block text-xs font-mono-tech uppercase tracking-[0.12em] text-slate-300 mb-2">
              Telefonnummer <span class="text-slate-500 normal-case">(optional)</span>
            </label>
            <input
              id="telefon"
              type="tel"
              name="telefon"
              autocomplete="tel"
              class="w-full bg-[#090e17] border border-slate-800 px-3.5 py-2.5 text-sm text-white placeholder-slate-600 focus:outline-none focus:border-sky-400 transition-colors"
            >
          </div>

          <div>
            <label for="leistung" class="block text-xs font-mono-tech uppercase tracking-[0.12em] text-slate-300 mb-2">
              Gewünschte Leistung
            </label>
            <select
              id="leistung"
              name="leistung"
              class="w-full bg-[#090e17] border border-slate-800 px-3.5 py-2.5 text-sm text-white focus:outline-none focus:border-sky-400 transition-colors"
            >
              <option value="Heizlastberechnung">Raumweise Heizlastberechnung</option>
              <option value="iSFP Energieberatung">iSFP Energieberatung</option>
              <option value="Förderantragstellung">Förderantragstellung BAFA / KfW</option>
              <option value="Gesamtanfrage">Gesamtanfrage / Sonstiges</option>
            </select>
          </div>
        </div>

        <div>
          <label for="nachricht" class="block text-xs font-mono-tech uppercase tracking-[0.12em] text-slate-300 mb-2">
            Details zum Objekt / Ihr Anliegen *
          </label>
          <textarea
            id="nachricht"
            name="nachricht"
            rows="4"
            required
            placeholder="z. B. Einfamilienhaus in Weil der Stadt, Baujahr, geplanter Wärmepumpentausch..."
            class="w-full bg-[#090e17] border border-slate-800 px-3.5 py-2.5 text-sm text-white placeholder-slate-600 focus:outline-none focus:border-sky-400 transition-colors"
          ></textarea>
          <p class="field-error hidden mt-1.5 text-xs text-amber-300"></p>
        </div>

        <div class="pt-4 border-t border-slate-800/80 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
          <span class="text-xs text-slate-400">
            Vertrauliche Bearbeitung gemäß Datenschutzerklärung.
          </span>

          <button
            type="submit"
            id="submit-btn"
            class="px-6 py-3 text-sm font-medium text-[#090d14] bg-slate-100 hover:bg-white transition-colors inline-flex items-center justify-center gap-2 cursor-pointer disabled:opacity-60"
          >
            <span id="submit-label">Anfrage absenden</span>
            <span aria-hidden="true">&rarr;</span>
          </button>
        </div>
      </form>
    </div>
  </div>
</section>

<script>
  (function () {
    const form = document.getElementById('contact-form');
    const feedback = document.getElementById('form-feedback');
    const submitBtn = document.getElementById('submit-btn');
    const submitLabel = document.getElementById('submit-label');

    if (/[?&](gesendet|fehler)=/.test(window.location.search)) {
      const section = document.getElementById('kontakt');
      if (section) {
        section.scrollIntoView({ behavior: 'smooth', block: 'start' });
      }
    }

    function setFieldError(input, message) {
      const errEl = input.parentElement.querySelector('.field-error');
      input.setAttribute('aria-invalid', message ? 'true' : 'false');
      input.classList.toggle('border-amber-500/70', Boolean(message));
      input.classList.toggle('border-slate-800', !message);
      if (errEl) {
        errEl.textContent = message || '';
        errEl.classList.toggle('hidden', !message);
      }
    }

    if (!form) return;

    form.addEventListener('submit', function (e) {
      const nameInput = document.getElementById('name');
      const emailInput = document.getElementById('email');
      const msgInput = document.getElementById('nachricht');
      const errors = [];

      setFieldError(nameInput, '');
      setFieldError(emailInput, '');
      setFieldError(msgInput, '');

      if (!nameInput.value.trim()) {
        setFieldError(nameInput, 'Bitte Namen angeben.');
        errors.push('Vor- & Nachname');
      }

      const emailVal = emailInput.value.trim();
      const emailOk = /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(emailVal);
      if (!emailVal) {
        setFieldError(emailInput, 'Bitte E-Mail-Adresse angeben.');
        errors.push('E-Mail-Adresse');
      } else if (!emailOk) {
        setFieldError(emailInput, 'Ungültiges E-Mail-Format.');
        errors.push('gültige E-Mail-Adresse');
      }

      if (!msgInput.value.trim()) {
        setFieldError(msgInput, 'Bitte kurz Objekt und Anliegen beschreiben.');
        errors.push('Details zum Objekt');
      }

      if (errors.length > 0) {
        e.preventDefault();
        feedback.textContent = 'Fehlende oder ungültige Angaben: ' + errors.join(', ') + '.';
        feedback.classList.remove('hidden');
        const firstInvalid = form.querySelector('[aria-invalid="true"]');
        if (firstInvalid) firstInvalid.focus();
        return;
      }

      feedback.classList.add('hidden');
      if (submitBtn && submitLabel) {
        submitBtn.disabled = true;
        submitLabel.textContent = 'Wird gesendet…';
      }
    });
  })();
</script>
