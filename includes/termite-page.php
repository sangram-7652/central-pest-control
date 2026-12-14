<?php
/**
 * Shared template for the 4 termite service pages. A page file sets $slug
 * then requires this file. See termite-services-implementation-plan.md
 * Section 3 (shared structure) & Section 7 (SEO / schema).
 */

declare(strict_types=1);

require_once __DIR__ . '/config.php';
require_once __DIR__ . '/icons.php';

if (!isset($slug) || !isset(termite_pages()[$slug])) {
    http_response_code(404);
    exit('Page not found.');
}

$termite = termite_pages()[$slug];
$allTermite = termite_pages();
$heroImageUrl = site_url('/assets/images/' . $termite['hero_image'] . '.jpg');

// ----------------------------------------------------------------------
// Per-page SEO (read by includes/header.php)
// ----------------------------------------------------------------------
$pageTitle = $termite['title'];
$pageDescription = $termite['meta_description'];
$pageCanonical = site_url('/' . $slug . '/');
$pageOgImage = $heroImageUrl;

$pageJsonLd = [
    '@context' => 'https://schema.org',
    '@graph' => [
        [
            '@type' => 'Service',
            'name' => $termite['h1'],
            'serviceType' => 'Termite Control',
            'areaServed' => ['@type' => 'City', 'name' => 'Jodhpur'],
            'provider' => [
                '@type' => 'LocalBusiness',
                'name' => BUSINESS_NAME,
                'telephone' => PHONE_TEL,
                'email' => EMAIL,
                'foundingDate' => FOUNDED_YEAR,
                'address' => [
                    '@type' => 'PostalAddress',
                    'streetAddress' => ADDR_LINE1,
                    'addressLocality' => ADDR_CITY,
                    'addressRegion' => ADDR_STATE,
                    'addressCountry' => 'IN',
                ],
                'url' => site_url('/'),
            ],
        ],
        [
            '@type' => 'BreadcrumbList',
            'itemListElement' => [
                ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => site_url('/')],
                ['@type' => 'ListItem', 'position' => 2, 'name' => $termite['h1'], 'item' => $pageCanonical],
            ],
        ],
        [
            '@type' => 'FAQPage',
            'mainEntity' => array_map(static fn ($f) => [
                '@type' => 'Question',
                'name' => $f['q'],
                'acceptedAnswer' => ['@type' => 'Answer', 'text' => $f['a']],
            ], $termite['faqs']),
        ],
    ],
];

require __DIR__ . '/header.php';
?>

<!-- BREADCRUMB -->
<nav class="border-b border-line bg-soft" aria-label="Breadcrumb">
  <div class="container-page py-3 flex items-center gap-2 text-[0.8rem] text-muted overflow-x-auto whitespace-nowrap">
    <a href="/#home" class="hover:text-brand-red font-medium">Home</a>
    <span aria-hidden="true">/</span>
    <a href="/#services" class="hover:text-brand-red font-medium">Termite Control</a>
    <span aria-hidden="true">/</span>
    <span class="text-ink font-semibold"><?= e($termite['h1']) ?></span>
  </div>
</nav>

<!-- HERO -->
<section class="section !pt-10 lg:!pt-14 !pb-12">
  <div class="container-page grid grid-cols-1 lg:grid-cols-[1.1fr_0.9fr] gap-10 lg:gap-14 items-center">
    <div class="reveal">
      <p class="eyebrow"><?= ray_mark() ?> Termite Control &middot; Jodhpur</p>
      <h1 class="mt-4 text-[2rem] sm:text-4xl lg:text-[2.75rem] leading-[1.12]"><?= e($termite['h1']) ?></h1>
      <p class="mt-4 text-muted leading-relaxed"><?= e($termite['intro']) ?></p>
      <div class="mt-6 flex flex-col sm:flex-row flex-wrap gap-3">
        <a href="<?= e(tel_link()) ?>" class="btn btn-primary" data-cta="termite-page-call">
          <?= icon('phone', 'h-4 w-4') ?> Call <?= e(PHONE_DISPLAY) ?>
        </a>
        <a href="<?= e(wa_link('Namaste, mujhe ' . $termite['service_name'] . ' ke baare me jaankari chahiye')) ?>" target="_blank" rel="noopener" class="btn btn-wa" data-cta="termite-page-wa">
          <?= icon('whatsapp', 'h-4 w-4') ?> WhatsApp Now
        </a>
      </div>
    </div>
    <div class="reveal">
      <div class="overflow-hidden rounded-xl2 border border-line aspect-[4/3]">
        <?= pic($termite['hero_image'], $termite['hero_alt'], 1200, 900, 'w-full h-full object-cover', true) ?>
      </div>
    </div>
  </div>
