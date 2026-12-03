<?php
$pageTitle  = 'About Us — Aries Music Entertainment';
$activePage = 'about';
require_once __DIR__ . '/header.php';
?>

  <!-- About Section: Sleek Contemporary Split Layout -->
  <section id="about" class="pt-32 pb-24 lg:pt-40 lg:pb-32 bg-white">
    <div class="max-w-7xl mx-auto px-5 sm:px-8 lg:px-10">
      <div class="grid lg:grid-cols-12 gap-12 lg:gap-16 items-center">
        <!-- Left Layered Visual Card -->
        <div class="lg:col-span-6 reveal">
          <div class="relative">
            <div class="rounded-3xl overflow-hidden border border-zinc-200 shadow-xl bg-obsidian group">
              <img src="pic (1).jpeg" alt="About Aries Music" class="w-full aspect-[4/4.5] object-cover md:grayscale contrast-115 md:group-hover:grayscale-0 group-hover:scale-105 transition-all duration-700">
            </div>

            <!-- Floating Dark Glass Badge -->
            <div class="mt-4 sm:mt-0 sm:absolute sm:-bottom-6 sm:right-6 bg-obsidian/95 backdrop-blur-xl text-white p-5 sm:p-6 rounded-2xl border border-zinc-800 shadow-2xl max-w-xs">
              <div class="flex items-center gap-3 mb-2">
                <span class="w-2.5 h-2.5 rounded-full bg-scarlet"></span>
                <span class="font-mono text-[10px] uppercase tracking-[0.2em] text-zinc-400">All-In Production</span>
              </div>
              <p class="font-heading text-sm font-semibold leading-snug text-zinc-100">
                Acoustic Duo, Electric Band, Chamber hingga Full Orchestra dalam satu manajemen profesional.
              </p>
            </div>
          </div>
        </div>

        <!-- Right Content -->
        <div class="lg:col-span-6 reveal">
          <div class="inline-flex items-center gap-2 rounded-full bg-mist border border-zinc-200 px-3.5 py-1.5 mb-5">
            <span class="w-1.5 h-1.5 rounded-full bg-crimson"></span>
            <span class="font-mono text-[11px] uppercase tracking-[0.2em] text-zinc-700 font-semibold">Tentang Kami</span>
          </div>

          <h2 class="font-display text-4xl sm:text-5xl font-bold text-obsidian tracking-tight leading-[1.08] mb-6">
            Premium <span class="text-crimson">Music Experience</span>
          </h2>

          <p class="text-zinc-700 text-base sm:text-lg leading-relaxed mb-4">
            <strong class="text-obsidian font-semibold">Aries Music Entertainment</strong> menyediakan layanan musik profesional untuk berbagai acara, mulai dari Wedding, Gathering, Gala Dinner, Awarding Event, Anniversary Corporation hingga Event Instansi Pemerintah.
          </p>
          <p class="text-zinc-600 text-sm sm:text-base leading-relaxed mb-8">
            Dengan berbagai pilihan paket dari Acoustic Band, Electric Band, hingga Orchestra, kami siap memberikan pengalaman musik terbaik yang sesuai dengan kebutuhan dan tema acara Anda.
          </p>

          <!-- Modern 2x2 Feature Pills -->
          <div class="grid sm:grid-cols-2 gap-3.5 mb-9">
            <div class="rounded-2xl bg-mist/70 border border-zinc-200/80 p-4 flex items-center gap-3.5">
              <div class="w-9 h-9 rounded-xl bg-obsidian text-white flex items-center justify-center flex-shrink-0">
                <i class="fas fa-volume-high text-xs text-scarlet"></i>
              </div>
              <span class="text-sm font-semibold text-obsidian">Sound System 3000–10000 Watt</span>
            </div>
            <div class="rounded-2xl bg-mist/70 border border-zinc-200/80 p-4 flex items-center gap-3.5">
              <div class="w-9 h-9 rounded-xl bg-obsidian text-white flex items-center justify-center flex-shrink-0">
                <i class="fas fa-microphone-lines text-xs text-scarlet"></i>
              </div>
              <span class="text-sm font-semibold text-obsidian">Musician Profesional</span>
            </div>
            <div class="rounded-2xl bg-mist/70 border border-zinc-200/80 p-4 flex items-center gap-3.5">
              <div class="w-9 h-9 rounded-xl bg-obsidian text-white flex items-center justify-center flex-shrink-0">
                <i class="fas fa-comments text-xs text-scarlet"></i>
              </div>
              <span class="text-sm font-semibold text-obsidian">Free Consultation</span>
            </div>
            <div class="rounded-2xl bg-mist/70 border border-zinc-200/80 p-4 flex items-center gap-3.5">
              <div class="w-9 h-9 rounded-xl bg-obsidian text-white flex items-center justify-center flex-shrink-0">
                <i class="fas fa-compact-disc text-xs text-scarlet"></i>
              </div>
              <span class="text-sm font-semibold text-obsidian">Music Playback Included</span>
            </div>
          </div>

          <a href="packages.php" class="btn-crimson">
            Lihat Pricelist <i class="fas fa-arrow-right ml-2.5 text-xs"></i>
          </a>
        </div>
      </div>
    </div>
  </section>

  <!-- Why Choose Us: Modern Dark Bento Grid -->
  <section class="py-24 lg:py-32 bg-obsidian text-white relative overflow-hidden">
    <div class="max-w-7xl mx-auto px-5 sm:px-8 lg:px-10 relative z-10">
      <div class="flex flex-col md:flex-row md:items-end justify-between mb-14 reveal">
        <div>
          <div class="inline-flex items-center gap-2 rounded-full bg-zinc-900 border border-zinc-800 px-3.5 py-1.5 mb-4">
            <span class="w-1.5 h-1.5 rounded-full bg-scarlet"></span>
            <span class="font-mono text-[11px] uppercase tracking-[0.2em] text-zinc-300">Kenapa Memilih Kami</span>
          </div>
          <h2 class="font-display text-4xl sm:text-5xl font-bold tracking-tight">
            Keunggulan <span class="text-scarlet">Aries Music</span>
          </h2>
        </div>
        <p class="font-mono text-xs text-zinc-400 uppercase tracking-widest mt-4 md:mt-0">
          Curated Musical Production
        </p>
      </div>

      <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-5">
        <div class="rounded-3xl bg-surface border border-zinc-800 p-7 hover:border-crimson/70 transition-all duration-300 group reveal">
          <div class="flex items-center justify-between mb-8">
            <div class="w-12 h-12 rounded-2xl bg-zinc-900 border border-zinc-800 flex items-center justify-center text-scarlet group-hover:bg-crimson group-hover:text-white group-hover:border-crimson transition-colors">
              <i class="fas fa-guitar text-lg"></i>
            </div>
            <span class="font-mono text-xs text-zinc-500">01</span>
          </div>
          <h3 class="font-display text-xl font-bold text-white mb-2.5">Beragam Paket</h3>
          <p class="text-zinc-400 text-sm leading-relaxed">
            Dari Acoustic Duo hingga Orchestra lengkap, semua tersedia sesuai kebutuhan acara Anda
          </p>
        </div>

        <div class="rounded-3xl bg-surface border border-zinc-800 p-7 hover:border-crimson/70 transition-all duration-300 group reveal">
          <div class="flex items-center justify-between mb-8">
            <div class="w-12 h-12 rounded-2xl bg-zinc-900 border border-zinc-800 flex items-center justify-center text-scarlet group-hover:bg-crimson group-hover:text-white group-hover:border-crimson transition-colors">
              <i class="fas fa-volume-up text-lg"></i>
            </div>
            <span class="font-mono text-xs text-zinc-500">02</span>
          </div>
          <h3 class="font-display text-xl font-bold text-white mb-2.5">Sound System Premium</h3>
          <p class="text-zinc-400 text-sm leading-relaxed">
            Termasuk Sound System 3000–10000 Watt untuk kualitas audio terbaik di setiap acara
          </p>
        </div>

        <div class="rounded-3xl bg-surface border border-zinc-800 p-7 hover:border-crimson/70 transition-all duration-300 group reveal">
          <div class="flex items-center justify-between mb-8">
            <div class="w-12 h-12 rounded-2xl bg-zinc-900 border border-zinc-800 flex items-center justify-center text-scarlet group-hover:bg-crimson group-hover:text-white group-hover:border-crimson transition-colors">
              <i class="fas fa-award text-lg"></i>
            </div>
            <span class="font-mono text-xs text-zinc-500">03</span>
          </div>
          <h3 class="font-display text-xl font-bold text-white mb-2.5">Musisi Profesional</h3>
          <p class="text-zinc-400 text-sm leading-relaxed">
            Didukung oleh musisi berpengalaman yang siap menghibur di berbagai acara besar
          </p>
        </div>

        <div class="rounded-3xl bg-surface border border-zinc-800 p-7 hover:border-crimson/70 transition-all duration-300 group reveal">
          <div class="flex items-center justify-between mb-8">
            <div class="w-12 h-12 rounded-2xl bg-zinc-900 border border-zinc-800 flex items-center justify-center text-scarlet group-hover:bg-crimson group-hover:text-white group-hover:border-crimson transition-colors">
              <i class="fas fa-handshake text-lg"></i>
            </div>
            <span class="font-mono text-xs text-zinc-500">04</span>
          </div>
          <h3 class="font-display text-xl font-bold text-white mb-2.5">Terpercaya</h3>
          <p class="text-zinc-400 text-sm leading-relaxed">
            Dipercaya oleh <?= count($clientsList) ?>+ perusahaan nasional, multinasional, BUMN, dan instansi pemerintahan
          </p>
        </div>
      </div>
    </div>
  </section>

<?php require_once __DIR__ . '/footer.php'; ?>
