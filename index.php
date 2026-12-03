<?php
$pageTitle  = 'Aries Music Entertainment — Profesional Music Service';
$activePage = 'home';
$bodyClass  = 'bg-obsidian text-white selection:bg-crimson selection:text-white';
require_once __DIR__ . '/header.php';
?>

  <!-- Full-Screen Official Banner Hero -->
  <section id="home" class="relative w-full pt-[69px] md:pt-0 md:min-h-screen flex flex-col justify-end bg-obsidian text-white overflow-hidden">
    <!-- Mobile Clean 16:9 Banner (No Awkward Vertical Letterboxing) -->
    <div class="relative md:hidden w-full aspect-[16/9] bg-black overflow-hidden">
      <img src="banner-aries.jpg" alt="Aries Music Entertainment — Colour Your Special Moment with The Glory of Our Music" class="w-full h-full object-cover object-center">
      <div class="pointer-events-none absolute inset-x-0 bottom-0 h-16 bg-gradient-to-t from-obsidian to-transparent"></div>
    </div>

    <!-- Desktop Full-Screen 16:9 Banner Artwork -->
    <div class="hidden md:block absolute inset-0 overflow-hidden bg-black">
      <img src="banner-aries.jpg" alt="Aries Music Entertainment — Colour Your Special Moment with The Glory of Our Music" class="absolute inset-0 w-full h-full object-cover object-center">
      <div class="pointer-events-none absolute inset-x-0 top-0 h-28 bg-gradient-to-b from-obsidian/80 to-transparent"></div>
      <div class="pointer-events-none absolute inset-x-0 bottom-0 h-44 bg-gradient-to-t from-obsidian via-obsidian/70 to-transparent"></div>
    </div>

    <!-- Bottom Quick Navigation Pills & Scroll Cue -->
    <div class="relative z-10 w-full py-6 md:pb-8 md:pt-6 px-5 flex flex-col items-center gap-4">
      <nav aria-label="Menu Cepat Aries Music Entertainment" class="flex flex-wrap items-center justify-center gap-2">
        <a href="#home" class="px-4 py-1.5 rounded-full bg-crimson text-white text-xs font-heading font-semibold shadow-sm">Home</a>
        <a href="packages.php" class="px-4 py-1.5 rounded-full bg-obsidian/80 backdrop-blur-md border border-white/15 text-zinc-200 hover:text-white hover:border-crimson/80 text-xs font-heading font-semibold transition-all">Package</a>
        <a href="<?= htmlspecialchars($siteConfig['youtube_24'], ENT_QUOTES, 'UTF-8') ?>" target="_blank" rel="noopener noreferrer" class="px-4 py-1.5 rounded-full bg-obsidian/80 backdrop-blur-md border border-white/15 text-zinc-200 hover:text-white hover:border-crimson/80 text-xs font-heading font-semibold transition-all">Video</a>
        <a href="gallery.php" class="px-4 py-1.5 rounded-full bg-obsidian/80 backdrop-blur-md border border-white/15 text-zinc-200 hover:text-white hover:border-crimson/80 text-xs font-heading font-semibold transition-all">Gallery</a>
        <a href="clients.php" class="px-4 py-1.5 rounded-full bg-obsidian/80 backdrop-blur-md border border-white/15 text-zinc-200 hover:text-white hover:border-crimson/80 text-xs font-heading font-semibold transition-all">Event</a>
        <a href="equipment.php" class="px-4 py-1.5 rounded-full bg-obsidian/80 backdrop-blur-md border border-white/15 text-zinc-200 hover:text-white hover:border-crimson/80 text-xs font-heading font-semibold transition-all">Equipment</a>
        <a href="about.php" class="px-4 py-1.5 rounded-full bg-obsidian/80 backdrop-blur-md border border-white/15 text-zinc-200 hover:text-white hover:border-crimson/80 text-xs font-heading font-semibold transition-all">Experience</a>
      </nav>
      <a href="#home-showcase" class="inline-flex items-center gap-2 font-mono text-[11px] uppercase tracking-[0.2em] text-zinc-300 hover:text-white transition-colors">
        <span>Galeri &amp; Profil</span>
        <i class="fas fa-chevron-down text-[10px] text-scarlet animate-bounce"></i>
      </a>
    </div>
  </section>

  <!-- Home Content: Photo Slideshow, Social Media & Company Profile -->
  <section id="home-showcase" class="relative py-16 lg:py-24 bg-obsidian text-white overflow-hidden">
    <div class="pointer-events-none absolute bottom-12 right-0 w-[420px] h-[420px] bg-crimson/10 rounded-full blur-[130px]"></div>

    <div class="relative z-10 max-w-7xl mx-auto px-5 sm:px-8 lg:px-10">

      <!-- Interactive Photo Slideshow (Slide Ganti-Ganti Photo) -->
      <div class="mb-10 sm:mb-12">
        <div id="homePhotoSlider" class="home-slider relative rounded-3xl overflow-hidden border border-zinc-800 shadow-[0_24px_64px_-16px_rgba(0,0,0,0.85)] bg-surface group" aria-roledescription="carousel" aria-label="Galeri Foto Aries Music Entertainment">
          <div class="relative w-full aspect-[16/10] sm:aspect-[16/9] max-h-[620px] overflow-hidden bg-obsidian">
            <?php foreach ($homeSlides as $idx => $slide): ?>
            <img
              src="<?= htmlspecialchars($slide['img'], ENT_QUOTES, 'UTF-8') ?>"
              alt="Aries Music Entertainment Performance <?= $idx + 1 ?>"
              class="home-slide<?= $idx === 0 ? ' active' : '' ?> gallery-trigger"
              data-img="<?= htmlspecialchars($slide['img'], ENT_QUOTES, 'UTF-8') ?>"
              data-caption="<?= htmlspecialchars($slide['caption'], ENT_QUOTES, 'UTF-8') ?>"
              <?= $idx > 0 ? 'loading="lazy"' : '' ?>
            >
            <?php endforeach; ?>

            <!-- Bottom Gradient & Slide Caption -->
            <div class="pointer-events-none absolute inset-x-0 bottom-0 h-28 bg-gradient-to-t from-obsidian/90 via-obsidian/40 to-transparent"></div>
            <div class="absolute bottom-4 left-5 right-5 flex items-center justify-between gap-3 z-10">
              <div class="flex items-center gap-2.5 min-w-0">
                <span id="homeSlideCounter" class="font-mono text-xs font-semibold text-white bg-crimson px-2.5 py-1 rounded-full shrink-0">01 / <?= str_pad((string) count($homeSlides), 2, '0', STR_PAD_LEFT) ?></span>
                <p id="homeSlideCaption" class="text-xs sm:text-sm font-medium text-zinc-100 truncate"><?= htmlspecialchars($homeSlides[0]['caption'], ENT_QUOTES, 'UTF-8') ?></p>
              </div>
              <div class="flex items-center gap-2 shrink-0">
                <button type="button" id="homeSlideTogglePlay" class="w-8 h-8 rounded-full bg-obsidian/80 border border-white/15 text-white hover:bg-crimson hover:border-crimson transition-colors flex items-center justify-center text-xs" title="Jeda / Putar Otomatis" aria-label="Jeda atau putar slideshow otomatis">
                  <i class="fas fa-pause"></i>
                </button>
              </div>
            </div>

            <!-- Prev / Next Controls -->
            <button type="button" id="homeSlidePrev" class="absolute left-3 sm:left-5 top-1/2 -translate-y-1/2 z-10 w-10 h-10 sm:w-11 sm:h-11 rounded-full bg-obsidian/75 backdrop-blur-md border border-white/15 text-white hover:bg-crimson hover:border-crimson transition-all flex items-center justify-center shadow-lg" aria-label="Foto sebelumnya">
              <i class="fas fa-chevron-left text-xs sm:text-sm"></i>
            </button>
            <button type="button" id="homeSlideNext" class="absolute right-3 sm:right-5 top-1/2 -translate-y-1/2 z-10 w-10 h-10 sm:w-11 sm:h-11 rounded-full bg-obsidian/75 backdrop-blur-md border border-white/15 text-white hover:bg-crimson hover:border-crimson transition-all flex items-center justify-center shadow-lg" aria-label="Foto berikutnya">
              <i class="fas fa-chevron-right text-xs sm:text-sm"></i>
            </button>
          </div>

          <!-- Slide Dot Indicators -->
          <div id="homeSlideDots" class="bg-surface px-4 py-3 flex items-center justify-center gap-1.5 flex-wrap border-t border-zinc-800/90"></div>
        </div>
      </div>

      <!-- Two-Column Social Media & Profile Bento Section -->
      <div class="grid lg:grid-cols-12 gap-6 lg:gap-8 items-stretch">
        <!-- Left Column: Official Social Media & Contact -->
        <div class="lg:col-span-4 rounded-3xl bg-surface border border-zinc-800 p-6 flex flex-col justify-between gap-4 shadow-xl">
          <div class="space-y-3">
            <div class="flex items-center gap-2 mb-3">
              <span class="w-2 h-2 rounded-full bg-scarlet"></span>
              <p class="font-mono text-[11px] uppercase tracking-[0.2em] text-zinc-400 font-semibold">
                Official Channels
              </p>
            </div>

            <a href="<?= htmlspecialchars($siteConfig['instagram'], ENT_QUOTES, 'UTF-8') ?>" target="_blank" rel="noopener noreferrer" class="flex items-center gap-3.5 p-3 rounded-2xl bg-zinc-900/90 border border-zinc-800 hover:border-crimson/70 hover:bg-zinc-900 transition-all group">
              <span class="w-9 h-9 rounded-xl bg-gradient-to-tr from-amber-500 via-pink-500 to-purple-600 text-white flex items-center justify-center shrink-0 text-base">
                <i class="fab fa-instagram"></i>
              </span>
              <span class="text-xs sm:text-sm font-medium text-zinc-200 group-hover:text-white transition-colors truncate"><?= htmlspecialchars($siteConfig['ig_handle'], ENT_QUOTES, 'UTF-8') ?></span>
            </a>

            <a href="<?= htmlspecialchars($siteConfig['youtube'], ENT_QUOTES, 'UTF-8') ?>" target="_blank" rel="noopener noreferrer" class="flex items-center gap-3.5 p-3 rounded-2xl bg-zinc-900/90 border border-zinc-800 hover:border-crimson/70 hover:bg-zinc-900 transition-all group">
              <span class="w-9 h-9 rounded-xl bg-red-600 text-white flex items-center justify-center shrink-0 text-base">
                <i class="fab fa-youtube"></i>
              </span>
              <span class="text-xs sm:text-sm font-medium text-zinc-200 group-hover:text-white transition-colors truncate">Aries Music Entertainment</span>
            </a>

            <a href="<?= htmlspecialchars($siteConfig['tiktok'], ENT_QUOTES, 'UTF-8') ?>" target="_blank" rel="noopener noreferrer" class="flex items-center gap-3.5 p-3 rounded-2xl bg-zinc-900/90 border border-zinc-800 hover:border-crimson/70 hover:bg-zinc-900 transition-all group">
              <span class="w-9 h-9 rounded-xl bg-zinc-800 border border-zinc-700 text-white flex items-center justify-center shrink-0 text-base">
                <i class="fab fa-tiktok"></i>
              </span>
              <span class="text-xs sm:text-sm font-medium text-zinc-200 group-hover:text-white transition-colors truncate"><?= htmlspecialchars($siteConfig['ig_handle'], ENT_QUOTES, 'UTF-8') ?></span>
            </a>

            <a href="<?= htmlspecialchars($siteConfig['whatsapp'], ENT_QUOTES, 'UTF-8') ?>" target="_blank" rel="noopener noreferrer" class="flex items-center gap-3.5 p-3 rounded-2xl bg-zinc-900/90 border border-zinc-800 hover:border-crimson/70 hover:bg-zinc-900 transition-all group">
              <span class="w-9 h-9 rounded-xl bg-emerald-600 text-white flex items-center justify-center shrink-0 text-base">
                <i class="fab fa-whatsapp"></i>
              </span>
              <span class="text-xs sm:text-sm font-medium text-zinc-200 group-hover:text-white transition-colors truncate"><?= htmlspecialchars($siteConfig['phone_1_raw'], ENT_QUOTES, 'UTF-8') ?></span>
            </a>

            <a href="mailto:<?= htmlspecialchars($siteConfig['email'], ENT_QUOTES, 'UTF-8') ?>" class="flex items-center gap-3.5 p-3 rounded-2xl bg-zinc-900/90 border border-zinc-800 hover:border-crimson/70 hover:bg-zinc-900 transition-all group">
              <span class="w-9 h-9 rounded-xl bg-crimson/20 border border-crimson/40 text-scarlet flex items-center justify-center shrink-0 text-base">
                <i class="fas fa-envelope"></i>
              </span>
              <span class="text-xs sm:text-sm font-medium text-zinc-200 group-hover:text-white transition-colors truncate"><?= htmlspecialchars($siteConfig['email'], ENT_QUOTES, 'UTF-8') ?></span>
            </a>
          </div>

          <a href="<?= htmlspecialchars($siteConfig['whatsapp'], ENT_QUOTES, 'UTF-8') ?>" target="_blank" rel="noopener noreferrer" class="btn-crimson w-full !py-3 text-xs">
            <i class="fab fa-whatsapp mr-2 text-base"></i> Konsultasi &amp; Booking
          </a>
        </div>

        <!-- Right Column: Aries Music Entertainment Profile Description -->
        <div class="lg:col-span-8 rounded-3xl bg-surface border border-zinc-800 p-6 sm:p-8 shadow-xl flex flex-col justify-between gap-6">
          <div class="space-y-5">
            <div class="inline-flex items-center gap-2 rounded-full bg-zinc-900 border border-zinc-800 px-3.5 py-1.5">
              <span class="w-1.5 h-1.5 rounded-full bg-scarlet"></span>
              <span class="font-mono text-[11px] uppercase tracking-[0.2em] text-zinc-300 font-semibold">Profil Aries Music Entertainment</span>
            </div>

            <p class="text-zinc-300 text-sm sm:text-base leading-relaxed">
              <strong class="text-white font-semibold">Aries Music Entertainment</strong> didirikan oleh <strong class="text-white font-semibold">Aris Ardiansyah S.Sn, M.Sn</strong> pada tanggal <strong class="text-white font-semibold">9 April 2011</strong>. Aris Ardiansyah S.Sn, M.Sn merupakan musisi akademisi yang berprofesi sebagai Dosen Musik di salah satu Universitas Swasta di Bandung, dengan pengalaman bermusik lebih dari 20 tahun. Dengan jam terbang yang cukup tinggi maka Aries Music Entertainment sudah tidak diragukan lagi dalam menyuguhkan suatu sajian musik dalam berbagai acara seperti, <strong class="text-zinc-100 font-medium">Wedding Party, Birthday Party, Gala Dinner, Company Gathering, dll.</strong>
            </p>

            <p class="text-zinc-300 text-sm sm:text-base leading-relaxed">
              Dengan kemampuan bermusik di atas rata – rata, format musik yang bisa kami suguhkan yaitu <strong class="text-white font-semibold">Acoustic, Band Combo, Big Band, Chamber dan Orchestra</strong> dengan berbagai aliran musik seperti, <strong class="text-zinc-100 font-medium">Pop, Jazz, Rock, Dangdut, TOP 40, R&amp;B, Latin, dll.</strong>
            </p>
          </div>

          <!-- Format & Genre Tags -->
          <div class="pt-5 border-t border-zinc-800 grid sm:grid-cols-2 gap-4">
            <div>
              <p class="font-mono text-[10px] uppercase tracking-[0.18em] text-zinc-400 mb-2.5">Format Musik</p>
              <div class="flex flex-wrap gap-1.5">
                <span class="px-2.5 py-1 rounded-lg bg-zinc-900 text-zinc-200 text-xs font-medium border border-zinc-800">Acoustic</span>
                <span class="px-2.5 py-1 rounded-lg bg-zinc-900 text-zinc-200 text-xs font-medium border border-zinc-800">Band Combo</span>
                <span class="px-2.5 py-1 rounded-lg bg-zinc-900 text-zinc-200 text-xs font-medium border border-zinc-800">Big Band</span>
                <span class="px-2.5 py-1 rounded-lg bg-zinc-900 text-zinc-200 text-xs font-medium border border-zinc-800">Chamber</span>
                <span class="px-2.5 py-1 rounded-lg bg-zinc-900 text-zinc-200 text-xs font-medium border border-zinc-800">Orchestra</span>
              </div>
            </div>
            <div>
              <p class="font-mono text-[10px] uppercase tracking-[0.18em] text-zinc-400 mb-2.5">Aliran Musik</p>
              <div class="flex flex-wrap gap-1.5">
                <span class="px-2.5 py-1 rounded-lg bg-crimson/15 text-scarlet text-xs font-medium border border-crimson/30">Pop</span>
                <span class="px-2.5 py-1 rounded-lg bg-crimson/15 text-scarlet text-xs font-medium border border-crimson/30">Jazz</span>
                <span class="px-2.5 py-1 rounded-lg bg-crimson/15 text-scarlet text-xs font-medium border border-crimson/30">Rock</span>
                <span class="px-2.5 py-1 rounded-lg bg-crimson/15 text-scarlet text-xs font-medium border border-crimson/30">Dangdut</span>
                <span class="px-2.5 py-1 rounded-lg bg-crimson/15 text-scarlet text-xs font-medium border border-crimson/30">TOP 40</span>
                <span class="px-2.5 py-1 rounded-lg bg-crimson/15 text-scarlet text-xs font-medium border border-crimson/30">R&amp;B</span>
                <span class="px-2.5 py-1 rounded-lg bg-crimson/15 text-scarlet text-xs font-medium border border-crimson/30">Latin</span>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Company Legal Entity Credit -->
      <div class="mt-10 pt-6 border-t border-zinc-800/80 text-center">
        <p class="font-mono text-[10px] uppercase tracking-[0.22em] text-zinc-500 mb-1">Managed By</p>
        <p class="font-display text-sm sm:text-base font-bold tracking-wide text-zinc-100">
          <?= htmlspecialchars($siteConfig['company'], ENT_QUOTES, 'UTF-8') ?>
        </p>
      </div>
    </div>
  </section>

<?php require_once __DIR__ . '/footer.php'; ?>
