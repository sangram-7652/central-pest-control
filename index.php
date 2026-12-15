<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/icons.php';

require __DIR__ . '/includes/header.php';
?>

<!-- 3. HERO -->
<section id="home" class="sun-wash relative overflow-hidden">
  <div class="container-page grid grid-cols-1 lg:grid-cols-[1.15fr_0.85fr] gap-12 lg:gap-14 items-center pt-14 pb-16 lg:pt-20 lg:pb-24">
    <div>
      <p class="hero-rise inline-flex items-center gap-2 rounded-full border border-brand-red/25 bg-brand-red-50 pl-2 pr-3.5 py-1.5" style="animation-delay:.05s">
        <span class="inline-flex h-6 w-6 items-center justify-center rounded-full bg-brand-red text-white"><?= icon('award', 'h-3.5 w-3.5') ?></span>
        <span class="text-[0.78rem] font-bold uppercase tracking-[0.1em] text-brand-red"><?= e(EXPERIENCE_LABEL) ?> &bull; <?= e(SINCE_LABEL) ?></span>
      </p>

      <h1 class="hero-rise mt-5 text-[2.4rem] leading-[1.08] sm:text-5xl lg:text-[3.6rem] lg:leading-[1.05]" style="animation-delay:.12s">
        Professional Pest Control in Jodhpur
      </h1>

      <p class="hero-rise mt-4 text-[1.05rem] sm:text-lg font-semibold text-ink" style="animation-delay:.17s">
        Fast Response <span class="text-brand-amber">&bull;</span> Expert Treatment <span class="text-brand-amber">&bull;</span> Residential &amp; Commercial
      </p>

      <p class="hero-rise mt-4 text-[0.98rem] sm:text-[1.05rem] leading-relaxed text-muted max-w-xl" style="animation-delay:.22s">
        Professional pest control solutions for homes, offices and commercial properties in Jodhpur.
        Contact <?= e(BUSINESS_NAME) ?> for pest control assistance and inspection.
      </p>

      <div class="hero-rise mt-7 flex flex-col sm:flex-row flex-wrap gap-3" style="animation-delay:.28s">
        <a href="<?= e(tel_link()) ?>" class="btn btn-primary" data-cta="hero-call">
          <?= icon('phone', 'h-4 w-4') ?> Call <?= e(PHONE_DISPLAY) ?>
        </a>
        <a href="<?= e(wa_link(WHATSAPP_TEXT)) ?>" target="_blank" rel="noopener" class="btn btn-wa" data-cta="hero-wa">
          <?= icon('whatsapp', 'h-4 w-4') ?> WhatsApp Now
        </a>
      </div>

      <ul class="hero-rise mt-6 flex flex-wrap gap-2" style="animation-delay:.34s">
        <?php foreach ([[EXPERIENCE_LABEL, 'award'], [SINCE_LABEL, 'calendar'], [GUARANTEE_LABEL, 'badge']] as [$label, $ic]): ?>
          <li class="inline-flex items-center gap-1.5 rounded-lg border border-line bg-white px-2.5 py-1.5 shadow-sm">
            <?= icon($ic, 'h-3.5 w-3.5 text-brand-amber shrink-0') ?>
            <span class="text-[0.78rem] font-semibold text-ink whitespace-nowrap"><?= e($label) ?></span>
          </li>
        <?php endforeach; ?>
      </ul>
      <p class="hero-rise mt-2 text-xs text-muted" style="animation-delay:.36s"><?= e(GUARANTEE_NOTE) ?></p>
    </div>

    <div class="hero-rise relative" style="animation-delay:.2s">
      <div class="card shadow-float p-6 sm:p-7">
        <div class="flex items-center gap-3 mb-5">
          <span class="icon-tile !bg-brand-red-50 !text-brand-red"><?= icon('whatsapp', 'h-5 w-5') ?></span>
          <div>
            <p class="font-display font-extrabold text-ink text-lg leading-tight">Book a Free Inspection</p>
            <p class="text-xs text-muted mt-0.5">Fill in your details — we&rsquo;ll reply on WhatsApp</p>
          </div>
        </div>

        <form id="hero-booking-form" class="space-y-4" novalidate data-wa-number="<?= e(WHATSAPP_NUMBER) ?>">
          <div>
            <label for="hb-name" class="sr-only">Your name</label>
            <input id="hb-name" name="name" type="text" placeholder="Your name" autocomplete="name"
                   class="w-full rounded-lg border border-line px-3.5 py-2.5 text-sm text-ink placeholder:text-muted focus:border-brand-red focus:outline-none focus:ring-2 focus:ring-brand-red/15">
            <p class="form-error hidden mt-1 text-xs font-medium text-brand-red" data-for="f-name"></p>
          </div>

          <div>
            <label for="hb-phone" class="sr-only">Mobile number</label>
            <input id="hb-phone" name="phone" type="tel" placeholder="Mobile number" autocomplete="tel" inputmode="tel"
                   class="w-full rounded-lg border border-line px-3.5 py-2.5 text-sm text-ink placeholder:text-muted focus:border-brand-red focus:outline-none focus:ring-2 focus:ring-brand-red/15">
            <p class="form-error hidden mt-1 text-xs font-medium text-brand-red" data-for="f-phone"></p>
          </div>

          <div>
            <label for="hb-service" class="sr-only">Service needed</label>
            <select id="hb-service" name="service"
                    class="w-full rounded-lg border border-line px-3.5 py-2.5 text-sm text-ink focus:border-brand-red focus:outline-none focus:ring-2 focus:ring-brand-red/15">
              <option value="" selected disabled>Service needed</option>
              <optgroup label="Pest Control">
                <?php foreach (SERVICES as $s): ?>
                  <option value="<?= e($s['title']) ?>"><?= e($s['title']) ?></option>
                <?php endforeach; ?>
              </optgroup>
              <?php if (function_exists('termite_pages')): ?>
                <optgroup label="Termite Control">
                  <?php $termitePages = termite_pages(); ?>
                  <?php foreach (TERMITE_PAGE_ORDER as $slug): ?>
                    <?php if (isset($termitePages[$slug])): ?>
                      <option value="<?= e($termitePages[$slug]['nav_label']) ?>"><?= e($termitePages[$slug]['nav_label']) ?></option>
                    <?php endif; ?>
                  <?php endforeach; ?>
                </optgroup>
              <?php endif; ?>
              <option value="Not sure / General Inspection">Not sure / General Inspection</option>
            </select>
            <p class="form-error hidden mt-1 text-xs font-medium text-brand-red" data-for="f-service"></p>
          </div>

          <button type="submit" class="btn btn-wa w-full" data-cta="hero-booking-wa">
            <?= icon('whatsapp', 'h-4 w-4') ?> Book via WhatsApp
          </button>

          <p class="text-[0.7rem] text-muted text-center">We&rsquo;ll open WhatsApp with your details filled in &mdash; just hit send.</p>
        </form>
      </div>
    </div>
  </div>
