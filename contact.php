<?php
require_once __DIR__ . '/config.php';

$pageTitle  = 'Contact Us — Aries Music Entertainment';
$activePage = 'contact';

$formSuccess = false;
$formError   = '';
$waFollowUp  = '';

$formData = [
    'nama'        => '',
    'email'       => '',
    'telepon'     => '',
    'jenis_acara' => 'Wedding',
    'paket'       => 'Acoustic Band Package',
    'pesan'       => '',
];

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
    $formData['nama']        = trim((string) ($_POST['nama'] ?? ''));
    $formData['email']       = trim((string) ($_POST['email'] ?? ''));
    $formData['telepon']     = trim((string) ($_POST['telepon'] ?? ''));
    $formData['jenis_acara'] = trim((string) ($_POST['jenis_acara'] ?? 'Wedding'));
    $formData['paket']       = trim((string) ($_POST['paket'] ?? 'Acoustic Band Package'));
    $formData['pesan']       = trim((string) ($_POST['pesan'] ?? ''));

    if ($formData['nama'] === '' || $formData['email'] === '' || $formData['telepon'] === '' || $formData['pesan'] === '') {
        $formError = 'Mohon lengkapi seluruh kolom formulir terlebih dahulu.';
    } elseif (!filter_var($formData['email'], FILTER_VALIDATE_EMAIL)) {
        $formError = 'Alamat email yang Anda masukkan tidak valid.';
    } else {
        // Simpan pesan ke log JSON di root (tanpa membuat subfolder, jika direktori memiliki izin tulis)
        if (is_writable(__DIR__)) {
            $logFile = __DIR__ . '/inquiries.json';
            $existing = [];
            if (file_exists($logFile)) {
                $decoded = json_decode((string) @file_get_contents($logFile), true);
                if (is_array($decoded)) {
                    $existing = $decoded;
                }
            }
            $existing[] = array_merge($formData, [
                'submitted_at' => date('c'),
            ]);
            @file_put_contents($logFile, json_encode($existing, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
        }

        $waMessage = "Halo Aries Music Entertainment,\n"
            . "Nama: {$formData['nama']}\n"
            . "Email: {$formData['email']}\n"
            . "Telepon: {$formData['telepon']}\n"
            . "Jenis Acara: {$formData['jenis_acara']}\n"
            . "Paket: {$formData['paket']}\n"
            . "Pesan: {$formData['pesan']}";
        $waFollowUp  = $siteConfig['whatsapp'] . '?text=' . rawurlencode($waMessage);
        $formSuccess = true;

        // Reset form setelah berhasil dikirim
        $formData = [
            'nama'        => '',
            'email'       => '',
            'telepon'     => '',
            'jenis_acara' => 'Wedding',
            'paket'       => 'Acoustic Band Package',
            'pesan'       => '',
        ];
    }
}

$eventOptions = [
    'Wedding',
    'Gathering',
    'Gala Dinner',
    'Anniversary',
    'Awarding Event',
    'Event Launching',
    'Lainnya',
];

$packageOptions = [
    'Acoustic Band Package',
    'Electric Band Package',
    'Band Combo',
    'Big Band',
    'Mini Chamber',
    'Chamber',
    'Orchestra',
    'Custom Package',
];

require_once __DIR__ . '/header.php';
?>

  <!-- Contact Section: Split Modern Bento Card -->
  <section id="contact" class="pt-32 pb-24 lg:pt-40 lg:pb-32 bg-mist">
    <div class="max-w-7xl mx-auto px-5 sm:px-8 lg:px-10">
      <div class="text-center max-w-2xl mx-auto mb-14 reveal">
        <div class="inline-flex items-center gap-2 rounded-full bg-white border border-zinc-200 px-3.5 py-1.5 mb-4">
          <span class="w-1.5 h-1.5 rounded-full bg-crimson"></span>
          <span class="font-mono text-[11px] uppercase tracking-[0.2em] text-zinc-700 font-semibold">Get In Touch</span>
        </div>
        <h2 class="font-display text-4xl sm:text-5xl font-bold text-obsidian tracking-tight">
          Contact <span class="text-crimson">Us</span>
        </h2>
      </div>

      <div class="grid lg:grid-cols-12 gap-6 items-stretch">
        <!-- Left Dark Contact Card -->
        <div class="lg:col-span-5 min-w-0 rounded-3xl bg-obsidian text-white p-5 sm:p-8 lg:p-10 flex flex-col justify-between shadow-xl reveal">
          <div class="min-w-0">
            <p class="font-mono text-[11px] uppercase tracking-[0.2em] text-scarlet mb-2">Direct Line</p>
            <h3 class="font-display text-2xl sm:text-3xl font-bold mb-6 sm:mb-8">Informasi Kontak</h3>

            <div class="space-y-4 sm:space-y-5">
              <div class="rounded-2xl bg-surface border border-zinc-800 p-3.5 sm:p-4 flex items-start gap-3 sm:gap-4 min-w-0">
                <div class="w-10 h-10 rounded-xl bg-zinc-900 border border-zinc-800 flex items-center justify-center flex-shrink-0 text-scarlet">
                  <i class="fas fa-user-tie"></i>
                </div>
                <div class="flex-1 min-w-0">
                  <h4 class="font-mono text-[11px] uppercase tracking-wider text-zinc-400 mb-1">Contact Person</h4>
                  <div class="flex items-center justify-between gap-2">
                    <a href="tel:<?= htmlspecialchars($siteConfig['phone_1_raw'], ENT_QUOTES, 'UTF-8') ?>" class="text-white text-sm font-medium hover:text-scarlet transition-colors truncate"><?= htmlspecialchars($siteConfig['phone_1'], ENT_QUOTES, 'UTF-8') ?></a>
                    <button type="button" class="copy-btn font-mono text-[10px] text-zinc-400 hover:text-white px-2 py-0.5 rounded bg-zinc-900 border border-zinc-800 shrink-0" data-copy="<?= htmlspecialchars($siteConfig['phone_1_raw'], ENT_QUOTES, 'UTF-8') ?>">Salin</button>
                  </div>
                  <div class="flex items-center justify-between gap-2 mt-1.5">
                    <a href="tel:<?= htmlspecialchars($siteConfig['phone_2_raw'], ENT_QUOTES, 'UTF-8') ?>" class="text-white text-sm font-medium hover:text-scarlet transition-colors truncate"><?= htmlspecialchars($siteConfig['phone_2'], ENT_QUOTES, 'UTF-8') ?></a>
                    <button type="button" class="copy-btn font-mono text-[10px] text-zinc-400 hover:text-white px-2 py-0.5 rounded bg-zinc-900 border border-zinc-800 shrink-0" data-copy="<?= htmlspecialchars($siteConfig['phone_2_raw'], ENT_QUOTES, 'UTF-8') ?>">Salin</button>
                  </div>
                </div>
              </div>

              <div class="rounded-2xl bg-surface border border-zinc-800 p-3.5 sm:p-4 flex items-start gap-3 sm:gap-4 min-w-0">
                <div class="w-10 h-10 rounded-xl bg-zinc-900 border border-zinc-800 flex items-center justify-center flex-shrink-0 text-scarlet">
                  <i class="fab fa-whatsapp"></i>
                </div>
                <div class="flex-1 min-w-0">
                  <h4 class="font-mono text-[11px] uppercase tracking-wider text-zinc-400 mb-1">WhatsApp</h4>
                  <a href="<?= htmlspecialchars($siteConfig['whatsapp'], ENT_QUOTES, 'UTF-8') ?>" target="_blank" rel="noopener noreferrer" class="text-white text-sm font-medium hover:text-scarlet transition-colors block truncate"><?= htmlspecialchars($siteConfig['wa_display'], ENT_QUOTES, 'UTF-8') ?></a>
                </div>
              </div>

              <div class="rounded-2xl bg-surface border border-zinc-800 p-3.5 sm:p-4 flex items-start gap-3 sm:gap-4 min-w-0">
                <div class="w-10 h-10 rounded-xl bg-zinc-900 border border-zinc-800 flex items-center justify-center flex-shrink-0 text-scarlet">
                  <i class="fas fa-envelope"></i>
                </div>
                <div class="flex-1 min-w-0">
                  <h4 class="font-mono text-[11px] uppercase tracking-wider text-zinc-400 mb-1">Email</h4>
                  <div class="flex items-center justify-between gap-2 min-w-0">
                    <a href="mailto:<?= htmlspecialchars($siteConfig['email'], ENT_QUOTES, 'UTF-8') ?>" class="text-white text-xs sm:text-sm font-medium hover:text-scarlet transition-colors truncate min-w-0"><?= htmlspecialchars($siteConfig['email'], ENT_QUOTES, 'UTF-8') ?></a>
                    <button type="button" class="copy-btn font-mono text-[10px] text-zinc-400 hover:text-white px-2 py-0.5 rounded bg-zinc-900 border border-zinc-800 flex-shrink-0" data-copy="<?= htmlspecialchars($siteConfig['email'], ENT_QUOTES, 'UTF-8') ?>">Salin</button>
                  </div>
                </div>
              </div>

              <div class="rounded-2xl bg-surface border border-zinc-800 p-3.5 sm:p-4 flex items-start gap-3 sm:gap-4 min-w-0">
                <div class="w-10 h-10 rounded-xl bg-zinc-900 border border-zinc-800 flex items-center justify-center flex-shrink-0 text-scarlet">
                  <i class="fab fa-instagram"></i>
                </div>
                <div class="flex-1 min-w-0">
                  <h4 class="font-mono text-[11px] uppercase tracking-wider text-zinc-400 mb-1">Instagram</h4>
                  <a href="<?= htmlspecialchars($siteConfig['instagram'], ENT_QUOTES, 'UTF-8') ?>" target="_blank" rel="noopener noreferrer" class="text-white text-xs sm:text-sm font-medium hover:text-scarlet transition-colors block truncate"><?= htmlspecialchars($siteConfig['ig_handle'], ENT_QUOTES, 'UTF-8') ?></a>
                </div>
              </div>
            </div>
          </div>

          <div class="mt-8 sm:mt-10 pt-6 border-t border-zinc-800">
            <p class="font-mono text-[11px] uppercase tracking-[0.18em] text-zinc-400 mb-4">Follow Our Social Media</p>
            <div class="flex flex-wrap gap-2.5 sm:gap-3">
              <a href="<?= htmlspecialchars($siteConfig['instagram'], ENT_QUOTES, 'UTF-8') ?>" target="_blank" rel="noopener noreferrer" class="w-10 h-10 rounded-xl bg-surface border border-zinc-800 flex items-center justify-center text-white hover:bg-crimson hover:border-crimson transition-colors" aria-label="Instagram">
                <i class="fab fa-instagram"></i>
              </a>
              <a href="<?= htmlspecialchars($siteConfig['youtube'], ENT_QUOTES, 'UTF-8') ?>" target="_blank" rel="noopener noreferrer" class="w-10 h-10 rounded-xl bg-surface border border-zinc-800 flex items-center justify-center text-white hover:bg-crimson hover:border-crimson transition-colors" aria-label="YouTube">
                <i class="fab fa-youtube"></i>
              </a>
              <a href="<?= htmlspecialchars($siteConfig['tiktok'], ENT_QUOTES, 'UTF-8') ?>" target="_blank" rel="noopener noreferrer" class="w-10 h-10 rounded-xl bg-surface border border-zinc-800 flex items-center justify-center text-white hover:bg-crimson hover:border-crimson transition-colors" aria-label="TikTok">
                <i class="fab fa-tiktok"></i>
              </a>
              <a href="<?= htmlspecialchars($siteConfig['whatsapp'], ENT_QUOTES, 'UTF-8') ?>" target="_blank" rel="noopener noreferrer" class="w-10 h-10 rounded-xl bg-surface border border-zinc-800 flex items-center justify-center text-white hover:bg-crimson hover:border-crimson transition-colors" aria-label="WhatsApp">
                <i class="fab fa-whatsapp"></i>
              </a>
              <a href="mailto:<?= htmlspecialchars($siteConfig['email'], ENT_QUOTES, 'UTF-8') ?>" class="w-10 h-10 rounded-xl bg-surface border border-zinc-800 flex items-center justify-center text-white hover:bg-crimson hover:border-crimson transition-colors" aria-label="Email">
                <i class="fas fa-envelope"></i>
              </a>
            </div>
          </div>
        </div>

        <!-- Right Clean Form Card -->
        <div class="lg:col-span-7 min-w-0 rounded-3xl bg-white border border-zinc-200 p-5 sm:p-8 lg:p-10 shadow-sm reveal">
          <?php if ($formSuccess): ?>
          <div class="mb-6 rounded-2xl bg-emerald-50 border border-emerald-200 p-4 text-emerald-900 text-sm flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div class="flex items-start gap-3">
              <i class="fas fa-circle-check text-emerald-600 mt-0.5"></i>
              <div>
                <p class="font-semibold">Pesan Anda berhasil dikirim!</p>
                <p class="text-xs text-emerald-700 mt-0.5">Tim Aries Music Entertainment akan segera menghubungi Anda.</p>
              </div>
            </div>
            <?php if ($waFollowUp !== ''): ?>
            <a href="<?= htmlspecialchars($waFollowUp, ENT_QUOTES, 'UTF-8') ?>" target="_blank" rel="noopener noreferrer" class="btn-crimson !py-2 !px-4 text-xs shrink-0">
              <i class="fab fa-whatsapp mr-1.5"></i> Kirim via WhatsApp
            </a>
            <?php endif; ?>
          </div>
          <?php elseif ($formError !== ''): ?>
          <div class="mb-6 rounded-2xl bg-red-50 border border-red-200 p-4 text-red-900 text-sm flex items-center gap-3">
            <i class="fas fa-circle-exclamation text-crimson"></i>
            <p><?= htmlspecialchars($formError, ENT_QUOTES, 'UTF-8') ?></p>
          </div>
          <?php endif; ?>

          <form id="contactForm" method="POST" action="contact.php#contact" data-php-submit="true" class="space-y-5">
            <div>
              <p class="font-mono text-[11px] uppercase tracking-[0.2em] text-crimson font-semibold mb-1.5">Reservation &amp; Inquiry</p>
              <h3 class="font-display text-2xl sm:text-3xl font-bold text-obsidian">Kirim Pesan</h3>
            </div>

            <div>
              <label for="nama" class="block font-heading text-xs font-semibold text-obsidian mb-2">Nama Lengkap</label>
              <input type="text" id="nama" name="nama" value="<?= htmlspecialchars($formData['nama'], ENT_QUOTES, 'UTF-8') ?>" required class="w-full px-4 py-3 rounded-xl bg-mist/60 border border-zinc-200 text-obsidian text-sm focus:outline-none focus:bg-white focus:border-crimson transition-all" placeholder="Masukkan nama Anda">
            </div>

            <div class="grid md:grid-cols-2 gap-5">
              <div>
                <label for="email" class="block font-heading text-xs font-semibold text-obsidian mb-2">Email</label>
                <input type="email" id="email" name="email" value="<?= htmlspecialchars($formData['email'], ENT_QUOTES, 'UTF-8') ?>" required class="w-full px-4 py-3 rounded-xl bg-mist/60 border border-zinc-200 text-obsidian text-sm focus:outline-none focus:bg-white focus:border-crimson transition-all" placeholder="email@contoh.com">
              </div>
              <div>
                <label for="telepon" class="block font-heading text-xs font-semibold text-obsidian mb-2">No. Telepon</label>
                <input type="tel" id="telepon" name="telepon" value="<?= htmlspecialchars($formData['telepon'], ENT_QUOTES, 'UTF-8') ?>" required class="w-full px-4 py-3 rounded-xl bg-mist/60 border border-zinc-200 text-obsidian text-sm focus:outline-none focus:bg-white focus:border-crimson transition-all" placeholder="08xxxxxxxxxx">
              </div>
            </div>

            <div class="grid md:grid-cols-2 gap-5">
              <div>
                <label for="jenis_acara" class="block font-heading text-xs font-semibold text-obsidian mb-2">Jenis Acara</label>
                <select id="jenis_acara" name="jenis_acara" class="w-full px-4 py-3 rounded-xl bg-mist/60 border border-zinc-200 text-obsidian text-sm focus:outline-none focus:bg-white focus:border-crimson transition-all">
                  <?php foreach ($eventOptions as $opt): ?>
                  <option value="<?= htmlspecialchars($opt, ENT_QUOTES, 'UTF-8') ?>" <?= $formData['jenis_acara'] === $opt ? 'selected' : '' ?>><?= htmlspecialchars($opt, ENT_QUOTES, 'UTF-8') ?></option>
                  <?php endforeach; ?>
                </select>
              </div>
              <div>
                <label for="paket" class="block font-heading text-xs font-semibold text-obsidian mb-2">Paket yang Diminati</label>
                <select id="paket" name="paket" class="w-full px-4 py-3 rounded-xl bg-mist/60 border border-zinc-200 text-obsidian text-sm focus:outline-none focus:bg-white focus:border-crimson transition-all">
                  <?php foreach ($packageOptions as $pkg): ?>
                  <option value="<?= htmlspecialchars($pkg, ENT_QUOTES, 'UTF-8') ?>" <?= $formData['paket'] === $pkg ? 'selected' : '' ?>><?= htmlspecialchars($pkg, ENT_QUOTES, 'UTF-8') ?></option>
                  <?php endforeach; ?>
                </select>
              </div>
            </div>

            <div>
              <label for="pesan" class="block font-heading text-xs font-semibold text-obsidian mb-2">Pesan</label>
              <textarea id="pesan" name="pesan" rows="4" required class="w-full px-4 py-3 rounded-xl bg-mist/60 border border-zinc-200 text-obsidian text-sm focus:outline-none focus:bg-white focus:border-crimson transition-all resize-none" placeholder="Ceritakan kebutuhan acara Anda..."><?= htmlspecialchars($formData['pesan'], ENT_QUOTES, 'UTF-8') ?></textarea>
            </div>

            <button type="submit" class="btn-crimson w-full">
              <i class="fas fa-paper-plane mr-2"></i>Kirim Pesan
            </button>
          </form>
        </div>
      </div>
    </div>
  </section>

<?php require_once __DIR__ . '/footer.php'; ?>
