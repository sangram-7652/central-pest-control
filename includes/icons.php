<?php
/**
 * Inline SVG icons. Stroke-based, currentColor-friendly.
 * Usage: icon('roach', 'h-6 w-6 text-brand-amber')
 */

declare(strict_types=1);

function icon(string $name, string $class = 'h-6 w-6'): string
{
    $paths = [
        // Pests -----------------------------------------------------------
        'roach' => '<ellipse cx="12" cy="13" rx="5" ry="7"/><path d="M12 6c0-1.7 1.3-3 3-3M12 6c0-1.7-1.3-3-3-3"/><path d="M7 10 3 8M7 14l-4 1M17 10l4-2M17 14l4 1M9 20l-2 2M15 20l2 2"/>',
        'termite' => '<path d="M12 3c1.5 0 2.5 1.2 2.5 2.6S13.5 8 12 8s-2.5-1-2.5-2.4S10.5 3 12 3Z"/><path d="M9.5 6.5 7 5M14.5 6.5 17 5"/><ellipse cx="12" cy="12.5" rx="3.2" ry="2.6"/><ellipse cx="12" cy="17.5" rx="3.8" ry="3.2"/><path d="M8.8 11 6 9.5M15.2 11 18 9.5M8.5 17H4M15.5 17H20"/>',
        'bed' => '<path d="M3 8v10M3 12h18v6M21 18v-4a3 3 0 0 0-3-3H10v3"/><path d="M6.5 12a1.6 1.6 0 1 0 0-3.2A1.6 1.6 0 0 0 6.5 12Z"/>',
        'rat' => '<path d="M4 16c0-3.3 2.7-6 6-6h2c2.8 0 5 2.2 5 5a4 4 0 0 1-4 4H8a4 4 0 0 1-4-4Z"/><circle cx="17.5" cy="7.5" r="2.5"/><path d="M19.2 5.7 21 4M15.8 5.7 15 3.4M15.5 9 13 11"/><path d="M4 16c-1.6.2-2.6 1.2-2.7 2.6"/>',
        'mosquito' => '<path d="M12 12 5 5M12 12l7-7M12 12v8"/><path d="M12 20c-1.6 0-2.5-1.2-2.5-1.2M12 20c1.6 0 2.5-1.2 2.5-1.2"/><path d="M4 9c2.5.5 5 2 7 3M20 9c-2.5.5-5 2-7 3"/><circle cx="12" cy="11" r="1.4"/>',
        'ant' => '<circle cx="12" cy="5.5" r="2"/><circle cx="12" cy="11" r="2.4"/><circle cx="12" cy="17.5" r="3"/><path d="M10.4 4.2 8 2.5M13.6 4.2 16 2.5"/><path d="M10 10 6 8M14 10l4-2M9.5 16 5 15M14.5 16l4.5-1"/>',
        'lizard' => '<path d="M5 12c0-2 1.6-3.5 3.6-3.5 1.8 0 2.7 1.2 4 1.2s2-1.2 3.6-1.2c1.6 0 2.7 1.1 2.7 2.4 0 2-2.4 2.8-4.6 2.8-1.7 0-2.4-.7-3.8-.7-1.7 0-2.3 1.3-4 1.3S5 15.6 5 14"/><path d="M5 13c-1.4 0-2.3 1-2.3 2.3S3.6 18 5.2 18"/><path d="M8 8.5 7 6M16.2 8.5 17.5 6"/>',
        'borer' => '<path d="M4 12h5M20 12h-3"/><ellipse cx="13" cy="12" rx="4" ry="5.5"/><path d="M13 6.5V4M11 5l-.6-2M15 5l.6-2"/><path d="M9 9.5 6.5 8M9 14.5 6.5 16"/><circle cx="9.2" cy="12" r="4.6" opacity=".35"/>',

        // Structural / benefits ----------------------------------------
        'building' => '<rect x="4" y="3" width="16" height="18" rx="1"/><path d="M9 21v-4h6v4M8 7h2M14 7h2M8 11h2M14 11h2M8 15h2M14 15h2"/>',
        'pin' => '<path d="M12 21s7-6.3 7-11a7 7 0 1 0-14 0c0 4.7 7 11 7 11Z"/><circle cx="12" cy="10" r="2.6"/>',
        'shield' => '<path d="M12 3 5 6v5c0 4.5 3 7.7 7 9 4-1.3 7-4.5 7-9V6l-7-3Z"/><path d="m9 11.5 2 2 4-4.5"/>',
        'target' => '<circle cx="12" cy="12" r="8"/><circle cx="12" cy="12" r="4"/><circle cx="12" cy="12" r="1"/>',
        'bolt' => '<path d="M13 2 4 14h7l-1 8 9-12h-7l1-8Z"/>',
        'heart' => '<path d="M12 20s-7-4.4-9.2-8.3C1.4 9.1 2.6 5.5 6 5.1c2-.2 3.4 1 4 2 .6-1 2-2.2 4-2 3.4.4 4.6 4 3.2 6.6C19 15.6 12 20 12 20Z"/>',
        'clock' => '<circle cx="12" cy="12" r="8.5"/><path d="M12 7v5l3.5 2"/>',
        'award' => '<circle cx="12" cy="9" r="5.5"/><path d="M9 13.5 7.5 21 12 18.5 16.5 21 15 13.5"/><path d="m10 9 1.4 1.4L14 7.6"/>',
        'calendar' => '<rect x="4" y="5" width="16" height="16" rx="2"/><path d="M4 10h16M8 3v4M16 3v4"/><path d="M8.5 14.5h3M8.5 17.5h6"/>',
        'badge' => '<circle cx="12" cy="10" r="6.5"/><path d="m9.2 10 2 2 3.6-4"/><path d="M8.5 15.5 7 21l5-2.2L17 21l-1.5-5.5"/>',
        'quote' => '<path d="M9.5 6C6.5 6 4 8.6 4 12v6h6v-6H7c0-2 1.2-3.4 3.2-3.9L9.5 6ZM19.5 6C16.5 6 14 8.6 14 12v6h6v-6h-3c0-2 1.2-3.4 3.2-3.9L19.5 6Z" fill="currentColor" stroke="none"/>',
        'chat' => '<path d="M4 6a2 2 0 0 1 2-2h12a2 2 0 0 1 2 2v8a2 2 0 0 1-2 2H9l-4 4V6Z"/><path d="M8 9h8M8 12h5"/>',
        'spray' => '<path d="M9 8h6v12a1 1 0 0 1-1 1h-4a1 1 0 0 1-1-1V8Z"/><path d="M9 8V5h4V3M13 5l4-1M13 3l4-1M17 3v3"/><path d="M20 6l1 1M20 9l1 1M20 12l1 1"/>',
        'search' => '<circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/>',
        'phone' => '<path d="M6.5 4h3l1.5 4-2 1.5a11 11 0 0 0 5 5l1.5-2 4 1.5v3a2 2 0 0 1-2 2A15 15 0 0 1 4.5 6a2 2 0 0 1 2-2Z"/>',
        'whatsapp' => '<path d="M12 3a9 9 0 0 0-7.7 13.6L3 21l4.5-1.2A9 9 0 1 0 12 3Z"/><path d="M9 8.5c-.3 0-.6.1-.8.4-.3.3-.9.9-.9 2.1s.9 2.4 1 2.6c.1.2 1.7 2.8 4.3 3.8 2.1.8 2.6.7 3 .6.6-.1 1.7-.7 1.9-1.4.2-.7.2-1.2.2-1.4-.1-.1-.3-.2-.6-.4l-1.7-.8c-.2-.1-.4-.1-.6.1l-.7.9c-.1.2-.3.2-.5.1a5.9 5.9 0 0 1-2.9-2.5c-.1-.2 0-.4.1-.5l.5-.6c.1-.2.1-.3 0-.5l-.8-1.9c-.2-.5-.4-.5-.6-.5H9Z"/>',
        'mail' => '<rect x="3" y="5" width="18" height="14" rx="2"/><path d="m4 7 8 6 8-6"/>',
        'arrow' => '<path d="M5 12h14M13 6l6 6-6 6"/>',
        'check' => '<path d="M4 12.5 9 17.5 20 6.5"/>',
        'chevron' => '<path d="m6 9 6 6 6-6"/>',
        'menu' => '<path d="M4 7h16M4 12h16M4 17h16"/>',
        'close' => '<path d="M6 6l12 12M18 6 6 18"/>',
        'home' => '<path d="M4 11 12 4l8 7M6 10v9a1 1 0 0 0 1 1h10a1 1 0 0 0 1-1v-9"/>',
        'leaf' => '<path d="M5 19c0-8 6-13 14-13 0 8-5 14-13 14-1 0-1-1-1-1Z"/><path d="M5 19c3-4 6-6 9-7"/>',
        'star' => '<path d="m12 3 2.6 5.3 5.9.9-4.3 4.1 1 5.8L12 16.9 6.8 19.6l1-5.8-4.3-4.1 5.9-.9L12 3Z"/>',
        'star-fill' => '<path d="m12 3 2.6 5.3 5.9.9-4.3 4.1 1 5.8L12 16.9 6.8 19.6l1-5.8-4.3-4.1 5.9-.9L12 3Z" fill="currentColor" stroke="none"/>',
    ];

    $body = $paths[$name] ?? $paths['check'];

    return sprintf(
        '<svg class="%s" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">%s</svg>',
        e($class),
        $body
    );
}