</section>

<!-- 4. TRUST / USP BAR -->
<section class="bg-soft border-y border-line" aria-label="What you can rely on">
  <ul class="container-page grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-3 xl:grid-cols-6 gap-x-4 gap-y-1 py-4">
    <?php
    $usp = [
        ['35+ Years Experience', 'award',    true],
        ['Since 1993',           'calendar', true],
        ['Fast Response',        'bolt',     false],
        ['Expert Treatment',     'shield',   false],
        ['Residential &amp; Commercial', 'building', false],
        ['Guaranteed Service',   'badge',    false],
    ];
    foreach ($usp as [$label, $ic, $featured]): ?>
      <li class="flex flex-col items-center text-center gap-2 px-2 py-4">
        <span class="inline-flex h-11 w-11 items-center justify-center rounded-xl <?= $featured ? 'bg-brand-red text-white shadow-sm' : 'bg-brand-amber-100 text-brand-amber-600' ?>">
          <?= icon($ic, 'h-5 w-5') ?>
        </span>
        <span class="text-[0.82rem] font-semibold leading-snug <?= $featured ? 'text-brand-red' : 'text-ink' ?>"><?= $label ?></span>
      </li>
    <?php endforeach; ?>
  </ul>
</section>

<!-- 5. ABOUT / EXPERIENCE -->
<section id="about" class="section">
  <div class="container-page grid grid-cols-1 lg:grid-cols-[1.1fr_0.9fr] gap-12 lg:gap-16 items-center">
    <div class="reveal">
      <p class="eyebrow"><?= ray_mark() ?> About us</p>
      <h2 class="mt-4 text-3xl sm:text-4xl leading-tight">35+ Years of Pest Control Experience</h2>
      <p class="mt-4 text-[1.05rem] font-medium text-ink leading-relaxed">
        Since 1993, <?= e(BUSINESS_NAME) ?> has been serving customers with professional pest control
        solutions in Jodhpur.
      </p>
      <p class="mt-4 text-muted leading-relaxed">
        Over three decades of work in the same city means we have seen how pests behave in Jodhpur homes,
        shops and offices &mdash; the seasons they show up in, the places they hide, and what it takes to
        bring an infestation under control. We handle each job the same way: understand the pest, treat where
        it is active, and explain what to expect.
      </p>
      <p class="mt-4 text-muted leading-relaxed">
        From a single flat to a full commercial property, you deal with the same local team from the first
        call through to follow-up.
      </p>

      <ul class="mt-6 grid grid-cols-1 sm:grid-cols-2 gap-x-6 gap-y-3">
        <?php foreach ([
            '35+ Years Experience',
            'Since 1993',
            'Residential & Commercial Pest Control',
            'Professional Treatment',
            'Local Jodhpur Service',
        ] as $point): ?>
          <li class="flex items-center gap-2.5">
            <span class="inline-flex h-6 w-6 items-center justify-center rounded-full bg-brand-red-50 text-brand-red shrink-0"><?= icon('check', 'h-3.5 w-3.5') ?></span>
            <span class="text-sm font-semibold text-ink"><?= e($point) ?></span>
          </li>
        <?php endforeach; ?>
      </ul>
    </div>

    <div class="reveal">
      <div class="rounded-xl2 border border-line bg-soft p-8 sm:p-10 text-center">
        <p class="font-display font-extrabold text-brand-red leading-none text-[4.5rem] sm:text-[5.5rem]"><?= e(EXPERIENCE_YEARS) ?></p>
        <p class="mt-1 text-lg font-bold text-ink">Years of pest control experience</p>
        <p class="mt-1 text-sm text-muted">Serving homes &amp; businesses in Jodhpur since <?= e(FOUNDED_YEAR) ?></p>
        <div class="mt-6 grid grid-cols-3 gap-3 text-center">
          <?php foreach ([['Local', 'Jodhpur'], ['Homes', '& business'], ['Guaranteed', 'service']] as [$a, $b]): ?>
            <div class="rounded-lg bg-white border border-line py-3">
              <p class="text-sm font-bold text-ink"><?= e($a) ?></p>
              <p class="text-[0.7rem] text-muted"><?= e($b) ?></p>
            </div>
          <?php endforeach; ?>
        </div>
        <div class="mt-6 flex flex-col sm:flex-row gap-2.5">
          <a href="<?= e(tel_link()) ?>" class="btn btn-primary flex-1" data-cta="about-call"><?= icon('phone', 'h-4 w-4') ?> Call Now</a>
          <a href="<?= e(wa_link(WHATSAPP_TEXT)) ?>" target="_blank" rel="noopener" class="btn btn-wa flex-1" data-cta="about-wa"><?= icon('whatsapp', 'h-4 w-4') ?> WhatsApp</a>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- 6. PROBLEM / SOLUTION -->