</section>

<!-- WHAT'S INCLUDED -->
<section class="section !pt-0 border-t border-line bg-soft">
  <div class="container-page">
    <div class="reveal max-w-2xl">
      <h2 class="mt-10 text-2xl sm:text-3xl leading-tight"><?= e($termite['included_heading']) ?></h2>
    </div>
    <div class="mt-8 grid grid-cols-1 sm:grid-cols-2 gap-4 lg:gap-5">
      <?php foreach ($termite['included'] as $i => $item): ?>
        <div class="card reveal p-5 flex gap-4" style="transition-delay:<?= $i * 40 ?>ms">
          <span class="icon-tile !bg-brand-red-50 !text-brand-red shrink-0"><?= icon('check', 'h-5 w-5') ?></span>
          <div>
            <h3 class="font-bold text-ink text-[1.02rem]"><?= e($item['title']) ?></h3>
            <?php if (!empty($item['desc'])): ?>
              <p class="mt-1 text-sm text-muted leading-relaxed"><?= e($item['desc']) ?></p>
            <?php endif; ?>
          </div>
        </div>
      <?php endforeach; ?>
    </div>

    <?php if (!empty($termite['included_extra'])): ?>
      <div class="reveal mt-10">
        <h3 class="text-lg font-bold text-ink"><?= e($termite['included_extra_heading'] ?? 'Isme kya-kya shamil hai') ?></h3>
        <ul class="mt-4 grid grid-cols-1 sm:grid-cols-2 gap-x-6 gap-y-3">
          <?php foreach ($termite['included_extra'] as $point): ?>
            <li class="flex items-start gap-2.5">
              <span class="inline-flex h-6 w-6 items-center justify-center rounded-full bg-brand-red-50 text-brand-red shrink-0 mt-0.5"><?= icon('check', 'h-3.5 w-3.5') ?></span>
              <span class="text-sm font-medium text-ink leading-relaxed"><?= e($point) ?></span>
            </li>
          <?php endforeach; ?>
        </ul>
      </div>
    <?php endif; ?>
  </div>
</section>

<?php if (!empty($termite['process'])): ?>
<!-- PROCESS -->
<section class="section">
  <div class="container-page">
    <div class="reveal max-w-2xl">
      <p class="eyebrow"><?= ray_mark() ?> How it works</p>
      <h2 class="mt-4 text-2xl sm:text-3xl leading-tight">Our Process</h2>
    </div>
    <ol class="mt-10 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
      <?php foreach ($termite['process'] as $i => $step): ?>
        <li class="reveal" style="transition-delay:<?= $i * 50 ?>ms">
          <span class="font-display font-extrabold text-brand-red-700/20 text-4xl leading-none"><?= str_pad((string)($i + 1), 2, '0', STR_PAD_LEFT) ?></span>
          <p class="mt-2 text-sm font-semibold text-ink leading-relaxed"><?= e($step) ?></p>
        </li>
      <?php endforeach; ?>
    </ol>
  </div>
</section>
<?php endif; ?>

