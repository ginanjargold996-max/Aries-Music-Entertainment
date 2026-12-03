<?php
require_once __DIR__ . '/config.php';
?>
  <!-- Footer -->
  <footer class="bg-obsidian text-white pt-20 pb-10 border-t border-zinc-900">
    <div class="max-w-7xl mx-auto px-5 sm:px-8 lg:px-10">
      <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-10 mb-16">
        <div>
          <a href="index.php" class="inline-flex items-center mb-5 group" aria-label="Aries Music Entertainment">
            <div class="footer-logo-container group-hover:opacity-90">
              <img src="logo.png" alt="Aries Music Entertainment" class="brand-logo-img">
            </div>
          </a>
          <p class="text-zinc-400 text-sm leading-relaxed">
            Premium Music Service untuk Wedding, Gathering, Gala Dinner, Event &amp; Anniversary. Dari Acoustic hingga Orchestra.
          </p>
        </div>

        <div>
          <h4 class="font-mono text-xs uppercase tracking-[0.18em] text-scarlet mb-5">Quick Links</h4>
          <ul class="space-y-3">
            <li><a href="index.php" class="text-zinc-400 hover:text-white transition-colors text-sm">Home</a></li>
            <li><a href="about.php" class="text-zinc-400 hover:text-white transition-colors text-sm">About Us</a></li>
            <li><a href="packages.php" class="text-zinc-400 hover:text-white transition-colors text-sm">Price List</a></li>
            <li><a href="equipment.php" class="text-zinc-400 hover:text-white transition-colors text-sm">Equipment Band</a></li>
            <li><a href="clients.php" class="text-zinc-400 hover:text-white transition-colors text-sm">Our Clients</a></li>
            <li><a href="gallery.php" class="text-zinc-400 hover:text-white transition-colors text-sm">Gallery</a></li>
            <li><a href="contact.php" class="text-zinc-400 hover:text-white transition-colors text-sm">Contact</a></li>
          </ul>
        </div>

        <div>
          <h4 class="font-mono text-xs uppercase tracking-[0.18em] text-scarlet mb-5">Our Packages</h4>
          <ul class="space-y-3">
            <li><a href="packages.php#acoustic" data-nav-tab="acoustic" class="package-dropdown-link text-zinc-400 hover:text-white transition-colors text-sm">Acoustic Band</a></li>
            <li><a href="packages.php#electric" data-nav-tab="electric" class="package-dropdown-link text-zinc-400 hover:text-white transition-colors text-sm">Electric Band</a></li>
            <li><a href="packages.php#exclusive" data-nav-tab="exclusive" class="package-dropdown-link text-zinc-400 hover:text-white transition-colors text-sm">Band Combo</a></li>
            <li><a href="packages.php#exclusive" data-nav-tab="exclusive" class="package-dropdown-link text-zinc-400 hover:text-white transition-colors text-sm">Big Band</a></li>
            <li><a href="packages.php#exclusive" data-nav-tab="exclusive" class="package-dropdown-link text-zinc-400 hover:text-white transition-colors text-sm">Chamber</a></li>
            <li><a href="packages.php#exclusive" data-nav-tab="exclusive" class="package-dropdown-link text-zinc-400 hover:text-white transition-colors text-sm">Orchestra</a></li>
          </ul>
        </div>

        <div>
          <h4 class="font-mono text-xs uppercase tracking-[0.18em] text-scarlet mb-5">Contact</h4>
          <ul class="space-y-3.5 mb-6">
            <li class="flex items-start gap-3 text-sm text-zinc-400">
              <i class="fas fa-phone text-scarlet mt-1"></i>
              <div>
                <a href="tel:<?= htmlspecialchars($siteConfig['phone_1_raw'], ENT_QUOTES, 'UTF-8') ?>" class="hover:text-white transition-colors block"><?= htmlspecialchars($siteConfig['phone_1'], ENT_QUOTES, 'UTF-8') ?></a>
                <a href="tel:<?= htmlspecialchars($siteConfig['phone_2_raw'], ENT_QUOTES, 'UTF-8') ?>" class="hover:text-white transition-colors block"><?= htmlspecialchars($siteConfig['phone_2'], ENT_QUOTES, 'UTF-8') ?></a>
              </div>
            </li>
            <li class="flex items-center gap-3 text-sm text-zinc-400">
              <i class="fas fa-envelope text-scarlet"></i>
              <a href="mailto:<?= htmlspecialchars($siteConfig['email'], ENT_QUOTES, 'UTF-8') ?>" class="hover:text-white transition-colors"><?= htmlspecialchars($siteConfig['email'], ENT_QUOTES, 'UTF-8') ?></a>
            </li>
            <li class="flex items-center gap-3 text-sm text-zinc-400">
              <i class="fab fa-instagram text-scarlet"></i>
              <a href="<?= htmlspecialchars($siteConfig['instagram'], ENT_QUOTES, 'UTF-8') ?>" target="_blank" rel="noopener noreferrer" class="hover:text-white transition-colors"><?= htmlspecialchars($siteConfig['ig_handle'], ENT_QUOTES, 'UTF-8') ?></a>
            </li>
            <li class="flex items-center gap-3 text-sm text-zinc-400">
              <i class="fab fa-youtube text-scarlet"></i>
              <a href="<?= htmlspecialchars($siteConfig['youtube'], ENT_QUOTES, 'UTF-8') ?>" target="_blank" rel="noopener noreferrer" class="hover:text-white transition-colors">Aries Music Entertainment</a>
            </li>
            <li class="flex items-center gap-3 text-sm text-zinc-400">
              <i class="fab fa-tiktok text-scarlet"></i>
              <a href="<?= htmlspecialchars($siteConfig['tiktok'], ENT_QUOTES, 'UTF-8') ?>" target="_blank" rel="noopener noreferrer" class="hover:text-white transition-colors"><?= htmlspecialchars($siteConfig['ig_handle'], ENT_QUOTES, 'UTF-8') ?></a>
            </li>
          </ul>
          <a href="<?= htmlspecialchars($siteConfig['whatsapp'], ENT_QUOTES, 'UTF-8') ?>" target="_blank" rel="noopener noreferrer" class="btn-crimson !py-2.5 !px-5">
            <i class="fab fa-whatsapp mr-2"></i> Konsultasi Sekarang
          </a>
        </div>
      </div>

      <div class="pt-8 border-t border-zinc-900 flex flex-col md:flex-row justify-between items-center gap-4 text-zinc-500 text-xs font-mono">
        <p>© <?= htmlspecialchars($siteConfig['year'], ENT_QUOTES, 'UTF-8') ?> <?= htmlspecialchars($siteConfig['name'], ENT_QUOTES, 'UTF-8') ?>. All Rights Reserved.</p>
        <p><?= htmlspecialchars($siteConfig['company'], ENT_QUOTES, 'UTF-8') ?></p>
      </div>
    </div>
  </footer>

  <!-- Back to Top -->
  <button id="backToTop" class="fixed bottom-5 right-5 sm:bottom-8 sm:right-6 w-10 h-10 sm:w-11 sm:h-11 rounded-full bg-obsidian/90 backdrop-blur-md text-white border border-white/15 shadow-lg opacity-0 invisible transition-all duration-300 hover:bg-crimson hover:text-white hover:border-crimson z-40 flex items-center justify-center" aria-label="Back to Top">
    <i class="fas fa-arrow-up text-xs"></i>
  </button>

  <!-- Gallery Lightbox Modal with Prev/Next Navigation -->
  <div id="lightboxModal" class="fixed inset-0 bg-obsidian/95 z-[100] hidden items-center justify-center p-4 md:p-10 backdrop-blur-xl">
    <button id="closeLightbox" class="absolute top-5 right-5 sm:top-6 sm:right-6 w-11 h-11 rounded-full bg-zinc-900 border border-zinc-800 text-white hover:bg-crimson hover:border-crimson transition-colors flex items-center justify-center text-base z-10" aria-label="Close Gallery">
      <i class="fas fa-times"></i>
    </button>

    <button id="prevLightbox" class="absolute left-3 md:left-8 top-1/2 -translate-y-1/2 w-10 h-10 md:w-11 md:h-11 rounded-full bg-zinc-900/90 border border-zinc-800 text-white hover:bg-crimson hover:border-crimson transition-colors flex items-center justify-center text-sm z-10" aria-label="Previous Image">
      <i class="fas fa-chevron-left"></i>
    </button>

    <div class="max-w-5xl w-full px-10 sm:px-14">
      <img id="lightboxImg" src="data:image/gif;base64,R0lGODlhAQABAIAAAAAAAP///yH5BAEAAAAALAAAAAABAAEAAAIBRAA7" alt="Gallery Preview" class="w-full max-h-[78vh] object-contain mx-auto rounded-2xl border border-zinc-800">
      <div class="flex items-center justify-center gap-4 mt-4">
        <span id="lightboxCounter" class="font-mono text-xs text-scarlet shrink-0">01 / 01</span>
        <span class="text-zinc-700">•</span>
        <p id="lightboxCaption" class="font-mono text-xs uppercase tracking-[0.18em] text-zinc-300 text-center"></p>
      </div>
    </div>

    <button id="nextLightbox" class="absolute right-3 md:right-8 top-1/2 -translate-y-1/2 w-10 h-10 md:w-11 md:h-11 rounded-full bg-zinc-900/90 border border-zinc-800 text-white hover:bg-crimson hover:border-crimson transition-colors flex items-center justify-center text-sm z-10" aria-label="Next Image">
      <i class="fas fa-chevron-right"></i>
    </button>
  </div>

  <script src="script.js"></script>
</body>
</html>