/**
 * Service-card pest graphic: the pest pictogram on a light "plate" with a bold
 * red prohibition ring + slash — the universal "no pests" mark. Consistent across
 * every card, on-brand, and no photography of insects.
 *
 * @param string $iconName  key in icon() (roach, termite, rat, …)
 * @param bool   $blocked    true = red no-entry ring+slash; false = amber ring
 *                           (used for the non-pest "Commercial" card).
 */
function pest_badge(string $iconName, bool $blocked = true): string
{
    $glyph = icon($iconName, '');
    $ring  = $blocked ? '#ee0109' : '#fbaa01';

    $slash = $blocked
        ? '<line x1="43" y1="25" x2="117" y2="99" stroke="#ee0109" stroke-width="7.5" stroke-linecap="round"/>'
        : '<circle cx="114" cy="28" r="13" fill="#fbaa01"/><path d="M108 28l4 4 8-9" stroke="#fff" stroke-width="3" fill="none" stroke-linecap="round" stroke-linejoin="round"/>';

    return sprintf(
        '<svg viewBox="0 0 160 124" class="w-[72%%] max-w-[240px]" role="img" aria-hidden="true">'
        . '<circle cx="80" cy="62" r="44" fill="#fff" stroke="#eaeaea"/>'
        . '<g transform="translate(49 31)"><svg width="62" height="62" viewBox="0 0 24 24" fill="none" '
        . 'stroke="#232323" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">%s</svg></g>'
        . '<circle cx="80" cy="62" r="52" fill="none" stroke="%s" stroke-width="7.5"/>'
        . '%s'
        . '</svg>',
        // extract just the inner paths from icon() output
        preg_replace('/^<svg[^>]*>|<\/svg>$/', '', $glyph),
        $ring,
        $slash
    );
}

/** The "ray" — a small tapered flame from the logo's sunburst. Used as an eyebrow marker. */
function ray_mark(string $class = 'h-3.5 w-3.5 text-brand-red'): string
{
    return sprintf(
        '<svg class="%s" viewBox="0 0 16 16" fill="currentColor" aria-hidden="true" focusable="false">'
        . '<path d="M8 0c.9 3 2.2 4.1 4 5-2.6.4-3.4 1.6-4 3.4C7.4 6.6 6.6 5.4 4 5c1.8-.9 3.1-2 4-5Z"/>'
        . '<path d="M8 8.6c.6 2 1.5 2.8 2.8 3.4-1.8.3-2.4 1.1-2.8 2.4-.4-1.3-1-2.1-2.8-2.4C6.5 11.4 7.4 10.6 8 8.6Z" opacity=".55"/>'
        . '</svg>',
        e($class)
    );
}