<section id="pest-problems" class="section border-t border-line">
  <div class="container-page grid grid-cols-1 lg:grid-cols-2 gap-12 lg:gap-16 items-center">
    <div class="reveal relative order-2 lg:order-1">
      <div class="overflow-hidden rounded-xl2 border border-line">
        <?= pic('problem-solution', 'A clean, well-kept kitchen after professional pest treatment', 1000, 850, 'w-full object-cover') ?>
      </div>
      <div class="absolute right-4 -bottom-6 hidden sm:block bg-ink text-white rounded-xl px-4 py-3 shadow-float">
        <p class="text-[0.7rem] uppercase tracking-[0.14em] text-brand-amber font-semibold">Left untreated</p>
        <p class="text-sm font-medium">pests spread &amp; multiply</p>
      </div>
    </div>

    <div class="reveal order-1 lg:order-2">
      <p class="eyebrow"><?= ray_mark() ?> The problem</p>
      <h2 class="mt-4 text-3xl sm:text-4xl leading-tight">Pests Can Become a Bigger Problem When Left Untreated</h2>
      <p class="mt-4 text-muted leading-relaxed">
        A few cockroaches, a small ant trail or the first signs of termites rarely stay small. Most pests
        breed quickly and move through walls, drains and furniture, so what looks minor now can turn into a
        recurring problem that affects your kitchen, storage, woodwork and comfort.
      </p>

      <ul class="mt-6 grid grid-cols-1 sm:grid-cols-2 gap-x-6 gap-y-3">
        <?php foreach (PROBLEM_PESTS as $p): ?>
          <li class="flex items-start gap-3">
            <span class="icon-tile !w-9 !h-9 shrink-0"><?= icon($p['icon'], 'h-4 w-4') ?></span>
            <span class="leading-tight">
              <span class="block text-sm font-semibold text-ink"><?= e($p['name']) ?></span>
              <span class="block text-[0.8rem] text-muted"><?= e($p['note']) ?></span>
            </span>
          </li>
        <?php endforeach; ?>
      </ul>

      <p class="mt-6 text-muted leading-relaxed">
        Professional treatment targets where the pest is actually active and breeding, not just what you can
        see &mdash; which is what brings the problem under control and keeps it from coming straight back.
      </p>

      <a href="<?= e(tel_link()) ?>" class="link-cta mt-6" data-cta="problem-call">
        Talk to a Pest Control Expert <?= icon('arrow', 'h-4 w-4') ?>
      </a>
    </div>
  </div>
