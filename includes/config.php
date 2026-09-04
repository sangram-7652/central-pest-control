<?php
/**
 * Central Pest Control (India) — site configuration.
 * All business information lives here. Do not repeat it across templates.
 */

declare(strict_types=1);

// ----------------------------------------------------------------------------
// Business information (verified — do not invent additions)
// ----------------------------------------------------------------------------
const BUSINESS_NAME        = 'Central Pest Control (India)';
const BUSINESS_SHORT       = 'Central Pest Control';
const BUSINESS_TYPE        = 'Pest Control Service';

const PHONE_DISPLAY        = '9530347603';
const PHONE_TEL            = '+919530347603';           // tel: value
const WHATSAPP_NUMBER      = '919530347603';            // wa.me path
const WHATSAPP_TEXT        = 'Hello Central Pest Control, I need pest control service in Jodhpur. Please share details.';

const EMAIL                = 'centralpestcontrolindiajodhpur@gmail.com';

const ADDR_LINE1           = '1st Puliya, Somani College';
const ADDR_CITY            = 'Jodhpur';
const ADDR_STATE           = 'Rajasthan';
const ADDR_COUNTRY         = 'India';
const ADDR_FULL            = '1st Puliya, Somani College, Jodhpur, Rajasthan, India';

const SERVICE_AREA         = 'Jodhpur, Rajasthan';
const SERVICE_AREA_TAGLINE = 'Serving Jodhpur & Nearby Areas';

// ----------------------------------------------------------------------------
// Approved business claims (confirmed by the client — safe to display)
// ----------------------------------------------------------------------------
const FOUNDED_YEAR       = '1993';
const EXPERIENCE_LABEL   = '35+ Years Experience';
const SINCE_LABEL        = 'Since 1993';
const EXPERIENCE_YEARS   = '35+';                 // for the large stat display
const GUARANTEE_LABEL    = 'Guaranteed Service';
const GUARANTEE_NOTE     = 'Service backed by our commitment to quality.';
const HERO_VALUE_LINE    = 'Fast Response · Expert Treatment · Residential & Commercial';
const TRUST_STRIP_LINE   = '35+ Years Experience · Since 1993 · Guaranteed Service';

// ----------------------------------------------------------------------------
// Site / SEO
// ----------------------------------------------------------------------------
// Set this to the real deployed domain once known (used for canonical + OG).
const SITE_URL             = 'https://centralpestcontrolindia.com';
const SITE_TITLE           = 'Professional Pest Control in Jodhpur | Central Pest Control (India)';
const SITE_DESCRIPTION     = 'Professional pest control services in Jodhpur from Central Pest Control (India), serving customers since 1993 with 35+ years of experience. Residential and commercial pest control services.';
const OG_IMAGE             = '/assets/images/og-image.jpg';

const COPYRIGHT_YEAR       = '2026';

