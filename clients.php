<?php
$pageTitle  = 'Our Clients & Testimonials — Aries Music Entertainment';
$activePage = 'clients';
require_once __DIR__ . '/header.php';

$marqueeClients = [
    'PERTAMINA EVENT',
    'BANK BRI EVENT',
    'BANK BNI EVENT',
    'BANK MANDIRI EVENT',
    'TELKOMSEL EVENT',
    'TOYOTA EVENT',
    'IKEA INDONESIA',
    'KEMENTRIAN PERDAGANGAN',
    'PLN GALA DINNER',
    'PT INDOFOOD CBP',
    'HYUNDAI NGABUBURIDE',
    'SKK MIGAS GALA DINNER',
];
?>

  <!-- Clients Section: Modern Filterable Pill Directory + Kinetic Ticker -->
  <section id="clients" class="pt-32 pb-24 lg:pt-40 lg:pb-32 bg-white">
    <div class="max-w-7xl mx-auto px-5 sm:px-8 lg:px-10">
      <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-6 mb-10 reveal">
        <div>
          <div class="inline-flex items-center gap-2 rounded-full bg-mist border border-zinc-200 px-3.5 py-1.5 mb-4">
            <span class="w-1.5 h-1.5 rounded-full bg-crimson"></span>
            <span class="font-mono text-[11px] uppercase tracking-[0.2em] text-zinc-700 font-semibold">Experience</span>
          </div>
          <h2 class="font-display text-4xl sm:text-5xl font-bold text-obsidian tracking-tight mb-2">
            Experienced &amp; Trusted by <?= count($clientsList) ?>+ Companies
          </h2>
          <p class="text-zinc-600 text-sm sm:text-base max-w-2xl">
            Telah bekerja sama dengan berbagai perusahaan besar, instansi pemerintah, dan event wedding ternama
          </p>
        </div>

        <!-- Search Input -->
        <div class="w-full lg:w-80">
          <label for="clientSearch" class="sr-only">Cari Klien</label>
          <div class="relative">
            <input type="text" id="clientSearch" placeholder="Cari perusahaan / instansi..." class="w-full pl-4 pr-10 py-3 rounded-xl bg-mist/70 border border-zinc-200 text-sm text-obsidian focus:outline-none focus:bg-white focus:border-crimson transition-all">
            <i class="fas fa-search absolute right-3.5 top-1/2 -translate-y-1/2 text-zinc-400 text-xs"></i>
          </div>
        </div>
      </div>

      <!-- Category Filter Pills -->
      <div class="flex flex-wrap gap-2 mb-8 reveal" id="clientFilterGroup">
        <button type="button" class="client-filter-btn active" data-cat="all">Semua Klien (<?= count($clientsList) ?>)</button>
        <button type="button" class="client-filter-btn" data-cat="corporate">Corporate &amp; Multinational</button>
        <button type="button" class="client-filter-btn" data-cat="bumn">BUMN &amp; Perbankan</button>
        <button type="button" class="client-filter-btn" data-cat="gov">Instansi &amp; Pemerintahan</button>
      </div>
    </div>

    <!-- Kinetic Marquee Strip -->
    <div class="bg-obsidian text-white py-3.5 mb-10 overflow-hidden">
      <div class="animate-marquee items-center gap-8 font-mono text-xs uppercase tracking-[0.2em]">
        <?php for ($loop = 0; $loop < 2; $loop++): ?>
          <?php foreach ($marqueeClients as $mc): ?>
            <span><?= htmlspecialchars($mc, ENT_QUOTES, 'UTF-8') ?></span><span class="text-scarlet">•</span>
          <?php endforeach; ?>
        <?php endfor; ?>
      </div>
    </div>

    <!-- All 44 Original Clients Grid -->
    <div class="max-w-7xl mx-auto px-5 sm:px-8 lg:px-10">
      <div id="clientGrid" class="grid sm:grid-cols-2 lg:grid-cols-3 gap-3">
        <?php foreach ($clientsList as $idx => $client): ?>
        <div class="client-item rounded-xl border border-zinc-200 bg-white px-4 py-3.5 flex items-center justify-between hover:border-crimson hover:shadow-md transition-all group" data-category="<?= htmlspecialchars($client['cat'], ENT_QUOTES, 'UTF-8') ?>">
          <div class="flex items-center gap-3">
            <span class="w-1.5 h-1.5 rounded-full bg-crimson"></span>
            <span class="text-sm font-medium text-obsidian"><?= htmlspecialchars($client['name'], ENT_QUOTES, 'UTF-8') ?></span>
          </div>
          <span class="font-mono text-[10px] text-zinc-400"><?= str_pad((string) ($idx + 1), 2, '0', STR_PAD_LEFT) ?></span>
        </div>
        <?php endforeach; ?>
      </div>

      <p id="noClientMsg" class="hidden text-center py-10 font-mono text-xs text-zinc-500">Tidak ada klien yang cocok dengan filter pencarian Anda.</p>

      <div class="mt-12 rounded-2xl bg-mist p-6 sm:p-8 flex flex-col sm:flex-row items-center justify-between gap-4 reveal">
        <p class="text-zinc-600 font-medium text-sm sm:text-base">Dan masih banyak klien lainnya...</p>
        <a href="<?= htmlspecialchars($siteConfig['whatsapp'], ENT_QUOTES, 'UTF-8') ?>" target="_blank" rel="noopener noreferrer" class="btn-crimson">
          Jadilah Klien Kami Selanjutnya
        </a>
      </div>
    </div>
  </section>

  <!-- Testimonials Section -->
  <section id="testimonials" class="py-24 lg:py-32 bg-white">
    <div class="max-w-7xl mx-auto px-5 sm:px-8 lg:px-10">
      <div class="text-center max-w-2xl mx-auto mb-16 reveal">
        <div class="inline-flex items-center gap-2 rounded-full bg-mist border border-zinc-200 px-3.5 py-1.5 mb-4">
          <span class="w-1.5 h-1.5 rounded-full bg-crimson"></span>
          <span class="font-mono text-[11px] uppercase tracking-[0.2em] text-zinc-700 font-semibold">Testimonials</span>
        </div>
        <h2 class="font-display text-4xl sm:text-5xl font-bold text-obsidian tracking-tight mb-3">
          From Our Lovely <span class="text-crimson">Clients</span>
        </h2>
        <p class="font-mono text-xs uppercase tracking-[0.2em] text-zinc-500">Perfection on Performance</p>
      </div>

      <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
        <?php foreach ($testimonialsList as $rev): ?>
        <div class="rounded-3xl bg-mist/60 border border-zinc-200/90 p-7 flex flex-col justify-between hover:bg-white hover:shadow-xl hover:border-zinc-300 transition-all duration-300 reveal">
          <div>
            <div class="flex items-center justify-between mb-5">
              <div class="flex items-center gap-1 text-crimson text-xs">
                <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i>
              </div>
              <i class="fas fa-quote-right text-zinc-300 text-lg"></i>
            </div>
            <p class="text-zinc-700 text-sm sm:text-base leading-relaxed mb-8">
              "<?= htmlspecialchars($rev['quote'], ENT_QUOTES, 'UTF-8') ?>"
            </p>
          </div>
          <div class="flex items-center gap-3.5 pt-4 border-t border-zinc-200/80">
            <div class="w-10 h-10 rounded-full <?= htmlspecialchars($rev['badgeBg'], ENT_QUOTES, 'UTF-8') ?> text-white flex items-center justify-center font-mono text-xs font-bold"><?= htmlspecialchars($rev['initials'], ENT_QUOTES, 'UTF-8') ?></div>
            <div>
              <h4 class="font-heading font-bold text-sm text-obsidian"><?= htmlspecialchars($rev['name'], ENT_QUOTES, 'UTF-8') ?></h4>
              <p class="font-mono text-[11px] text-zinc-500"><?= htmlspecialchars($rev['event'], ENT_QUOTES, 'UTF-8') ?></p>
            </div>
          </div>
        </div>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

<?php require_once __DIR__ . '/footer.php'; ?>
