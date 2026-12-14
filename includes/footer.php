<?php
declare(strict_types=1);
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/icons.php';

$footerServices = ['Cockroach Control', 'Termite Control', 'Bed Bug Control', 'Rodent Control', 'Mosquito Control'];
$footerLinks = [
    ['label' => 'Home', 'href' => '/#home'],
    ['label' => 'About', 'href' => '/#about'],
    ['label' => 'Services', 'href' => '/#services'],
    ['label' => 'Why Choose Us', 'href' => '/#why'],
    ['label' => 'FAQs', 'href' => '/#faqs'],
    ['label' => 'Contact', 'href' => '/#contact'],
];
$footerTermiteLinks = [];
if (function_exists('termite_pages')) {
    $termitePagesAll = termite_pages();
    foreach (TERMITE_PAGE_ORDER as $slug) {
        if (isset($termitePagesAll[$slug])) {
            $footerTermiteLinks[] = ['label' => $termitePagesAll[$slug]['nav_label'], 'href' => '/' . $slug . '/'];
        }
    }
}
?>
</main>

<!-- 16. FOOTER -->
<footer class="bg-ink text-white/70">
  <div class="container-page py-16 grid grid-cols-1 gap-12 md:grid-cols-2 lg:grid-cols-[1.4fr_1fr_1fr_1.2fr]">
    <div>
      <div class="flex items-center gap-3">
        <img src="/assets/images/logo.png" alt="<?= e(BUSINESS_NAME) ?> logo" width="48" height="48" class="h-12 w-12" loading="lazy" decoding="async">
        <span class="leading-tight">
          <span class="block font-display font-extrabold text-white text-lg tracking-tight">Central Pest Control <span class="text-brand-amber">(India)</span></span>
          <span class="block text-[0.72rem] font-semibold uppercase tracking-[0.16em] text-brand-amber"><?= e(EXPERIENCE_LABEL) ?> &middot; <?= e(SINCE_LABEL) ?></span>
        </span>
      </div>
      <p class="mt-4 text-sm leading-relaxed max-w-sm">
        Professional pest control for homes, offices and commercial properties across Jodhpur, Rajasthan,
        since 1993. Contact us for pest control assistance, inspection and treatment.
      </p>
      <div class="mt-5 flex gap-2">
        <a href="<?= e(tel_link()) ?>" class="btn btn-primary !min-h-[2.75rem]"><?= icon('phone', 'h-4 w-4') ?>Call</a>
        <a href="<?= e(wa_link(WHATSAPP_TEXT)) ?>" class="btn !min-h-[2.75rem] bg-white/10 text-white hover:bg-white/15" target="_blank" rel="noopener"><?= icon('whatsapp', 'h-4 w-4') ?>WhatsApp</a>
      </div>
    </div>

    <nav aria-label="Footer — quick links">
      <h2 class="text-white font-display font-bold text-sm uppercase tracking-[0.14em]">Quick Links</h2>
      <ul class="mt-4 space-y-2.5 text-sm">
        <?php foreach ($footerLinks as $l): ?>
          <li><a href="<?= e($l['href']) ?>" class="hover:text-brand-amber transition-colors"><?= e($l['label']) ?></a></li>
        <?php endforeach; ?>
      </ul>
    </nav>

    <nav aria-label="Footer — services">
      <h2 class="text-white font-display font-bold text-sm uppercase tracking-[0.14em]">Services</h2>
      <ul class="mt-4 space-y-2.5 text-sm">
        <?php foreach ($footerServices as $s): ?>
          <li><a href="/#services" class="hover:text-brand-amber transition-colors"><?= e($s) ?></a></li>
        <?php endforeach; ?>
      </ul>
      <?php if ($footerTermiteLinks): ?>
        <h2 class="mt-6 text-white font-display font-bold text-sm uppercase tracking-[0.14em]">Termite Control</h2>
        <ul class="mt-4 space-y-2.5 text-sm">
          <?php foreach ($footerTermiteLinks as $l): ?>
            <li><a href="<?= e($l['href']) ?>" class="hover:text-brand-amber transition-colors"><?= e($l['label']) ?></a></li>
          <?php endforeach; ?>
        </ul>
      <?php endif; ?>
    </nav>

    <div>
      <h2 class="text-white font-display font-bold text-sm uppercase tracking-[0.14em]">Contact</h2>
      <ul class="mt-4 space-y-3 text-sm">
        <li class="flex gap-2.5">
          <?= icon('phone', 'h-4 w-4 text-brand-amber shrink-0 mt-0.5') ?>
          <a href="<?= e(tel_link()) ?>" class="hover:text-brand-amber"><?= e(PHONE_DISPLAY) ?></a>
        </li>
        <li class="flex gap-2.5">
          <?= icon('mail', 'h-4 w-4 text-brand-amber shrink-0 mt-0.5') ?>
          <a href="mailto:<?= e(EMAIL) ?>" class="hover:text-brand-amber break-words"><?= e(EMAIL) ?></a>
        </li>
        <li class="flex gap-2.5">
          <?= icon('pin', 'h-4 w-4 text-brand-amber shrink-0 mt-0.5') ?>
          <span><?= e(ADDR_LINE1) ?>,<br><?= e(ADDR_CITY) ?>, <?= e(ADDR_STATE) ?></span>
        </li>
      </ul>
    </div>
  </div>

  <div class="border-t border-white/10">
    <div class="container-page pt-6 pb-[calc(1.5rem+4.75rem)] lg:pb-6 flex flex-col sm:flex-row items-center justify-between gap-3 text-xs">
      <p>&copy; <?= e(COPYRIGHT_YEAR) ?> <?= e(BUSINESS_NAME) ?>. All rights reserved.</p>
      <p class="text-white/45">
        Pest Control Service &middot; Jodhpur, Rajasthan
        <span class="mx-1.5 text-white/20">|</span>
        Designed by <a href="https://ocidigitech.in" target="_blank" rel="noopener" class="hover:text-white transition-colors">OCI DigiTech</a>
      </p>
    </div>
  </div>
</footer>

<!-- 17. MOBILE STICKY CTA -->
<div class="lg:hidden fixed bottom-0 inset-x-0 z-50 bg-white border-t border-line px-3 pt-2 pb-[calc(0.6rem+env(safe-area-inset-bottom))]">
  <div class="grid grid-cols-2 gap-2">
    <a href="<?= e(tel_link()) ?>" class="btn btn-primary !px-2 whitespace-nowrap" data-cta="sticky-call"><?= icon('phone', 'h-4 w-4 shrink-0') ?>Call Now</a>
    <a href="<?= e(wa_link(WHATSAPP_TEXT)) ?>" class="btn btn-wa !px-2 whitespace-nowrap" target="_blank" rel="noopener" data-cta="sticky-wa"><?= icon('whatsapp', 'h-4 w-4 shrink-0') ?>WhatsApp</a>
  </div>
</div>

<script src="/assets/js/main.js" defer></script>
</body>
</html>