<?php if (!empty($termite['video_placeholder'])): ?>
<!-- VIDEO: <?= e($termite['video_placeholder']) ?> (YouTube ID to be added) -->
<section class="section !pt-0">
  <div class="container-page">
    <div class="reveal rounded-xl2 border-2 border-dashed border-brand-amber bg-soft p-10 text-center">
      <p class="text-xs font-bold uppercase tracking-[0.14em] text-brand-red">Video coming soon</p>
      <p class="mt-2 font-display font-bold text-ink">Drill-fill-seal termite treatment — short walkthrough video</p>
      <p class="mt-1 text-sm text-muted">Replace this placeholder with the YouTube embed once the video is shot (see Section 6.3 of the implementation plan).</p>
    </div>
  </div>
</section>
<?php endif; ?>

<?php if (!empty($termite['gallery'])): ?>
<!-- GALLERY -->
<section class="section !pt-0 border-t border-line">
  <div class="container-page">
    <h2 class="pt-10 text-2xl sm:text-3xl leading-tight">A Closer Look</h2>
    <div class="mt-8 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
      <?php foreach ($termite['gallery'] as $i => $g): ?>
        <div class="reveal overflow-hidden rounded-xl2 border border-line aspect-[4/3]" style="transition-delay:<?= $i * 50 ?>ms">
          <?= pic($g['image'], $g['alt'], 800, 600, 'w-full h-full object-cover') ?>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<?php endif; ?>

<?php if (!empty($termite['benefits'])): ?>
<!-- BENEFITS -->
<section class="section !pt-0">
  <div class="container-page">
    <h2 class="text-2xl sm:text-3xl leading-tight">Why This Treatment Matters</h2>
    <ul class="mt-8 grid grid-cols-1 sm:grid-cols-2 gap-x-6 gap-y-3">
      <?php foreach ($termite['benefits'] as $b): ?>
        <li class="flex items-start gap-2.5">
          <span class="inline-flex h-6 w-6 items-center justify-center rounded-full bg-brand-red-50 text-brand-red shrink-0 mt-0.5"><?= icon('check', 'h-3.5 w-3.5') ?></span>
          <span class="text-sm font-semibold text-ink leading-relaxed"><?= e($b) ?></span>
        </li>
      <?php endforeach; ?>
    </ul>
  </div>
</section>
<?php endif; ?>

<?php if (!empty($termite['cross_link']) && isset($allTermite[$termite['cross_link']['target']])): ?>
<!-- CROSS-LINK CALLOUT -->
<section class="section !pt-0">
  <div class="container-page">
    <a href="/<?= e($termite['cross_link']['target']) ?>/" class="reveal group block rounded-xl2 border border-brand-amber/40 bg-brand-amber-100/40 p-6 sm:p-7 flex items-center justify-between gap-4 hover:border-brand-amber transition-colors">
      <p class="text-ink leading-relaxed">
        <?= e($termite['cross_link']['before']) ?><span class="font-bold text-brand-red"><?= e($termite['cross_link']['link']) ?></span><?= e($termite['cross_link']['after']) ?> &rarr;
      </p>
      <?= icon('arrow', 'h-5 w-5 text-brand-red shrink-0 transition-transform group-hover:translate-x-1') ?>
    </a>
  </div>
</section>
<?php endif; ?>

<!-- RELATED SERVICES -->
<section class="section !pt-0 border-t border-line bg-soft">
  <div class="container-page">
    <h2 class="pt-10 text-2xl sm:text-3xl leading-tight">Related Termite Services</h2>
    <div class="mt-8 grid grid-cols-1 sm:grid-cols-3 gap-4">
      <?php foreach ($allTermite as $otherSlug => $other): if ($otherSlug === $slug) continue; ?>
        <a href="/<?= e($otherSlug) ?>/" class="card card-hover reveal p-5 flex flex-col">
          <h3 class="font-bold text-ink text-[1rem]"><?= e($other['service_name']) ?></h3>
          <p class="mt-1.5 text-sm text-muted leading-relaxed grow"><?= e($other['card_desc']) ?></p>
          <span class="link-cta mt-3 text-sm">Read More <?= icon('arrow', 'h-4 w-4') ?></span>
        </a>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- SERVICE AREAS -->
