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
    // SAMPLE reviews for previewing the slider layout ONLY.
    // These are NOT real customer reviews. They are never shown to normal
    // visitors — only at ?reviews=demo, behind a clear banner. Replace the
    // entries in 'reviews' above with genuine feedback, then delete this block.
    // ------------------------------------------------------------------
    'demo' => [
        [
            'text'     => 'Booked them for a cockroach problem in the kitchen. The technician was on time, explained what he was doing and which areas he was treating. It has been three weeks and things are much better.',
            'name'     => 'Rajesh S.',
            'location' => 'Sardarpura, Jodhpur',
            'rating'   => 5,
            'source'   => 'Google',
        ],
        [
            'text'     => 'We had termites in a wardrobe and door frame. They inspected the whole room, did the treatment and told us what to watch for afterwards. Good, honest service.',
            'name'     => 'Meena A.',
            'location' => 'Ratanada, Jodhpur',
            'rating'   => 5,
            'source'   => 'Google',
        ],
        [
            'text'     => 'Called about bed bugs and got a clear answer on the same day. The team treated the beds and furniture properly. Polite and professional throughout.',
            'name'     => 'Imran K.',
            'location' => 'Pratap Nagar, Jodhpur',
            'rating'   => 5,
            'source'   => 'WhatsApp',
        ],
        [
            'text'     => 'Use them for regular pest control at our shop. They work around our timings and are easy to reach on WhatsApp if we need them sooner.',
            'name'     => 'Sunita G.',
            'location' => 'Shastri Nagar, Jodhpur',
            'rating'   => 4,
            'source'   => 'Google',
        ],
        [
            'text'     => 'Mosquito treatment around the house before the monsoon. Response was quick and the person was helpful in explaining what we could do ourselves as well.',
            'name'     => 'Deepak P.',
            'location' => 'Pal Road, Jodhpur',
            'rating'   => 5,
            'source'   => 'In person',
        ],
    ],
];