// ----------------------------------------------------------------------------
// Session + CSRF (used by the lead form)
// ----------------------------------------------------------------------------
if (session_status() === PHP_SESSION_NONE) {
    session_set_cookie_params([
        'lifetime' => 0,
        'path' => '/',
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    session_start();
}
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

/** Validate a submitted CSRF token against the session. */
function csrf_valid(?string $token): bool
{
    return is_string($token)
        && !empty($_SESSION['csrf_token'])
        && hash_equals($_SESSION['csrf_token'], $token);
}

// ----------------------------------------------------------------------------
// Helpers
// ----------------------------------------------------------------------------

/** Escape for HTML output. */
function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/** wa.me link, optionally with a pre-filled message. */
function wa_link(?string $text = null): string
{
    $base = 'https://wa.me/' . WHATSAPP_NUMBER;
    if ($text === null) {
        return $base;
    }
    return $base . '?text=' . rawurlencode($text);
}

/** tel: link. */
function tel_link(): string
{
    return 'tel:' . PHONE_TEL;
}

/** Google Maps search link (no API key required). */
function maps_link(): string
{
    return 'https://www.google.com/maps/search/?api=1&query=' . rawurlencode(BUSINESS_NAME . ', ' . ADDR_FULL);
}

/** Absolute URL for a site-relative path. */
function site_url(string $path = '/'): string
{
    return rtrim(SITE_URL, '/') . '/' . ltrim($path, '/');
}

/**
 * Customer reviews (data/reviews.php). Returns only reviews that are both
 * marked published AND have real text + a name — never fabricated content.
 *
 * @return array<int, array{text:string,name:string,location?:string,rating?:int|null,source?:string,date?:string}>
 */
function published_reviews(): array
{
    static $out = null;
    if ($out !== null) {
        return $out;
    }
    $file = __DIR__ . '/../data/reviews.php';
    $data = is_file($file) ? (require $file) : [];
    if (empty($data['published']) || empty($data['reviews']) || !is_array($data['reviews'])) {
        return $out = [];
    }
    $out = array_values(array_filter(
        $data['reviews'],
        static fn ($r) => is_array($r) && !empty($r['text']) && !empty($r['name'])
    ));
    return $out;
}

/**
 * Example reviews for previewing the slider layout ONLY.
 * Never shown to normal visitors — surfaced only via ?reviews=demo.
 * Replace with real reviews in data/reviews.php before launch.
 *
 * @return array<int, array<string, mixed>>
 */
function demo_reviews(): array
{
    $file = __DIR__ . '/../data/reviews.php';
    $data = is_file($file) ? (require $file) : [];
    return is_array($data['demo'] ?? null) ? $data['demo'] : [];
}

/**
 * Responsive <picture> with WebP + JPEG. Prevents layout shift via width/height.
 *
 * @param string $name  Base name in /assets/images (without extension).
 */
function pic(string $name, string $alt, int $w, int $h, string $class = '', bool $eager = false): string
{
    $webp = "/assets/images/{$name}.webp";
    $jpg  = "/assets/images/{$name}.jpg";
    $loading = $eager ? 'eager' : 'lazy';
    $priority = $eager ? ' fetchpriority="high"' : '';
    return sprintf(
        '<picture class="contents">'
        . '<source type="image/webp" srcset="%s">'
        . '<img src="%s" alt="%s" width="%d" height="%d" loading="%s" decoding="async"%s class="%s">'
        . '</picture>',
        e($webp),
        e($jpg),
        e($alt),
        $w,
        $h,
        $loading,
        $priority,
        e($class)
    );
}

// ----------------------------------------------------------------------------
// Content data (single source of truth for repeated lists)
// ----------------------------------------------------------------------------

/** Primary navigation. */
const NAV_LINKS = [
    ['label' => 'Home',       'href' => '#home'],
    ['label' => 'About',      'href' => '#about'],
    ['label' => 'Services',   'href' => '#services'],
    ['label' => 'Reviews',    'href' => '#reviews'],
    ['label' => 'Why Us',     'href' => '#why'],
    ['label' => 'Process',    'href' => '#process'],
    ['label' => 'FAQs',       'href' => '#faqs'],
    ['label' => 'Contact',    'href' => '#contact'],
];

/**
 * Services. `icon` maps to a key in includes/icons.php and is the fallback
 * "no pests" badge rendered by pest_badge(). `image` is the base name of a
 * card photo in /assets/images (with .webp + .jpg variants, via pic()).
 * `alt` is the card's accessible label.
 */
const SERVICES = [
    [
        'slug' => 'cockroach-control',
        'title' => 'Cockroach Control',
        'icon' => 'roach',
        'image' => 'service-cockroach-control',
        'alt' => 'No cockroaches — cockroach control',
        'desc' => 'Kitchen and bathroom treatments that target cockroach harbourage points and the cracks where they breed.',
    ],
    [
        'slug' => 'termite-control',
        'title' => 'Termite Control',
        'icon' => 'termite',
        'image' => 'service-termite-control',
        'alt' => 'Termite mud tubes on a wall — termite control',
        'desc' => 'Inspection of wooden fittings and structure, followed by treatment to help manage active termite activity.',
    ],
    [
        'slug' => 'bed-bug-control',
        'title' => 'Bed Bug Control',
        'icon' => 'bed',
        'image' => 'service-bed-bug-control',
        'alt' => 'Bed bug on a mattress under a magnifying glass — bed bug control',
        'desc' => 'Focused treatment of beds, mattresses, seams and furniture joints where bed bugs hide and lay eggs.',
    ],
    [
        'slug' => 'rodent-rat-control',
        'title' => 'Rodent & Rat Control',
        'icon' => 'rat',
        'image' => 'service-rodent-rat-control',
        'alt' => 'No rats or rodents — rodent control',
        'desc' => 'Baiting, trapping and entry-point advice to reduce rat and mouse movement inside your property.',
    ],
    [
        'slug' => 'mosquito-control',
        'title' => 'Mosquito Control',
        'icon' => 'mosquito',
        'image' => 'service-mosquito-control',
        'alt' => 'No mosquitoes — mosquito control',
        'desc' => 'Treatment of resting sites and standing-water areas to bring down mosquito density around your premises.',
    ],
    [
        'slug' => 'ant-control',
        'title' => 'Ant Control',
        'icon' => 'ant',
        'image' => 'service-ant-control',
        'alt' => 'Ants on wood — ant control',
        'desc' => 'Gel and spray treatment along ant trails and nesting lines in kitchens, walls and entry points.',
    ],
    [
        'slug' => 'lizard-control',
        'title' => 'Lizard Control',
        'icon' => 'lizard',
        'image' => 'service-lizard-control',
        'alt' => 'No lizards — lizard control',
        'desc' => 'Measures to discourage house lizards from kitchens, balconies and light-attracting areas.',
    ],
    [
        'slug' => 'wood-borer-control',
        'title' => 'Wood Borer Control',
        'icon' => 'borer',
        'image' => 'service-wood-borer-control',
        'alt' => 'Technician treating timber, with a wood borer beetle close-up — wood borer control',
        'desc' => 'Treatment of affected furniture and woodwork to address wood borer (powder post beetle) activity.',
    ],
    [
        'slug' => 'commercial-pest-control',
        'title' => 'Commercial Pest Control',
        'icon' => 'building',
        'image' => 'service-commercial-pest-control',
        'alt' => 'Technicians treating a warehouse — commercial pest control for businesses',
        'desc' => 'Scheduled pest management for offices, shops, restaurants, hotels and warehouses across Jodhpur.',
    ],
];

/** Common pests for the problem/solution section. */
const PROBLEM_PESTS = [
    ['name' => 'Cockroaches', 'icon' => 'roach',    'note' => 'Spread around kitchens and drains'],
    ['name' => 'Termites',    'icon' => 'termite',  'note' => 'Damage doors, frames and furniture'],
    ['name' => 'Bed Bugs',    'icon' => 'bed',      'note' => 'Bites and fast spread between rooms'],
    ['name' => 'Rats & Rodents','icon' => 'rat',    'note' => 'Gnaw wiring, food and storage'],
    ['name' => 'Mosquitoes',  'icon' => 'mosquito', 'note' => 'Breed in still water near homes'],
    ['name' => 'Ants',        'icon' => 'ant',      'note' => 'Trails through kitchens and walls'],
];

/**
 * Why choose us. `featured` items (35+ years / Since 1993) are shown with a
 * stronger visual treatment.
 */
const WHY_POINTS = [
    ['title' => '35+ Years Experience', 'icon' => 'award',    'featured' => true,  'desc' => 'More than three decades of hands-on pest control work across Jodhpur homes and businesses.'],
    ['title' => 'Since 1993',           'icon' => 'calendar', 'featured' => true,  'desc' => 'An established local business, not a new operation — running in Jodhpur since 1993.'],
    ['title' => 'Fast Response',        'icon' => 'bolt',     'featured' => false, 'desc' => 'Call or WhatsApp us and get a straight answer quickly on the next step for your problem.'],
    ['title' => 'Expert Treatment',     'icon' => 'shield',   'featured' => false, 'desc' => 'Trained handling of equipment and treatment, planned around the specific pest and property.'],
    ['title' => 'Residential & Commercial Solutions', 'icon' => 'building', 'featured' => false, 'desc' => 'One point of contact for houses, apartments, offices, shops, hotels and larger premises.'],
    ['title' => 'Guaranteed Service',   'icon' => 'badge',    'featured' => false, 'desc' => 'Service backed by our commitment to quality — tell us if anything needs another look.'],
];

/** Process steps (a real sequence — numbering is meaningful here). */
const PROCESS_STEPS = [
    ['n' => '01', 'title' => 'Contact Us',            'desc' => 'Call or WhatsApp us with your pest problem, property type and location in Jodhpur.'],
    ['n' => '02', 'title' => 'Inspection',            'desc' => 'We check the affected areas to understand the pest, the level of activity and the cause.'],
    ['n' => '03', 'title' => 'Treatment',             'desc' => 'We carry out treatment suited to the pest and the property, and explain what to expect.'],
    ['n' => '04', 'title' => 'Follow-Up / Support',   'desc' => 'We stay reachable after the visit and advise on any further steps if activity continues.'],
];

/** FAQ. Answers stay accurate and avoid guarantees / safety claims. */
const FAQS = [
    [
        'q' => 'What pest control services do you provide in Jodhpur?',
        'a' => 'We handle common household and commercial pests, including cockroaches, termites, bed bugs, rats and rodents, mosquitoes, ants, lizards and wood borers. We also take on scheduled pest control for commercial premises.',
    ],
    [
        'q' => 'How long have you been providing pest control in Jodhpur?',
        'a' => 'Central Pest Control (India) has been operating in Jodhpur since 1993 — over 35 years of pest control experience across residential and commercial properties in the city.',
    ],
    [
        'q' => 'Do you provide residential pest control?',
        'a' => 'Yes. We work with houses, apartments, villas and rental properties in Jodhpur, treating the specific pest problem you are facing.',
    ],
    [
        'q' => 'Do you provide commercial pest control?',
        'a' => 'Yes. We support offices, shops, restaurants, hotels, warehouses and institutions with pest control that can be planned around your working hours.',
    ],
    [
        'q' => 'Do you provide termite treatment?',
        'a' => 'Yes. We inspect woodwork and structure for termite activity and carry out treatment to help manage it. We recommend acting early, as the sooner termites are addressed, the easier they are to deal with.',
    ],
    [
        'q' => 'How can I book a pest inspection?',
        'a' => 'Call or WhatsApp us on ' . PHONE_DISPLAY . ', or send the enquiry form on this page with your pest problem and property type. We will get back to you about the next step.',
    ],
    [
        'q' => 'How can I contact Central Pest Control?',
        'a' => 'Call or WhatsApp ' . PHONE_DISPLAY . ', email ' . EMAIL . ', or visit us at ' . ADDR_LINE1 . ', ' . ADDR_CITY . ', ' . ADDR_STATE . '.',
    ],
    [
        'q' => 'Is pest control treatment safe for homes?',
        'a' => 'We aim to use treatment responsibly and in line with product guidance, and we will tell you about any preparation or precautions before we start. If you have specific concerns about your household, let us know when you enquire and we will talk through the options.',
    ],
];

/** Pest problem options for the lead form. */
const FORM_PESTS = ['Cockroaches', 'Termites', 'Bed Bugs', 'Rats / Rodents', 'Mosquitoes', 'Ants', 'Lizards', 'Wood Borers', 'Other'];

/** Property type options for the lead form. */
const FORM_PROPERTIES = ['Home', 'Apartment', 'Office', 'Shop', 'Restaurant', 'Hotel', 'Warehouse', 'Other'];

/** Jodhpur areas — presented as "areas we can help across", not a coverage guarantee. */
const JODHPUR_AREAS = [
    'Sardarpura', 'Ratanada', 'Paota', 'Shastri Nagar', 'Pal Road',
    'Chopasni Road', 'Basni', 'Bhagat Ki Kothi', 'Mandore',
];