<section class="section !pt-10">
  <div class="container-page">
    <h2 class="text-2xl sm:text-3xl leading-tight">Areas We Serve in Jodhpur</h2>
    <p class="mt-3 text-muted leading-relaxed max-w-2xl">
      We take on <?= e($termite['service_name']) ?> jobs across Jodhpur, including:
    </p>
    <ul class="mt-5 flex flex-wrap gap-2">
      <?php foreach (JODHPUR_AREAS as $area): ?>
        <li class="inline-flex items-center gap-1.5 rounded-lg border border-line bg-white px-3 py-1.5 shadow-sm">
          <?= icon('pin', 'h-3.5 w-3.5 text-brand-amber shrink-0') ?>
          <span class="text-[0.82rem] font-semibold text-ink whitespace-nowrap"><?= e($area) ?></span>
        </li>
      <?php endforeach; ?>
    </ul>
  </div>
</section>

<!-- FAQ -->
<section class="section border-t border-line bg-soft">
  <div class="container-page grid grid-cols-1 lg:grid-cols-[0.8fr_1.2fr] gap-10 lg:gap-16">
    <div class="reveal">
      <p class="eyebrow"><?= ray_mark() ?> Questions</p>
      <h2 class="mt-4 text-2xl sm:text-3xl leading-tight">Frequently Asked Questions</h2>
      <p class="mt-4 text-muted leading-relaxed">
        Still unsure about something? Call or WhatsApp us on
        <a href="<?= e(tel_link()) ?>" class="font-semibold text-brand-red hover:underline"><?= e(PHONE_DISPLAY) ?></a>.
      </p>
    </div>

    <div class="reveal divide-y divide-line border-y border-line" id="faq-list">
      <?php foreach ($termite['faqs'] as $i => $faq): ?>
        <div class="faq-item" data-open="<?= $i === 0 ? 'true' : 'false' ?>">
          <h3>
            <button type="button"
              class="faq-trigger w-full flex items-center justify-between gap-4 py-5 text-left"
              aria-expanded="<?= $i === 0 ? 'true' : 'false' ?>"
              aria-controls="tfaq-panel-<?= $i ?>" id="tfaq-btn-<?= $i ?>">
              <span class="font-display font-bold text-ink text-[1.05rem]"><?= e($faq['q']) ?></span>
              <span class="faq-chevron shrink-0 text-brand-red"><?= icon('chevron', 'h-5 w-5') ?></span>
            </button>
          </h3>
          <div class="faq-panel" id="tfaq-panel-<?= $i ?>" role="region" aria-labelledby="tfaq-btn-<?= $i ?>">
            <div><p class="pb-5 pr-8 text-muted leading-relaxed"><?= e($faq['a']) ?></p></div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- FINAL CTA -->
<section class="relative overflow-hidden bg-brand-red text-white">
  <div class="absolute -right-16 -top-16 h-72 w-72 rounded-full bg-brand-amber/25 blur-2xl" aria-hidden="true"></div>
  <div class="container-page relative py-14 lg:py-16 flex flex-col lg:flex-row items-center justify-between gap-6 text-center lg:text-left">
    <h2 class="text-2xl sm:text-3xl text-white leading-tight">Free Inspection ke liye abhi call karein</h2>
    <div class="flex flex-col sm:flex-row gap-3 shrink-0">
      <a href="<?= e(tel_link()) ?>" class="btn bg-white text-brand-red hover:bg-white/90" data-cta="termite-final-call">
        <?= icon('phone', 'h-4 w-4') ?> Call <?= e(PHONE_DISPLAY) ?>
      </a>
      <a href="<?= e(wa_link('Namaste, mujhe ' . $termite['service_name'] . ' ke baare me jaankari chahiye')) ?>" target="_blank" rel="noopener" class="btn bg-ink text-white hover:bg-ink-2" data-cta="termite-final-wa">
        <?= icon('whatsapp', 'h-4 w-4') ?> WhatsApp Now
      </a>
    </div>
  </div>
</section>

<?php require __DIR__ . '/footer.php'; ?>