</section>

<!-- 6. SERVICES -->
<section id="services" class="section bg-soft border-y border-line">
  <div class="container-page">
    <div class="reveal max-w-2xl">
      <p class="eyebrow"><?= ray_mark() ?> What we treat</p>
      <h2 class="mt-4 text-3xl sm:text-4xl leading-tight">Our Pest Control Services in Jodhpur</h2>
      <p class="mt-4 text-muted leading-relaxed">
        Targeted pest control solutions for common residential and commercial pest problems.
      </p>
    </div>

    <div class="mt-12 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 lg:gap-5">
      <?php foreach (SERVICES as $i => $s): ?>
        <article class="card card-hover reveal overflow-hidden flex flex-col" style="transition-delay:<?= $i * 40 ?>ms">
          <div class="aspect-[16/11] bg-soft border-b border-line overflow-hidden">
            <?php if (!empty($s['image'])): ?>
              <?= pic($s['image'], $s['alt'], 640, 440, 'h-full w-full object-cover') ?>
            <?php else: $isCommercial = $s['slug'] === 'commercial-pest-control'; ?>
              <div class="h-full w-full flex items-center justify-center" role="img" aria-label="<?= e($s['alt']) ?>">
                <?= pest_badge($s['icon'], !$isCommercial) ?>
              </div>
            <?php endif; ?>
          </div>
          <div class="p-6 flex flex-col grow">
            <h3 class="text-lg font-bold text-ink"><?= e($s['title']) ?></h3>
            <p class="mt-2 text-sm text-muted leading-relaxed grow"><?= e($s['desc']) ?></p>
            <a href="<?= e(tel_link()) ?>" class="link-cta mt-4 text-sm" data-cta="service-<?= e($s['slug']) ?>">
              Call Now <?= icon('arrow', 'h-4 w-4') ?>
            </a>
          </div>
        </article>
      <?php endforeach; ?>
    </div>

    <div class="reveal mt-12 rounded-xl2 border border-line bg-white p-6 sm:p-8 flex flex-col md:flex-row md:items-center justify-between gap-6">
      <div>
        <h3 class="text-xl font-bold text-ink">Need Pest Control Help?</h3>
        <p class="mt-1.5 text-sm text-muted">Tell us the pest and your property type &mdash; we'll help you with the next step.</p>
      </div>
      <div class="flex flex-col sm:flex-row gap-3 shrink-0">
        <a href="<?= e(tel_link()) ?>" class="btn btn-primary" data-cta="services-call"><?= icon('phone', 'h-4 w-4') ?> Call Now</a>
        <a href="<?= e(wa_link(WHATSAPP_TEXT)) ?>" target="_blank" rel="noopener" class="btn btn-wa" data-cta="services-wa"><?= icon('whatsapp', 'h-4 w-4') ?> WhatsApp Now</a>
      </div>
    </div>
  </div>
</section>

<!-- 6b. OUR TERMITE CONTROL SERVICES -->
<section id="termite-services" class="section bg-soft border-b border-line">
  <div class="container-page">
    <div class="reveal max-w-2xl">
      <p class="eyebrow"><?= ray_mark() ?> Termite control</p>
      <h2 class="mt-4 text-3xl sm:text-4xl leading-tight">Our Termite Control Services</h2>
      <p class="mt-4 text-muted leading-relaxed">
        Whether your home is being built, already built, or you just want furniture and door frames
        protected, we have a dedicated termite treatment for it.
      </p>
    </div>

    <div class="mt-12 grid grid-cols-1 sm:grid-cols-2 gap-4 lg:gap-5">
      <?php foreach (TERMITE_PAGE_ORDER as $i => $termiteSlug):
          $t = termite_pages()[$termiteSlug]; ?>
        <a href="/<?= e($termiteSlug) ?>/" class="card card-hover reveal overflow-hidden flex flex-col" style="transition-delay:<?= $i * 60 ?>ms">
          <div class="aspect-[16/10] bg-soft border-b border-line overflow-hidden">
            <?= pic($t['card_image'], $t['hero_alt'], 640, 400, 'h-full w-full object-cover') ?>
          </div>
          <div class="p-6 flex flex-col grow">
            <h3 class="text-lg font-bold text-ink"><?= e($t['service_name']) ?></h3>
            <p class="mt-2 text-sm text-muted leading-relaxed grow"><?= e($t['card_desc']) ?></p>
            <span class="link-cta mt-4 text-sm">Read More <?= icon('arrow', 'h-4 w-4') ?></span>
          </div>
        </a>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- 7. FEATURED TERMITE CTA -->
