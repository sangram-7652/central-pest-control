<?php
/**
 * Customer reviews for Central Pest Control (India).
 *
 * ─────────────────────────────────────────────────────────────────────────
 *  RULES — read before editing:
 *  • Only add REAL reviews given by actual customers.
 *  • Do NOT invent names, wording, locations, star ratings or review counts.
 *  • `rating` must be left null unless the customer genuinely gave that score.
 *  • Set 'published' => true ONLY once at least one verified review exists
 *    in the `reviews` array below. Until then the site shows a neutral
 *    "collecting feedback" panel instead of any testimonial.
 * ─────────────────────────────────────────────────────────────────────────
 *
 *  Each review entry:
 *    'text'     => string   (required)  the review, in the customer's words
 *    'name'     => string   (required)  customer name as they gave it
 *    'location' => string   (optional)  e.g. 'Sardarpura, Jodhpur'
 *    'rating'   => int|null  (optional)  1–5 — ONLY if genuinely provided
 *    'source'   => string    (optional)  e.g. 'Google', 'WhatsApp', 'In person'
 *    'date'     => string    (optional)  ISO date, e.g. '2025-03-14'
 *
 *  To go live: paste real reviews into `reviews`, then set 'published' => true.
 */

declare(strict_types=1);

return [
    'published' => false,

    'reviews' => [
        // ── Replace the examples below with real, client-approved reviews ──
        // [
        //     'text'     => 'Put the actual customer review text here.',
        //     'name'     => 'Customer name',
        //     'location' => 'Jodhpur',
        //     'rating'   => null,          // set to 1–5 only if the customer rated
        //     'source'   => 'Google',
        //     'date'     => '2025-01-01',
        // ],
    ],
];
