<?php
require_once __DIR__ . '/config.php';

$pageTitle  = $pageTitle ?? ($siteConfig['name'] . ' — ' . $siteConfig['tagline']);
$activePage = $activePage ?? 'home';
$bodyClass  = $bodyClass ?? 'selection:bg-crimson selection:text-white';

function navDesktopClass(string $page, string $activePage): string {
    return ($page === $activePage) ? 'nav-link active' : 'nav-link';
}

function navMobileClass(string $page, string $activePage): string {
    return ($page === $activePage)
        ? 'bg-zinc-900/90 border-crimson/50 text-scarlet'
        : 'bg-zinc-900/40 border-white/5 text-white hover:bg-zinc-900/80 hover:border-white/15';
}
?>
<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= htmlspecialchars($pageTitle, ENT_QUOTES, 'UTF-8') ?></title>
  <script src="https://cdn.tailwindcss.com"></script>
  <script src="tailwind-config.js"></script>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=JetBrains+Mono:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@500;600;700;800&family=Space+Grotesk:wght@600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
  <link rel="stylesheet" href="style.css">
</head>
<body class="<?= htmlspecialchars($bodyClass, ENT_QUOTES, 'UTF-8') ?>">

  <!-- Header / Navbar System -->
  <header id="header" class="fixed top-0 left-0 right-0 z-50 transition-all duration-300 border-b border-white/10 bg-zinc-800/90 lg:bg-obsidian/95 backdrop-blur-xl shadow-lg">
    <div class="max-w-7xl mx-auto px-5 sm:px-8 lg:px-10">
      <div class="flex items-center justify-between py-3 sm:py-3.5">
        <!-- Brand Logo -->
        <a href="index.php" class="flex items-center z-50 group shrink-0" aria-label="Aries Music Entertainment Home">
          <div class="brand-logo-container group-hover:opacity-90">
            <img src="logo.png" alt="Aries Music Entertainment" class="brand-logo-img">
          </div>
        </a>

        <!-- Desktop Navigation -->
        <nav class="hidden lg:flex items-center gap-8">
          <a href="index.php" class="<?= navDesktopClass('home', $activePage) ?> text-zinc-300 text-xs uppercase tracking-[0.14em] font-semibold">Home</a>
          <a href="about.php" class="<?= navDesktopClass('about', $activePage) ?> text-zinc-300 text-xs uppercase tracking-[0.14em] font-semibold">About</a>
          <div class="relative group py-2">
            <a href="packages.php" class="<?= navDesktopClass('packages', $activePage) ?> text-zinc-300 text-xs uppercase tracking-[0.14em] font-semibold flex items-center gap-1.5">
              Packages <i class="fas fa-chevron-down text-[10px] text-scarlet transition-transform duration-300 group-hover:rotate-180"></i>
            </a>
            <div class="absolute top-full left-0 pt-3 w-64 opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-200 transform group-hover:translate-y-0 translate-y-2">
              <div class="bg-surface/95 backdrop-blur-xl border border-zinc-800 rounded-2xl p-2 shadow-2xl">
                <a href="packages.php#acoustic" data-nav-tab="acoustic" class="package-dropdown-link flex items-center justify-between px-4 py-3 rounded-xl text-zinc-200 text-xs font-medium hover:bg-crimson hover:text-white transition-colors">
                  <span>Acoustic Band Package</span>
                  <span class="font-mono text-[10px] opacity-60">01</span>
                </a>
                <a href="packages.php#electric" data-nav-tab="electric" class="package-dropdown-link flex items-center justify-between px-4 py-3 rounded-xl text-zinc-200 text-xs font-medium hover:bg-crimson hover:text-white transition-colors">
                  <span>Electric Band Package</span>
                  <span class="font-mono text-[10px] opacity-60">02</span>
                </a>
                <a href="packages.php#exclusive" data-nav-tab="exclusive" class="package-dropdown-link flex items-center justify-between px-4 py-3 rounded-xl text-zinc-200 text-xs font-medium hover:bg-crimson hover:text-white transition-colors">
                  <span>Exclusive Package</span>
                  <span class="font-mono text-[10px] opacity-60">03</span>
                </a>
              </div>
            </div>
          </div>
          <a href="equipment.php" class="<?= navDesktopClass('equipment', $activePage) ?> text-zinc-300 text-xs uppercase tracking-[0.14em] font-semibold">Equipment</a>
          <a href="clients.php" class="<?= navDesktopClass('clients', $activePage) ?> text-zinc-300 text-xs uppercase tracking-[0.14em] font-semibold">Clients</a>
          <a href="gallery.php" class="<?= navDesktopClass('gallery', $activePage) ?> text-zinc-300 text-xs uppercase tracking-[0.14em] font-semibold">Gallery</a>
          <a href="contact.php" class="btn-crimson !py-2.5 !px-5 !rounded-full text-xs">Contact Us</a>
        </nav>

        <!-- Mobile Menu Toggle -->
        <button id="menuToggle" class="lg:hidden z-50 w-10 h-10 rounded-xl bg-white/[0.06] border border-white/15 flex items-center justify-center text-white text-base hover:border-crimson transition-colors" aria-label="Toggle Menu">
          <i class="fas fa-bars"></i>
        </button>
      </div>
    </div>
  </header>

  <!-- Mobile Drawer Menu -->
  <div id="mobileMenu" class="mobile-menu lg:hidden fixed inset-0 bg-zinc-800/90 backdrop-blur-2xl z-40 flex flex-col justify-between px-5 pt-24 pb-7 overflow-y-auto">
    <div class="flex flex-col gap-2">
      <a href="index.php" class="mobile-link flex items-center justify-between px-4 py-3 rounded-xl border <?= navMobileClass('home', $activePage) ?> text-base font-display font-bold transition-all">
        <span class="flex items-center gap-3"><i class="fas fa-house text-xs text-scarlet w-4 text-center"></i>Home</span>
        <span class="font-mono text-[11px] text-zinc-400">01</span>
      </a>

      <a href="about.php" class="mobile-link flex items-center justify-between px-4 py-3 rounded-xl border <?= navMobileClass('about', $activePage) ?> text-base font-display font-bold transition-all">
        <span class="flex items-center gap-3"><i class="fas fa-award text-xs text-scarlet w-4 text-center"></i>About</span>
        <span class="font-mono text-[11px] text-zinc-400">02</span>
      </a>

      <div class="rounded-xl border <?= navMobileClass('packages', $activePage) ?> p-1.5 transition-all">
        <a href="packages.php" class="mobile-link flex items-center justify-between px-2.5 py-2 rounded-lg text-base font-display font-bold">
          <span class="flex items-center gap-3"><i class="fas fa-guitar text-xs text-scarlet w-4 text-center"></i>Packages</span>
          <span class="font-mono text-[11px] text-zinc-400">03</span>
        </a>
        <div class="grid grid-cols-3 gap-1.5 px-1.5 pt-1.5 pb-1">
          <a href="packages.php#acoustic" data-nav-tab="acoustic" class="package-dropdown-link mobile-link px-2.5 py-2 rounded-lg bg-obsidian/80 border border-white/10 text-zinc-200 text-[11px] font-medium text-center hover:border-crimson hover:text-white transition-colors">Acoustic</a>
          <a href="packages.php#electric" data-nav-tab="electric" class="package-dropdown-link mobile-link px-2.5 py-2 rounded-lg bg-obsidian/80 border border-white/10 text-zinc-200 text-[11px] font-medium text-center hover:border-crimson hover:text-white transition-colors">Electric</a>
          <a href="packages.php#exclusive" data-nav-tab="exclusive" class="package-dropdown-link mobile-link px-2.5 py-2 rounded-lg bg-obsidian/80 border border-white/10 text-zinc-200 text-[11px] font-medium text-center hover:border-crimson hover:text-white transition-colors">Exclusive</a>
        </div>
      </div>

      <a href="equipment.php" class="mobile-link flex items-center justify-between px-4 py-3 rounded-xl border <?= navMobileClass('equipment', $activePage) ?> text-base font-display font-bold transition-all">
        <span class="flex items-center gap-3"><i class="fas fa-sliders text-xs text-scarlet w-4 text-center"></i>Equipment</span>
        <span class="font-mono text-[11px] text-zinc-400">04</span>
      </a>

      <a href="clients.php" class="mobile-link flex items-center justify-between px-4 py-3 rounded-xl border <?= navMobileClass('clients', $activePage) ?> text-base font-display font-bold transition-all">
        <span class="flex items-center gap-3"><i class="fas fa-building text-xs text-scarlet w-4 text-center"></i>Clients</span>
        <span class="font-mono text-[11px] text-zinc-400">05</span>
      </a>

      <a href="gallery.php" class="mobile-link flex items-center justify-between px-4 py-3 rounded-xl border <?= navMobileClass('gallery', $activePage) ?> text-base font-display font-bold transition-all">
        <span class="flex items-center gap-3"><i class="fas fa-camera-retro text-xs text-scarlet w-4 text-center"></i>Gallery</span>
        <span class="font-mono text-[11px] text-zinc-400">06</span>
      </a>

      <a href="contact.php" class="mobile-link flex items-center justify-between px-4 py-3 rounded-xl border <?= navMobileClass('contact', $activePage) ?> text-base font-display font-bold transition-all">
        <span class="flex items-center gap-3"><i class="fas fa-envelope text-xs text-scarlet w-4 text-center"></i>Contact</span>
        <span class="font-mono text-[11px] text-zinc-400">07</span>
      </a>
    </div>

    <div class="pt-5 mt-4 border-t border-white/10 flex flex-col gap-3">
      <a href="<?= htmlspecialchars($siteConfig['whatsapp'], ENT_QUOTES, 'UTF-8') ?>" target="_blank" rel="noopener noreferrer" class="btn-crimson w-full text-xs !py-3">
        <i class="fab fa-whatsapp mr-2 text-base"></i> Konsultasi Sekarang
      </a>
      <div class="flex items-center justify-between text-[11px] font-mono text-zinc-400 px-1">
        <span><?= htmlspecialchars($siteConfig['phone_1'], ENT_QUOTES, 'UTF-8') ?></span>
        <span><?= htmlspecialchars($siteConfig['ig_handle'], ENT_QUOTES, 'UTF-8') ?></span>
      </div>
    </div>
  </div>
