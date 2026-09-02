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
        // ── Add real, client-approved reviews here, then set 'published' => true ──
        // [
        //     'text'     => 'Put the actual customer review text here.',
        //     'name'     => 'Customer name',
        //     'location' => 'Jodhpur',
        //     'rating'   => null,          // set to 1–5 only if the customer rated
        //     'source'   => 'Google',
        //     'date'     => '2025-01-01',
        // ],
    ],

    // ------------------------------------------------------------------
    // Layout-preview samples. NOT shown to visitors — only visible at
    // ?reviews=demo, behind a clear "example reviews" banner. Delete or
    // ignore once real reviews are in place.
    // ------------------------------------------------------------------
    'demo' => [
        [
            'text'     => 'Sample review text — this is placeholder copy to show how a customer review looks in the slider. Replace with a real review.',
            'name'     => 'Sample Customer',
            'location' => 'Jodhpur',
            'rating'   => 5,
            'source'   => 'Google',
        ],
        [
            'text'     => 'Second sample review used only for previewing the slider design. It is not a real testimonial and is never shown to site visitors.',
            'name'     => 'Sample Customer',
            'location' => 'Ratanada, Jodhpur',
            'rating'   => 5,
            'source'   => 'WhatsApp',
        ],
        [
            'text'     => 'Third placeholder entry so the slider has enough items to page through. Swap all of these for genuine customer feedback before going live.',
            'name'     => 'Sample Customer',
            'location' => 'Shastri Nagar, Jodhpur',
            'rating'   => 4,
            'source'   => 'Google',
        ],
        [
            'text'     => 'Fourth example review. The star rating only appears when a real number is provided; leave it null if the customer did not rate.',
            'name'     => 'Sample Customer',
            'location' => 'Jodhpur',
            'rating'   => null,
            'source'   => 'In person',
        ],
    ],
];