<section class="section">
  <div class="container-page">
    <div class="reveal relative overflow-hidden rounded-xl2 bg-ink text-white">
      <div class="absolute inset-0 opacity-30">
        <?= pic('termite-treatment', '', 1280, 720, 'w-full h-full object-cover') ?>
      </div>
      <div class="absolute inset-0 bg-gradient-to-r from-ink via-ink/90 to-ink/40"></div>
      <div class="relative p-8 sm:p-12 lg:p-16 max-w-2xl">
        <p class="eyebrow !text-brand-amber"><?= ray_mark('h-3.5 w-3.5 text-brand-amber') ?> Termite inspection</p>
        <h2 class="mt-4 text-3xl sm:text-4xl text-white leading-tight">Seeing Signs of Termites?</h2>
        <p class="mt-4 text-white/75 leading-relaxed">
          Hollow-sounding wood, mud tubes on walls, or fine wood dust near door frames are worth checking.
          Don't wait for termite damage to become a bigger property problem &mdash; contact us for an inspection.
        </p>
        <div class="mt-7 flex flex-col sm:flex-row flex-wrap gap-3">
          <a href="<?= e(tel_link()) ?>" class="btn btn-primary" data-cta="termite-call">
            <?= icon('phone', 'h-4 w-4') ?> Call <?= e(PHONE_DISPLAY) ?>
          </a>
          <a href="<?= e(wa_link(WHATSAPP_TEXT)) ?>" target="_blank" rel="noopener" class="btn btn-wa" data-cta="termite-wa">
            <?= icon('whatsapp', 'h-4 w-4') ?> WhatsApp Now
          </a>
        </div>
        <a href="#termite-services" class="link-cta mt-5 !text-brand-amber">
          Hamari termite services dekhein <?= icon('arrow', 'h-4 w-4') ?>
        </a>
      </div>
    </div>
  </div>
</section>

<!-- 10. WHY CHOOSE US -->
<section id="why" class="section bg-soft border-y border-line">
  <div class="container-page">
    <div class="reveal max-w-2xl">
      <p class="eyebrow"><?= ray_mark() ?> The difference</p>
      <h2 class="mt-4 text-3xl sm:text-4xl leading-tight">Why Choose <?= e(BUSINESS_NAME) ?>?</h2>
    </div>

    <div class="mt-12 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 lg:gap-5">
      <?php foreach (WHY_POINTS as $i => $w): $featured = !empty($w['featured']); ?>
        <div class="card reveal p-6 <?= $featured ? 'border-brand-red/30 bg-brand-red-50/40' : '' ?>" style="transition-delay:<?= $i * 40 ?>ms">
          <span class="icon-tile <?= $featured ? '!bg-brand-red !text-white' : '' ?>"><?= icon($w['icon'], 'h-6 w-6') ?></span>
          <h3 class="mt-4 text-lg font-bold <?= $featured ? 'text-brand-red' : 'text-ink' ?>"><?= e($w['title']) ?></h3>
          <p class="mt-2 text-sm text-muted leading-relaxed"><?= e($w['desc']) ?></p>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- 9. PROCESS -->
