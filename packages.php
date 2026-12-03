<?php
$pageTitle  = 'Packages & Price List — Aries Music Entertainment';
$activePage = 'packages';

$allowedTabs = ['acoustic', 'electric', 'exclusive'];
$initialTab  = isset($_GET['tab']) && in_array($_GET['tab'], $allowedTabs, true) ? $_GET['tab'] : 'acoustic';

require_once __DIR__ . '/header.php';
?>

  <!-- Packages Section: Segmented Pill Control + Modern Pricing Cards -->
  <section id="packages" class="pt-32 pb-24 lg:pt-40 lg:pb-32 bg-mist">
    <div class="max-w-7xl mx-auto px-5 sm:px-8 lg:px-10">
      <div class="text-center max-w-2xl mx-auto mb-12 reveal">
        <div class="inline-flex items-center gap-2 rounded-full bg-white border border-zinc-200 px-3.5 py-1.5 mb-4">
          <span class="w-1.5 h-1.5 rounded-full bg-crimson"></span>
          <span class="font-mono text-[11px] uppercase tracking-[0.2em] text-zinc-700 font-semibold">Our Music Package</span>
        </div>
        <h2 class="font-display text-4xl sm:text-5xl font-bold text-obsidian tracking-tight mb-3">
          Price List
        </h2>
        <p class="text-zinc-600 text-sm sm:text-base">Pilih paket musik terbaik sesuai kebutuhan acara Anda</p>
      </div>

      <!-- Segmented Pill Tab Switcher -->
      <div class="flex justify-center mb-12 reveal">
        <div class="inline-flex flex-wrap justify-center gap-1.5 p-1.5 rounded-2xl sm:rounded-full bg-white border border-zinc-200 shadow-sm">
          <button type="button" class="tab-btn<?= $initialTab === 'acoustic' ? ' active' : '' ?>" data-tab="acoustic">Acoustic Band</button>
          <button type="button" class="tab-btn<?= $initialTab === 'electric' ? ' active' : '' ?>" data-tab="electric">Electric Band</button>
          <button type="button" class="tab-btn<?= $initialTab === 'exclusive' ? ' active' : '' ?>" data-tab="exclusive">Exclusive Package</button>
        </div>
      </div>

      <!-- TAB 1: Acoustic Band Package -->
      <div id="acoustic" class="tab-content<?= $initialTab === 'acoustic' ? ' active' : '' ?>">
        <div class="rounded-2xl bg-white border border-zinc-200 p-6 mb-8 flex flex-col md:flex-row md:items-center justify-between gap-4">
          <div>
            <h3 class="font-display text-2xl font-bold text-obsidian">Acoustic Band Package</h3>
            <p class="text-xs sm:text-sm text-zinc-500 mt-1">*All Package Include Sound System 3.000 Watt &amp; Music Playback</p>
          </div>
          <div>
            <span class="inline-flex items-center gap-2 rounded-full bg-mist border border-zinc-200 text-obsidian font-mono text-[11px] uppercase tracking-wider px-4 py-2 font-semibold">
              Intimate &amp; Warm Acoustic
            </span>
          </div>
        </div>

        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
          <!-- Acoustic Duo -->
          <div class="package-card rounded-3xl bg-white border border-zinc-200 flex flex-col justify-between p-7 reveal">
            <div>
              <div class="flex justify-between items-center mb-5">
                <span class="font-mono text-[11px] uppercase tracking-wider text-crimson font-semibold">Acoustic Package</span>
                <span class="w-8 h-8 rounded-full bg-mist flex items-center justify-center font-mono text-xs text-zinc-500">01</span>
              </div>
              <h3 class="font-display text-2xl font-bold text-obsidian mb-2">Duo</h3>
              <p class="font-mono text-2xl font-bold text-obsidian pb-5 mb-5 border-b border-zinc-100">Rp 3.500.000</p>
              <p class="text-sm font-semibold text-obsidian mb-4">Vocal &amp; Guitar Acoustic</p>
              <ul class="space-y-2.5 text-sm text-zinc-600 mb-8">
                <li class="flex items-center gap-2.5"><i class="fas fa-check text-crimson text-xs"></i>Sound System 3000 Watt</li>
                <li class="flex items-center gap-2.5"><i class="fas fa-check text-crimson text-xs"></i>Music Playback Included</li>
                <li class="flex items-center gap-2.5"><i class="fas fa-check text-crimson text-xs"></i>2 Professional Musicians</li>
              </ul>
            </div>
            <a href="https://wa.me/628562260285?text=Halo,%20saya%20tertarik%20dengan%20paket%20Acoustic%20Duo" target="_blank" rel="noopener noreferrer" class="btn-outline-modern w-full">Konsultasi</a>
          </div>

          <!-- Acoustic Trio -->
          <div class="package-card rounded-3xl bg-white border border-zinc-200 flex flex-col justify-between p-7 reveal">
            <div>
              <div class="flex justify-between items-center mb-5">
                <span class="font-mono text-[11px] uppercase tracking-wider text-crimson font-semibold">Acoustic Package</span>
                <span class="w-8 h-8 rounded-full bg-mist flex items-center justify-center font-mono text-xs text-zinc-500">02</span>
              </div>
              <h3 class="font-display text-2xl font-bold text-obsidian mb-2">Trio</h3>
              <p class="font-mono text-2xl font-bold text-obsidian pb-5 mb-5 border-b border-zinc-100">Rp 4.000.000</p>
              <p class="text-sm font-semibold text-obsidian mb-4">Vocal, Guitar Acoustic &amp; Bass</p>
              <ul class="space-y-2.5 text-sm text-zinc-600 mb-8">
                <li class="flex items-center gap-2.5"><i class="fas fa-check text-crimson text-xs"></i>Sound System 3000 Watt</li>
                <li class="flex items-center gap-2.5"><i class="fas fa-check text-crimson text-xs"></i>Music Playback Included</li>
                <li class="flex items-center gap-2.5"><i class="fas fa-check text-crimson text-xs"></i>3 Professional Musicians</li>
              </ul>
            </div>
            <a href="https://wa.me/628562260285?text=Halo,%20saya%20tertarik%20dengan%20paket%20Acoustic%20Trio" target="_blank" rel="noopener noreferrer" class="btn-outline-modern w-full">Konsultasi</a>
          </div>

          <!-- Acoustic Quartet -->
          <div class="package-card rounded-3xl bg-white border border-zinc-200 flex flex-col justify-between p-7 reveal">
            <div>
              <div class="flex justify-between items-center mb-5">
                <span class="font-mono text-[11px] uppercase tracking-wider text-crimson font-semibold">Acoustic Package</span>
                <span class="w-8 h-8 rounded-full bg-mist flex items-center justify-center font-mono text-xs text-zinc-500">03</span>
              </div>
              <h3 class="font-display text-2xl font-bold text-obsidian mb-2">Quartet</h3>
              <p class="font-mono text-2xl font-bold text-obsidian pb-5 mb-5 border-b border-zinc-100">Rp 5.000.000</p>
              <p class="text-sm font-semibold text-obsidian mb-4">Vocal, Guitar Acoustic, Bass &amp; Cajon</p>
              <ul class="space-y-2.5 text-sm text-zinc-600 mb-8">
                <li class="flex items-center gap-2.5"><i class="fas fa-check text-crimson text-xs"></i>Sound System 3000 Watt</li>
                <li class="flex items-center gap-2.5"><i class="fas fa-check text-crimson text-xs"></i>Music Playback Included</li>
                <li class="flex items-center gap-2.5"><i class="fas fa-check text-crimson text-xs"></i>4 Professional Musicians</li>
              </ul>
            </div>
            <a href="https://wa.me/628562260285?text=Halo,%20saya%20tertarik%20dengan%20paket%20Acoustic%20Quartet" target="_blank" rel="noopener noreferrer" class="btn-outline-modern w-full">Konsultasi</a>
          </div>

          <!-- Acoustic Quintet -->
          <div class="package-card rounded-3xl bg-white border border-zinc-200 flex flex-col justify-between p-7 reveal">
            <div>
              <div class="flex justify-between items-center mb-5">
                <span class="font-mono text-[11px] uppercase tracking-wider text-crimson font-semibold">Acoustic Package</span>
                <span class="w-8 h-8 rounded-full bg-mist flex items-center justify-center font-mono text-xs text-zinc-500">04</span>
              </div>
              <h3 class="font-display text-2xl font-bold text-obsidian mb-2">Quintet</h3>
              <p class="font-mono text-2xl font-bold text-obsidian pb-5 mb-5 border-b border-zinc-100">Rp 6.000.000</p>
              <p class="text-sm font-semibold text-obsidian mb-4">Vocal, Guitar Acoustic, Bass, Violin &amp; Cajon</p>
              <ul class="space-y-2.5 text-sm text-zinc-600 mb-8">
                <li class="flex items-center gap-2.5"><i class="fas fa-check text-crimson text-xs"></i>Sound System 3000 Watt</li>
                <li class="flex items-center gap-2.5"><i class="fas fa-check text-crimson text-xs"></i>Music Playback Included</li>
                <li class="flex items-center gap-2.5"><i class="fas fa-check text-crimson text-xs"></i>5 Professional Musicians</li>
              </ul>
            </div>
            <a href="https://wa.me/628562260285?text=Halo,%20saya%20tertarik%20dengan%20paket%20Acoustic%20Quintet" target="_blank" rel="noopener noreferrer" class="btn-outline-modern w-full">Konsultasi</a>
          </div>

          <!-- Band Acoustic -->
          <div class="package-card rounded-3xl bg-white border-2 border-obsidian flex flex-col justify-between p-7 relative reveal">
            <div>
              <div class="flex justify-between items-center mb-5">
                <span class="font-mono text-[11px] uppercase tracking-wider text-crimson font-semibold">Acoustic Package</span>
                <span class="rounded-full bg-obsidian text-white font-mono text-[10px] uppercase px-3 py-1">Full Form</span>
              </div>
              <h3 class="font-display text-2xl font-bold text-obsidian mb-2">Band Acoustic</h3>
              <p class="font-mono text-2xl font-bold text-obsidian pb-5 mb-5 border-b border-zinc-100">Rp 7.000.000</p>
              <p class="text-sm font-semibold text-obsidian mb-4">2 Vocal, Guitar Acoustic, Bass, Violin &amp; Cajon</p>
              <ul class="space-y-2.5 text-sm text-zinc-600 mb-8">
                <li class="flex items-center gap-2.5"><i class="fas fa-check text-crimson text-xs"></i>Sound System 3000 Watt</li>
                <li class="flex items-center gap-2.5"><i class="fas fa-check text-crimson text-xs"></i>Music Playback Included</li>
                <li class="flex items-center gap-2.5"><i class="fas fa-check text-crimson text-xs"></i>6 Professional Musicians</li>
              </ul>
            </div>
            <a href="https://wa.me/628562260285?text=Halo,%20saya%20tertarik%20dengan%20paket%20Band%20Acoustic" target="_blank" rel="noopener noreferrer" class="btn-crimson w-full">Konsultasi</a>
          </div>

          <!-- Custom Package Card -->
          <div class="package-card rounded-3xl bg-obsidian text-white border border-zinc-800 flex flex-col justify-between p-7 relative overflow-hidden reveal">
            <div class="absolute -right-8 -top-8 w-36 h-36 bg-crimson/20 rounded-full blur-2xl pointer-events-none"></div>
            <div>
              <div class="flex justify-between items-center mb-5">
                <span class="font-mono text-[11px] uppercase tracking-wider text-scarlet font-semibold">Need Help?</span>
                <div class="w-9 h-9 rounded-xl bg-zinc-900 border border-zinc-800 flex items-center justify-center text-scarlet">
                  <i class="fas fa-headset text-sm"></i>
                </div>
              </div>
              <h3 class="font-display text-2xl font-bold text-white mb-3">Custom Package</h3>
              <p class="text-zinc-400 text-sm leading-relaxed mb-8">
                Butuh paket khusus sesuai kebutuhan acara Anda? Tim kami siap membantu!
              </p>
            </div>
            <a href="https://wa.me/628562260285" target="_blank" rel="noopener noreferrer" class="btn-crimson w-full">
              Konsultasi Gratis
            </a>
          </div>
        </div>
      </div>

      <!-- TAB 2: Electric Band Package -->
      <div id="electric" class="tab-content<?= $initialTab === 'electric' ? ' active' : '' ?>">
        <div class="rounded-2xl bg-white border border-zinc-200 p-6 mb-8 flex flex-col md:flex-row md:items-center justify-between gap-4">
          <div>
            <h3 class="font-display text-2xl font-bold text-obsidian">Electric Band Package</h3>
            <p class="text-xs sm:text-sm text-zinc-500 mt-1">*All Package Include Sound System 3.000 Watt &amp; Music Playback</p>
          </div>
          <div>
            <span class="inline-flex items-center gap-2 rounded-full bg-mist border border-zinc-200 text-obsidian font-mono text-[11px] uppercase tracking-wider px-4 py-2 font-semibold">
              Modern &amp; Energetic Band
            </span>
          </div>
        </div>

        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
          <!-- Electric Duo -->
          <div class="package-card rounded-3xl bg-white border border-zinc-200 flex flex-col justify-between p-7 reveal">
            <div>
              <div class="flex justify-between items-center mb-5">
                <span class="font-mono text-[11px] uppercase tracking-wider text-crimson font-semibold">Electric Package</span>
                <span class="w-8 h-8 rounded-full bg-mist flex items-center justify-center font-mono text-xs text-zinc-500">01</span>
              </div>
              <h3 class="font-display text-2xl font-bold text-obsidian mb-2">Duo</h3>
              <p class="font-mono text-2xl font-bold text-obsidian pb-5 mb-5 border-b border-zinc-100">Rp 3.500.000</p>
              <p class="text-sm font-semibold text-obsidian mb-4">Vocal &amp; Keyboard</p>
              <ul class="space-y-2.5 text-sm text-zinc-600 mb-8">
                <li class="flex items-center gap-2.5"><i class="fas fa-check text-crimson text-xs"></i>Sound System 3000 Watt</li>
                <li class="flex items-center gap-2.5"><i class="fas fa-check text-crimson text-xs"></i>Music Playback Included</li>
                <li class="flex items-center gap-2.5"><i class="fas fa-check text-crimson text-xs"></i>2 Professional Musicians</li>
              </ul>
            </div>
            <a href="https://wa.me/628562260285?text=Halo,%20saya%20tertarik%20dengan%20paket%20Electric%20Duo" target="_blank" rel="noopener noreferrer" class="btn-outline-modern w-full">Konsultasi</a>
          </div>

          <!-- Electric Trio -->
          <div class="package-card rounded-3xl bg-white border border-zinc-200 flex flex-col justify-between p-7 reveal">
            <div>
              <div class="flex justify-between items-center mb-5">
                <span class="font-mono text-[11px] uppercase tracking-wider text-crimson font-semibold">Electric Package</span>
                <span class="w-8 h-8 rounded-full bg-mist flex items-center justify-center font-mono text-xs text-zinc-500">02</span>
              </div>
              <h3 class="font-display text-2xl font-bold text-obsidian mb-2">Trio</h3>
              <p class="font-mono text-2xl font-bold text-obsidian pb-5 mb-5 border-b border-zinc-100">Rp 4.000.000</p>
              <p class="text-sm font-semibold text-obsidian mb-4">Vocal, Keyboard &amp; Saxophone</p>
              <ul class="space-y-2.5 text-sm text-zinc-600 mb-8">
                <li class="flex items-center gap-2.5"><i class="fas fa-check text-crimson text-xs"></i>Sound System 3000 Watt</li>
                <li class="flex items-center gap-2.5"><i class="fas fa-check text-crimson text-xs"></i>Music Playback Included</li>
                <li class="flex items-center gap-2.5"><i class="fas fa-check text-crimson text-xs"></i>3 Professional Musicians</li>
              </ul>
            </div>
            <a href="https://wa.me/628562260285?text=Halo,%20saya%20tertarik%20dengan%20paket%20Electric%20Trio" target="_blank" rel="noopener noreferrer" class="btn-outline-modern w-full">Konsultasi</a>
          </div>

          <!-- Electric Quartet -->
          <div class="package-card rounded-3xl bg-white border border-zinc-200 flex flex-col justify-between p-7 reveal">
            <div>
              <div class="flex justify-between items-center mb-5">
                <span class="font-mono text-[11px] uppercase tracking-wider text-crimson font-semibold">Electric Package</span>
                <span class="w-8 h-8 rounded-full bg-mist flex items-center justify-center font-mono text-xs text-zinc-500">03</span>
              </div>
              <h3 class="font-display text-2xl font-bold text-obsidian mb-2">Quartet</h3>
              <p class="font-mono text-2xl font-bold text-obsidian pb-5 mb-5 border-b border-zinc-100">Rp 5.000.000</p>
              <p class="text-sm font-semibold text-obsidian mb-4">Vocal, Keyboard, Bass &amp; Saxophone</p>
              <ul class="space-y-2.5 text-sm text-zinc-600 mb-8">
                <li class="flex items-center gap-2.5"><i class="fas fa-check text-crimson text-xs"></i>Sound System 3000 Watt</li>
                <li class="flex items-center gap-2.5"><i class="fas fa-check text-crimson text-xs"></i>Music Playback Included</li>
                <li class="flex items-center gap-2.5"><i class="fas fa-check text-crimson text-xs"></i>4 Professional Musicians</li>
              </ul>
            </div>
            <a href="https://wa.me/628562260285?text=Halo,%20saya%20tertarik%20dengan%20paket%20Electric%20Quartet" target="_blank" rel="noopener noreferrer" class="btn-outline-modern w-full">Konsultasi</a>
          </div>

          <!-- Electric Quintet -->
          <div class="package-card rounded-3xl bg-white border border-zinc-200 flex flex-col justify-between p-7 reveal">
            <div>
              <div class="flex justify-between items-center mb-5">
                <span class="font-mono text-[11px] uppercase tracking-wider text-crimson font-semibold">Electric Package</span>
                <span class="w-8 h-8 rounded-full bg-mist flex items-center justify-center font-mono text-xs text-zinc-500">04</span>
              </div>
              <h3 class="font-display text-2xl font-bold text-obsidian mb-2">Quintet</h3>
              <p class="font-mono text-2xl font-bold text-obsidian pb-5 mb-5 border-b border-zinc-100">Rp 6.000.000</p>
              <p class="text-sm font-semibold text-obsidian mb-4">Vocal, Keyboard, Bass, Saxophone &amp; Drum Pad</p>
              <ul class="space-y-2.5 text-sm text-zinc-600 mb-8">
                <li class="flex items-center gap-2.5"><i class="fas fa-check text-crimson text-xs"></i>Sound System 3000 Watt</li>
                <li class="flex items-center gap-2.5"><i class="fas fa-check text-crimson text-xs"></i>Music Playback Included</li>
                <li class="flex items-center gap-2.5"><i class="fas fa-check text-crimson text-xs"></i>5 Professional Musicians</li>
              </ul>
            </div>
            <a href="https://wa.me/628562260285?text=Halo,%20saya%20tertarik%20dengan%20paket%20Electric%20Quintet" target="_blank" rel="noopener noreferrer" class="btn-outline-modern w-full">Konsultasi</a>
          </div>

          <!-- Electric Band 1 -->
          <div class="package-card rounded-3xl bg-white border border-zinc-200 flex flex-col justify-between p-7 reveal">
            <div>
              <div class="flex justify-between items-center mb-5">
                <span class="font-mono text-[11px] uppercase tracking-wider text-crimson font-semibold">Electric Package</span>
                <span class="w-8 h-8 rounded-full bg-mist flex items-center justify-center font-mono text-xs text-zinc-500">05</span>
              </div>
              <h3 class="font-display text-2xl font-bold text-obsidian mb-2">Electric Band 1</h3>
              <p class="font-mono text-2xl font-bold text-obsidian pb-5 mb-5 border-b border-zinc-100">Rp 7.000.000</p>
              <p class="text-sm font-semibold text-obsidian mb-4">2 Vocal (Male &amp; Female), Keyboard, Bass, Saxophone &amp; Drum Electric</p>
              <ul class="space-y-2.5 text-sm text-zinc-600 mb-8">
                <li class="flex items-center gap-2.5"><i class="fas fa-check text-crimson text-xs"></i>Sound System 3000 Watt</li>
                <li class="flex items-center gap-2.5"><i class="fas fa-check text-crimson text-xs"></i>Music Playback Included</li>
                <li class="flex items-center gap-2.5"><i class="fas fa-check text-crimson text-xs"></i>6 Professional Musicians</li>
              </ul>
            </div>
            <a href="https://wa.me/628562260285?text=Halo,%20saya%20tertarik%20dengan%20paket%20Electric%20Band%201" target="_blank" rel="noopener noreferrer" class="btn-outline-modern w-full">Konsultasi</a>
          </div>

          <!-- Electric Band 2 (Best) -->
          <div class="package-card rounded-3xl bg-obsidian text-white border border-zinc-800 flex flex-col justify-between p-7 relative overflow-hidden reveal">
            <div class="absolute -right-8 -top-8 w-36 h-36 bg-crimson/20 rounded-full blur-2xl pointer-events-none"></div>
            <div>
              <div class="flex justify-between items-center mb-5">
                <span class="font-mono text-[11px] uppercase tracking-wider text-scarlet font-semibold">Electric Package</span>
                <span class="rounded-full bg-crimson text-white font-mono text-[10px] uppercase tracking-wider px-3 py-1 font-semibold">Best</span>
              </div>
              <h3 class="font-display text-2xl font-bold text-white mb-2">Electric Band 2</h3>
              <p class="font-mono text-2xl font-bold text-white pb-5 mb-5 border-b border-zinc-800">Rp 8.000.000</p>
              <p class="text-sm font-medium text-zinc-200 mb-4">2 Vocal (Male &amp; Female), Keyboard, Guitar Electric, Bass, Saxophone &amp; Drum Electric</p>
              <ul class="space-y-2.5 text-sm text-zinc-300 mb-8">
                <li class="flex items-center gap-2.5"><i class="fas fa-check text-scarlet text-xs"></i>Sound System 3000 Watt</li>
                <li class="flex items-center gap-2.5"><i class="fas fa-check text-scarlet text-xs"></i>Music Playback Included</li>
                <li class="flex items-center gap-2.5"><i class="fas fa-check text-scarlet text-xs"></i>7 Professional Musicians</li>
              </ul>
            </div>
            <a href="https://wa.me/628562260285?text=Halo,%20saya%20tertarik%20dengan%20paket%20Electric%20Band%202" target="_blank" rel="noopener noreferrer" class="btn-crimson w-full">Konsultasi</a>
          </div>
        </div>
      </div>

      <!-- TAB 3: Exclusive Package -->
      <div id="exclusive" class="tab-content<?= $initialTab === 'exclusive' ? ' active' : '' ?>">
        <div class="rounded-2xl bg-white border border-zinc-200 p-6 mb-8 flex flex-col md:flex-row md:items-center justify-between gap-4">
          <div>
            <h3 class="font-display text-2xl font-bold text-obsidian">Pricelist Exclusive Package</h3>
            <p class="text-xs sm:text-sm text-zinc-500 mt-1">Paket Premium untuk Wedding, Gala Dinner &amp; Grand Event (Sound 5.000–10.000 Watt)</p>
          </div>
          <div>
            <span class="inline-flex items-center gap-2 rounded-full bg-crimson text-white font-mono text-[11px] uppercase tracking-wider px-4 py-2 font-semibold">
              Grand Production &amp; Orchestra
            </span>
          </div>
        </div>

        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
          <!-- Band Combo -->
          <div class="package-card rounded-3xl bg-white border border-zinc-200 flex flex-col justify-between p-7 reveal">
            <div>
              <div class="flex justify-between items-center mb-5">
                <span class="font-mono text-[11px] uppercase tracking-wider text-crimson font-semibold">Exclusive</span>
                <span class="w-8 h-8 rounded-full bg-mist flex items-center justify-center font-mono text-xs text-zinc-500">01</span>
              </div>
              <h3 class="font-display text-2xl font-bold text-obsidian mb-2">Band Combo</h3>
              <p class="font-mono text-2xl font-bold text-obsidian pb-5 mb-5 border-b border-zinc-100">Rp 12.500.000</p>
              <ul class="space-y-3 text-sm text-zinc-600 mb-8">
                <li class="flex items-start gap-2.5"><i class="fas fa-check text-crimson text-xs mt-1"></i><span>Vocal Female &amp; Male, Portable Piano, Guitar, Bass, Drum, Saxophone, Percussion, Harpa</span></li>
                <li class="flex items-start gap-2.5"><i class="fas fa-check text-crimson text-xs mt-1"></i><span class="font-semibold text-obsidian">Sound 5.000 Watt</span></li>
              </ul>
            </div>
            <a href="https://wa.me/628562260285?text=Halo,%20saya%20tertarik%20dengan%20paket%20Band%20Combo" target="_blank" rel="noopener noreferrer" class="btn-outline-modern w-full">Konsultasi</a>
          </div>

          <!-- Big Band -->
          <div class="package-card rounded-3xl bg-white border border-zinc-200 flex flex-col justify-between p-7 reveal">
            <div>
              <div class="flex justify-between items-center mb-5">
                <span class="font-mono text-[11px] uppercase tracking-wider text-crimson font-semibold">Exclusive</span>
                <span class="w-8 h-8 rounded-full bg-mist flex items-center justify-center font-mono text-xs text-zinc-500">02</span>
              </div>
              <h3 class="font-display text-2xl font-bold text-obsidian mb-2">Big Band</h3>
              <p class="font-mono text-2xl font-bold text-obsidian pb-5 mb-5 border-b border-zinc-100">Rp 15.000.000</p>
              <ul class="space-y-3 text-sm text-zinc-600 mb-8">
                <li class="flex items-start gap-2.5"><i class="fas fa-check text-crimson text-xs mt-1"></i><span>Vocal Female &amp; Male, Portable Piano, Guitar, Bass, Drum, Saxophone Alto, Saxophone Tenor, Trumpet, Trombone</span></li>
                <li class="flex items-start gap-2.5"><i class="fas fa-check text-crimson text-xs mt-1"></i><span class="font-semibold text-obsidian">Sound 5.000 Watt</span></li>
              </ul>
            </div>
            <a href="https://wa.me/628562260285?text=Halo,%20saya%20tertarik%20dengan%20paket%20Big%20Band" target="_blank" rel="noopener noreferrer" class="btn-outline-modern w-full">Konsultasi</a>
          </div>

          <!-- Mini Chamber -->
          <div class="package-card rounded-3xl bg-white border border-zinc-200 flex flex-col justify-between p-7 reveal">
            <div>
              <div class="flex justify-between items-center mb-5">
                <span class="font-mono text-[11px] uppercase tracking-wider text-crimson font-semibold">Exclusive</span>
                <span class="w-8 h-8 rounded-full bg-mist flex items-center justify-center font-mono text-xs text-zinc-500">03</span>
              </div>
              <h3 class="font-display text-2xl font-bold text-obsidian mb-2">Mini Chamber</h3>
              <p class="font-mono text-2xl font-bold text-obsidian pb-5 mb-5 border-b border-zinc-100">Rp 15.000.000</p>
              <ul class="space-y-3 text-sm text-zinc-600 mb-8">
                <li class="flex items-start gap-2.5"><i class="fas fa-check text-crimson text-xs mt-1"></i><span>Vocal Female &amp; Male, Grand Piano, Guitar, Bass, Drum, Saxophone, 2 Violin, Viola, Cello, Harpa</span></li>
                <li class="flex items-start gap-2.5"><i class="fas fa-check text-crimson text-xs mt-1"></i><span class="font-semibold text-obsidian">Sound 5.000 Watt</span></li>
              </ul>
            </div>
            <a href="https://wa.me/628562260285?text=Halo,%20saya%20tertarik%20dengan%20paket%20Mini%20Chamber" target="_blank" rel="noopener noreferrer" class="btn-outline-modern w-full">Konsultasi</a>
          </div>

          <!-- Chamber (Premium) -->
          <div class="package-card rounded-3xl bg-white border-2 border-obsidian flex flex-col justify-between p-7 relative reveal">
            <div>
              <div class="flex justify-between items-center mb-5">
                <span class="font-mono text-[11px] uppercase tracking-wider text-crimson font-semibold">Exclusive</span>
                <span class="rounded-full bg-obsidian text-white font-mono text-[10px] uppercase tracking-wider px-3 py-1 font-semibold">Premium</span>
              </div>
              <h3 class="font-display text-2xl font-bold text-obsidian mb-2">Chamber</h3>
              <p class="font-mono text-2xl font-bold text-obsidian pb-5 mb-5 border-b border-zinc-100">Rp 25.000.000</p>
              <ul class="space-y-3 text-sm text-zinc-600 mb-8">
                <li class="flex items-start gap-2.5"><i class="fas fa-check text-crimson text-xs mt-1"></i><span>Vocal Female &amp; Male, Grand Piano, Guitar, Bass, Drum, 2 Violin, Viola, Cello, Saxophone Alto, Saxophone Tenor, Trumpet, Trombone, Harpa</span></li>
                <li class="flex items-start gap-2.5"><i class="fas fa-check text-crimson text-xs mt-1"></i><span class="font-semibold text-obsidian">Sound 7.000 Watt</span></li>
                <li class="flex items-start gap-2.5"><i class="fas fa-check text-crimson text-xs mt-1"></i><span>Amply &amp; Drum Acoustic</span></li>
              </ul>
            </div>
            <a href="https://wa.me/628562260285?text=Halo,%20saya%20tertarik%20dengan%20paket%20Chamber" target="_blank" rel="noopener noreferrer" class="btn-outline-modern w-full">Konsultasi</a>
          </div>

          <!-- Orchestra (Ultimate) -->
          <div class="package-card rounded-3xl bg-obsidian text-white border border-zinc-800 flex flex-col justify-between p-7 relative overflow-hidden reveal">
            <div class="absolute -right-8 -top-8 w-40 h-40 bg-crimson/25 rounded-full blur-2xl pointer-events-none"></div>
            <div>
              <div class="flex justify-between items-center mb-5">
                <span class="font-mono text-[11px] uppercase tracking-wider text-scarlet font-semibold">Exclusive</span>
                <span class="rounded-full bg-crimson text-white font-mono text-[10px] uppercase tracking-wider px-3 py-1 font-semibold">Ultimate</span>
              </div>
              <h3 class="font-display text-2xl font-bold text-white mb-2">Orchestra</h3>
              <p class="font-mono text-2xl font-bold text-scarlet pb-5 mb-5 border-b border-zinc-800">Rp 40.000.000</p>
              <ul class="space-y-3 text-sm text-zinc-300 mb-8">
                <li class="flex items-start gap-2.5"><i class="fas fa-check text-scarlet text-xs mt-1"></i><span>Vocal Female &amp; Male, Grand Piano, Guitar, Bass, Drum, 4 Violin, 2 Viola, 2 Cello, Saxophone Alto, Saxophone Tenor, Trumpet, Trombone, Flute, Harpa</span></li>
                <li class="flex items-start gap-2.5"><i class="fas fa-check text-scarlet text-xs mt-1"></i><span class="font-semibold text-white">Sound 10.000 Watt</span></li>
                <li class="flex items-start gap-2.5"><i class="fas fa-check text-scarlet text-xs mt-1"></i><span>Amply &amp; Drum Acoustic</span></li>
              </ul>
            </div>
            <a href="https://wa.me/628562260285?text=Halo,%20saya%20tertarik%20dengan%20paket%20Orchestra" target="_blank" rel="noopener noreferrer" class="btn-crimson w-full">Konsultasi</a>
          </div>

          <!-- Special Request -->
          <div class="package-card rounded-3xl bg-white border border-zinc-200 flex flex-col justify-between p-7 reveal">
            <div>
              <div class="flex justify-between items-center mb-5">
                <span class="font-mono text-[11px] uppercase tracking-wider text-crimson font-semibold">Custom</span>
                <div class="w-9 h-9 rounded-xl bg-mist flex items-center justify-center text-obsidian">
                  <i class="fas fa-sliders-h text-sm"></i>
                </div>
              </div>
              <h3 class="font-display text-2xl font-bold text-obsidian mb-3">Special Request</h3>
              <p class="text-zinc-600 text-sm leading-relaxed mb-8">
                Paket khusus sesuai tema dan budget acara Anda. Konsultasikan dengan tim profesional kami.
              </p>
            </div>
            <a href="https://wa.me/628562260285" target="_blank" rel="noopener noreferrer" class="btn-outline-modern w-full">
              Hubungi Kami
            </a>
          </div>
        </div>
      </div>
    </div>
  </section>

<?php require_once __DIR__ . '/footer.php'; ?>
