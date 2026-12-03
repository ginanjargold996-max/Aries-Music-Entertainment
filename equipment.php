<?php
$pageTitle  = 'Equipment Band & Sound System — Aries Music Entertainment';
$activePage = 'equipment';
require_once __DIR__ . '/header.php';
?>

  <!-- Hero Banner Equipment Section -->
  <section class="pt-32 pb-20 lg:pt-40 lg:pb-24 bg-obsidian text-white relative overflow-hidden">
    <div class="absolute inset-0">
      <img src="pic (8).jpeg" alt="Aries Music Equipment Stage" class="w-full h-full object-cover grayscale contrast-125 opacity-20">
      <div class="absolute inset-0 bg-gradient-to-b from-obsidian/85 via-obsidian/90 to-obsidian"></div>
      <div class="absolute -top-20 right-1/3 w-[440px] h-[440px] bg-crimson/20 rounded-full blur-[130px] pointer-events-none"></div>
    </div>

    <div class="relative z-10 max-w-7xl mx-auto px-5 sm:px-8 lg:px-10">
      <div class="grid lg:grid-cols-12 gap-10 items-center">
        <div class="lg:col-span-7 animate-hero">
          <div class="inline-flex items-center gap-2.5 rounded-full bg-zinc-900 border border-zinc-800 px-4 py-1.5 mb-5">
            <span class="w-2 h-2 rounded-full bg-scarlet animate-pulse"></span>
            <span class="font-mono text-[11px] uppercase tracking-[0.2em] text-zinc-300 font-semibold">Technical Rider &amp; Gear</span>
          </div>
          <h1 class="font-display text-4xl sm:text-5xl lg:text-6xl font-bold tracking-tight leading-[1.05] mb-5">
            Band <span class="text-scarlet">Equipment</span> &amp; Sound System
          </h1>
          <p class="text-zinc-300 text-base sm:text-lg leading-relaxed max-w-2xl mb-8">
            Standar produksi audio panggung profesional dengan instrumen musik kelas konser, sistem mikrofon wireless jernih, digital mixing console, dan sound system berdaya 3.000 hingga 10.000 Watt.
          </p>
          <div class="flex flex-wrap gap-3.5">
            <a href="#sound-system" class="btn-crimson">
              Spesifikasi Sound <i class="fas fa-sliders ml-2 text-xs"></i>
            </a>
            <a href="https://wa.me/628562260285?text=Halo%20Aries%20Music,%20saya%20ingin%20konsultasi%20mengenai%20Equipment%20Band%20%26%20Sound%20System" target="_blank" rel="noopener noreferrer" class="btn-glass-light">
              <i class="fab fa-whatsapp mr-2 text-scarlet text-base"></i>Request Technical Rider
            </a>
          </div>
        </div>

        <div class="lg:col-span-5 animate-hero" style="animation-delay: 0.14s;">
          <div class="rounded-3xl bg-surface/90 border border-zinc-800 p-5 sm:p-6 shadow-2xl">
            <div class="grid grid-cols-2 gap-3 mb-3">
              <div class="rounded-2xl overflow-hidden border border-zinc-800 aspect-[4/3]">
                <img src="pic (3).jpeg" alt="Grand Piano & Stage Gear" class="w-full h-full object-cover md:grayscale md:hover:grayscale-0 transition-all duration-500">
              </div>
              <div class="rounded-2xl overflow-hidden border border-zinc-800 aspect-[4/3]">
                <img src="pic (5).jpeg" alt="Brass & Band Instruments" class="w-full h-full object-cover md:grayscale md:hover:grayscale-0 transition-all duration-500">
              </div>
            </div>
            <div class="grid grid-cols-3 gap-2 sm:gap-2.5 text-center">
              <div class="rounded-xl bg-zinc-900/90 border border-zinc-800 p-2.5 sm:p-3">
                <p class="font-display text-sm sm:text-lg font-bold text-white whitespace-nowrap">3K–10KW</p>
                <p class="font-mono text-[9px] sm:text-[10px] uppercase text-zinc-400 mt-0.5">FOH Output</p>
              </div>
              <div class="rounded-xl bg-zinc-900/90 border border-zinc-800 p-2.5 sm:p-3">
                <p class="font-display text-sm sm:text-lg font-bold text-white whitespace-nowrap">32 Ch</p>
                <p class="font-mono text-[9px] sm:text-[10px] uppercase text-zinc-400 mt-0.5">Digital Mixer</p>
              </div>
              <div class="rounded-xl bg-zinc-900/90 border border-zinc-800 p-2.5 sm:p-3">
                <p class="font-display text-sm sm:text-lg font-bold text-white whitespace-nowrap">100%</p>
                <p class="font-mono text-[9px] sm:text-[10px] uppercase text-zinc-400 mt-0.5">Pro Backline</p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Category Filter Tabs for Equipment -->
  <section class="py-24 lg:py-28 bg-mist">
    <div class="max-w-7xl mx-auto px-5 sm:px-8 lg:px-10">
      <div class="text-center max-w-2xl mx-auto mb-12">
        <div class="inline-flex items-center gap-2 rounded-full bg-white border border-zinc-200 px-3.5 py-1.5 mb-4">
          <span class="w-1.5 h-1.5 rounded-full bg-crimson"></span>
          <span class="font-mono text-[11px] uppercase tracking-[0.2em] text-zinc-700 font-semibold">Backline &amp; Instruments</span>
        </div>
        <h2 class="font-display text-4xl sm:text-5xl font-bold text-obsidian tracking-tight mb-3">
          Daftar <span class="text-crimson">Equipment Band</span>
        </h2>
        <p class="text-zinc-600 text-sm sm:text-base">
          Instrumen dan perlengkapan panggung lengkap yang kami sediakan untuk menjamin kualitas artistik dan kejernihan suara terbaik
        </p>
      </div>

      <!-- Segmented Pill Switcher -->
      <div class="flex justify-center mb-12">
        <div class="inline-flex flex-wrap justify-center gap-1.5 p-1.5 rounded-2xl sm:rounded-full bg-white border border-zinc-200 shadow-sm">
          <button type="button" class="tab-btn active" data-tab="eq-keys">Keys &amp; Strings</button>
          <button type="button" class="tab-btn" data-tab="eq-rhythm">Guitar, Bass &amp; Drums</button>
          <button type="button" class="tab-btn" data-tab="eq-orchestra">Brass &amp; Orchestra</button>
          <button type="button" class="tab-btn" data-tab="eq-audio">Microphones &amp; FOH Mixer</button>
        </div>
      </div>

      <!-- TAB 1: Keys & Strings -->
      <div id="eq-keys" class="tab-content active">
        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
          <!-- Grand Piano -->
          <div class="package-card rounded-3xl bg-white border border-zinc-200 overflow-hidden flex flex-col justify-between reveal">
            <div>
              <div class="h-48 overflow-hidden relative bg-obsidian">
                <img src="pic (3).jpeg" alt="Grand Piano Shell & Stage Piano" class="w-full h-full object-cover md:grayscale md:hover:grayscale-0 transition-all duration-500">
                <span class="absolute top-3.5 right-3.5 rounded-full bg-obsidian/90 text-white font-mono text-[10px] uppercase px-3 py-1 border border-zinc-700">Exclusive Gear</span>
              </div>
              <div class="p-7">
                <span class="font-mono text-[11px] uppercase tracking-wider text-crimson font-semibold">Keyboards &amp; Piano</span>
                <h3 class="font-display text-2xl font-bold text-obsidian mt-1 mb-3">Grand Piano &amp; Stage Piano</h3>
                <p class="text-zinc-600 text-sm leading-relaxed mb-5">
                  Tampilan mewah Baby Grand Piano untuk paket Mini Chamber, Chamber, dan Orchestra maupun Portable Stage Piano 88-keys weighted action.
                </p>
                <ul class="space-y-2 text-xs sm:text-sm text-zinc-700">
                  <li class="flex items-center gap-2.5"><i class="fas fa-check text-crimson text-xs"></i>Grand Piano Acoustic / Baby Grand Shell</li>
                  <li class="flex items-center gap-2.5"><i class="fas fa-check text-crimson text-xs"></i>88-Keys Weighted Hammer Action Piano</li>
                  <li class="flex items-center gap-2.5"><i class="fas fa-check text-crimson text-xs"></i>Stereo Direct Box (DI) &amp; Sustain Pedal</li>
                </ul>
              </div>
            </div>
          </div>

          <!-- Synthesizer & Keyboard -->
          <div class="package-card rounded-3xl bg-white border border-zinc-200 overflow-hidden flex flex-col justify-between reveal">
            <div>
              <div class="h-48 overflow-hidden relative bg-obsidian">
                <img src="pic (2).jpeg" alt="Workstation Keyboard" class="w-full h-full object-cover md:grayscale md:hover:grayscale-0 transition-all duration-500">
                <span class="absolute top-3.5 right-3.5 rounded-full bg-obsidian/90 text-white font-mono text-[10px] uppercase px-3 py-1 border border-zinc-700">All Electric Packages</span>
              </div>
              <div class="p-7">
                <span class="font-mono text-[11px] uppercase tracking-wider text-crimson font-semibold">Synthesizer</span>
                <h3 class="font-display text-2xl font-bold text-obsidian mt-1 mb-3">Workstation Keyboard</h3>
                <p class="text-zinc-600 text-sm leading-relaxed mb-5">
                  Keyboard synthesizer profesional dengan bank suara lengkap untuk kebutuhan pop, jazz, R&amp;B, hingga cinematic hits.
                </p>
                <ul class="space-y-2 text-xs sm:text-sm text-zinc-700">
                  <li class="flex items-center gap-2.5"><i class="fas fa-check text-crimson text-xs"></i>Roland / Yamaha / Korg Pro Workstation</li>
                  <li class="flex items-center gap-2.5"><i class="fas fa-check text-crimson text-xs"></i>Keyboard Amplifier Monitor &amp; Dual Tier Stand</li>
                  <li class="flex items-center gap-2.5"><i class="fas fa-check text-crimson text-xs"></i>Music Playback &amp; Backing Track Interface</li>
                </ul>
              </div>
            </div>
          </div>

          <!-- Concert Harp -->
          <div class="package-card rounded-3xl bg-white border border-zinc-200 overflow-hidden flex flex-col justify-between reveal">
            <div>
              <div class="h-48 overflow-hidden relative bg-obsidian">
                <img src="pic (11).jpeg" alt="Concert Harp" class="w-full h-full object-cover md:grayscale md:hover:grayscale-0 transition-all duration-500">
                <span class="absolute top-3.5 right-3.5 rounded-full bg-crimson text-white font-mono text-[10px] uppercase px-3 py-1">Signature</span>
              </div>
              <div class="p-7">
                <span class="font-mono text-[11px] uppercase tracking-wider text-crimson font-semibold">Classical Plucked String</span>
                <h3 class="font-display text-2xl font-bold text-obsidian mt-1 mb-3">Concert &amp; Lever Harpa</h3>
                <p class="text-zinc-600 text-sm leading-relaxed mb-5">
                  Instrumen harpa elegan yang memberikan nuansa megah, romantis, dan eksklusif pada paket Band Combo, Chamber, dan Orchestra.
                </p>
                <ul class="space-y-2 text-xs sm:text-sm text-zinc-700">
                  <li class="flex items-center gap-2.5"><i class="fas fa-check text-crimson text-xs"></i>Full Concert / Pedal &amp; Lever Harp</li>
                  <li class="flex items-center gap-2.5"><i class="fas fa-check text-crimson text-xs"></i>Dedicated Condenser Pickup &amp; Preamp</li>
                  <li class="flex items-center gap-2.5"><i class="fas fa-check text-crimson text-xs"></i>Visual Stage Centerpiece untuk Wedding &amp; Gala</li>
                </ul>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- TAB 2: Guitar, Bass & Drums -->
      <div id="eq-rhythm" class="tab-content">
        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
          <!-- Acoustic & Electric Guitars -->
          <div class="package-card rounded-3xl bg-white border border-zinc-200 overflow-hidden flex flex-col justify-between reveal">
            <div>
              <div class="h-48 overflow-hidden relative bg-obsidian">
                <img src="pic (4).jpeg" alt="Acoustic & Electric Guitars" class="w-full h-full object-cover md:grayscale md:hover:grayscale-0 transition-all duration-500">
                <span class="absolute top-3.5 right-3.5 rounded-full bg-obsidian/90 text-white font-mono text-[10px] uppercase px-3 py-1 border border-zinc-700">Acoustic &amp; Electric</span>
              </div>
              <div class="p-7">
                <span class="font-mono text-[11px] uppercase tracking-wider text-crimson font-semibold">Guitars &amp; Amply</span>
                <h3 class="font-display text-2xl font-bold text-obsidian mt-1 mb-3">Guitar Acoustic &amp; Electric</h3>
                <p class="text-zinc-600 text-sm leading-relaxed mb-5">
                  Gitar akustik-elektrik bersuara hangat serta gitar elektrik dengan multi-effect processor dan amplifier kabinet.
                </p>
                <ul class="space-y-2 text-xs sm:text-sm text-zinc-700">
                  <li class="flex items-center gap-2.5"><i class="fas fa-check text-crimson text-xs"></i>Taylor / Yamaha / Fender Acoustic-Electric</li>
                  <li class="flex items-center gap-2.5"><i class="fas fa-check text-crimson text-xs"></i>Electric Guitar + Multi-FX Modeler</li>
                  <li class="flex items-center gap-2.5"><i class="fas fa-check text-crimson text-xs"></i>Roland Jazz Chorus / Fender Guitar Amply</li>
                </ul>
              </div>
            </div>
          </div>

          <!-- Electric & Acoustic Bass -->
          <div class="package-card rounded-3xl bg-white border border-zinc-200 overflow-hidden flex flex-col justify-between reveal">
            <div>
              <div class="h-48 overflow-hidden relative bg-obsidian">
                <img src="pic (6).jpeg" alt="Electric Bass & Amp" class="w-full h-full object-cover md:grayscale md:hover:grayscale-0 transition-all duration-500">
                <span class="absolute top-3.5 right-3.5 rounded-full bg-obsidian/90 text-white font-mono text-[10px] uppercase px-3 py-1 border border-zinc-700">Low-End Section</span>
              </div>
              <div class="p-7">
                <span class="font-mono text-[11px] uppercase tracking-wider text-crimson font-semibold">Bass Section</span>
                <h3 class="font-display text-2xl font-bold text-obsidian mt-1 mb-3">4 &amp; 5-String Electric Bass</h3>
                <p class="text-zinc-600 text-sm leading-relaxed mb-5">
                  Fondasi groove yang solid dan punchy dengan bass elektrik 5-senar serta bass combo amplifier berdaya tinggi.
                </p>
                <ul class="space-y-2 text-xs sm:text-sm text-zinc-700">
                  <li class="flex items-center gap-2.5"><i class="fas fa-check text-crimson text-xs"></i>Fender / MusicMan / Sire 5-String Jazz Bass</li>
                  <li class="flex items-center gap-2.5"><i class="fas fa-check text-crimson text-xs"></i>Dedicated Bass Preamp &amp; Active DI Box</li>
                  <li class="flex items-center gap-2.5"><i class="fas fa-check text-crimson text-xs"></i>Hartke / Ampeg / Markbass Bass Amplifier</li>
                </ul>
              </div>
            </div>
          </div>

          <!-- Drums & Percussion -->
          <div class="package-card rounded-3xl bg-white border border-zinc-200 overflow-hidden flex flex-col justify-between reveal">
            <div>
              <div class="h-48 overflow-hidden relative bg-obsidian">
                <img src="pic (9).jpeg" alt="Drum Set & Percussion" class="w-full h-full object-cover md:grayscale md:hover:grayscale-0 transition-all duration-500">
                <span class="absolute top-3.5 right-3.5 rounded-full bg-obsidian/90 text-white font-mono text-[10px] uppercase px-3 py-1 border border-zinc-700">Rhythm &amp; Groove</span>
              </div>
              <div class="p-7">
                <span class="font-mono text-[11px] uppercase tracking-wider text-crimson font-semibold">Drums &amp; Percussion</span>
                <h3 class="font-display text-2xl font-bold text-obsidian mt-1 mb-3">Acoustic Drum, Electric &amp; Cajon</h3>
                <p class="text-zinc-600 text-sm leading-relaxed mb-5">
                  Fleksibilitas set ritmik sesuai venue: Cajon &amp; Drum Pad untuk ruangan intimate, Electric Drum, hingga Full Acoustic Drum Set.
                </p>
                <ul class="space-y-2 text-xs sm:text-sm text-zinc-700">
                  <li class="flex items-center gap-2.5"><i class="fas fa-check text-crimson text-xs"></i>Full Acoustic Drum Set + Cymbal Brass Set</li>
                  <li class="flex items-center gap-2.5"><i class="fas fa-check text-crimson text-xs"></i>Roland V-Drums Electric &amp; SPD-SX Sampling Pad</li>
                  <li class="flex items-center gap-2.5"><i class="fas fa-check text-crimson text-xs"></i>Spanish Cajon, Conga, Chimes &amp; Latin Percussion</li>
                </ul>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- TAB 3: Brass & Orchestra -->
      <div id="eq-orchestra" class="tab-content">
        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
          <!-- String Ensemble -->
          <div class="package-card rounded-3xl bg-white border border-zinc-200 overflow-hidden flex flex-col justify-between reveal">
            <div>
              <div class="h-48 overflow-hidden relative bg-obsidian">
                <img src="pic (10).jpeg" alt="Violin, Viola & Cello Section" class="w-full h-full object-cover md:grayscale md:hover:grayscale-0 transition-all duration-500">
                <span class="absolute top-3.5 right-3.5 rounded-full bg-crimson text-white font-mono text-[10px] uppercase px-3 py-1">Chamber &amp; Orchestra</span>
              </div>
              <div class="p-7">
                <span class="font-mono text-[11px] uppercase tracking-wider text-crimson font-semibold">Bowed Strings</span>
                <h3 class="font-display text-2xl font-bold text-obsidian mt-1 mb-3">Violin, Viola &amp; Cello Section</h3>
                <p class="text-zinc-600 text-sm leading-relaxed mb-5">
                  Ansambel string klasik hingga 4 Violin, 2 Viola, dan 2 Cello yang dilengkapi clip-on condenser microphone khusus instrumen gesek.
                </p>
                <ul class="space-y-2 text-xs sm:text-sm text-zinc-700">
                  <li class="flex items-center gap-2.5"><i class="fas fa-check text-crimson text-xs"></i>Acoustic &amp; Electric Violin (1–4 Players)</li>
                  <li class="flex items-center gap-2.5"><i class="fas fa-check text-crimson text-xs"></i>Warm Alto Viola &amp; Concert Violoncello</li>
                  <li class="flex items-center gap-2.5"><i class="fas fa-check text-crimson text-xs"></i>Dedicated Clip-On Instrument Condenser Mics</li>
                </ul>
              </div>
            </div>
          </div>

          <!-- Brass Section -->
          <div class="package-card rounded-3xl bg-white border border-zinc-200 overflow-hidden flex flex-col justify-between reveal">
            <div>
              <div class="h-48 overflow-hidden relative bg-obsidian">
                <img src="pic (7).jpeg" alt="Brass Section" class="w-full h-full object-cover md:grayscale md:hover:grayscale-0 transition-all duration-500">
                <span class="absolute top-3.5 right-3.5 rounded-full bg-obsidian/90 text-white font-mono text-[10px] uppercase px-3 py-1 border border-zinc-700">Big Band &amp; Orchestra</span>
              </div>
              <div class="p-7">
                <span class="font-mono text-[11px] uppercase tracking-wider text-crimson font-semibold">Horns &amp; Brass</span>
                <h3 class="font-display text-2xl font-bold text-obsidian mt-1 mb-3">Saxophone, Trumpet &amp; Trombone</h3>
                <p class="text-zinc-600 text-sm leading-relaxed mb-5">
                  Lini tiup penuh energi untuk paket Big Band, Chamber, dan Orchestra yang menghadirkan aransemen brass section megah.
                </p>
                <ul class="space-y-2 text-xs sm:text-sm text-zinc-700">
                  <li class="flex items-center gap-2.5"><i class="fas fa-check text-crimson text-xs"></i>Saxophone Alto &amp; Saxophone Tenor</li>
                  <li class="flex items-center gap-2.5"><i class="fas fa-check text-crimson text-xs"></i>Bb Concert Trumpet &amp; Tenor Slide Trombone</li>
                  <li class="flex items-center gap-2.5"><i class="fas fa-check text-crimson text-xs"></i>Wireless Clip-On Horn Microphones</li>
                </ul>
              </div>
            </div>
          </div>

          <!-- Woodwind & Flute -->
          <div class="package-card rounded-3xl bg-white border border-zinc-200 overflow-hidden flex flex-col justify-between reveal">
            <div>
              <div class="h-48 overflow-hidden relative bg-obsidian">
                <img src="pic (12).jpeg" alt="Concert Flute & Woodwinds" class="w-full h-full object-cover md:grayscale md:hover:grayscale-0 transition-all duration-500">
                <span class="absolute top-3.5 right-3.5 rounded-full bg-obsidian/90 text-white font-mono text-[10px] uppercase px-3 py-1 border border-zinc-700">Orchestra</span>
              </div>
              <div class="p-7">
                <span class="font-mono text-[11px] uppercase tracking-wider text-crimson font-semibold">Woodwinds</span>
                <h3 class="font-display text-2xl font-bold text-obsidian mt-1 mb-3">Concert Flute &amp; Woodwind</h3>
                <p class="text-zinc-600 text-sm leading-relaxed mb-5">
                  Sentuhan melodi flute orkestra yang lembut dan bernuansa sinematik untuk melengkapi harmoni paket Full Orchestra.
                </p>
                <ul class="space-y-2 text-xs sm:text-sm text-zinc-700">
                  <li class="flex items-center gap-2.5"><i class="fas fa-check text-crimson text-xs"></i>Silver Concert C-Flute</li>
                  <li class="flex items-center gap-2.5"><i class="fas fa-check text-crimson text-xs"></i>High-Sensitivity Condenser Microphone</li>
                  <li class="flex items-center gap-2.5"><i class="fas fa-check text-crimson text-xs"></i>Music Stand &amp; LED Score Lighting Set</li>
                </ul>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- TAB 4: Microphones & FOH Mixer -->
      <div id="eq-audio" class="tab-content">
        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
          <!-- Digital Mixing Console -->
          <div class="package-card rounded-3xl bg-white border border-zinc-200 overflow-hidden flex flex-col justify-between reveal">
            <div>
              <div class="h-48 overflow-hidden relative bg-obsidian">
                <img src="pic (13).jpeg" alt="Digital Mixing Console" class="w-full h-full object-cover md:grayscale md:hover:grayscale-0 transition-all duration-500">
                <span class="absolute top-3.5 right-3.5 rounded-full bg-crimson text-white font-mono text-[10px] uppercase px-3 py-1">FOH Control</span>
              </div>
              <div class="p-7">
                <span class="font-mono text-[11px] uppercase tracking-wider text-crimson font-semibold">Mixing Console</span>
                <h3 class="font-display text-2xl font-bold text-obsidian mt-1 mb-3">Digital Mixer 32-Channel</h3>
                <p class="text-zinc-600 text-sm leading-relaxed mb-5">
                  Kendali penuh keseimbangan audio FOH dan monitor panggung menggunakan digital mixer profesional yang dioperasikan Sound Engineer berpengalaman.
                </p>
                <ul class="space-y-2 text-xs sm:text-sm text-zinc-700">
                  <li class="flex items-center gap-2.5"><i class="fas fa-check text-crimson text-xs"></i>32-Channel Digital Mixing Console + Digital Stagebox</li>
                  <li class="flex items-center gap-2.5"><i class="fas fa-check text-crimson text-xs"></i>Multi-Band Parametric EQ &amp; Dynamics per Channel</li>
                  <li class="flex items-center gap-2.5"><i class="fas fa-check text-crimson text-xs"></i>Dedicated FOH Sound Engineer &amp; Crew</li>
                </ul>
              </div>
            </div>
          </div>

          <!-- Wireless Vocal Microphones -->
          <div class="package-card rounded-3xl bg-white border border-zinc-200 overflow-hidden flex flex-col justify-between reveal">
            <div>
              <div class="h-48 overflow-hidden relative bg-obsidian">
                <img src="pic1.jpeg" alt="Wireless Vocal Microphones" class="w-full h-full object-cover md:grayscale md:hover:grayscale-0 transition-all duration-500">
                <span class="absolute top-3.5 right-3.5 rounded-full bg-obsidian/90 text-white font-mono text-[10px] uppercase px-3 py-1 border border-zinc-700">Vocal &amp; MC</span>
              </div>
              <div class="p-7">
                <span class="font-mono text-[11px] uppercase tracking-wider text-crimson font-semibold">Vocal Gear</span>
                <h3 class="font-display text-2xl font-bold text-obsidian mt-1 mb-3">Pro Wireless Microphones</h3>
                <p class="text-zinc-600 text-sm leading-relaxed mb-5">
                  Mikrofon wireless UHF untuk vokalis utama dan MC acara dengan transmisi stabil bebas interferensi serta jangkauan panggung luas.
                </p>
                <ul class="space-y-2 text-xs sm:text-sm text-zinc-700">
                  <li class="flex items-center gap-2.5"><i class="fas fa-check text-crimson text-xs"></i>Shure / Sennheiser UHF Wireless Handheld Mics</li>
                  <li class="flex items-center gap-2.5"><i class="fas fa-check text-crimson text-xs"></i>Dynamic &amp; Condenser Instrument Mic Kit</li>
                  <li class="flex items-center gap-2.5"><i class="fas fa-check text-crimson text-xs"></i>In-Ear Monitor (IEM) &amp; Active Floor Wedge Monitors</li>
                </ul>
              </div>
            </div>
          </div>

          <!-- FOH Speakers & Subwoofers -->
          <div class="package-card rounded-3xl bg-white border border-zinc-200 overflow-hidden flex flex-col justify-between reveal">
            <div>
              <div class="h-48 overflow-hidden relative bg-obsidian">
                <img src="pic (1).jpeg" alt="FOH Speakers & Subwoofers" class="w-full h-full object-cover md:grayscale md:hover:grayscale-0 transition-all duration-500">
                <span class="absolute top-3.5 right-3.5 rounded-full bg-obsidian/90 text-white font-mono text-[10px] uppercase px-3 py-1 border border-zinc-700">PA System</span>
              </div>
              <div class="p-7">
                <span class="font-mono text-[11px] uppercase tracking-wider text-crimson font-semibold">Speaker System</span>
                <h3 class="font-display text-2xl font-bold text-obsidian mt-1 mb-3">Active FOH &amp; Subwoofer Array</h3>
                <p class="text-zinc-600 text-sm leading-relaxed mb-5">
                  Distribusi suara merata ke seluruh ballroom maupun outdoor venue tanpa memekakkan telinga tamu di barisan depan.
                </p>
                <ul class="space-y-2 text-xs sm:text-sm text-zinc-700">
                  <li class="flex items-center gap-2.5"><i class="fas fa-check text-crimson text-xs"></i>Active 2-Way / Line Array FOH Tops</li>
                  <li class="flex items-center gap-2.5"><i class="fas fa-check text-crimson text-xs"></i>18-Inch High-Power Active Subwoofers</li>
                  <li class="flex items-center gap-2.5"><i class="fas fa-check text-crimson text-xs"></i>Front-Fill &amp; Delay Speaker Ready</li>
                </ul>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Sound System Wattage Tier Comparison -->
  <section id="sound-system" class="py-24 lg:py-28 bg-white">
    <div class="max-w-7xl mx-auto px-5 sm:px-8 lg:px-10">
      <div class="flex flex-col md:flex-row md:items-end justify-between mb-14 reveal">
        <div>
          <div class="inline-flex items-center gap-2 rounded-full bg-mist border border-zinc-200 px-3.5 py-1.5 mb-4">
            <span class="w-1.5 h-1.5 rounded-full bg-crimson"></span>
            <span class="font-mono text-[11px] uppercase tracking-[0.2em] text-zinc-700 font-semibold">Sound Output Tiers</span>
          </div>
          <h2 class="font-display text-4xl sm:text-5xl font-bold text-obsidian tracking-tight">
            Kapasitas <span class="text-crimson">Sound System</span>
          </h2>
        </div>
        <p class="text-zinc-500 text-sm mt-3 md:mt-0">
          Setiap paket musik Aries Music sudah termasuk Sound System sesuai skala formasi
        </p>
      </div>

      <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-6">
        <!-- 3.000 Watt -->
        <div class="package-card rounded-3xl bg-mist/70 border border-zinc-200 p-7 flex flex-col justify-between reveal">
          <div>
            <div class="flex items-center justify-between mb-6">
              <span class="font-mono text-xs uppercase tracking-wider text-crimson font-semibold">Tier 01</span>
              <span class="rounded-full bg-white border border-zinc-200 font-mono text-[10px] px-3 py-1 text-zinc-600">100–300 Pax</span>
            </div>
            <h3 class="font-display text-3xl font-bold text-obsidian mb-1">3.000 Watt</h3>
            <p class="font-mono text-xs text-zinc-500 pb-5 mb-5 border-b border-zinc-200">Acoustic &amp; Electric Package</p>
            <ul class="space-y-2.5 text-xs sm:text-sm text-zinc-700 mb-8">
              <li class="flex items-start gap-2.5"><i class="fas fa-check text-crimson text-xs mt-1"></i><span>2x Active FOH Speaker 15" + 2x Subwoofer 18"</span></li>
              <li class="flex items-start gap-2.5"><i class="fas fa-check text-crimson text-xs mt-1"></i><span>2–3x Stage Floor Monitor</span></li>
              <li class="flex items-start gap-2.5"><i class="fas fa-check text-crimson text-xs mt-1"></i><span>Digital Mixer &amp; Wireless Vocal Mics</span></li>
              <li class="flex items-start gap-2.5"><i class="fas fa-check text-crimson text-xs mt-1"></i><span>Ideal untuk Intimate Wedding, Cafe &amp; Gathering</span></li>
            </ul>
          </div>
          <a href="packages.php#acoustic" class="btn-outline-modern w-full">Lihat Paket 3.000W</a>
        </div>

        <!-- 5.000 Watt -->
        <div class="package-card rounded-3xl bg-white border border-zinc-200 p-7 flex flex-col justify-between reveal">
          <div>
            <div class="flex items-center justify-between mb-6">
              <span class="font-mono text-xs uppercase tracking-wider text-crimson font-semibold">Tier 02</span>
              <span class="rounded-full bg-mist border border-zinc-200 font-mono text-[10px] px-3 py-1 text-zinc-600">300–600 Pax</span>
            </div>
            <h3 class="font-display text-3xl font-bold text-obsidian mb-1">5.000 Watt</h3>
            <p class="font-mono text-xs text-zinc-500 pb-5 mb-5 border-b border-zinc-100">Band Combo, Big Band &amp; Mini Chamber</p>
            <ul class="space-y-2.5 text-xs sm:text-sm text-zinc-700 mb-8">
              <li class="flex items-start gap-2.5"><i class="fas fa-check text-crimson text-xs mt-1"></i><span>4x Active FOH Speaker + 2–4x Subwoofer 18"</span></li>
              <li class="flex items-start gap-2.5"><i class="fas fa-check text-crimson text-xs mt-1"></i><span>4x Stage Monitor + Full Backline</span></li>
              <li class="flex items-start gap-2.5"><i class="fas fa-check text-crimson text-xs mt-1"></i><span>Multi-Mic Setup untuk Brass, Strings &amp; Harpa</span></li>
              <li class="flex items-start gap-2.5"><i class="fas fa-check text-crimson text-xs mt-1"></i><span>Ideal untuk Hotel Ballroom &amp; Corporate Gala</span></li>
            </ul>
          </div>
          <a href="packages.php#exclusive" class="btn-outline-modern w-full">Lihat Paket 5.000W</a>
        </div>

        <!-- 7.000 Watt -->
        <div class="package-card rounded-3xl bg-white border-2 border-obsidian p-7 flex flex-col justify-between reveal">
          <div>
            <div class="flex items-center justify-between mb-6">
              <span class="font-mono text-xs uppercase tracking-wider text-crimson font-semibold">Tier 03</span>
              <span class="rounded-full bg-obsidian text-white font-mono text-[10px] px-3 py-1">600–1.000 Pax</span>
            </div>
            <h3 class="font-display text-3xl font-bold text-obsidian mb-1">7.000 Watt</h3>
            <p class="font-mono text-xs text-zinc-500 pb-5 mb-5 border-b border-zinc-100">Chamber Exclusive Package</p>
            <ul class="space-y-2.5 text-xs sm:text-sm text-zinc-700 mb-8">
              <li class="flex items-start gap-2.5"><i class="fas fa-check text-crimson text-xs mt-1"></i><span>High-Output FOH Array + 4x Subwoofer 18"</span></li>
              <li class="flex items-start gap-2.5"><i class="fas fa-check text-crimson text-xs mt-1"></i><span>Include Full Guitar/Bass Amply &amp; Drum Acoustic</span></li>
              <li class="flex items-start gap-2.5"><i class="fas fa-check text-crimson text-xs mt-1"></i><span>6x Monitor Mix + Dedicated Condenser Mics</span></li>
              <li class="flex items-start gap-2.5"><i class="fas fa-check text-crimson text-xs mt-1"></i><span>Ideal untuk Grand Ballroom &amp; Awarding Night</span></li>
            </ul>
          </div>
          <a href="packages.php#exclusive" class="btn-crimson w-full">Lihat Paket 7.000W</a>
        </div>

        <!-- 10.000 Watt -->
        <div class="package-card rounded-3xl bg-obsidian text-white border border-zinc-800 p-7 flex flex-col justify-between relative overflow-hidden reveal">
          <div class="absolute -right-8 -top-8 w-36 h-36 bg-crimson/25 rounded-full blur-2xl pointer-events-none"></div>
          <div>
            <div class="flex items-center justify-between mb-6">
              <span class="font-mono text-xs uppercase tracking-wider text-scarlet font-semibold">Tier 04</span>
              <span class="rounded-full bg-crimson text-white font-mono text-[10px] px-3 py-1 font-semibold">1.000+ Pax</span>
            </div>
            <h3 class="font-display text-3xl font-bold text-white mb-1">10.000 Watt</h3>
            <p class="font-mono text-xs text-zinc-400 pb-5 mb-5 border-b border-zinc-800">Full Orchestra Production</p>
            <ul class="space-y-2.5 text-xs sm:text-sm text-zinc-300 mb-8">
              <li class="flex items-start gap-2.5"><i class="fas fa-check text-scarlet text-xs mt-1"></i><span>Full Line Array System + Dual 18" Subwoofers</span></li>
              <li class="flex items-start gap-2.5"><i class="fas fa-check text-scarlet text-xs mt-1"></i><span>32-Ch Digital Console + Full Orchestra Mic Kit</span></li>
              <li class="flex items-start gap-2.5"><i class="fas fa-check text-scarlet text-xs mt-1"></i><span>Include Grand Piano, Harpa, Amply &amp; Drum Acoustic</span></li>
              <li class="flex items-start gap-2.5"><i class="fas fa-check text-scarlet text-xs mt-1"></i><span>Ideal untuk Convention Hall &amp; Grand Concert</span></li>
            </ul>
          </div>
          <a href="packages.php#exclusive" class="btn-crimson w-full">Lihat Paket 10.000W</a>
        </div>
      </div>
    </div>
  </section>

<?php require_once __DIR__ . '/footer.php'; ?>