<section id="process" class="section">
  <div class="container-page">
    <div class="reveal max-w-2xl">
      <p class="eyebrow"><?= ray_mark() ?> How it works</p>
      <h2 class="mt-4 text-3xl sm:text-4xl leading-tight">Simple Process. Professional Treatment.</h2>
    </div>

    <ol class="mt-12 grid grid-cols-1 gap-8 sm:grid-cols-2 lg:grid-cols-4 lg:gap-0 relative">
      <div class="hidden lg:block absolute left-8 right-8 top-[2.15rem] h-px bg-brand-amber/40" aria-hidden="true"></div>
      <?php foreach (PROCESS_STEPS as $i => $step): ?>
        <li class="reveal relative lg:pr-8" style="transition-delay:<?= $i * 60 ?>ms">
          <div class="flex items-center gap-4 lg:block">
            <span class="relative z-10 inline-flex items-center justify-center h-[4.3rem] w-[4.3rem] rounded-2xl bg-white border border-line shadow-sm font-display font-extrabold text-xl text-brand-red">
              <?= e($step['n']) ?>
            </span>
            <h3 class="text-lg font-bold text-ink lg:mt-5"><?= e($step['title']) ?></h3>
          </div>
          <p class="mt-2 text-sm text-muted leading-relaxed"><?= e($step['desc']) ?></p>
        </li>
      <?php endforeach; ?>
    </ol>
  </div>
</section>

<!-- 10. RESIDENTIAL / COMMERCIAL -->
<section class="section bg-soft border-y border-line">
  <div class="container-page grid grid-cols-1 md:grid-cols-2 gap-5 lg:gap-6">
    <?php
    $split = [
        [
            'img' => ['residential-home', 'A modern home exterior in the evening', 1100, 825],
            'eyebrow' => 'For your home',
            'title' => 'Residential Pest Control',
            'copy' => 'Keep your home comfortable and protected from common household pests.',
            'items' => ['Homes', 'Apartments', 'Villas', 'Rental Properties'],
        ],
        [
            'img' => ['commercial-space', 'The interior of a busy commercial workspace', 1100, 825],
            'eyebrow' => 'For your business',
            'title' => 'Commercial Pest Control',
            'copy' => 'Professional pest control support for commercial properties and businesses.',
            'items' => ['Offices', 'Restaurants', 'Hotels', 'Shops', 'Warehouses', 'Institutions'],
        ],
    ];
    foreach ($split as $card): ?>
      <article class="card reveal overflow-hidden flex flex-col">
        <div class="aspect-[16/10] overflow-hidden">
          <?= pic($card['img'][0], $card['img'][1], $card['img'][2], $card['img'][3], 'w-full h-full object-cover') ?>
        </div>
        <div class="p-6 lg:p-8 flex flex-col grow">
          <p class="eyebrow"><?= ray_mark() ?> <?= e($card['eyebrow']) ?></p>
          <h3 class="mt-3 text-2xl font-bold text-ink"><?= e($card['title']) ?></h3>
          <p class="mt-2 text-muted leading-relaxed"><?= e($card['copy']) ?></p>
          <ul class="mt-4 flex flex-wrap gap-2">
            <?php foreach ($card['items'] as $it): ?>
              <li class="text-[0.8rem] font-medium text-ink bg-white border border-line rounded-full px-3 py-1"><?= e($it) ?></li>
            <?php endforeach; ?>
          </ul>
          <a href="<?= e(tel_link()) ?>" class="link-cta mt-6" data-cta="split-<?= e(strtolower($card['eyebrow'])) ?>">
            Call Now <?= icon('arrow', 'h-4 w-4') ?>
          </a>
        </div>
      </article>
    <?php endforeach; ?>
  </div>
</section>

<!-- 11. JODHPUR LOCAL SECTION -->
<section class="section">
  <div class="container-page grid grid-cols-1 lg:grid-cols-[1fr_0.85fr] gap-12 items-center">
    <div class="reveal">
      <p class="eyebrow"><?= ray_mark() ?> Local service</p>
      <h2 class="mt-4 text-3xl sm:text-4xl leading-tight">Serving Homes &amp; Businesses Across Jodhpur</h2>
      <p class="mt-4 text-muted leading-relaxed">
        <?= e(BUSINESS_NAME) ?> provides pest control assistance for residential and commercial properties in
        Jodhpur, Rajasthan. Being local means we can talk through your problem quickly and plan a visit that
        works around your day.
      </p>
      <p class="mt-4 text-sm font-semibold text-ink">Areas we can help across Jodhpur and nearby:</p>
      <ul class="mt-3 flex flex-wrap gap-2">
        <?php foreach (JODHPUR_AREAS as $area): ?>
          <li class="text-[0.8rem] font-medium text-ink bg-soft border border-line rounded-full px-3 py-1.5"><?= e($area) ?></li>
        <?php endforeach; ?>
        <li class="text-[0.8rem] font-medium text-brand-red bg-brand-red-50 border border-brand-red/20 rounded-full px-3 py-1.5">&amp; nearby areas</li>
      </ul>
      <p class="mt-4 text-xs text-muted">Not sure if we cover your locality? Call us and ask &mdash; we will let you know.</p>
    </div>

    <div class="reveal card overflow-hidden">
      <div class="p-6 border-b border-line flex items-center gap-3">
        <span class="icon-tile !bg-brand-red-50 !text-brand-red"><?= icon('pin', 'h-5 w-5') ?></span>
        <span class="leading-tight">
          <span class="block font-bold text-ink">Our location</span>
          <span class="block text-sm text-muted"><?= e(ADDR_LINE1) ?>, <?= e(ADDR_CITY) ?></span>
        </span>
      </div>
      <iframe
        title="Map showing the area of Central Pest Control (India) in Jodhpur"
        src="https://www.google.com/maps?q=<?= rawurlencode(ADDR_FULL) ?>&output=embed"
        width="600" height="340" loading="lazy" referrerpolicy="no-referrer-when-downgrade"
        class="w-full h-[280px]" style="border:0"></iframe>
      <div class="p-4">
        <a href="<?= e(maps_link()) ?>" target="_blank" rel="noopener" class="link-cta text-sm">
          Open in Google Maps <?= icon('arrow', 'h-4 w-4') ?>
        </a>
      </div>
    </div>
  </div>
