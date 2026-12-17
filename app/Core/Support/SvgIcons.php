<?php

namespace App\Core\Support;

final class SvgIcons
{
    /**
     * Normalize database or template icon identifiers (e.g., "ti-cpu" or "ti ti-cpu") to registry keys.
     */
    public static function normalize(?string $name): string
    {
        if (empty($name)) {
            return 'cpu';
        }

        $clean = trim(strtolower($name));
        // Handle space-separated classes like "ti ti-cpu"
        foreach (preg_split('/\s+/', $clean) ?: [] as $part) {
            if (str_starts_with($part, 'ti-') && $part !== 'ti-') {
                $clean = substr($part, 3);
                break;
            }
        }

        if (str_starts_with($clean, 'ti-')) {
            $clean = substr($clean, 3);
        }

        $aliases = [
            'edit' => 'pencil',
            'delete' => 'trash',
            'save' => 'device-floppy',
            'hide' => 'eye-off',
            'show' => 'eye',
            'menu' => 'menu-2',
            'circle-check' => 'circle-check-filled',
            'sensor' => 'sensors',
        ];

        return $aliases[$clean] ?? $clean;
    }

    /**
     * Return safe, uniform 24x24 outline SVG inner paths (stroke="currentColor").
     */
    public static function innerPaths(?string $name): string
    {
        $key = self::normalize($name);
        $map = self::all();

        return $map[$key] ?? $map['cpu'];
    }

