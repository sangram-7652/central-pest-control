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
// Site / SEO
// ----------------------------------------------------------------------------
// Set this to the real deployed domain once known (used for canonical + OG).
const SITE_URL             = 'https://centralpestcontrolindia.com';
const SITE_TITLE           = 'Pest Control in Jodhpur | Central Pest Control (India)';
const SITE_DESCRIPTION     = 'Professional pest control services in Jodhpur for homes and businesses. Contact Central Pest Control (India) for pest control assistance, inspection and treatment.';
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
    ['label' => 'Home',           'href' => '#home'],
    ['label' => 'About',          'href' => '#about'],
    ['label' => 'Services',       'href' => '#services'],
    ['label' => 'Why Choose Us',  'href' => '#why'],
    ['label' => 'Process',        'href' => '#process'],
    ['label' => 'FAQs',           'href' => '#faqs'],
    ['label' => 'Contact',        'href' => '#contact'],
];

/**
 * Services. `icon` maps to a key in includes/icons.php.
 */
const SERVICES = [
    [
        'slug' => 'cockroach-control',
        'title' => 'Cockroach Control',
        'icon' => 'roach',
        'desc' => 'Kitchen and bathroom treatments that target cockroach harbourage points and the cracks where they breed.',
    ],
    [
        'slug' => 'termite-control',
        'title' => 'Termite Control',
        'icon' => 'termite',
        'desc' => 'Inspection of wooden fittings and structure, followed by treatment to help manage active termite activity.',
    ],
    [
        'slug' => 'bed-bug-control',
        'title' => 'Bed Bug Control',
        'icon' => 'bed',
        'desc' => 'Focused treatment of beds, mattresses, seams and furniture joints where bed bugs hide and lay eggs.',
    ],
    [
        'slug' => 'rodent-rat-control',
        'title' => 'Rodent & Rat Control',
        'icon' => 'rat',
        'desc' => 'Baiting, trapping and entry-point advice to reduce rat and mouse movement inside your property.',
    ],
    [
        'slug' => 'mosquito-control',
        'title' => 'Mosquito Control',
        'icon' => 'mosquito',
        'desc' => 'Treatment of resting sites and standing-water areas to bring down mosquito density around your premises.',
    ],
    [
        'slug' => 'ant-control',
        'title' => 'Ant Control',
        'icon' => 'ant',
        'desc' => 'Gel and spray treatment along ant trails and nesting lines in kitchens, walls and entry points.',
    ],
    [
        'slug' => 'lizard-control',
        'title' => 'Lizard Control',
        'icon' => 'lizard',
        'desc' => 'Measures to discourage house lizards from kitchens, balconies and light-attracting areas.',
    ],
    [
        'slug' => 'wood-borer-control',
        'title' => 'Wood Borer Control',
        'icon' => 'borer',
        'desc' => 'Treatment of affected furniture and woodwork to address wood borer (powder post beetle) activity.',
    ],
    [
        'slug' => 'commercial-pest-control',
        'title' => 'Commercial Pest Control',
        'icon' => 'building',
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

/** Why choose us. */
const WHY_POINTS = [
    ['title' => 'Local Jodhpur Service',            'icon' => 'pin',      'desc' => 'A Jodhpur-based team you can reach directly for homes and businesses in the city.'],
    ['title' => 'Professional Approach',            'icon' => 'shield',   'desc' => 'Trained handling of equipment and treatment, with a clear explanation of the work.'],
    ['title' => 'Residential & Commercial',         'icon' => 'building', 'desc' => 'One point of contact for houses, apartments, offices, shops and larger premises.'],
    ['title' => 'Targeted Pest Treatment',          'icon' => 'target',   'desc' => 'Treatment planned around the specific pest and where it is active on your property.'],
    ['title' => 'Quick Enquiry & Response',         'icon' => 'bolt',     'desc' => 'Call or WhatsApp us and get a straight answer on the next step for your problem.'],
    ['title' => 'Customer-Focused Service',         'icon' => 'heart',    'desc' => 'We work around your schedule and follow up after treatment if you need support.'],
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
