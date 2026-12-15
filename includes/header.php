<?php
declare(strict_types=1);
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/icons.php';

// Per-page overrides: a template can set $pageTitle / $pageDescription /
// $pageCanonical / $pageOgImage / $pageJsonLd before requiring this file.
// The homepage leaves them unset and gets the defaults below.
$canonical = $pageCanonical ?? site_url('/');
$title = $pageTitle ?? SITE_TITLE;
$description = $pageDescription ?? SITE_DESCRIPTION;
$ogImage = $pageOgImage ?? site_url(OG_IMAGE);

// LocalBusiness JSON-LD — verified fields only.
// foundingDate (1993) is client-confirmed. No ratings / reviews / hours / pricing.
$jsonLd = $pageJsonLd ?? [
    '@context' => 'https://schema.org',
    '@type' => 'PestControl',
    'name' => BUSINESS_NAME,
    'description' => SITE_DESCRIPTION,
    'url' => $canonical,
    'telephone' => PHONE_TEL,
    'email' => EMAIL,
    'image' => site_url(OG_IMAGE),
    'logo' => site_url('/assets/images/logo-badge.png'),
    'foundingDate' => FOUNDED_YEAR,
    'slogan' => 'Professional pest control in Jodhpur since 1993',
    'address' => [
        '@type' => 'PostalAddress',
        'streetAddress' => ADDR_LINE1,
        'addressLocality' => ADDR_CITY,
        'addressRegion' => ADDR_STATE,
        'addressCountry' => 'IN',
    ],
    'areaServed' => [
        '@type' => 'City',
        'name' => 'Jodhpur',
    ],
    'knowsAbout' => array_map(static fn ($s) => $s['title'], SERVICES),
];
?>
<!doctype html>
<html lang="en-IN">
<head>
<!-- Google tag (Tag Manager) -->
<script async src="https://www.googletagmanager.com/gtm.js?id=GTM-5PQC2BGW"></script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());
</script>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($title) ?></title>
<meta name="description" content="<?= e($description) ?>">
<link rel="canonical" href="<?= e($canonical) ?>">
<meta name="robots" content="index, follow, max-image-preview:large">
<meta name="theme-color" content="#ffffff">
<meta name="format-detection" content="telephone=no">
<meta name="author" content="<?= e(BUSINESS_NAME) ?>">
<meta name="geo.region" content="IN-RJ">
<meta name="geo.placename" content="Jodhpur">

<!-- Open Graph -->
<meta property="og:type" content="website">
<meta property="og:site_name" content="<?= e(BUSINESS_NAME) ?>">
<meta property="og:title" content="<?= e($title) ?>">
<meta property="og:description" content="<?= e($description) ?>">
<meta property="og:url" content="<?= e($canonical) ?>">
<meta property="og:locale" content="en_IN">
<meta property="og:image" content="<?= e($ogImage) ?>">
<meta property="og:image:width" content="1200">
<meta property="og:image:height" content="630">
<meta property="og:image:alt" content="Central Pest Control (India) — pest control in Jodhpur">

<!-- Twitter -->
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="<?= e($title) ?>">
<meta name="twitter:description" content="<?= e($description) ?>">
<meta name="twitter:image" content="<?= e($ogImage) ?>">

<!-- Favicon -->
<link rel="icon" href="/assets/images/favicon.ico" sizes="any">
<link rel="icon" type="image/png" href="/assets/images/favicon-32.png" sizes="32x32">
<link rel="apple-touch-icon" href="/assets/images/apple-touch-icon.png">
<link rel="manifest" href="/site.webmanifest">

<!-- Fonts -->
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">

<link rel="stylesheet" href="/assets/css/tailwind.css">
<noscript><style>.reveal,.hero-rise{opacity:1!important;transform:none!important;animation:none!important}</style></noscript>

<script type="application/ld+json"><?= json_encode($jsonLd, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) ?></script>
</head>
<body class="antialiased">

<a href="#main" class="sr-only focus:not-sr-only focus:absolute focus:z-[100] focus:left-4 focus:top-4 focus:bg-white focus:text-ink focus:px-4 focus:py-2 focus:rounded-lg focus:shadow-lg focus:ring-2 focus:ring-brand-red">Skip to content</a>

<!-- 1. TOP BAR (desktop only) -->
<div class="hidden lg:block bg-ink text-white/90 text-[0.8rem]">
  <div class="container-page flex items-center justify-between h-9">
    <p class="flex items-center gap-2">
      <?= ray_mark('h-3 w-3 text-brand-amber') ?>
      <span><?= e(SERVICE_AREA_TAGLINE) ?></span>
      <span class="text-white/30">|</span>
      <span class="font-semibold text-brand-amber"><?= e(EXPERIENCE_LABEL) ?> &middot; <?= e(SINCE_LABEL) ?></span>
    </p>
    <div class="flex items-center gap-6">
      <a href="<?= e(tel_link()) ?>" class="inline-flex items-center gap-1.5 hover:text-white">
        <?= icon('phone', 'h-3.5 w-3.5 text-brand-amber') ?><?= e(PHONE_DISPLAY) ?>
      </a>
      <a href="mailto:<?= e(EMAIL) ?>" class="inline-flex items-center gap-1.5 hover:text-white">
        <?= icon('mail', 'h-3.5 w-3.5 text-brand-amber') ?><?= e(EMAIL) ?>
      </a>
    </div>
  </div>
</div>