</section>


<!-- 15. DIRECT CONTACT CTA -->
<section class="relative overflow-hidden bg-brand-red text-white">
  <div class="absolute -right-16 -top-16 h-72 w-72 rounded-full bg-brand-amber/25 blur-2xl" aria-hidden="true"></div>
  <div class="container-page relative py-14 lg:py-18 grid grid-cols-1 lg:grid-cols-[1.15fr_0.85fr] items-center gap-8 lg:gap-12">
    <div class="max-w-2xl">
      <h2 class="text-3xl sm:text-4xl text-white leading-tight">Have a Pest Problem? Trust 35+ Years of Experience.</h2>
      <p class="mt-3 text-white/85 leading-relaxed">
        Since 1993, <?= e(BUSINESS_NAME) ?> has been providing pest control assistance for homes and
        businesses in Jodhpur.
      </p>
      <p class="mt-4 inline-flex items-center gap-2 rounded-lg bg-white/10 px-3 py-1.5 text-[0.8rem] font-semibold tracking-wide">
        <?= icon('badge', 'h-4 w-4 text-brand-amber') ?> <?= e(TRUST_STRIP_LINE) ?>
      </p>
    </div>
    <div class="flex flex-col gap-3 shrink-0 w-full sm:max-w-xs lg:ml-auto">
      <a href="<?= e(tel_link()) ?>" class="btn bg-white text-brand-red hover:bg-white/90 w-full" data-cta="cta-call">
        <?= icon('phone', 'h-5 w-5') ?> Call <?= e(PHONE_DISPLAY) ?>
      </a>
      <a href="<?= e(wa_link(WHATSAPP_TEXT)) ?>" target="_blank" rel="noopener" class="btn bg-ink text-white hover:bg-ink-2 w-full" data-cta="cta-wa">
        <?= icon('whatsapp', 'h-5 w-5') ?> WhatsApp Now
      </a>
    </div>
  </div>
</section>

<!-- 14. FAQ -->
<section id="faqs" class="section">
  <div class="container-page grid grid-cols-1 lg:grid-cols-[0.8fr_1.2fr] gap-10 lg:gap-16">
    <div class="reveal">
      <p class="eyebrow"><?= ray_mark() ?> Questions</p>
      <h2 class="mt-4 text-3xl sm:text-4xl leading-tight">Frequently Asked Questions</h2>
      <p class="mt-4 text-muted leading-relaxed">
        Still unsure about something? Call or WhatsApp us on
        <a href="<?= e(tel_link()) ?>" class="font-semibold text-brand-red hover:underline"><?= e(PHONE_DISPLAY) ?></a>.
      </p>
    </div>

    <div class="reveal divide-y divide-line border-y border-line" id="faq-list">
      <?php foreach (FAQS as $i => $faq): ?>
        <div class="faq-item" data-open="<?= $i === 0 ? 'true' : 'false' ?>">
          <h3>
            <button type="button"
              class="faq-trigger w-full flex items-center justify-between gap-4 py-5 text-left"
              aria-expanded="<?= $i === 0 ? 'true' : 'false' ?>"
              aria-controls="faq-panel-<?= $i ?>" id="faq-btn-<?= $i ?>">
              <span class="font-display font-bold text-ink text-[1.05rem]"><?= e($faq['q']) ?></span>
              <span class="faq-chevron shrink-0 text-brand-red"><?= icon('chevron', 'h-5 w-5') ?></span>
            </button>
          </h3>
          <div class="faq-panel" id="faq-panel-<?= $i ?>" role="region" aria-labelledby="faq-btn-<?= $i ?>">
            <div><p class="pb-5 pr-8 text-muted leading-relaxed"><?= e($faq['a']) ?></p></div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- 15. CONTACT -->
