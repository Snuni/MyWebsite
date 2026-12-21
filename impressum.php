<?php
// impressum.php
$pageTitle = 'Impressum – Ingenieurbüro Idrizi';
?>
<!doctype html>
<html lang="de" class="dark">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?php echo htmlspecialchars($pageTitle, ENT_QUOTES, 'UTF-8'); ?></title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="stylesheet" href="includes/hero.css">
</head>
<body class="bg-[#090d14] text-slate-100 antialiased selection:bg-sky-500/30 selection:text-white">
  <header class="border-b border-slate-800/80 bg-[#070A0F]/95 backdrop-blur">
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between gap-4">
      <a href="index.php" class="flex items-center gap-3 text-white hover:text-sky-400 transition-colors">
        <img
          src="img/logo-idrizi.png"
          alt="Ingenieurbüro Idrizi Logo"
          class="h-8 w-auto object-contain"
          onerror="this.style.display='none';"
        >
        <span class="text-xs font-mono-tech uppercase tracking-[0.18em]">Ingenieurbüro Idrizi</span>
      </a>
      <a href="index.php" class="text-xs font-mono-tech text-slate-400 hover:text-white transition-colors">
        &larr; Zur Startseite
      </a>
    </div>
  </header>

  <main class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-16 space-y-8">
    <div class="border-b border-slate-800/80 pb-6">
      <div class="text-xs font-mono-tech uppercase tracking-[0.18em] text-sky-400">Rechtliches</div>
      <h1 class="text-3xl sm:text-4xl font-semibold tracking-tight text-white mt-2">Impressum</h1>
    </div>

    <div class="grid gap-6 sm:grid-cols-2">
      <section class="border border-slate-800/80 bg-[#0b1019] p-6 space-y-2 text-sm text-slate-300 leading-relaxed">
        <h2 class="text-xs font-mono-tech uppercase tracking-[0.16em] text-slate-400">Angaben gemäß § 5 DDG</h2>
        <p class="text-white font-medium">Ingenieurbüro Idrizi</p>
        <p>
          Sinan Idrizi, M.Sc. Eng.<br>
          [Straße und Hausnummer]<br>
          71263 Weil der Stadt
        </p>
      </section>

      <section class="border border-slate-800/80 bg-[#0b1019] p-6 space-y-2 text-sm text-slate-300 leading-relaxed">
        <h2 class="text-xs font-mono-tech uppercase tracking-[0.16em] text-slate-400">Kontakt</h2>
        <p>
          E-Mail: <a href="mailto:info@ing-idrizi.de" class="text-sky-400 hover:underline">info@ing-idrizi.de</a><br>
          Web: <a href="https://www.ing-idrizi.de" class="text-sky-400 hover:underline">www.ing-idrizi.de</a>
        </p>
      </section>
    </div>

    <div class="grid gap-6 sm:grid-cols-2">
      <section class="border border-slate-800/80 bg-[#0b1019] p-6 space-y-2 text-sm text-slate-300 leading-relaxed">
        <h2 class="text-xs font-mono-tech uppercase tracking-[0.16em] text-slate-400">Umsatzsteuer-ID</h2>
        <p>Umsatzsteuer-Identifikationsnummer gemäß § 27a UStG: DE456889951</p>
      </section>

      <section class="border border-slate-800/80 bg-[#0b1019] p-6 space-y-2 text-sm text-slate-300 leading-relaxed">
        <h2 class="text-xs font-mono-tech uppercase tracking-[0.16em] text-slate-400">Verantwortlich i. S. d. § 18 Abs. 2 MStV</h2>
        <p>Sinan Idrizi, 71263 Weil der Stadt</p>
      </section>
    </div>

    <section class="border border-slate-800/80 bg-[#0b1019] p-6 space-y-2 text-sm text-slate-300 leading-relaxed">
      <h2 class="text-xs font-mono-tech uppercase tracking-[0.16em] text-slate-400">Berufliche Einordnung</h2>
      <p>
        Energieberatung und Technische Gebäudeausrüstung. Zulassungen und Listungen (z. B. Energieeffizienz-Expertenliste) werden nach finaler Freischaltung ergänzt.
      </p>
    </section>
  </main>

  <footer class="bg-[#070A0F] pt-12 pb-10 border-t border-slate-800/80 text-xs font-mono-tech text-slate-400">
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="grid md:grid-cols-3 gap-8 pb-8 border-b border-slate-800/70">
        <div class="space-y-1.5">
          <div class="text-white font-semibold font-sans tracking-wide">INGENIEURBÜRO IDRIZI</div>
          <div class="text-slate-300">Sinan Idrizi, M.Sc. Eng.</div>
          <div>Energieberater &amp; TGA-Planung</div>
          <div>Weil der Stadt · Region Stuttgart</div>
        </div>
        <div class="space-y-1.5">
          <div class="text-slate-200 font-semibold font-sans tracking-wide">KONTAKT</div>
          <div>E-Mail: <a href="mailto:info@ing-idrizi.de" class="text-slate-300 hover:text-white">info@ing-idrizi.de</a></div>
          <div>Web: <a href="https://www.ing-idrizi.de" class="text-slate-300 hover:text-white">www.ing-idrizi.de</a></div>
          <div>USt-IdNr.: DE456889951</div>
        </div>
        <div class="space-y-1.5 md:text-right">
          <div class="text-slate-200 font-semibold font-sans tracking-wide">RECHTLICHES</div>
          <div class="flex flex-col md:items-end gap-1">
            <a href="index.php" class="text-slate-300 hover:text-white">Startseite</a>
            <a href="datenschutz.php" class="text-slate-300 hover:text-white">Datenschutzerklärung</a>
          </div>
        </div>
      </div>
      <div class="pt-5 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 text-[11px] text-slate-500">
        <div>&copy; <?php echo date('Y'); ?> Ingenieurbüro Idrizi. Alle Rechte vorbehalten.</div>
        <div>Normgerechte Gebäude- &amp; Sanierungsplanung</div>
      </div>
    </div>
  </footer>
</body>
</html>