<!-- 2. HEADER / NAVBAR -->
<header id="site-header" class="site-header sticky top-0 z-50 bg-white border-b border-line">
  <div class="container-page flex items-center justify-between h-[4.75rem] gap-4">
    <a href="#home" class="flex items-center gap-3 shrink-0" aria-label="<?= e(BUSINESS_NAME) ?> — home">
      <img src="/assets/images/logo.png" alt="<?= e(BUSINESS_NAME) ?> logo" width="44" height="44" class="h-11 w-11" decoding="async">
      <span class="leading-tight">
        <span class="block font-display font-extrabold text-ink text-[0.98rem] tracking-tight">Central Pest Control</span>
        <span class="block text-[0.72rem] font-semibold uppercase tracking-[0.18em] text-brand-red">India &middot; Jodhpur</span>
      </span>
    </a>

    <nav class="hidden lg:flex items-center gap-x-5 xl:gap-x-6" aria-label="Primary">
      <?php foreach (nav_links() as $link): ?>
        <?php if (!empty($link['dropdown'])): ?>
          <div class="relative group">
            <button type="button" class="inline-flex items-center gap-1 text-[0.875rem] xl:text-[0.925rem] font-medium text-ink/80 hover:text-brand-red transition-colors whitespace-nowrap" aria-haspopup="true" aria-expanded="false" data-dropdown-toggle>
              <?= e($link['label']) ?>
              <?= icon('chevron', 'h-3.5 w-3.5 transition-transform group-[.is-open]:rotate-180') ?>
            </button>
            <div class="dropdown-panel absolute left-1/2 top-full -translate-x-1/2 pt-3 opacity-0 invisible translate-y-1 pointer-events-none transition-all duration-150 group-hover:opacity-100 group-hover:visible group-hover:translate-y-0 group-hover:pointer-events-auto group-focus-within:opacity-100 group-focus-within:visible group-focus-within:translate-y-0 group-focus-within:pointer-events-auto group-[.is-open]:opacity-100 group-[.is-open]:visible group-[.is-open]:translate-y-0 group-[.is-open]:pointer-events-auto z-20">
              <div class="w-72 rounded-xl2 border border-line bg-white shadow-float p-2">
                <a href="<?= e($link['href']) ?>" class="block rounded-lg px-3 py-2.5 text-sm font-semibold text-ink hover:bg-soft">All Services</a>
                <div class="my-1 border-t border-line"></div>
                <?php foreach ($link['dropdown'] as $item): ?>
                  <a href="<?= e($item['href']) ?>" class="block rounded-lg px-3 py-2.5 text-sm font-medium text-ink/85 hover:bg-soft hover:text-brand-red"><?= e($item['label']) ?></a>
                <?php endforeach; ?>
              </div>
            </div>
          </div>
        <?php else: ?>
          <a href="<?= e($link['href']) ?>" class="text-[0.875rem] xl:text-[0.925rem] font-medium text-ink/80 hover:text-brand-red transition-colors whitespace-nowrap"><?= e($link['label']) ?></a>
        <?php endif; ?>
      <?php endforeach; ?>
    </nav>

    <div class="flex items-center gap-2">
      <a href="<?= e(tel_link()) ?>" class="btn btn-primary hidden sm:inline-flex" data-cta="header-call">
        <?= icon('phone', 'h-4 w-4') ?>Call Now
      </a>
      <button type="button" id="menu-toggle" class="lg:hidden btn btn-ghost !min-h-[2.75rem] !px-3" aria-expanded="false" aria-controls="mobile-menu" aria-label="Open menu">
        <?= icon('menu', 'h-5 w-5') ?>
      </button>
    </div>
  </div>

  <!-- Mobile menu -->
  <div id="mobile-menu" class="mobile-menu lg:hidden border-t border-line bg-white" hidden>
    <nav class="container-page py-4 flex flex-col" aria-label="Mobile">
      <?php foreach (nav_links() as $link): ?>
        <?php if (!empty($link['dropdown'])): ?>
          <details class="group/d border-b border-line/70 last:border-0">
            <summary class="list-none flex items-center justify-between py-3 text-[0.975rem] font-medium text-ink cursor-pointer select-none">
              <?= e($link['label']) ?>
              <?= icon('chevron', 'h-4 w-4 text-muted transition-transform group-open/d:rotate-180') ?>
            </summary>
            <div class="pb-2 pl-3 flex flex-col">
              <a href="<?= e($link['href']) ?>" class="py-2.5 text-[0.9rem] font-semibold text-ink" data-mobile-link>All Services</a>
              <?php foreach ($link['dropdown'] as $item): ?>
                <a href="<?= e($item['href']) ?>" class="py-2.5 text-[0.9rem] text-ink/80" data-mobile-link><?= e($item['label']) ?></a>
              <?php endforeach; ?>
            </div>
          </details>
        <?php else: ?>
          <a href="<?= e($link['href']) ?>" class="py-3 text-[0.975rem] font-medium text-ink border-b border-line/70 last:border-0" data-mobile-link><?= e($link['label']) ?></a>
        <?php endif; ?>
      <?php endforeach; ?>
      <div class="grid grid-cols-2 gap-2 pt-4">
        <a href="<?= e(tel_link()) ?>" class="btn btn-primary"><?= icon('phone', 'h-4 w-4') ?>Call</a>
        <a href="<?= e(wa_link(WHATSAPP_TEXT)) ?>" class="btn btn-wa" rel="noopener" target="_blank"><?= icon('whatsapp', 'h-4 w-4') ?>WhatsApp</a>
      </div>
    </nav>
  </div>
</header>

<main id="main">