<section id="contact" class="section bg-soft border-t border-line">
  <div class="container-page">
    <div class="reveal max-w-2xl">
      <p class="eyebrow"><?= ray_mark() ?> Get in touch</p>
      <h2 class="mt-4 text-3xl sm:text-4xl leading-tight">Contact <?= e(BUSINESS_NAME) ?></h2>
    </div>

    <div class="mt-12 grid grid-cols-1 lg:grid-cols-2 gap-6">
      <div class="card p-6 sm:p-8">
        <dl class="space-y-6">
          <div class="flex gap-4">
            <span class="icon-tile !bg-brand-red-50 !text-brand-red shrink-0"><?= icon('phone', 'h-5 w-5') ?></span>
            <div>
              <dt class="text-xs uppercase tracking-wider text-muted font-semibold">Phone</dt>
              <dd><a href="<?= e(tel_link()) ?>" class="font-display font-extrabold text-ink text-lg hover:text-brand-red"><?= e(PHONE_DISPLAY) ?></a></dd>
            </div>
          </div>
          <div class="flex gap-4">
            <span class="icon-tile shrink-0"><?= icon('whatsapp', 'h-5 w-5') ?></span>
            <div>
              <dt class="text-xs uppercase tracking-wider text-muted font-semibold">WhatsApp</dt>
              <dd><a href="<?= e(wa_link(WHATSAPP_TEXT)) ?>" target="_blank" rel="noopener" class="font-medium text-ink hover:text-brand-red"><?= e(PHONE_DISPLAY) ?></a></dd>
            </div>
          </div>
          <div class="flex gap-4">
            <span class="icon-tile shrink-0"><?= icon('mail', 'h-5 w-5') ?></span>
            <div>
              <dt class="text-xs uppercase tracking-wider text-muted font-semibold">Email</dt>
              <dd><a href="mailto:<?= e(EMAIL) ?>" class="font-medium text-ink hover:text-brand-red break-all"><?= e(EMAIL) ?></a></dd>
            </div>
          </div>
          <div class="flex gap-4">
            <span class="icon-tile !bg-brand-red-50 !text-brand-red shrink-0"><?= icon('pin', 'h-5 w-5') ?></span>
            <div>
              <dt class="text-xs uppercase tracking-wider text-muted font-semibold">Address</dt>
              <dd class="text-ink font-medium leading-relaxed">
                1st Puliya,<br>Somani College,<br>Jodhpur, Rajasthan
              </dd>
            </div>
          </div>
        </dl>

        <div class="mt-8 grid grid-cols-1 sm:grid-cols-2 gap-3">
          <a href="<?= e(tel_link()) ?>" class="btn btn-primary" data-cta="contact-call"><?= icon('phone', 'h-4 w-4') ?> Call Now</a>
          <a href="<?= e(wa_link(WHATSAPP_TEXT)) ?>" target="_blank" rel="noopener" class="btn btn-wa" data-cta="contact-wa"><?= icon('whatsapp', 'h-4 w-4') ?> WhatsApp</a>
        </div>
      </div>

      <div class="card overflow-hidden min-h-[320px]">
        <iframe
          title="Map to Central Pest Control (India), Jodhpur"
          src="https://www.google.com/maps?q=<?= rawurlencode(ADDR_FULL) ?>&output=embed"
          width="600" height="450" loading="lazy" referrerpolicy="no-referrer-when-downgrade"
          class="w-full h-full min-h-[320px]" style="border:0"></iframe>
      </div>
    </div>
  </div>
</section>

<?php
// FAQ structured data
$faqLd = [
    '@context' => 'https://schema.org',
    '@type' => 'FAQPage',
    'mainEntity' => array_map(static fn ($f) => [
        '@type' => 'Question',
        'name' => $f['q'],
        'acceptedAnswer' => ['@type' => 'Answer', 'text' => $f['a']],
    ], FAQS),
];
?>
<script type="application/ld+json"><?= json_encode($faqLd, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) ?></script>

<?php require __DIR__ . '/includes/footer.php'; ?>
