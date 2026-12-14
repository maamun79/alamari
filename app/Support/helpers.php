<?php

use App\Models\Setting;
use Illuminate\Support\HtmlString;

/* Global view helpers for the AACC site. */

if (! function_exists('icon')) {
    /** UI icon (arrow, check, pin, phone, mail, clock, doc, plus, close, menu). */
    function icon(string $name): HtmlString
    {
        static $icons = [
        'arrow' => '<svg class="i" viewBox="0 0 24 24" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg>',
        'arrow-ur' => '<svg class="i" viewBox="0 0 24 24" aria-hidden="true"><path d="M7 17 17 7M9 7h8v8" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg>',
        'menu' => '<svg class="i" viewBox="0 0 24 24" aria-hidden="true"><path d="M3 7h18M3 12h18M3 17h18" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/></svg>',
        'close' => '<svg class="i" viewBox="0 0 24 24" aria-hidden="true"><path d="M6 6l12 12M18 6 6 18" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/></svg>',
        'check' => '<svg class="i" viewBox="0 0 24 24" aria-hidden="true"><path d="m5 12.5 4.2 4L19 7" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>',
        'plus' => '<svg class="i" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 5v14M5 12h14" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/></svg>',
        'chev' => '<svg class="i" viewBox="0 0 24 24" aria-hidden="true"><path d="m7 10 5 5 5-5" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg>',
        'pin' => '<svg class="i" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 21s-6.5-6.1-6.5-11a6.5 6.5 0 0 1 13 0c0 4.9-6.5 11-6.5 11Z" fill="none" stroke="currentColor" stroke-width="1.5"/><circle cx="12" cy="10" r="2.3" fill="none" stroke="currentColor" stroke-width="1.5"/></svg>',
        'phone' => '<svg class="i" viewBox="0 0 24 24" aria-hidden="true"><path d="M5 4h3.5l1.6 4.2-2.2 1.4a11 11 0 0 0 6.5 6.5l1.4-2.2L20 15.5V19a1.5 1.5 0 0 1-1.6 1.5C10.6 20 4 13.4 3.5 5.6A1.5 1.5 0 0 1 5 4Z" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linejoin="round"/></svg>',
        'mail' => '<svg class="i" viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="5" width="18" height="14" rx="1.5" fill="none" stroke="currentColor" stroke-width="1.5"/><path d="m4 7 8 6 8-6" fill="none" stroke="currentColor" stroke-width="1.5"/></svg>',
        'clock' => '<svg class="i" viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="8.5" fill="none" stroke="currentColor" stroke-width="1.5"/><path d="M12 7.5V12l3 2" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/></svg>',
        'doc' => '<svg class="i" viewBox="0 0 24 24" aria-hidden="true"><path d="M7 3h7l4 4v14H7z" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linejoin="round"/><path d="M14 3v4h4M10 12h5M10 16h5" fill="none" stroke="currentColor" stroke-width="1.5"/></svg>',
        ];
        return new HtmlString($icons[$name] ?? '');
    }
}

if (! function_exists('discipline_icons')) {
    /** Line icons for services; keys are offered as choices in the admin. */
    function discipline_icons(): array
    {
        return [
        'general-contracting' => '<path d="M4 20h16M6 20V9l6-4 6 4v11M10 20v-5h4v5"/>',
        'industrial-construction' => '<path d="M3 20h18M5 20V10l4 3V10l4 3V6h4v14M17 9h0"/>',
        'manpower-supply' => '<circle cx="9" cy="8" r="3"/><path d="M3 19c0-3.3 2.7-6 6-6s6 2.7 6 6M16 5.5a3 3 0 0 1 0 5.6M18 13.4c1.8.9 3 2.9 3 5.1"/>',
        'equipment-services' => '<path d="M3 17h11V11H8L6 14H3zM14 13h4l3 4h-7M6 19.5a1.5 1.5 0 1 0 0-.01M17 19.5a1.5 1.5 0 1 0 0-.01M8 11V5l8 3"/>',
        'civil-construction' => '<path d="M3 20h18M5 20v-6h6v6M13 20V8h6v12M5 14l3-3 3 3M15 11h2M15 14h2M15 17h2"/>',
        'mechanical-works' => '<circle cx="12" cy="12" r="3"/><path d="M12 3v3M12 18v3M3 12h3M18 12h3M5.6 5.6l2.1 2.1M16.3 16.3l2.1 2.1M5.6 18.4l2.1-2.1M16.3 7.7l2.1-2.1"/>',
        'electrical-instrumentation' => '<path d="M13 3 6 13h5l-1 8 7-10h-5z"/>',
        'piping-welding' => '<path d="M3 9h8a3 3 0 0 1 3 3v9M3 13h6a1 1 0 0 1 1 1v7M18 3v4M16 5h4"/>',
        'steel-structure' => '<path d="M4 20V4M20 20V4M4 4h16M4 20h16M4 4l16 16M20 4 4 20"/>',
        'hvac' => '<path d="M3 8h13a3 3 0 1 0-3-3M3 12h16a3 3 0 1 1-3 3M3 16h8"/>',
        'industrial-maintenance' => '<path d="M14.5 6.5a4 4 0 0 0-5 5L4 17l3 3 5.5-5.5a4 4 0 0 0 5-5L15 12l-3-3z"/>',
        'cladding-insulation' => '<ellipse cx="12" cy="6" rx="7" ry="2.5"/><path d="M5 6v12c0 1.4 3.1 2.5 7 2.5s7-1.1 7-2.5V6M5 10c0 1.4 3.1 2.5 7 2.5s7-1.1 7-2.5M5 14c0 1.4 3.1 2.5 7 2.5s7-1.1 7-2.5"/>',
        'interior-works' => '<path d="M4 20V4h16v16M4 9h16M10 9v11M14 14h3"/>',
        ];
    }
}

if (! function_exists('dicon')) {
    function dicon(?string $key, string $class = 'di'): HtmlString
    {
        $paths = discipline_icons()[$key ?? ''] ?? discipline_icons()['general-contracting'];
        return new HtmlString('<svg class="'.e($class).'" viewBox="0 0 24 24" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round">'.$paths.'</svg>');
    }
}

if (! function_exists('setting')) {
    function setting(string $key, ?string $default = null): ?string
    {
        return Setting::get($key, $default);
    }
}

if (! function_exists('brand')) {
    /**
     * Logo & branding from Admin → Logo & branding, falling back to the original AACC identity.
     * brand('logo') and brand('favicon') return a full URL; brand('name') and brand('sub') return text.
     */
    function brand(string $what): string
    {
        return match ($what) {
            'logo'    => asset(setting('logo') ?: 'assets/brand/aacc-logo-256.png'),
            'favicon' => asset(setting('favicon') ?: (setting('logo') ?: 'assets/brand/favicon.png')),
            'name'    => setting('brand_name', 'AACC'),
            'sub'     => (string) setting('brand_sub', 'General Contracting'),
        };
    }
}

if (! function_exists('media')) {
    /** Public URL for a stored image path (seeded assets or admin uploads). */
    function media(?string $path, string $fallback = 'assets/img/pipe-rack.jpg'): string
    {
        return asset($path ?: $fallback);
    }
}

if (! function_exists('lines')) {
    /** Split text stored one item per line into an array. */
    function lines(?string $text): array
    {
        return array_values(array_filter(array_map('trim', preg_split('/\R/', (string) $text))));
    }
}
