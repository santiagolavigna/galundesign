<?php
declare(strict_types=1);

require_once __DIR__ . '/content.php';

function home_data(): array
{
    $empty = [
        'brand' => 'Galun Design',
        'tagline' => '',
        'whatsapp_href' => '',
        'whatsapp_display' => '',
        'instagram_url' => '',
        'instagram_handle' => '',
        'featured' => null,
        'works' => [],
        'groups' => [],
        'works_reel' => false,
        'visuals' => [],
        'visuals_reel' => false,
        'clients' => [],
        'clients_reel' => false,
    ];

    try {
        $settings = settings_row();
        $works = published_rows('works');
        $visuals = published_rows('visuals');
        $clients = published_rows('clients');
    } catch (Throwable $e) {
        error_log($e->getMessage());
        return $empty;
    }

    $featured = null;
    $rest = [];
    foreach ($works as $work) {
        if ($featured === null && (int) $work['is_featured'] === 1) {
            $featured = $work;
            continue;
        }
        $rest[] = $work;
    }

    $groups = [];
    foreach ($rest as $work) {
        $groups[(string) $work['group_label']][] = $work;
    }

    $instagram = (string) ($settings['instagram_url'] ?? '');
    $path = trim((string) parse_url($instagram, PHP_URL_PATH), '/');

    return [
        'brand' => (string) ($settings['brand_name'] ?? 'Galun Design'),
        'tagline' => (string) ($settings['tagline'] ?? ''),
        'whatsapp_href' => whatsapp_href_from($settings),
        'whatsapp_display' => whatsapp_display($settings),
        'instagram_url' => $instagram,
        'instagram_handle' => $path !== '' ? '@' . $path : '',
        'featured' => $featured,
        'works' => $rest,
        'groups' => $groups,
        'works_reel' => count($rest) >= 7,
        'visuals' => $visuals,
        'visuals_reel' => count($visuals) >= 5,
        'clients' => $clients,
        'clients_reel' => count($clients) >= 8,
    ];
}

function whatsapp_href_from(array $settings): string
{
    $digits = preg_replace('/\D+/', '', (string) ($settings['whatsapp_e164'] ?? '')) ?? '';
    if ($digits === '') {
        return '';
    }
    $message = trim((string) ($settings['whatsapp_message'] ?? ''));

    return 'https://wa.me/' . $digits . ($message !== '' ? '?text=' . rawurlencode($message) : '');
}

function whatsapp_display(array $settings): string
{
    $digits = preg_replace('/\D+/', '', (string) ($settings['whatsapp_e164'] ?? '')) ?? '';
    if ($digits === '') {
        return '';
    }

    return $digits === '5492346571207' ? '+54 9 2346 57-1207' : '+' . $digits;
}

function whatsapp_href(): string
{
    try {
        return whatsapp_href_from(settings_row());
    } catch (Throwable $e) {
        error_log($e->getMessage());

        return '';
    }
}

function whatsapp_float(?string $href = null): void
{
    if ($href === null) {
        $href = whatsapp_href();
    }
    if ($href === '') {
        return;
    }
    echo '<a class="wa-float" href="' . e($href) . '" target="_blank" rel="noopener noreferrer" aria-label="Escribir por WhatsApp">';
    echo '<svg class="wa-float__icon" viewBox="0 0 24 24" aria-hidden="true"><path fill="currentColor" d="M17.47 14.38c-.3-.15-1.76-.87-2.03-.97-.27-.1-.47-.15-.67.15-.2.3-.77.97-.94 1.16-.17.2-.35.22-.64.08-.3-.15-1.26-.46-2.39-1.48-.88-.79-1.48-1.76-1.65-2.06-.17-.3-.02-.46.13-.6.13-.14.3-.35.45-.52.15-.18.2-.3.3-.5.1-.2.05-.37-.03-.52-.07-.15-.67-1.61-.91-2.2-.24-.58-.49-.5-.67-.51h-.57c-.2 0-.52.07-.8.37-.27.3-1.04 1.02-1.04 2.48 0 1.46 1.07 2.88 1.21 3.07.15.2 2.1 3.2 5.08 4.49.71.31 1.26.49 1.7.63.71.22 1.36.19 1.87.12.57-.09 1.76-.72 2-1.41.25-.7.25-1.29.18-1.41-.08-.13-.28-.2-.57-.35zM12.05 21.79h-.01a9.87 9.87 0 0 1-5.03-1.38l-.36-.21-3.74.98 1-3.65-.24-.37a9.86 9.86 0 0 1-1.51-5.26c0-5.45 4.44-9.89 9.89-9.89 2.64 0 5.12 1.03 6.99 2.9a9.83 9.83 0 0 1 2.89 6.99c0 5.45-4.44 9.89-9.88 9.89zm8.41-18.3A11.82 11.82 0 0 0 12.05 0C5.5 0 .16 5.34.16 11.89c0 2.1.55 4.14 1.59 5.95L.06 24l6.3-1.65a11.88 11.88 0 0 0 5.69 1.45h.01c6.55 0 11.89-5.34 11.89-11.89a11.82 11.82 0 0 0-3.49-8.42z"/></svg>';
    echo '</a>';
}

function client_mark(string $name): string
{
    $parts = preg_split('/\s+/', trim($name)) ?: [];
    $first = function_exists('mb_substr') ? mb_substr((string) ($parts[0] ?? ''), 0, 1) : substr((string) ($parts[0] ?? ''), 0, 1);
    $second = function_exists('mb_substr') ? mb_substr((string) ($parts[1] ?? ''), 0, 1) : substr((string) ($parts[1] ?? ''), 0, 1);

    return strtoupper($first . $second);
}