    /**
     * @return array<string, string>
     */
    public static function all(): array
    {
        return [
            // Navigation & Chrome
            'layout-dashboard' => '<rect x="3" y="3" width="7" height="9" rx="1.5" /><rect x="14" y="3" width="7" height="5" rx="1.5" /><rect x="14" y="12" width="7" height="9" rx="1.5" /><rect x="3" y="16" width="7" height="5" rx="1.5" />',
            'settings' => '<path d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 0 0 2.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 0 0 1.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 0 0-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 0 0-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 0 0-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 0 0-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 0 0 1.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" /><circle cx="12" cy="12" r="3" />',
            'settings-cog' => '<path d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 0 0 2.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 0 0 1.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 0 0-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 0 0-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 0 0-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 0 0-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 0 0 1.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" /><circle cx="12" cy="12" r="3" />',
            'menu-2' => '<path d="M4 6h16" /><path d="M4 12h16" /><path d="M4 18h16" />',
            'panel-left-close' => '<rect x="3" y="4" width="18" height="16" rx="2" /><path d="M9 4v16" /><path d="M15 10l-2 2l2 2" />',
            'panel-left-open' => '<rect x="3" y="4" width="18" height="16" rx="2" /><path d="M9 4v16" /><path d="M14 10l2 2l-2 2" />',
            'slideshow' => '<rect x="3" y="4" width="18" height="12" rx="2" /><path d="M8 20h8" /><path d="M12 16v4" /><path d="M10 8l5 3l-5 3z" />',
            'building' => '<path d="M4 21V5a2 2 0 0 1 2-2h8a2 2 0 0 1 2 2v16" /><path d="M16 9h2a2 2 0 0 1 2 2v10" /><path d="M3 21h18" /><path d="M8 7h4" /><path d="M8 11h4" /><path d="M8 15h4" />',
            'building-estate' => '<path d="M3 21h18" /><path d="M5 21V7l8-4v18" /><path d="M19 21V11l-6-4" /><path d="M9 9v.01" /><path d="M9 12v.01" /><path d="M9 15v.01" /><path d="M9 18v.01" />',
            'building-factory-2' => '<path d="M3 21h18" /><path d="M5 21V12l5 4v-4l5 4h4v5" /><path d="M19 16V7l-4 3" /><path d="M9 17v1" /><path d="M13 17v1" />',
            'building-skyscraper' => '<path d="M3 21h18" /><path d="M5 21V7l8-4v18" /><path d="M19 21V11l-6-4" /><path d="M9 9v.01" /><path d="M9 12v.01" /><path d="M9 15v.01" /><path d="M9 18v.01" />',
            'certificate' => '<circle cx="15" cy="15" r="3" /><path d="M13 17.5V22l2-1.5l2 1.5v-4.5" /><path d="M10 19H5a2 2 0 0 1-2-2V7a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2v10a2 2 0 0 1-1 1.73" /><path d="M6 9h12" /><path d="M6 12h3" /><path d="M6 15h2" />',
            'bulb' => '<path d="M9 18h6" /><path d="M10 22h4" /><path d="M15.09 14c.18-.98.65-1.74 1.41-2.5A4.65 4.65 0 0 0 18 8a6 6 0 0 0-12 0c0 1.45.49 2.66 1.5 3.5c.76.76 1.23 1.52 1.41 2.5" />',
            'briefcase' => '<rect x="3" y="7" width="18" height="13" rx="2" /><path d="M8 7V5a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2" /><path d="M12 12v.01" /><path d="M3 13a20 20 0 0 0 18 0" />',
            'users-group' => '<path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2" /><circle cx="9" cy="7" r="4" /><path d="M22 21v-2a4 4 0 0 0-3-3.87" /><path d="M16 3.13a4 4 0 0 1 0 7.75" />',
            'mail' => '<rect x="3" y="5" width="18" height="14" rx="2" /><path d="M3 7l9 6l9-6" />',
            'inbox' => '<rect x="4" y="4" width="16" height="16" rx="2" /><path d="M4 13h3l3 3h4l3-3h3" />',
            'lock' => '<rect x="5" y="11" width="14" height="10" rx="2" /><circle cx="12" cy="16" r="1" /><path d="M8 11V7a4 4 0 0 1 8 0v4" />',
            'logout' => '<path d="M14 8V6a2 2 0 0 0-2-2H5a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h7a2 2 0 0 0 2-2v-2" /><path d="M9 12h12l-3-3" /><path d="M18 15l3-3" />',
            'external-link' => '<path d="M12 6H6a2 2 0 0 0-2 2v10a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2v-6" /><path d="M11 13l9-9" /><path d="M15 4h5v5" />',
            'user' => '<circle cx="12" cy="7" r="4" /><path d="M6 21v-2a4 4 0 0 1 4-4h4a4 4 0 0 1 4 4v2" />',
            'user-shield' => '<path d="M6 21v-2a4 4 0 0 1 4-4h2" /><circle cx="10" cy="7" r="4" /><path d="M22 16c0 4-2.5 6-3.5 6S15 20 15 16c1 0 2.5-.5 3.5-1.5c1 1 2.5 1.5 3.5 1.5z" />',

            // Actions & Directional
            'pencil' => '<path d="M4 20h4l10.5-10.5a2.828 2.828 0 1 0-4-4L4 16v4" /><path d="M13.5 6.5l4 4" />',
            'trash' => '<path d="M4 7h16" /><path d="M10 11v6" /><path d="M14 11v6" /><path d="M5 7l1 12a2 2 0 0 0 2 2h8a2 2 0 0 0 2-2l1-12" /><path d="M9 7V4a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v3" />',
            'device-floppy' => '<path d="M6 4h10l4 4v10a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2" /><circle cx="12" cy="14" r="2" /><path d="M14 4v4H8V4" />',
            'eye' => '<path d="M10 12a2 2 0 1 0 4 0a2 2 0 0 0-4 0" /><path d="M21 12c-2.4 4-5.4 6-9 6c-3.6 0-6.6-2-9-6c2.4-4 5.4-6 9-6c3.6 0 6.6 2 9 6" />',
            'eye-off' => '<path d="M10.585 10.587a2 2 0 0 0 2.829 2.828" /><path d="M16.681 16.673A8.717 8.717 0 0 1 12 18c-3.6 0-6.6-2-9-6c1.272-2.12 2.712-3.678 4.32-4.674m2.86-1.146A9.055 9.055 0 0 1 12 6c3.6 0 6.6 2 9 6c-.666 1.11-1.379 2.067-2.138 2.87" /><path d="M3 3l18 18" />',
            'plus' => '<path d="M12 5v14" /><path d="M5 12h14" />',
            'x' => '<path d="M18 6L6 18" /><path d="M6 6l12 12" />',
            'search' => '<circle cx="10" cy="10" r="7" /><path d="M21 21l-6-6" />',
            'chevron-right' => '<path d="M9 6l6 6l-6 6" />',
            'arrow-right' => '<path d="M5 12h14" /><path d="M13 18l6-6" /><path d="M13 6l6 6" />',
            'arrow-left' => '<path d="M19 12H5" /><path d="M11 18l-6-6" /><path d="M11 6l-6 6" />',
            'arrow-up-right' => '<path d="M17 7L7 17" /><path d="M8 7h9v9" />',
            'arrows-maximize' => '<path d="M16 4h4v4" /><path d="M14 10l6-6" /><path d="M8 20H4v-4" /><path d="M4 20l6-6" />',
            'home' => '<path d="M5 12H3l9-9l9 9h-2" /><path d="M5 12v7a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2v-7" /><path d="M9 21v-6a2 2 0 0 1 2-2h2a2 2 0 0 1 2 2v6" />',
            'check' => '<path d="M5 12l5 5L20 7" />',
            'circle-check-filled' => '<circle cx="12" cy="12" r="9" /><path d="M9 12l2 2l4-4" />',
            'alert-triangle' => '<path d="M12 9v4" /><path d="M10.363 3.591l-8.106 13.534a1.914 1.914 0 0 0 1.636 2.871h16.214a1.914 1.914 0 0 0 1.636-2.87L13.637 3.59a1.914 1.914 0 0 0-3.274 0z" /><path d="M12 17h.01" />',
            'alert-circle' => '<circle cx="12" cy="12" r="9" /><path d="M12 8v4" /><path d="M12 16h.01" />',
            'photo' => '<rect x="3" y="4" width="18" height="16" rx="2" /><circle cx="9" cy="9" r="1.5" /><path d="M21 15l-5-5L5 21" />',
            'send' => '<path d="M10 14l11-11" /><path d="M21 3l-6.5 18a.55.55 0 0 1-1 0L10 14l-7-3.5a.55.55 0 0 1 0-1L21 3" />',
            'sliders' => '<path d="M4 21v-7" /><path d="M4 10V3" /><path d="M12 21v-9" /><path d="M12 8V3" /><path d="M20 21v-5" /><path d="M20 12V3" /><path d="M1 14h6" /><path d="M9 8h6" /><path d="M17 16h6" />',

            // Metadata & Contact
            'calendar-event' => '<rect x="4" y="5" width="16" height="16" rx="2" /><path d="M16 3v4" /><path d="M8 3v4" /><path d="M4 11h16" /><path d="M8 15h2v2H8z" />',
            'map-pin' => '<path d="M9 11a3 3 0 1 0 6 0a3 3 0 0 0-6 0" /><path d="M17.657 16.657L13.414 20.9a2 2 0 0 1-2.827 0l-4.244-4.243a8 8 0 1 1 11.314 0z" />',
            'phone' => '<path d="M5 4h4l2 5l-2.5 1.5a11 11 0 0 0 5 5L15 13l5 2v4a2 2 0 0 1-2 2A16 16 0 0 1 3 6a2 2 0 0 1 2-2" />',
            'phone-call' => '<path d="M5 4h4l2 5l-2.5 1.5a11 11 0 0 0 5 5L15 13l5 2v4a2 2 0 0 1-2 2A16 16 0 0 1 3 6a2 2 0 0 1 2-2" /><path d="M15 7a2 2 0 0 1 2 2" /><path d="M15 3a6 6 0 0 1 6 6" />',
            'world' => '<circle cx="12" cy="12" r="9" /><path d="M3.6 9h16.8" /><path d="M3.6 15h16.8" /><path d="M11.5 3a17 17 0 0 0 0 18" /><path d="M12.5 3a17 17 0 0 1 0 18" />',

            // Brands / Socials
            'brand-linkedin' => '<rect x="4" y="4" width="16" height="16" rx="2" /><path d="M8 11v5" /><path d="M8 8v.01" /><path d="M12 16v-5" /><path d="M16 16v-3a2 2 0 0 0-4 0" />',
            'brand-instagram' => '<rect x="4" y="4" width="16" height="16" rx="4" /><circle cx="12" cy="12" r="3" /><path d="M16.5 7.5v.01" />',
            'brand-youtube' => '<rect x="2" y="5" width="20" height="14" rx="4" /><path d="M10 9l5 3l-5 3z" />',
            'brand-whatsapp' => '<path d="M3 21l1.65-3.8a9 9 0 1 1 3.4 2.9L3 21" /><path d="M9 10a.5.5 0 0 0 1 0V9a.5.5 0 0 0-1 0v1a5 5 0 0 0 5 5h1a.5.5 0 0 0 0-1h-1a.5.5 0 0 0 0 1" />',

            // Engineering, Solutions & Values
            'target-arrow' => '<circle cx="12" cy="12" r="9" /><circle cx="12" cy="12" r="5" /><circle cx="12" cy="12" r="1" /><path d="M16 8l5-5" /><path d="M18 3h3v3" />',
            'diamond' => '<path d="M6 5h12l3 5l-9 10l-9-10z" /><path d="M10 12L8 9.8l.6-1" />',
            'home-cog' => '<path d="M9 21v-6a2 2 0 0 1 2-2h1.6" /><path d="M20 11l-8-8l-9 9h2v7a2 2 0 0 0 2 2h4.159" /><circle cx="18" cy="18" r="2" /><path d="M18 14.5v1.5" /><path d="M18 20v1.5" /><path d="M21.032 16.25l-1.299.75" /><path d="M16.27 19l-1.3.75" /><path d="M14.97 16.25l1.3.75" /><path d="M19.733 19l1.3.75" />',
            'cpu' => '<rect x="5" y="5" width="14" height="14" rx="2" /><rect x="9" y="9" width="6" height="6" /><path d="M3 10h2" /><path d="M3 14h2" /><path d="M10 3v2" /><path d="M14 3v2" /><path d="M21 10h-2" /><path d="M21 14h-2" /><path d="M14 21v-2" /><path d="M10 21v-2" />',
            'network' => '<circle cx="12" cy="6" r="2.5" /><circle cx="6" cy="18" r="2.5" /><circle cx="18" cy="18" r="2.5" /><path d="M10.5 8l-3 7.5" /><path d="M13.5 8l3 7.5" /><path d="M8.5 18h7" />',
            'award' => '<circle cx="12" cy="9" r="6" /><path d="M12 15l3.4 5.89l1.598-3.233l3.598.232l-3.4-5.889" /><path d="M6.802 12l-3.4 5.89L7 17.657l1.598 3.232l3.4-5.889" />',
            'sparkles' => '<path d="M12 3l1.5 4.5L18 9l-4.5 1.5L12 15l-1.5-4.5L6 9l4.5-1.5z" /><path d="M19 14l.8 2.2L22 17l-2.2.8L19 20l-.8-2.2L16 17l2.2-.8z" /><path d="M5 16l.6 1.4L7 18l-1.4.6L5 20l-.6-1.4L3 18l1.4-.6z" />',
            'plug-connected' => '<path d="M7 12l5 5l-1.5 1.5a3.536 3.536 0 1 1-5-5L7 12z" /><path d="M17 12l-5-5l1.5-1.5a3.536 3.536 0 1 1 5 5L17 12z" /><path d="M3 21l2.5-2.5" /><path d="M18.5 5.5L21 3" /><path d="M10 11l-2 2" /><path d="M13 14l-2 2" />',
            'rocket' => '<path d="M4 13a8 8 0 0 1 7 7a6 6 0 0 0 3-5a9 9 0 0 0 6-8a3 3 0 0 0-3-3a9 9 0 0 0-8 6a6 6 0 0 0-5 3" /><path d="M7 14a6 6 0 0 0-3 6a6 6 0 0 0 6-3" /><circle cx="15" cy="9" r="1" />',
            'compass' => '<circle cx="12" cy="12" r="9" /><polygon points="16.24 7.76 14.12 14.12 7.76 16.24 9.88 9.88 16.24 7.76" />',
            'access-point' => '<path d="M12 12v.01" /><path d="M14.828 9.172a4 4 0 0 1 0 5.656" /><path d="M17.657 6.343a8 8 0 0 1 0 11.314" /><path d="M9.168 14.828a4 4 0 0 1 0-5.656" /><path d="M6.337 17.657a8 8 0 0 1 0-11.314" />',
            'chart-dots-3' => '<circle cx="5" cy="7" r="2" /><circle cx="16" cy="15" r="2" /><circle cx="18" cy="6" r="3" /><circle cx="6" cy="18" r="3" /><path d="M9 17l5-1.5" /><path d="M6.5 8.8l7.8 4.8" /><path d="M17 9l-.6 4" />',
            'chart-bar' => '<rect x="3" y="12" width="4" height="8" rx="1" /><rect x="10" y="8" width="4" height="12" rx="1" /><rect x="17" y="4" width="4" height="16" rx="1" />',
            'packages' => '<path d="M7 16.5l-5-3l5-3l5 3v5.5l-5 3z" /><path d="M2 13.5v5.5l5 3" /><path d="M7 16.5l5-3" /><path d="M17 16.5l-5-3l5-3l5 3v5.5l-5 3z" /><path d="M12 19l5 3" /><path d="M17 16.5l5-3" /><path d="M12 7.5l-5-3l5-3l5 3v5.5l-5 3z" />',
            'server' => '<rect x="3" y="4" width="18" height="6" rx="2" /><rect x="3" y="14" width="18" height="6" rx="2" /><path d="M7 7v.01" /><path d="M7 17v.01" />',
            'server-2' => '<rect x="3" y="4" width="18" height="6" rx="2" /><rect x="3" y="14" width="18" height="6" rx="2" /><path d="M7 7v.01" /><path d="M7 17v.01" /><path d="M11 7h6" /><path d="M11 17h6" />',
            'topology-star-3' => '<circle cx="12" cy="12" r="2" /><circle cx="12" cy="4" r="2" /><circle cx="5" cy="18" r="2" /><circle cx="19" cy="18" r="2" /><path d="M12 6v4" /><path d="M10.4 13.2L6.5 16.5" /><path d="M13.6 13.2l3.9 3.3" />',
            'topology-ring-3' => '<circle cx="12" cy="5" r="2" /><circle cx="6" cy="17" r="2" /><circle cx="18" cy="17" r="2" /><path d="M10.8 6.8L7.2 15.2" /><path d="M13.2 6.8l3.6 8.4" /><path d="M8 17h8" />',
            'shield-check' => '<path d="M11.46 20.846a12 12 0 0 1-7.96-14.846a12 12 0 0 0 8.5-3a12 12 0 0 0 8.5 3a12 12 0 0 1-.09 7.06" /><path d="M15 19l2 2l4-4" />',
            'gauge' => '<circle cx="12" cy="12" r="9" /><circle cx="12" cy="12" r="1" /><path d="M13.41 10.59l2.59-2.59" /><path d="M7 12a5 5 0 0 1 5-5" />',
            'route' => '<circle cx="6" cy="19" r="2" /><circle cx="18" cy="5" r="2" /><path d="M12 19h4.5a3.5 3.5 0 0 0 0-7h-8a3.5 3.5 0 0 1 0-7H13" />',
            'scan' => '<path d="M4 7V6a2 2 0 0 1 2-2h2" /><path d="M4 17v1a2 2 0 0 0 2 2h2" /><path d="M16 4h2a2 2 0 0 1 2 2v1" /><path d="M16 20h2a2 2 0 0 0 2-2v-1" /><path d="M5 12h14" />',
            'bolt' => '<path d="M13 3L4 14h7l-1 7l9-11h-7l1-7z" />',
            'wifi' => '<path d="M12 18l.01 0" /><path d="M9.172 15.172a4 4 0 0 1 5.656 0" /><path d="M6.343 12.343a8 8 0 0 1 11.314 0" /><path d="M3.515 9.515c4.686-4.687 12.284-4.687 17 0" />',
            'device-analytics' => '<rect x="3" y="4" width="18" height="12" rx="1" /><path d="M7 20h10" /><path d="M9 16v4" /><path d="M15 16v4" /><path d="M8 12l3-3l2 2l3-3" />',
            'device-desktop-analytics' => '<rect x="3" y="4" width="18" height="12" rx="1" /><path d="M7 20h10" /><path d="M9 16v4" /><path d="M15 16v4" /><path d="M9 12V10" /><path d="M12 12V8" /><path d="M15 12v-1" />',
            'video' => '<path d="M15 10l4.553-2.276A1 1 0 0 1 21 8.618v6.764a1 1 0 0 1-1.447.894L15 14v-4z" /><rect x="3" y="6" width="12" height="12" rx="2" />',
            'headset' => '<path d="M4 14v-3a8 8 0 1 1 16 0v3" /><path d="M18 19c0 1.657-2.686 3-6 3" /><path d="M4 14a2 2 0 0 1 2-2h1a2 2 0 0 1 2 2v3a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2v-3z" /><path d="M15 14a2 2 0 0 1 2-2h1a2 2 0 0 1 2 2v3a2 2 0 0 1-2 2h-1a2 2 0 0 1-2-2v-3z" />',
            'flame' => '<path d="M12 12c2-2.96 0-7-1-8c0 3.038-1.773 4.741-3 6c-1.226 1.26-2 3.24-2 5a6 6 0 1 0 12 0c0-1.532-1.056-3.94-2-5c-1.786 3-2.791 3-4 2z" />',
            'speakerphone' => '<path d="M18 8a3 3 0 0 1 0 6" /><path d="M10 8v11a1 1 0 0 1-1 1H8a1 1 0 0 1-1-1v-5" /><path d="M12 8h0l4.524-3.77A.9.9 0 0 1 18 4.922v12.156a.9.9 0 0 1-1.476.692L12 14H4a1 1 0 0 1-1-1V9a1 1 0 0 1 1-1h8" />',
            'cctv' => '<rect x="3" y="4" width="14" height="7" rx="1" transform="rotate(15 10 7.5)" /><path d="M19 14v7" /><path d="M14 14l5 1" /><circle cx="7" cy="14" r="1" />',
            'wind' => '<path d="M5 8h8.5a2.5 2.5 0 1 0-2.34-3.24" /><path d="M3 12h15.5a2.5 2.5 0 1 1-2.34 3.24" /><path d="M4 16h5.5a2.5 2.5 0 1 1-2.34 3.24" />',
            'propeller' => '<circle cx="12" cy="12" r="2" /><path d="M12 10V4a2 2 0 1 1 4 0c0 1.5-2 4-2 6" /><path d="M14 12h6a2 2 0 1 1 0 4c-1.5 0-4-2-6-2" /><path d="M10 12H4a2 2 0 1 1 0-4c1.5 0 4 2 6 2" /><path d="M12 14v6a2 2 0 1 1-4 0c0-1.5 2-4 2-6" />',
            'snowflake' => '<path d="M10 4l2 1l2-1" /><path d="M12 2v6.5l3 1.72" /><path d="M17.928 6.268l.134 2.232l1.866 1.232" /><path d="M20.66 7l-5.629 3.25l.01 3.458" /><path d="M19.928 14.268l-1.866 1.232l-.134 2.232" /><path d="M20.66 17l-5.629-3.25l-2.99 1.738" /><path d="M14 20l-2-1l-2 1" /><path d="M12 22v-6.5l-3-1.72" /><path d="M6.072 17.732l-.134-2.232L4.072 14.268" /><path d="M3.34 17l5.629-3.25l-.01-3.458" /><path d="M4.072 9.732l1.866-1.232l.134-2.232" /><path d="M3.34 7l5.629 3.25l2.99-1.738" />',
            'fire-extinguisher' => '<path d="M12 7a4 4 0 0 1 4 4v9a1 1 0 0 1-1 1H9a1 1 0 0 1-1-1v-9a4 4 0 0 1 4-4z" /><path d="M9 16h6" /><path d="M12 7V4" /><path d="M10 4h5l3 2" />',
            'sensors' => '<path d="M12 12m-2 0a2 2 0 1 0 4 0a2 2 0 1 0-4 0" /><path d="M16.24 7.76a6 6 0 0 1 0 8.49" /><path d="M19.07 4.93a10 10 0 0 1 0 14.14" /><path d="M7.76 16.24a6 6 0 0 1 0-8.49" /><path d="M4.93 19.07a10 10 0 0 1 0-14.14" />',
            'layers' => '<path d="M12 4l8 4l-8 4l-8-4z" /><path d="M4 12l8 4l8-4" /><path d="M4 16l8 4l8-4" />',
        ];
    }
}
