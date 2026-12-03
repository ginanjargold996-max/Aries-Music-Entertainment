<?php
$pageTitle  = 'Photo Gallery — Aries Music Entertainment';
$activePage = 'gallery';
require_once __DIR__ . '/header.php';
?>

  <!-- Gallery Section: Modern Rounded Bento Mosaic + Interactive Lightbox -->
  <section id="gallery" class="pt-32 pb-24 lg:pt-40 lg:pb-32 bg-obsidian text-white">
    <div class="max-w-7xl mx-auto px-5 sm:px-8 lg:px-10">
      <div class="flex flex-col md:flex-row md:items-end justify-between mb-14 reveal">
        <div>
          <div class="inline-flex items-center gap-2 rounded-full bg-zinc-900 border border-zinc-800 px-3.5 py-1.5 mb-4">
            <span class="w-1.5 h-1.5 rounded-full bg-scarlet"></span>
            <span class="font-mono text-[11px] uppercase tracking-[0.2em] text-zinc-300">Our Documentation</span>
          </div>
          <h2 class="font-display text-4xl sm:text-5xl font-bold tracking-tight">
            Photo <span class="text-scarlet">Gallery</span>
          </h2>
        </div>
        <p class="font-mono text-xs text-zinc-400 uppercase tracking-widest mt-4 md:mt-0">
          Klik foto untuk pratinjau layar penuh
        </p>
      </div>

      <div class="grid grid-cols-2 md:grid-cols-4 gap-3.5 sm:gap-4">
        <?php foreach ($galleryPhotos as $idx => $photo): ?>
        <?php $spanClass = !empty($photo['tall']) ? 'aspect-square md:aspect-auto md:row-span-2' : 'aspect-square'; ?>
        <button
          type="button"
          class="gallery-trigger rounded-2xl relative group overflow-hidden border border-zinc-800 <?= $spanClass ?> text-left reveal"
          data-index="<?= $idx ?>"
          data-img="<?= htmlspecialchars($photo['img'], ENT_QUOTES, 'UTF-8') ?>"
          data-caption="<?= htmlspecialchars($photo['caption'], ENT_QUOTES, 'UTF-8') ?>"
        >
          <img
            src="<?= htmlspecialchars($photo['img'], ENT_QUOTES, 'UTF-8') ?>"
            alt="Gallery <?= str_pad((string) ($idx + 1), 2, '0', STR_PAD_LEFT) ?>"
            class="w-full h-full object-cover md:grayscale contrast-115 md:group-hover:grayscale-0 group-hover:scale-105 transition-all duration-700"
            <?= $idx >= 4 ? 'loading="lazy"' : '' ?>
          >
          <div class="absolute inset-0 bg-gradient-to-t from-obsidian/85 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity flex items-end justify-between p-4">
            <span class="font-mono text-[10px] uppercase tracking-wider text-white"><?= htmlspecialchars($photo['label'], ENT_QUOTES, 'UTF-8') ?></span>
            <span class="w-8 h-8 rounded-full bg-crimson text-white flex items-center justify-center text-xs"><i class="fas fa-expand"></i></span>
          </div>
        </button>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

<?php require_once __DIR__ . '/footer.php'; ?>
