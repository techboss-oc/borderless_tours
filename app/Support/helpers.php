<?php

use App\Models\Setting;
use App\Services\WhatsAppService;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

if (! function_exists('setting')) {
    /** Read a website setting (cached). Falls back to the default declared in config/borderless.php. */
    function setting(string $key, mixed $default = null): mixed
    {
        return Setting::get($key, $default);
    }
}

if (! function_exists('media_url')) {
    /** Public URL for a stored media path (uploaded file, external URL or public asset). */
    function media_url(?string $path, ?string $fallback = null, bool $absolute = false): string
    {
        $base = app()->runningInConsole() && ! app()->runningUnitTests()
            ? rtrim((string) parse_url((string) config('app.url'), PHP_URL_PATH), '/')
            : rtrim((string) (request()?->getBasePath() ?: ''), '/');

        if (! $path) {
            $url = $fallback ?? $base.'/images/placeholder.svg';
        } elseif (Str::startsWith($path, ['http://', 'https://', '//'])) {
            return $path;
        } elseif (Str::startsWith($path, '/')) {
            $url = $base.'/'.ltrim($path, '/');
        } elseif (filled(config('borderless.media_url'))) {
            return rtrim((string) config('borderless.media_url'), '/').'/'.ltrim($path, '/');
        } else {
            $url = $base.'/media/'.ltrim($path, '/');
        }

        if ($absolute && ! Str::startsWith($url, ['http://', 'https://', '//'])) {
            $rel = $base !== '' && Str::startsWith($url, $base.'/')
                ? Str::after($url, $base.'/')
                : ltrim($url, '/');

            return url($rel);
        }

        return $url;
    }
}

if (! function_exists('media_srcset')) {
    /** Build a srcset string for a path processed by App\Services\ImageService. */
    function media_srcset(?string $path): ?string
    {
        if (! $path || Str::startsWith($path, ['http', '/'])) {
            return null;
        }
        $parts = [];
        foreach (\App\Services\ImageService::WIDTHS as $w) {
            $parts[] = media_url(\App\Services\ImageService::variant($path, $w)).' '.$w.'w';
        }

        return implode(', ', $parts);
    }
}

if (! function_exists('money')) {
    function money(null|int|float|string $amount, ?string $currency = null, bool $decimals = false): string
    {
        if ($amount === null || $amount === '') {
            return '';
        }
        $currency = strtoupper($currency ?: setting('default_currency', 'USD'));
        $symbol = config('borderless.currencies.'.$currency, $currency.' ');

        return $symbol.number_format((float) $amount, $decimals ? 2 : 0);
    }
}

if (! function_exists('wa')) {
    function wa(): WhatsAppService
    {
        return app(WhatsAppService::class);
    }
}

if (! function_exists('md')) {
    /** Render admin-authored Markdown safely (raw HTML is escaped, unsafe links removed). */
    function md(?string $text): string
    {
        if (! $text) {
            return '';
        }

        return Str::markdown($text, ['html_input' => 'escape', 'allow_unsafe_links' => false]);
    }
}

if (! function_exists('lines')) {
    /** Convert a textarea (one item per line) into an array. */
    function lines(null|string|array $value): array
    {
        if (is_array($value)) {
            return array_values(array_filter(array_map('trim', $value), fn ($v) => $v !== ''));
        }

        return array_values(array_filter(array_map('trim', preg_split('/\r\n|\r|\n/', (string) $value)), fn ($v) => $v !== ''));
    }
}

if (! function_exists('company_phone_href')) {
    function company_phone_href(?string $phone): string
    {
        return 'tel:+'.preg_replace('/\D+/', '', (string) preg_replace('/^\s*\+?/', '', (string) $phone));
    }
}

